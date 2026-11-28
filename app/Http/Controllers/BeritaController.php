<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use DOMDocument;
use DOMXPath;

class BeritaController extends Controller
{
    /**
     * Foto harus berasal dari penerbit/CDN penerbit. Logo, favicon, placeholder,
     * dan gambar milik Google ditolak. Pengecekan hanya pada NAMA FILE agar foto
     * asli dengan folder seperti /default/ atau /icons/ tidak ikut terbuang.
     */
    private function gambarValid(?string $url): bool
    {
        if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        $scheme = strtolower(parse_url($url, PHP_URL_SCHEME) ?? '');
        $host = strtolower(parse_url($url, PHP_URL_HOST) ?? '');
        $path = (string) parse_url($url, PHP_URL_PATH);
        $file = strtolower(basename($path));

        if (!in_array($scheme, ['http', 'https'], true)) {
            return false;
        }

        if (
            str_contains($host, 'google.') ||
            str_contains($host, 'googleusercontent.com') ||
            str_contains($host, 'gstatic.com') ||
            str_contains($host, 'ggpht.com')
        ) {
            return false;
        }

        if (preg_match('/(^|[-_.])(logo|favicon|placeholder|sprite|blank|avatar|spacer|pixel)([-_.0-9]|$)/i', $file)) {
            return false;
        }

        if (preg_match('/\.(svg|ico)$/i', $file)) {
            return false;
        }

        return true;
    }

    /**
     * Serve publisher images through the Laravel host to avoid browser hotlink/referrer blocks.
     * Only public HTTP(S) hosts and actual image responses are allowed.
     */
    public function proxyImage(Request $request)
    {
        $encoded = (string) $request->query('src', '');
        $encoded = strtr($encoded, '-_', '+/');
        $encoded .= str_repeat('=', (4 - strlen($encoded) % 4) % 4);
        $url = base64_decode($encoded, true);

        if (!$url || !$this->gambarValid($url) || !$this->hostPublik($url)) {
            abort(404);
        }

        try {
            $finalUrl = $url;
            $response = Http::connectTimeout(5)
                ->timeout(12)
                ->withOptions([
                    'allow_redirects' => ['max' => 4],
                    'on_stats' => function ($stats) use (&$finalUrl) {
                        try {
                            $effective = (string) $stats->getEffectiveUri();
                            if ($effective !== '') $finalUrl = $effective;
                        } catch (\Throwable $e) {}
                    },
                ])
                ->withHeaders([
                    'User-Agent' => self::UA_BROWSER,
                    'Accept' => 'image/avif,image/webp,image/apng,image/*,*/*;q=0.8',
                    'Referer' => (parse_url($url, PHP_URL_SCHEME) ?: 'https') . '://' . parse_url($url, PHP_URL_HOST) . '/',
                ])->get($url);

            if (!$response->successful() || !$this->gambarValid($finalUrl) || !$this->hostPublik($finalUrl)) abort(404);

            $contentType = strtolower(trim(explode(';', (string) $response->header('Content-Type'))[0]));
            $body = $response->body();

            if (strlen($body) > 8 * 1024 * 1024) abort(404);

            // Some image CDNs return application/octet-stream; identify common image signatures.
            if (!str_starts_with($contentType, 'image/')) {
                if (str_starts_with($body, "\xFF\xD8\xFF")) $contentType = 'image/jpeg';
                elseif (str_starts_with($body, "\x89PNG\r\n\x1A\n")) $contentType = 'image/png';
                elseif (str_starts_with($body, 'GIF87a') || str_starts_with($body, 'GIF89a')) $contentType = 'image/gif';
                elseif (substr($body, 0, 4) === 'RIFF' && substr($body, 8, 4) === 'WEBP') $contentType = 'image/webp';
                elseif (substr($body, 4, 8) === 'ftypavif') $contentType = 'image/avif';
                else abort(404);
            }

            return response($body, 200, [
                'Content-Type' => $contentType,
                'Cache-Control' => 'public, max-age=43200',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        } catch (\Throwable $e) {
            Log::debug('Proxy foto berita gagal', ['url' => $url, 'error' => $e->getMessage()]);
            abort(404);
        }
    }

    private function hostPublik(string $url): bool
    {
        $host = parse_url($url, PHP_URL_HOST);
        $port = parse_url($url, PHP_URL_PORT);
        if (!$host || ($port !== null && !in_array($port, [80, 443], true))) return false;

        $ips = [];
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $ips[] = $host;
        } else {
            foreach ((@dns_get_record($host, DNS_A) ?: []) as $record) {
                if (!empty($record['ip'])) $ips[] = $record['ip'];
            }
            foreach ((@dns_get_record($host, DNS_AAAA) ?: []) as $record) {
                if (!empty($record['ipv6'])) $ips[] = $record['ipv6'];
            }
            // dns_get_record tidak selalu tersedia (mis. beberapa instalasi Windows).
            if (!$ips) {
                foreach ((@gethostbynamel($host) ?: []) as $ip) $ips[] = $ip;
            }
        }

        if (!$ips) return false;
        foreach ($ips as $ip) {
            if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) return false;
        }
        return true;
    }

    private const UA_BROWSER = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36';

    private function tokenGoogleNews(string $url): ?string
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        if (!str_contains($host, 'news.google.')) return null;

        $path = (string) parse_url($url, PHP_URL_PATH);
        if (preg_match('~/(?:rss/)?(?:read|articles)/([^/?]+)~', $path, $match)) {
            return $match[1];
        }
        return null;
    }

    /**
     * Token Google News lama memuat URL penerbit langsung di dalam base64.
     */
    private function decodeTokenLama(string $token): ?string
    {
        $b64 = strtr($token, '-_', '+/');
        $b64 .= str_repeat('=', (4 - strlen($b64) % 4) % 4);
        $decoded = base64_decode($b64, true);
        if ($decoded === false) return null;

        if (preg_match('~https?://[^\x00-\x20\x7f-\xff"<>\\\\]+~i', $decoded, $m)) {
            $candidate = rtrim($m[0], ".,;)]}");
            $candHost = strtolower((string) parse_url($candidate, PHP_URL_HOST));
            if ($candHost !== '' && !str_contains($candHost, 'google.')) {
                return $candidate;
            }
        }
        return null;
    }

    /**
     * Token Google News baru (diawali "AU_yqL...") harus ditukar lewat endpoint
     * batchexecute. Dilakukan paralel untuk semua artikel sekaligus.
     *
     * @param  array<string,string> $tokens  [key => token]
     * @return array<string,string>          [key => URL penerbit]
     */
    private function resolveTokenBaru(array $tokens): array
    {
        if (!$tokens) return [];
        $hasil = [];

        try {
            $halaman = Http::pool(function ($pool) use ($tokens) {
                $requests = [];
                foreach ($tokens as $key => $token) {
                    $requests[] = $pool->as((string) $key)
                        ->connectTimeout(6)->timeout(12)
                        ->withHeaders(['User-Agent' => self::UA_BROWSER])
                        ->get('https://news.google.com/rss/articles/' . $token, [
                            'hl' => 'en-US', 'gl' => 'US', 'ceid' => 'US:en',
                        ]);
                }
                return $requests;
            });

            $param = [];
            foreach ($tokens as $key => $token) {
                $r = $halaman[(string) $key] ?? null;
                if (!($r instanceof \Illuminate\Http\Client\Response) || !$r->successful()) continue;
                $body = $r->body();
                if (
                    preg_match('/data-n-a-sg="([^"]+)"/', $body, $sg) &&
                    preg_match('/data-n-a-ts="([^"]+)"/', $body, $ts)
                ) {
                    $param[(string) $key] = [$token, $ts[1], $sg[1]];
                }
            }
            if (!$param) return [];

            $jawaban = Http::pool(function ($pool) use ($param) {
                $requests = [];
                foreach ($param as $key => [$token, $ts, $sg]) {
                    $inner = '["garturlreq",[["X","X",["X","X"],null,null,1,1,"US:en",null,1,null,null,null,null,null,0,1],"X","X",1,[1,1,1],1,1,null,0,0,null,0],"'
                        . $token . '",' . $ts . ',"' . $sg . '"]';
                    $payload = json_encode([[['Fbv4je', $inner]]]);
                    $requests[] = $pool->as((string) $key)
                        ->connectTimeout(6)->timeout(12)
                        ->withHeaders([
                            'User-Agent' => self::UA_BROWSER,
                            'Content-Type' => 'application/x-www-form-urlencoded;charset=UTF-8',
                        ])
                        ->withBody('f.req=' . rawurlencode($payload), 'application/x-www-form-urlencoded;charset=UTF-8')
                        ->post('https://news.google.com/_/DotsSplashUi/data/batchexecute');
                }
                return $requests;
            });

            foreach ($param as $key => $_) {
                $r = $jawaban[$key] ?? null;
                if (!($r instanceof \Illuminate\Http\Client\Response) || !$r->successful()) continue;
                $url = $this->ekstrakUrlBatchExecute($r->body());
                if ($url) $hasil[$key] = $url;
            }
        } catch (\Throwable $e) {
            Log::warning('Gagal menukar token Google News', ['error' => $e->getMessage()]);
        }

        return $hasil;
    }

    private function ekstrakUrlBatchExecute(string $body): ?string
    {
        $parts = explode("\n\n", $body, 2);
        $json = json_decode(rtrim($parts[1] ?? '', "\n\r ,"), true);
        if (!is_array($json) && isset($parts[1])) {
            // buang "]" / panjang di akhir jika format sedikit berbeda
            $json = json_decode(substr(trim($parts[1]), 0, strrpos(trim($parts[1]), ']') + 1), true);
        }
        if (is_array($json) && isset($json[0][2]) && is_string($json[0][2])) {
            $inner = json_decode($json[0][2], true);
            if (is_array($inner) && isset($inner[1]) && is_string($inner[1]) && filter_var($inner[1], FILTER_VALIDATE_URL)) {
                return $inner[1];
            }
        }
        if (preg_match('/garturlres\\\\*",\\\\*"(https?:[^"\\\\]+)/', $body, $m)) {
            return stripslashes($m[1]);
        }
        return null;
    }

    /**
     * Cari foto artikel (og:image / twitter:image / JSON-LD / gambar utama).
     */
    private function ekstrakGambar(string $html, string $urlArtikel): ?string
    {
        $html = substr($html, 0, 2500000);
        $previous = libxml_use_internal_errors(true);
        $candidates = [];

        try {
            $document = new DOMDocument();
            $document->loadHTML('<?xml encoding="UTF-8">' . $html);
            $xpath = new DOMXPath($document);
            $lower = 'translate(%s,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")';

            $queries = [
                '//meta[' . sprintf($lower, '@property') . '="og:image"]',
                '//meta[' . sprintf($lower, '@property') . '="og:image:secure_url"]',
                '//meta[' . sprintf($lower, '@property') . '="og:image:url"]',
                '//meta[' . sprintf($lower, '@name') . '="twitter:image"]',
                '//meta[' . sprintf($lower, '@name') . '="twitter:image:src"]',
                '//meta[' . sprintf($lower, '@itemprop') . '="image"]',
                '//link[' . sprintf($lower, '@rel') . '="image_src"]',
            ];

            foreach ($queries as $query) {
                foreach ($xpath->query($query) ?: [] as $node) {
                    $value = $node->getAttribute('content') ?: $node->getAttribute('href');
                    if ($value !== '') $candidates[] = $value;
                }
            }

            foreach ($xpath->query('//script[@type="application/ld+json"]') ?: [] as $script) {
                $json = json_decode($script->textContent, true);
                if (!is_array($json)) continue;
                $stack = [$json];
                while ($stack) {
                    $node = array_pop($stack);
                    if (!is_array($node)) continue;
                    foreach (['image', 'thumbnailUrl'] as $key) {
                        if (!isset($node[$key])) continue;
                        $value = $node[$key];
                        if (is_array($value)) $value = $value['url'] ?? $value['contentUrl'] ?? ($value[0]['url'] ?? ($value[0] ?? ''));
                        if (is_string($value) && $value !== '') $candidates[] = $value;
                    }
                    foreach ($node as $child) if (is_array($child)) $stack[] = $child;
                }
            }

            foreach ($xpath->query('//article//figure//img | //main//figure//img | //article//img | //main//img') ?: [] as $image) {
                foreach (['src', 'data-src', 'data-lazy-src', 'data-original', 'data-image'] as $attribute) {
                    $value = trim($image->getAttribute($attribute));
                    if ($value !== '' && !str_starts_with($value, 'data:')) $candidates[] = $value;
                }
                $srcset = trim($image->getAttribute('srcset') ?: $image->getAttribute('data-srcset'));
                if ($srcset !== '') {
                    $parts = explode(',', $srcset);
                    $last = trim((string) end($parts));
                    $candidate = preg_split('/\s+/', $last)[0] ?? '';
                    if ($candidate !== '') $candidates[] = $candidate;
                }
            }
        } catch (\Throwable $e) {
            // HTML rusak: lanjut dengan kandidat yang sudah ada.
        }

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $scheme = parse_url($urlArtikel, PHP_URL_SCHEME) ?: 'https';
        $host = parse_url($urlArtikel, PHP_URL_HOST);
        $dir = rtrim(dirname((string) parse_url($urlArtikel, PHP_URL_PATH)), '/');

        foreach ($candidates as $gambar) {
            $gambar = html_entity_decode(trim($gambar), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($gambar === '') continue;
            if (str_starts_with($gambar, '//')) $gambar = $scheme . ':' . $gambar;
            elseif (str_starts_with($gambar, '/')) $gambar = $scheme . '://' . $host . $gambar;
            elseif (!preg_match('~^https?://~i', $gambar)) $gambar = $scheme . '://' . $host . $dir . '/' . $gambar;
            if ($this->gambarValid($gambar)) return $gambar;
        }

        return null;
    }

    /**
     * Ambil foto artikel untuk banyak URL sekaligus (paralel).
     *
     * @param  array<string,string> $urls  [key => URL artikel penerbit]
     * @return array<string,string>        [key => URL foto]
     */
    private function ambilGambarBanyak(array $urls): array
    {
        if (!$urls) return [];
        $hasil = [];

        try {
            $respons = Http::pool(function ($pool) use ($urls) {
                $requests = [];
                foreach ($urls as $key => $url) {
                    $requests[] = $pool->as((string) $key)
                        ->connectTimeout(6)->timeout(12)
                        ->withOptions(['allow_redirects' => ['max' => 6]])
                        ->withHeaders([
                            'User-Agent' => self::UA_BROWSER,
                            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                            'Accept-Language' => 'en-US,en;q=0.8,id;q=0.6',
                        ])
                        ->get($url);
                }
                return $requests;
            });

            foreach ($urls as $key => $url) {
                $r = $respons[(string) $key] ?? null;
                if (!($r instanceof \Illuminate\Http\Client\Response) || !$r->successful()) continue;
                $gambar = $this->ekstrakGambar($r->body(), $url);
                if ($gambar) $hasil[$key] = $gambar;
            }
        } catch (\Throwable $e) {
            Log::warning('Gagal mengambil foto dari penerbit berita', ['error' => $e->getMessage()]);
        }

        return $hasil;
    }

    /**
     * Ambil item RSS, tukar link Google News menjadi URL penerbit asli,
     * lalu ambil foto asli dari halaman artikel penerbit.
     */
    private function bangunDaftarBerita(\SimpleXMLElement $xml): array
    {
        $items = [];
        foreach ($xml->channel->item as $item) {
            $gambar = null;
            foreach ($item->getNamespaces(true) as $namespaceUri) {
                $media = $item->children($namespaceUri);
                foreach (['content', 'thumbnail'] as $mediaTag) {
                    if (isset($media->{$mediaTag})) {
                        $attributes = $media->{$mediaTag}->attributes();
                        $candidate = trim((string) ($attributes['url'] ?? ''));
                        if ($this->gambarValid($candidate)) {
                            $gambar = $candidate;
                            break 2;
                        }
                    }
                }
            }
            if (!$gambar && isset($item->enclosure)) {
                $candidate = trim((string) ($item->enclosure->attributes()['url'] ?? ''));
                if ($this->gambarValid($candidate)) $gambar = $candidate;
            }

            $items[] = [
                'judul' => html_entity_decode((string) $item->title, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                'tautan' => trim((string) $item->link),
                'tanggal' => (string) $item->pubDate,
                'sumber' => isset($item->source) ? (string) $item->source : 'Google News',
                'gambar' => $gambar,
            ];

            if (count($items) >= 12) break;
        }

        // 1) Tukar link Google News -> URL penerbit.
        $perluTukar = [];
        foreach ($items as $i => $row) {
            $token = $this->tokenGoogleNews($row['tautan']);
            if ($token === null) continue;
            $lama = $this->decodeTokenLama($token);
            if ($lama) {
                $items[$i]['tautan'] = $lama;
            } else {
                $perluTukar[$i] = $token;
            }
        }
        foreach ($this->resolveTokenBaru($perluTukar) as $i => $url) {
            $items[$i]['tautan'] = $url;
        }

        // 2) Ambil foto asli dari halaman artikel penerbit.
        $perluFoto = [];
        foreach ($items as $i => $row) {
            if ($row['gambar']) continue;
            $host = strtolower((string) parse_url($row['tautan'], PHP_URL_HOST));
            if ($host === '' || str_contains($host, 'news.google.')) continue;
            if (!$this->hostPublik($row['tautan'])) continue;
            $perluFoto[$i] = $row['tautan'];
        }
        foreach ($this->ambilGambarBanyak($perluFoto) as $i => $gambar) {
            $items[$i]['gambar'] = $gambar;
        }

        return $items;
    }

    public function index(Request $request)
    {
        $kategori = [
            'semua' => 'Semua Topik',
            'logistik' => 'Logistik',
            'pelabuhan' => 'Pelabuhan',
            'bandara' => 'Bandara',
            'ekspor' => 'Ekspor dan Impor',
            'transportasi' => 'Transportasi',
        ];

        $kataKunci = [
            'semua' => 'logistics OR shipping OR cargo OR transportation',
            'logistik' => 'logistics supply chain',
            'pelabuhan' => 'seaport port shipping',
            'bandara' => 'airport air cargo',
            'ekspor' => 'export import international trade',
            'transportasi' => 'freight transportation',
        ];

        $negara = [
            'world' => [
                'nama' => 'Seluruh Dunia',
                'hl' => 'en-US',
                'gl' => null,
                'ceid' => null,
            ],
            'id' => [
                'nama' => 'Indonesia',
                'hl' => 'id',
                'gl' => 'ID',
                'ceid' => 'ID:id',
            ],
            'us' => [
                'nama' => 'Amerika Serikat',
                'hl' => 'en-US',
                'gl' => 'US',
                'ceid' => 'US:en',
            ],
            'gb' => [
                'nama' => 'Inggris',
                'hl' => 'en-GB',
                'gl' => 'GB',
                'ceid' => 'GB:en',
            ],
            'sg' => [
                'nama' => 'Singapura',
                'hl' => 'en-SG',
                'gl' => 'SG',
                'ceid' => 'SG:en',
            ],
            'my' => [
                'nama' => 'Malaysia',
                'hl' => 'ms',
                'gl' => 'MY',
                'ceid' => 'MY:ms',
            ],
            'au' => [
                'nama' => 'Australia',
                'hl' => 'en-AU',
                'gl' => 'AU',
                'ceid' => 'AU:en',
            ],
            'jp' => [
                'nama' => 'Jepang',
                'hl' => 'ja',
                'gl' => 'JP',
                'ceid' => 'JP:ja',
            ],
            'cn' => [
                'nama' => 'Tiongkok',
                'hl' => 'zh-CN',
                'gl' => 'CN',
                'ceid' => 'CN:zh-Hans',
            ],
            'in' => [
                'nama' => 'India',
                'hl' => 'en-IN',
                'gl' => 'IN',
                'ceid' => 'IN:en',
            ],
            'de' => [
                'nama' => 'Jerman',
                'hl' => 'de',
                'gl' => 'DE',
                'ceid' => 'DE:de',
            ],
            'fr' => [
                'nama' => 'Prancis',
                'hl' => 'fr',
                'gl' => 'FR',
                'ceid' => 'FR:fr',
            ],
            'ca' => [
                'nama' => 'Kanada',
                'hl' => 'en-CA',
                'gl' => 'CA',
                'ceid' => 'CA:en',
            ],
        ];

        $pilihan = $request->query('kategori', 'semua');
        $pilihanNegara = $request->query('negara', 'world');
        $pencarian = trim($request->query('q', ''));

        if (strcasecmp($pencarian, 'Semua Topik') === 0) {
            $pencarian = '';
        }

        if (!array_key_exists($pilihan, $kategori)) {
            $pilihan = 'semua';
        }

        if (!array_key_exists($pilihanNegara, $negara)) {
            $pilihanNegara = 'world';
        }

        $kataCari = $pencarian !== ''
            ? $pencarian
            : $kataKunci[$pilihan];

        $cacheKey = 'cargotrace_newsdata_global_v1_' . md5(
            $kataCari . '_' . $pilihanNegara
        );

        $berita = [];
        $pesanError = null;

        try {
            $berita = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($kataCari, $pilihanNegara) {
                $apiKey = trim((string) env('NEWSDATA_API_KEY', ''));

                if ($apiKey === '') {
                    throw new \RuntimeException('API Key NewsData.io belum dikonfigurasi.');
                }

                $parameter = [
                    'apikey' => $apiKey,
                    'q' => $kataCari,
                    'language' => 'en,id',
                    'image' => 1,
                    'size' => 10,
                    'remove_duplicate' => 1,
                    'timezone' => 'Asia/Jakarta',
                ];

                if ($pilihanNegara !== 'world') {
                    $parameter['country'] = $pilihanNegara;
                }

                $response = Http::connectTimeout(10)
                    ->timeout(25)
                    ->retry(1, 500)
                    ->acceptJson()
                    ->get('https://newsdata.io/api/2/news', $parameter);

                $response->throw();

                $results = $response->json('results', []);

                if (!is_array($results)) {
                    throw new \RuntimeException('Format respons NewsData.io tidak valid.');
                }

                $items = [];

                foreach ($results as $item) {
                    $judul = trim((string) ($item['title'] ?? ''));
                    $tautan = trim((string) ($item['link'] ?? $item['url'] ?? ''));

                    $gambar = trim((string) (
                        $item['image_url']
                        ?? $item['media']['image_url']
                        ?? ''
                    ));

                    if (
                        $judul === '' ||
                        !filter_var($tautan, FILTER_VALIDATE_URL) ||
                        !in_array(
                            strtolower((string) parse_url($tautan, PHP_URL_SCHEME)),
                            ['http', 'https'],
                            true
                        )
                    ) {
                        continue;
                    }

                    if (!$this->gambarValid($gambar)) {
                        $gambar = null;
                    }

                    $items[] = [
                        'judul' => $judul,
                        'tautan' => $tautan,
                        'tanggal' => (string) ($item['pubDate'] ?? $item['published_at'] ?? ''),
                        'sumber' => (string) ($item['source_name'] ?? $item['source_id'] ?? 'NewsData.io'),
                        'gambar' => $gambar,
                    ];
                }

                return $items;
            });
        } catch (\Throwable $e) {
            Log::error('Gagal mengambil berita global NewsData.io', [
                'error' => $e->getMessage(),
            ]);

            $pesanError = 'Berita belum dapat dimuat. Silakan coba kembali.';
        }
        return view('berita.index', compact(
            'berita',
            'kategori',
            'pilihan',
            'negara',
            'pilihanNegara',
            'pencarian',
            'pesanError'
        ));
    }
}

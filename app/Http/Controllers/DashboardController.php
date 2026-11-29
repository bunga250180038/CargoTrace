<?php

namespace App\Http\Controllers;

use App\Models\Shipment;

use App\Models\ShipmentException;
use App\Models\TrackingEvent;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Cache;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Http;

use Illuminate\Support\Facades\Log;

use Carbon\Carbon;

class DashboardController extends Controller

{

    /*

    |--------------------------------------------------------------------------
    | ALIAS LOKASI

    |--------------------------------------------------------------------------
    */

    private function aliasLokasi(): array

    {

        return [

            'indonesia' => 'Jakarta, Indonesia',

            'jepang' => 'Tokyo, Japan',

            'japan' => 'Tokyo, Japan',

            'arab saudi' => 'Riyadh, Saudi Arabia',

            'saudi arabia' => 'Riyadh, Saudi Arabia',

            'singapura' => 'Singapore',

            'singapore' => 'Singapore',

            'malaysia' => 'Kuala Lumpur, Malaysia',

            'amerika serikat' => 'New York, United States',

            'united states' => 'New York, United States',

            'inggris' => 'London, United Kingdom',

            'united kingdom' => 'London, United Kingdom',

            'australia' => 'Sydney, Australia',

            'india' => 'New Delhi, India',

            'tiongkok' => 'Shanghai, China',

            'china' => 'Shanghai, China',

            'cina' => 'Shanghai, China',

            'jerman' => 'Berlin, Germany',

            'germany' => 'Berlin, Germany',

            'prancis' => 'Paris, France',

            'france' => 'Paris, France',

            'kanada' => 'Toronto, Canada',

            'canada' => 'Toronto, Canada',

            'korea selatan' => 'Seoul, South Korea',

            'south korea' => 'Seoul, South Korea',

            'belanda' => 'Amsterdam, Netherlands',

            'netherlands' => 'Amsterdam, Netherlands',

            'italia' => 'Rome, Italy',

            'italy' => 'Rome, Italy',

            'spanyol' => 'Madrid, Spain',

            'spain' => 'Madrid, Spain',

            'turki' => 'Istanbul, Turkey',

            'turkey' => 'Istanbul, Turkey',

            'brasil' => 'Sao Paulo, Brazil',

            'brazil' => 'Sao Paulo, Brazil',

            'mesir' => 'Cairo, Egypt',

            'egypt' => 'Cairo, Egypt',

            'afrika selatan' => 'Johannesburg, South Africa',

            'south africa' => 'Johannesburg, South Africa',

            'thailand' => 'Bangkok, Thailand',

            'thailandia' => 'Bangkok, Thailand',

            'vietnam' => 'Hanoi, Vietnam',

            'filipina' => 'Manila, Philippines',

            'philippines' => 'Manila, Philippines',

            'rusia' => 'Moscow, Russia',

            'russia' => 'Moscow, Russia',

            'uni emirat arab' => 'Dubai, United Arab Emirates',

            'uae' => 'Dubai, United Arab Emirates',

            'new zealand' => 'Auckland, New Zealand',

            'selandia baru' => 'Auckland, New Zealand',

        ];

    }
        /*
    |--------------------------------------------------------------------------
    | GEOCODING
    |--------------------------------------------------------------------------
    */

    private function cariLokasi(string $pencarian): ?array
    {
        $pencarian = trim($pencarian);
        $alias = $this->aliasLokasi();

        $namaLokasi = $alias[mb_strtolower($pencarian)]
            ?? $pencarian;

        $cacheKey = 'cargotrace_geocoding\_' . md5(
            mb_strtolower($namaLokasi)
        );

        return Cache::remember(
            $cacheKey,
            now()->addDay(),
            function () use ($namaLokasi) {
                try {
                    $response = Http::connectTimeout(10)
                        ->timeout(20)
                        ->withHeaders([
                            'User-Agent' => 'CargoTrace/1.0',
                        ])
                        ->get(
                            'https://geocoding-api.open-meteo.com/v1/search',
                            [
                                'name' => $namaLokasi,
                                'count' => 1,
                                'language' => 'en',
                                'format' => 'json',
                            ]
                        );

                    if (!$response->successful()) {
                        Log::warning('Geocoding gagal', [
                            'status' => $response->status(),
                            'lokasi' => $namaLokasi,
                        ]);

                        return null;
                    }

                    $hasil = $response->json('results.0');

                    if (!$hasil) {
                        return null;
                    }

                    return [
                        'nama' => $hasil['name'] ?? $namaLokasi,
                        'negara' => $hasil['country'] ?? '',
                        'kode_negara' => strtoupper(
                            $hasil['country_code'] ?? ''
                        ),
                        'latitude' => $hasil['latitude'] ?? null,
                        'longitude' => $hasil['longitude'] ?? null,
                        'zona_waktu' => $hasil['timezone'] ?? 'UTC',
                    ];

                } catch (\Throwable $e) {
                    Log::error('Kesalahan geocoding', [
                        'error' => $e->getMessage(),
                    ]);

                    return null;
                }
            }
        );
    }
        /*
    |--------------------------------------------------------------------------
    | CUACA GLOBAL - OPEN METEO
    |--------------------------------------------------------------------------
    */

    private function ambilCuaca(array $lokasi): ?array
    {
        $cacheKey = 'cargotrace_weather\_' . md5(
            $lokasi['latitude'] . '\_' . $lokasi['longitude']
        );

        return Cache::remember(
            $cacheKey,
            now()->addMinutes(5),
            function () use ($lokasi) {
                try {
                    $response = Http::connectTimeout(10)
                        ->timeout(25)
                        ->withHeaders([
                            'User-Agent' => 'CargoTrace/1.0',
                        ])
                        ->get(
                            'https://api.open-meteo.com/v1/forecast',
                            [
                                'latitude' => $lokasi['latitude'],
                                'longitude' => $lokasi['longitude'],
                                'current' => 'temperature_2m,relative_humidity_2m,apparent_temperature,is_day,precipitation,weather_code,wind_speed_10m',
                                'hourly' => 'temperature_2m,relative_humidity_2m,precipitation_probability,precipitation,weather_code,wind_speed_10m',
                                'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max,precipitation_sum,wind_speed_10m_max,relative_humidity_2m_mean',
                                'timezone' => 'auto',
                                'forecast_days' => 7,
                            ]
                        );

                    if (!$response->successful()) {
                        Log::warning('API cuaca gagal', [
                            'status' => $response->status(),
                        ]);

                        return null;
                    }

                    return $response->json();

                } catch (\Throwable $e) {
                    Log::error('Kesalahan API cuaca', [
                        'error' => $e->getMessage(),
                    ]);

                    return null;
                }
            }
        );
    }
        /*
    |--------------------------------------------------------------------------
    | PEMBENTUK QUERY BERITA GLOBAL
    |--------------------------------------------------------------------------
    */

    private function buatQueryBerita(
        array $lokasi,
        string $kataKunci
    ): string {

        $negara = trim($lokasi['negara'] ?? '');

        $kota = trim($lokasi['nama'] ?? '');

        $lokasiTerms = [];

        if ($negara !== '') {

            $lokasiTerms[] = '"' . $negara . '"';

        }

        if (
            $kota !== '' &&
            mb_strtolower($kota) !== mb_strtolower($negara)
        ) {

            $lokasiTerms[] = '"' . $kota . '"';

        }

        $lokasiTerms = array_values(array_unique($lokasiTerms));

        if (count($lokasiTerms) > 1) {

            $queryLokasi = '(' .
                implode(' OR ', $lokasiTerms) .
                ')';

        } elseif (count($lokasiTerms) === 1) {

            $queryLokasi = $lokasiTerms[0];

        } else {

            $queryLokasi = '';

        }

        $kataKunci = trim($kataKunci);

        // Batasi karakter yang tidak diperlukan dalam query.

        $kataKunci = preg_replace(
            '/[^\p{L}\p{N}\s"():\-]/u',
            ' ',
            $kataKunci
        );

        $kataKunci = preg_replace('/\s+/', ' ', $kataKunci);

        $kataKunci = trim($kataKunci);

        if ($kataKunci === '') {

            $kataKunci = 'news';

        }

        if ($queryLokasi === '') {

            return $kataKunci;

        }

        return $queryLokasi . ' ' . $kataKunci;

    }

    /*
    |--------------------------------------------------------------------------
    | PENCARIAN BERITA INTERNASIONAL - GDELT
    |--------------------------------------------------------------------------
    */

    private function cariBeritaGdelt(string $query): array
    {
        try {
            $response = Http::connectTimeout(8)
                ->timeout(15)
                ->withHeaders([
                    'User-Agent' => 'CargoTrace/1.0 (international logistics news)',
                    'Accept' => 'application/json',
                ])
                ->get('https://api.gdeltproject.org/api/v2/doc/doc', [
                    'query' => $query,
                    'mode' => 'ArtList',
                    'format' => 'json',
                    'maxrecords' => 30,
                    'sort' => 'HybridRel',
                    'timespan' => '7d',
                ]);

            if (!$response->successful()) {
                Log::warning('GDELT news API returned an error', [
                    'status' => $response->status(),
                    'query' => $query,
                ]);
                return [];
            }

            $rows = $response->json('articles', []);
            if (!is_array($rows)) return [];

            $articles = [];
            foreach ($rows as $row) {
                $title = trim((string) ($row['title'] ?? ''));
                $url = trim((string) ($row['url'] ?? ''));
                $image = trim((string) ($row['socialimage'] ?? ''));
                if ($title === '' || !$this->urlAman($url)) continue;

                if (!$this->gambarArtikelLayak($image)) $image = '';

                $articles[] = [
                    'title' => $title,
                    'url' => $url,
                    'domain' => trim((string) ($row['domain'] ?? '')) ?: (parse_url($url, PHP_URL_HOST) ?: 'International News'),
                    'socialimage' => $image,
                    'seendate' => trim((string) ($row['seendate'] ?? '')),
                ];
            }

            return $articles;
        } catch (\Throwable $e) {
            Log::warning('Gagal mengambil berita internasional dari GDELT', [
                'query' => $query,
                'error' => $e->getMessage(),
            ]);
            return [];
        }
    }

    /**
     * Tolak logo mesin pencari, favicon, placeholder dan ikon situs.
     * Foto harus berasal dari host penerbit/CDN gambar penerbit.
     */
    private function gambarArtikelLayak(?string $url): bool
    {
        if (!$this->urlAman($url)) return false;

        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $path = strtolower((string) parse_url($url, PHP_URL_PATH));
        $blockedHosts = [
            'news.google.com',
            'google.com',
            'www.google.com',
            'gstatic.com',
            'googleusercontent.com',
        ];

        foreach ($blockedHosts as $blocked) {
            if ($host === $blocked || str_ends_with($host, '.' . $blocked)) return false;
        }

        if (preg_match('/(logo|favicon|placeholder|default|sprite|icon|avatar|blank)/i', $path)) {
            return false;
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | NEWS DATA API - SUMBER ALTERNATIF DENGAN URL FOTO ARTIKEL
    |--------------------------------------------------------------------------
    */

    private function cariBeritaNewsData(string $query): array
    {
        $apiKey = trim((string) env('NEWSDATA_API_KEY', ''));
        if ($apiKey === '') {
            Log::notice('NewsData.io belum aktif: NEWSDATA_API_KEY belum diatur pada .env.');
            return [];
        }

        try {
            $response = Http::connectTimeout(8)
                ->timeout(18)
                ->retry(1, 300)
                ->acceptJson()
                ->get('https://newsdata.io/api/2/news', [
                    'apikey' => $apiKey,
                    'q' => 'logistics OR shipping OR cargo OR freight OR supply chain',
                    'language' => 'en,id',
                    'image' => 1,
                    'size' => 10,
                    'remove_duplicate' => 1,
                    'timezone' => 'Asia/Jakarta',
                ]);

            if (!$response->successful()) {
                Log::warning('NewsData.io API gagal', [
                    'status' => $response->status(),
                    'body' => mb_substr($response->body(), 0, 500),
                ]);
                return [];
            }

            $payload = $response->json();
            $results = $payload['results'] ?? [];
            if (!is_array($results)) return [];

            $articles = [];
            foreach ($results as $item) {
                $title = trim((string) ($item['title'] ?? ''));
                $url = trim((string) ($item['link'] ?? $item['url'] ?? ''));
                $image = trim((string) ($item['image_url'] ?? $item['media']['image_url'] ?? ''));

                if ($title === '' || !$this->urlAman($url) || !$this->gambarArtikelLayak($image)) {
                    continue;
                }

                $articles[] = [
                    'title' => $title,
                    'url' => $url,
                    'domain' => trim((string) ($item['source_name'] ?? $item['source']['name'] ?? 'NewsData.io')),
                    'socialimage' => $image,
                    'seendate' => (string) ($item['pubDate'] ?? $item['published_at'] ?? ''),
                ];
            }

            return $articles;
        } catch (\Throwable $e) {
            Log::warning('Gagal mengambil berita NewsData.io', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | PENCARIAN BERITA BING RSS - FOTO DARI News:Image
    |--------------------------------------------------------------------------
    */

    private function cariBeritaBingNews(string $query): array
    {
        try {
            $response = Http::connectTimeout(8)
                ->timeout(18)
                ->retry(1, 250)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/124 Safari/537.36',
                    'Accept' => 'application/rss+xml, application/xml, text/xml, */*',
                ])
                ->get('https://www.bing.com/news/search', [
                    'q' => $query,
                    'format' => 'rss',
                    'setlang' => 'en',
                    'cc' => 'US',
                ]);

            if (!$response->successful()) {
                Log::warning('Bing News RSS gagal', [
                    'status' => $response->status(),
                    'query' => $query,
                ]);
                return [];
            }

            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($response->body(), \SimpleXMLElement::class, LIBXML_NOCDATA);
            if (!$xml || !isset($xml->channel->item)) {
                libxml_clear_errors();
                return [];
            }

            $items = [];
            foreach ($xml->channel->item as $item) {
                $title = trim((string) $item->title);
                $bingLink = trim((string) $item->link);
                if ($title === '' || !$this->urlAman($bingLink)) continue;

                // Bing apiclick links carry the publisher article URL in the `url` query parameter.
                $parts = parse_url($bingLink);
                parse_str($parts['query'] ?? '', $linkQuery);
                $articleUrl = trim((string) ($linkQuery['url'] ?? ''));
                if (!$this->urlAman($articleUrl)) {
                    $articleUrl = $bingLink;
                }

                $source = '';
                $image = '';
                foreach ($item->getNamespaces(true) as $namespaceUri) {
                    $children = $item->children($namespaceUri);
                    if (isset($children->Image)) {
                        $candidate = trim((string) $children->Image);
                        if ($candidate !== '') {
                            if (str_starts_with($candidate, 'http://')) {
                                $candidate = 'https://' . substr($candidate, 7);
                            }
                            if ($this->urlAman($candidate)) $image = $candidate;
                        }
                    }
                    if (isset($children->Source)) {
                        $source = trim((string) $children->Source);
                    }
                }

                // Do not discard Bing's News:Image: this is the actual image URL
                // supplied alongside the corresponding RSS news item.
                $items[] = [
                    'title' => $title,
                    'url' => $articleUrl,
                    'domain' => $source !== '' ? $source : (parse_url($articleUrl, PHP_URL_HOST) ?: 'Bing News'),
                    'socialimage' => $image,
                    'seendate' => trim((string) $item->pubDate),
                ];
            }

            libxml_clear_errors();
            return $items;
        } catch (\Throwable $e) {
            Log::warning('Gagal mengambil Bing News RSS', [
                'query' => $query,
                'error' => $e->getMessage(),
            ]);
            return [];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | PENCARIAN BERITA GLOBAL - GOOGLE NEWS RSS
    |--------------------------------------------------------------------------
    */

    private function cariBeritaGoogleNews(string $query): array
    {
        try {
            $response = Http::connectTimeout(15)
                ->timeout(30)
                ->withHeaders([
                    'User-Agent' => 'CargoTrace/1.0',
                    'Accept' => 'application/rss+xml, application/xml, text/xml',
                ])
                ->get('https://news.google.com/rss/search', [
                    'q' => $query,
                    'hl' => 'id',
                    'gl' => 'ID',
                    'ceid' => 'ID:id',
                ]);

            if (!$response->successful()) {
                Log::warning('Google News RSS HTTP error', [
                    'status' => $response->status(),
                    'query' => $query,
                ]);

                return [];
            }

            libxml_use_internal_errors(true);

            $xml = simplexml_load_string($response->body());

            if ($xml === false || !isset($xml->channel->item)) {
                Log::warning('Format RSS Google News tidak valid', [
                    'query' => $query,
                ]);

                libxml_clear_errors();

                return [];
            }

            $articles = [];

            foreach ($xml->channel->item as $item) {
                $judul = trim((string) $item->title);
                $url = trim((string) $item->link);
                $tanggal = trim((string) $item->pubDate);
                $sumber = trim((string) $item->source);

                if ($judul === '' || $url === '') {
                    continue;
                }

                $gambarRSS = '';
                foreach ($item->getNamespaces(true) as $namespaceUri) {
                    $media = $item->children($namespaceUri);
                    foreach (['content', 'thumbnail'] as $mediaTag) {
                        if (isset($media->{$mediaTag})) {
                            $attributes = $media->{$mediaTag}->attributes();
                            $candidate = trim((string) ($attributes['url'] ?? ''));
                            if ($this->urlAman($candidate)) {
                                $gambarRSS = $candidate;
                                break 2;
                            }
                        }
                    }
                }

                if ($gambarRSS === '' && isset($item->enclosure)) {
                    $attributes = $item->enclosure->attributes();
                    $candidate = trim((string) ($attributes['url'] ?? ''));
                    if ($this->gambarArtikelLayak($candidate)) $gambarRSS = $candidate;
                }

                if ($gambarRSS === '' && isset($item->description)) {
                    $description = html_entity_decode((string) $item->description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    if (preg_match("/<img[^>]+src=[\\\"']([^\\\"']+)[\\\"']/i", $description, $match)) {
                        $candidate = trim($match[1]);
                        if ($this->gambarArtikelLayak($candidate)) $gambarRSS = $candidate;
                    }
                }

                $articles[] = [
                    'title' => $judul,
                    'url' => $url,
                    'domain' => $sumber !== '' ? $sumber : 'Google News',
                    'socialimage' => $gambarRSS,
                    'seendate' => $tanggal,
                ];

                if (count($articles) >= 30) {
                    break;
                }
            }

            libxml_clear_errors();

            return $articles;

        } catch (\Throwable $e) {
            Log::error('Gagal mengakses Google News RSS', [
                'query' => $query,
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }
        /*
    |--------------------------------------------------------------------------
    | VALIDASI URL ARTIKEL DAN GAMBAR
    |--------------------------------------------------------------------------
    */

    /**
     * Resolve Google News RSS redirects, then read the publisher's Open Graph
     * image. This keeps article photos tied to the actual article, not stock art.
     */

    /**
     * Decode Google News RSS article token and recover the publisher URL.
     * Google has moved away from simple HTTP redirects for many RSS links.
     */
    private function resolvePublisherArticleUrl(string $url): string
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        if (!str_contains($host, 'news.google.')) return $url;

        $path = (string) parse_url($url, PHP_URL_PATH);
        if (preg_match('~/articles/([^/?]+)~', $path, $match)) {
            $token = strtr($match[1], '-_', '+/');
            $token .= str_repeat('=', (4 - strlen($token) % 4) % 4);
            $decoded = base64_decode($token, true);
            if ($decoded !== false && preg_match('~https?://[^\x00-\x20"<>\\\\]+~i', $decoded, $urlMatch)) {
                $candidate = rtrim($urlMatch[0], ".,;)]}");
                if ($this->urlAman($candidate) && !str_contains(strtolower((string) parse_url($candidate, PHP_URL_HOST)), 'google.')) {
                    return $candidate;
                }
            }
        }

        try {
            $response = Http::connectTimeout(5)->timeout(8)
                ->withOptions(['allow_redirects' => ['max' => 8]])
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/124 Safari/537.36',
                    'Accept' => 'text/html,application/xhtml+xml',
                ])->get($url);

            if ($response->successful()) {
                $html = substr($response->body(), 0, 1200000);
                if (preg_match('~https?://[A-Za-z0-9.-]+/[^\s"<>]+~', $html, $match)) {
                    $candidate = html_entity_decode($match[0], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    if ($this->urlAman($candidate) && !str_contains(strtolower((string) parse_url($candidate, PHP_URL_HOST)), 'google.')) {
                        return $candidate;
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::debug('Google News article URL could not be resolved', ['url' => $url, 'error' => $e->getMessage()]);
        }

        return $url;
    }

    /**
     * Read the actual article's image metadata, JSON-LD and first content images.
     */
    private function extractPublisherImage(string $html, string $articleUrl): ?string
    {
        // Regex fallback works even when PHP's DOM extension is not enabled.
        $rawCandidates = [];
        if (preg_match_all('/<meta\b[^>]*>/i', $html, $metaTags)) {
            foreach ($metaTags[0] as $tag) {
                preg_match_all('/([a-zA-Z_:.-]+)\s*=\s*(["\'])(.*?)\2/s', $tag, $attributes, PREG_SET_ORDER);
                $attrs = [];
                foreach ($attributes as $attribute) $attrs[strtolower($attribute[1])] = html_entity_decode($attribute[3], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $key = strtolower($attrs['property'] ?? $attrs['name'] ?? '');
                if (in_array($key, ['og:image', 'og:image:url', 'twitter:image', 'twitter:image:src'], true)) {
                    if (!empty($attrs['content'])) $rawCandidates[] = $attrs['content'];
                }
            }
        }

        if (preg_match_all('/<link\b[^>]*>/i', $html, $linkTags)) {
            foreach ($linkTags[0] as $tag) {
                if (preg_match('/\brel\s*=\s*["\']image_src["\']/i', $tag) &&
                    preg_match('/\bhref\s*=\s*["\']([^"\']+)["\']/i', $tag, $match)) {
                    $rawCandidates[] = $match[1];
                }
            }
        }

        if (preg_match_all('/<script\b[^>]*type\s*=\s*["\']application\/ld\+json["\'][^>]*>(.*?)<\/script>/is', $html, $jsonBlocks)) {
            foreach ($jsonBlocks[1] as $block) {
                $json = json_decode(trim($block), true);
                if (!is_array($json)) continue;
                $stack = [$json];
                while ($stack) {
                    $node = array_pop($stack);
                    if (!is_array($node)) continue;
                    foreach (['image', 'thumbnailUrl'] as $key) {
                        if (!isset($node[$key])) continue;
                        $value = $node[$key];
                        if (is_array($value)) $value = $value['url'] ?? $value['contentUrl'] ?? ($value[0] ?? '');
                        if (is_string($value) && $value !== '') $rawCandidates[] = $value;
                    }
                    foreach ($node as $child) if (is_array($child)) $stack[] = $child;
                }
            }
        }

        if (preg_match_all('/<img\b[^>]*>/i', $html, $imgTags)) {
            foreach ($imgTags[0] as $tag) {
                foreach (['data-src', 'data-lazy-src', 'data-original', 'src'] as $attribute) {
                    if (preg_match('/\b' . preg_quote($attribute, '/') . '\s*=\s*["\']([^"\']+)["\']/i', $tag, $match)) {
                        $rawCandidates[] = $match[1];
                    }
                }
                if (preg_match('/\b(?:data-)?srcset\s*=\s*["\']([^"\']+)["\']/i', $tag, $match)) {
                    $parts = explode(',', $match[1]);
                    $last = trim((string) end($parts));
                    $rawCandidates[] = preg_split('/\s+/', $last)[0] ?? '';
                }
            }
        }

        foreach ($rawCandidates as $candidate) {
            $candidate = html_entity_decode(trim((string) $candidate), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (str_starts_with($candidate, '//')) $candidate = 'https:' . $candidate;
            if (str_starts_with($candidate, '/')) {
                $candidate = (parse_url($articleUrl, PHP_URL_SCHEME) ?: 'https') . '://' . parse_url($articleUrl, PHP_URL_HOST) . $candidate;
            }
            if ($this->gambarArtikelLayak($candidate)) return $candidate;
        }

        if (!class_exists(\DOMDocument::class)) return null;

        $previous = libxml_use_internal_errors(true);
        try {
            $document = new \DOMDocument();
            $document->loadHTML('<?xml encoding="UTF-8">' . $html);
            $xpath = new \DOMXPath($document);

            $candidates = [];
            $metaQueries = [
                '//meta[translate(@property,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="og:image"]',
                '//meta[translate(@property,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="og:image:url"]',
                '//meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="twitter:image"]',
                '//meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="twitter:image:src"]',
                '//link[translate(@rel,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="image_src"]',
            ];

            foreach ($metaQueries as $query) {
                foreach ($xpath->query($query) ?: [] as $node) {
                    $value = $node->getAttribute('content') ?: $node->getAttribute('href');
                    if ($value !== '') $candidates[] = $value;
                }
            }

            // JSON-LD article image fields.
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
                        if (is_array($value)) $value = $value['url'] ?? $value['contentUrl'] ?? ($value[0] ?? '');
                        if (is_string($value) && $value !== '') $candidates[] = $value;
                    }
                    foreach ($node as $child) if (is_array($child)) $stack[] = $child;
                }
            }

            // Main editorial image candidates (lazy loading and srcset supported).
            foreach ($xpath->query('//article//figure//img | //main//figure//img | //article//img | //main//img') ?: [] as $image) {
                foreach (['src', 'data-src', 'data-lazy-src', 'data-original', 'data-image'] as $attribute) {
                    $value = trim($image->getAttribute($attribute));
                    if ($value !== '') $candidates[] = $value;
                }
                $srcset = trim($image->getAttribute('srcset') ?: $image->getAttribute('data-srcset'));
                if ($srcset !== '') {
                    $parts = explode(',', $srcset);
                    $last = trim((string) end($parts));
                    $candidate = preg_split('/\s+/', $last)[0] ?? '';
                    if ($candidate !== '') $candidates[] = $candidate;
                }
            }

            foreach ($candidates as $candidate) {
                $candidate = html_entity_decode(trim($candidate), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if (str_starts_with($candidate, '//')) $candidate = 'https:' . $candidate;
                if (str_starts_with($candidate, '/')) {
                    $candidate = (parse_url($articleUrl, PHP_URL_SCHEME) ?: 'https') . '://' . parse_url($articleUrl, PHP_URL_HOST) . $candidate;
                }
                if ($this->gambarArtikelLayak($candidate)) {
                    libxml_clear_errors();
                    libxml_use_internal_errors($previous);
                    return $candidate;
                }
            }
        } catch (\Throwable $e) {
            Log::debug('Article image HTML parsing failed', ['url' => $articleUrl, 'error' => $e->getMessage()]);
        }

        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        return null;
    }

    private function ambilGambarArtikelPenerbit(string $url): ?string
    {
        $publisherUrl = $this->resolvePublisherArticleUrl($url);
        if (!$this->urlAman($publisherUrl)) return null;

        return Cache::remember('cargotrace_article_og_image_v8_' . md5($publisherUrl), now()->addDay(), function () use ($publisherUrl) {
            try {
                $response = Http::connectTimeout(6)
                    ->timeout(12)
                    ->retry(1, 300)
                    ->withOptions(['allow_redirects' => ['max' => 8]])
                    ->withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/124 Safari/537.36',
                        'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                    ])->get($publisherUrl);

                if (!$response->successful()) return null;
                return $this->extractPublisherImage(substr($response->body(), 0, 2500000), $publisherUrl);
            } catch (\Throwable $e) {
                Log::debug('Publisher image fetch failed', ['url' => $publisherUrl, 'error' => $e->getMessage()]);
                return null;
            }
        });
    }

    private function urlAman(?string $url): bool
    {
        if (
            !$url ||
            !filter_var($url, FILTER_VALIDATE_URL)
        ) {
            return false;
        }

        $scheme = strtolower(
            parse_url($url, PHP_URL_SCHEME) ?? ''
        );

        return in_array($scheme, ['http', 'https'], true);
    }

    /*
    |--------------------------------------------------------------------------
    | PENCARIAN GAMBAR UNSPLASH
    |--------------------------------------------------------------------------
    */

    private function cariGambarUnsplash(string $judul): ?string
    {
        $apiKey = config('services.unsplash.key')
            ?: env('UNSPLASH_ACCESS_KEY');

        if (!$apiKey) {
            Log::warning('Unsplash Access Key belum dikonfigurasi.');
            return null;
        }

        $cacheKey = 'cargotrace_unsplash_' . md5(mb_strtolower($judul));

        return Cache::remember(
            $cacheKey,
            now()->addDay(),
            function () use ($judul, $apiKey) {
                try {
                    $response = Http::connectTimeout(10)
                        ->timeout(20)
                        ->withHeaders([
                            'Authorization' => 'Client-ID ' . $apiKey,
                            'Accept-Version' => 'v1',
                        ])
                        ->get('https://api.unsplash.com/search/photos', [
                            'query' => $judul,
                            'per_page' => 1,
                            'orientation' => 'landscape',
                        ]);

                    if (!$response->successful()) {
                        Log::warning('Unsplash API gagal', [
                            'status' => $response->status(),
                        ]);

                        return null;
                    }

                    $gambar = $response->json('results.0.urls.regular');

                    return $this->urlAman($gambar) ? $gambar : null;

                } catch (\Throwable $e) {
                    Log::error('Kesalahan Unsplash API', [
                        'error' => $e->getMessage(),
                    ]);

                    return null;
                }
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | NORMALISASI DATA BERITA
    |--------------------------------------------------------------------------
    */

    private function normalisasiBerita(array $articles): array
    {
        $hasil = [];
        $sudahAda = [];

        foreach ($articles as $article) {
            $judul = trim($article['title'] ?? '');
            $url = trim($article['url'] ?? '');

            if (
                $judul === '' ||
                !$this->urlAman($url) ||
                isset($sudahAda[$url])
            ) {
                continue;
            }

            $sudahAda[$url] = true;

            $publisherUrl = $this->resolvePublisherArticleUrl($url);
            if ($this->urlAman($publisherUrl) &&
                !str_contains(strtolower((string) parse_url($publisherUrl, PHP_URL_HOST)), 'google.')) {
                $url = $publisherUrl;
            }

            $domain = trim($article['domain'] ?? '');

            if ($domain === '' || str_contains(strtolower($domain), 'google news')) {
                $domain = parse_url($url, PHP_URL_HOST)
                    ?: 'Sumber berita';
            }

            $gambar = trim($article['socialimage'] ?? '');

            if (!$this->gambarArtikelLayak($gambar)) {
                $gambar = null;
            }

            // Jika feed tidak menyediakan foto, ambil metadata foto langsung dari penerbit.
            if ($gambar === null && count($hasil) < 8) {
                $gambar = $this->ambilGambarArtikelPenerbit($url);
            }

            $tanggal = $article['seendate'] ?? '';

            if ($tanggal !== '') {
                try {
                    $tanggal = Carbon::parse($tanggal)
                        ->toIso8601String();
                } catch (\Throwable $e) {
                    $tanggal = '';
                }
            }

            $hasil[] = [
                'judul' => $judul,
                'tautan' => $url,
                'tanggal' => $tanggal,
                'sumber' => $domain,
                'gambar' => $gambar,
            ];

            if (count($hasil) >= 12) {
                break;
            }
        }

        return $hasil;
    }

    /*
    |--------------------------------------------------------------------------
    | AMBIL BERITA BERDASARKAN NEGARA DAN TOPIK
    |--------------------------------------------------------------------------
    */

    private function ambilBeritaGlobal(
        array $lokasi,
        string $kataKunci
    ): array {

        $query = $this->buatQueryBerita(
            $lokasi,
            $kataKunci
        );

        $cacheKey = 'cargotrace_global_news_v10_' .
            md5(mb_strtolower($query));

        return Cache::remember(
            $cacheKey,
            now()->addMinutes(10),
            function () use ($query) {

                // NewsData.io is preferred because its JSON response exposes an
                // article-specific media.image_url field. Requires NEWSDATA_API_KEY.
                $articles = $this->cariBeritaNewsData($query);

                // Fallbacks remain available if the API key is absent or the service fails.
                if (empty($articles)) {
                    $articles = $this->cariBeritaBingNews($query);
                }
                if (empty($articles)) {
                    $articles = $this->cariBeritaBingNews('logistics OR shipping OR cargo OR freight OR supply chain');
                }
                if (empty($articles)) {
                    $articles = $this->cariBeritaGdelt($query);
                }
                if (empty($articles)) {
                    $articles = $this->cariBeritaGoogleNews($query);
                }

                return $this->normalisasiBerita($articles);

            }
        );
    }
        /*
    |--------------------------------------------------------------------------
    | DASHBOARD UTAMA
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        // Query dasar pengiriman berdasarkan hak akses pengguna.
        $user = auth()->user();

        $shipmentQuery = Shipment::query();

        if ($user->role === 'CUSTOMER') {
            $shipmentQuery->where('customer_id', $user->id);
        }

        // Query pengecualian berdasarkan hak akses pengguna.
        $exceptionQuery = ShipmentException::whereHas(
            'shipment',
            function ($query) use ($user) {
                if ($user->role === 'CUSTOMER') {
                    $query->where('customer_id', $user->id);
                }
            }
        );

        // Statistik pengiriman.
        $totalPengiriman = (clone $shipmentQuery)->count();

        $dalamPerjalanan = (clone $shipmentQuery)
            ->where('status', 'IN_TRANSIT')
            ->count();

        $terkirim = (clone $shipmentQuery)
            ->where('status', 'DELIVERED')
            ->count();

        $terlambat = (clone $shipmentQuery)
            ->whereNotIn('status', ['DELIVERED'])
            ->whereNotNull('expected_arrival')
            ->where(function ($query) {
                $query->where('expected_arrival', '<', now())
                    ->orWhereColumn('estimated_arrival', '>', 'expected_arrival');
            })
            ->count();

        // Statistik pengecualian aktif.
        $pengecualianAktif = (clone $exceptionQuery)
            ->whereIn('status', ['OPEN', 'INVESTIGATING'])
            ->count();

        // KPI resmi dihitung oleh KpiService (lihat app/Services/KpiService.php).
        $kpi = app(\App\Services\KpiService::class)->forUser($user);

        // Data grafik status pengiriman.
        $statusPengiriman = (clone $shipmentQuery)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        $chartStatusLabels = $statusPengiriman->pluck('status');
        $chartStatusData = $statusPengiriman->pluck('total');

        // Data grafik tingkat keparahan pengecualian.
        $tingkatKeterlambatan = (clone $exceptionQuery)
            ->select('severity', DB::raw('COUNT(*) as total'))
            ->whereIn('status', ['OPEN', 'INVESTIGATING'])
            ->groupBy('severity')
            ->get();

        $chartDelayLabels = ['LOW', 'MEDIUM', 'HIGH'];

        $chartDelayData = collect($chartDelayLabels)->map(
            function ($severity) use ($tingkatKeterlambatan) {
                return (int) (
                    $tingkatKeterlambatan
                        ->firstWhere('severity', $severity)
                        ?->total ?? 0
                );
            }
        );

        // Pengiriman terbaru sesuai hak akses pengguna,
// termasuk seluruh riwayat tracking untuk peta Dashboard.
$pengirimanTerbaru = (clone $shipmentQuery)
    ->with([
        'customer',
        'carrier',
        'origin',
        'destination',
        'trackingEvents' => function ($query) {
            $query->with('location')
                ->orderBy('event_time')
                ->orderBy('id');
        },
    ])
    ->latest()
    ->take(5)
    ->get();

        // Pengecualian terbaru sesuai hak akses pengguna.
        $daftarPengecualian = (clone $exceptionQuery)
            ->with('shipment')
            ->latest()
            ->take(5)
            ->get();
        /*
        |--------------------------------------------------------------------------
        | DATA ANALITIK DASHBOARD BARU
        |--------------------------------------------------------------------------
        */

        // Tren pengiriman selama tujuh hari terakhir.
        $tanggalMulaiTren = Carbon::today()->subDays(6);

        $dataTrenDatabase = (clone $shipmentQuery)
            ->where('created_at', '>=', $tanggalMulaiTren)
            ->selectRaw('DATE(created_at) as tanggal, COUNT(*) as total')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->get()
            ->keyBy('tanggal');

        $trendLabels = [];
        $trendData = [];

        for ($i = 0; $i < 7; $i++) {
            $tanggal = $tanggalMulaiTren->copy()->addDays($i);
            $keyTanggal = $tanggal->toDateString();

            $trendLabels[] = $tanggal->translatedFormat('d M');
            $trendData[] = (int) ($dataTrenDatabase[$keyTanggal]->total ?? 0);
        }

        // Performa perusahaan ekspedisi.
        $carrierPerformance = (clone $shipmentQuery)
            ->join('carriers', 'shipments.carrier_id', '=', 'carriers.id')
            ->select(
                'carriers.id',
                'carriers.name'
            )
            ->selectRaw('COUNT(shipments.id) as total_pengiriman')
            ->selectRaw("
                SUM(
                    CASE WHEN shipments.status = 'DELIVERED'
                    THEN 1 ELSE 0 END
                ) as total_terkirim
            ")
            ->selectRaw("
                SUM(
                    CASE
                        WHEN shipments.status <> 'DELIVERED'
                        AND shipments.expected_arrival IS NOT NULL
                        AND (shipments.expected_arrival < NOW() OR shipments.estimated_arrival > shipments.expected_arrival)
                        THEN 1 ELSE 0
                    END
                ) as total_terlambat
            ")
            ->groupBy('carriers.id', 'carriers.name')
            ->orderByDesc('total_pengiriman')
            ->get();

        // Event tracking terakhir untuk setiap pengiriman.
        $trackingTerakhir = TrackingEvent::query()
            ->whereHas('shipment', function ($query) use ($user) {
                if ($user->role === 'CUSTOMER') {
                    $query->where('customer_id', $user->id);
                }
            })
            ->with([
                'shipment:id,shipment_number,customer_id,status',
                'location:id,name,city,country,latitude,longitude',
            ])
            ->orderByDesc('event_time')
            ->orderByDesc('id')
            ->get()
            ->unique('shipment_id')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | INPUT PENCARIAN GLOBAL
        |--------------------------------------------------------------------------
        */

        /*
        |--------------------------------------------------------------------------
        | ANALISIS RISIKO CUACA PADA LOKASI TRACKING
        |--------------------------------------------------------------------------
        */

        $peringatanCuacaPengiriman = $trackingTerakhir
            ->take(20)
            ->map(function ($event) {
                $latitude = $event->latitude ?? $event->location?->latitude;
                $longitude = $event->longitude ?? $event->location?->longitude;

                if (
                    $latitude === null || $longitude === null ||
                    !is_numeric($latitude) || !is_numeric($longitude) ||
                    (float) $latitude < -90 || (float) $latitude > 90 ||
                    (float) $longitude < -180 || (float) $longitude > 180
                ) {
                    return [
                        'shipment_number' => $event->shipment?->shipment_number ?? '-',
                        'lokasi' => $event->location?->name ?? 'Lokasi tidak tercatat',
                        'risiko' => 'TIDAK_DIKETAHUI',
                        'alasan' => 'Koordinat lokasi tracking tidak tersedia.',
                        'peluang_hujan' => null,
                        'angin_maksimum' => null,
                    ];
                }

                $dataCuacaTracking = $this->ambilCuaca([
                    'latitude' => (float) $latitude,
                    'longitude' => (float) $longitude,
                ]);

                $hourly = $dataCuacaTracking['hourly'] ?? null;

                if (!is_array($hourly)) {
                    return [
                        'shipment_number' => $event->shipment?->shipment_number ?? '-',
                        'lokasi' => $event->location?->name ?? 'Lokasi tracking',
                        'risiko' => 'TIDAK_DIKETAHUI',
                        'alasan' => 'Data cuaca lokasi belum tersedia.',
                        'peluang_hujan' => null,
                        'angin_maksimum' => null,
                    ];
                }

                $peluangHujan = max(array_slice(
                    $hourly['precipitation_probability'] ?? [],
                    0,
                    24
                ) ?: [0]);

                $anginMaksimum = max(array_slice(
                    $hourly['wind_speed_10m'] ?? [],
                    0,
                    24
                ) ?: [0]);

                $risiko = 'RENDAH';
                $alasan = 'Tidak ada indikator cuaca berisiko tinggi.';

                if ($peluangHujan >= 70 || $anginMaksimum >= 40) {
                    $risiko = 'TINGGI';
                    $alasan = 'Potensi hujan tinggi atau angin kencang.';
                } elseif ($peluangHujan >= 40 || $anginMaksimum >= 25) {
                    $risiko = 'SEDANG';
                    $alasan = 'Perlu pemantauan kondisi cuaca.';
                }

                return [
                    'shipment_id' => $event->shipment?->id,
                    'shipment_number' => $event->shipment?->shipment_number ?? '-',
                    'lokasi' => $event->location?->name ?? 'Lokasi tracking',
                    'risiko' => $risiko,
                    'severity' => $risiko === 'TINGGI' ? 'HIGH' : 'MEDIUM',
                    'alasan' => $alasan,
                    'peluang_hujan' => round($peluangHujan),
                    'angin_maksimum' => round($anginMaksimum, 1),
                ];
            })
            ->values();
        $pencarianLokasi = trim(
            (string) $request->query('lokasi', 'Indonesia')
        );

        if ($pencarianLokasi === '') {
            $pencarianLokasi = 'Indonesia';
        }

        $kataKunciBerita = trim(
            (string) $request->query(
                'kata_kunci',
                'logistics OR shipping OR cargo'
            )
        );

        if ($kataKunciBerita === '') {
            $kataKunciBerita = 'news';
        }

        /*
        |--------------------------------------------------------------------------
        | DATA LOKASI, CUACA, WAKTU, DAN BERITA
        |--------------------------------------------------------------------------
        */

        $lokasiInfo = null;

        $cuacaGlobal = null;

        // Prakiraan cuaca per jam dan 7 hari.
        $cuacaPerJam = [];
        $prakiraanHarian = [];

        $beritaGlobal = [];

        $waktuLokal = null;

        $zonaWaktu = 'UTC';

        $pesanLokasi = null;

        $pesanCuaca = null;

        $pesanBerita = null;

        // Cari lokasi.
        $lokasiInfo = $this->cariLokasi(
            $pencarianLokasi
        );

        if (!$lokasiInfo) {
            $pesanLokasi =
                'Lokasi tidak ditemukan. Coba masukkan nama kota atau negara yang lebih jelas.';

            $pesanBerita =
                'Berita belum dapat dicari karena lokasi tidak ditemukan.';

        } else {

            // Waktu lokal.
            $zonaWaktu = $lokasiInfo['zona_waktu'] ?: 'UTC';

            try {
                $waktuLokal = Carbon::now($zonaWaktu);
            } catch (\Throwable $e) {
                $zonaWaktu = 'UTC';
                $waktuLokal = Carbon::now('UTC');
            }

            // Cuaca aktual dari Open-Meteo.
            $dataCuaca = $this->ambilCuaca(
                $lokasiInfo
            );

            if (
                is_array($dataCuaca) &&
                isset($dataCuaca['current'])
            ) {
                $cuacaGlobal = $dataCuaca['current'];

                $cuacaPerJam = $dataCuaca['hourly'] ?? [];
                $prakiraanHarian = $dataCuaca['daily'] ?? [];

                if (!empty($dataCuaca['timezone'])) {
                    $zonaWaktu = $dataCuaca['timezone'];

                    try {
                        $waktuLokal = Carbon::now($zonaWaktu);
                    } catch (\Throwable $e) {
                        $zonaWaktu = 'UTC';
                        $waktuLokal = Carbon::now('UTC');
                    }
                }

            } else {
                $pesanCuaca =
                    'Data cuaca belum tersedia. Silakan coba beberapa saat lagi.';
            }

            // Berita global berdasarkan negara/kota dan topik.
            try {
                $beritaGlobal = $this->ambilBeritaGlobal(
                    $lokasiInfo,
                    $kataKunciBerita
                );

                if (empty($beritaGlobal)) {
                    $pesanBerita =
                        'Tidak ditemukan artikel yang sesuai. Coba kata kunci yang lebih sederhana atau topik lain.';
                }

            } catch (\Throwable $e) {
                Log::error('Pencarian berita dashboard gagal', [
                    'lokasi' => $pencarianLokasi,
                    'kata_kunci' => $kataKunciBerita,
                    'error' => $e->getMessage(),
                ]);

                $beritaGlobal = [];

                $pesanBerita =
                    'Layanan berita sedang tidak tersedia. Silakan coba kembali beberapa saat lagi.';
            }
        }

        /*
        |--------------------------------------------------------------------------
        | KIRIM DATA KE DASHBOARD BLADE
        |--------------------------------------------------------------------------
        */

        return view('dashboard', compact(
            'totalPengiriman',
            'dalamPerjalanan',
            'terkirim',
            'terlambat',
            'pengecualianAktif',
            'kpi',
            'pengirimanTerbaru',
            'daftarPengecualian',
            'chartStatusLabels',
            'chartStatusData',
            'chartDelayLabels',
            'chartDelayData',
            'trendLabels',
            'trendData',
            'carrierPerformance',
            'trackingTerakhir',
            'peringatanCuacaPengiriman',
            'pencarianLokasi',
            'kataKunciBerita',
            'lokasiInfo',
            'cuacaGlobal',
            'cuacaPerJam',
            'prakiraanHarian',
            'beritaGlobal',
            'waktuLokal',
            'zonaWaktu',
            'pesanLokasi',
            'pesanCuaca',
            'pesanBerita'
        ));
    }
}

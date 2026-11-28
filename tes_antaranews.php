<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$response = Illuminate\Support\Facades\Http::withHeaders([
    'User-Agent' => 'Mozilla/5.0'
])->timeout(20)->get('https://en.antaranews.com/search', [
    'q' => 'Saudi Arabia'
]);

echo "STATUS: " . $response->status() . PHP_EOL;
echo "UKURAN HALAMAN: " . strlen($response->body()) . PHP_EOL;
echo substr($response->body(), 0, 500);

preg_match_all(
    '~href=["\']([^"\']*/news/\d+/[^"\']+)["\']~i',
    $response->body(),
    $matches
);

echo PHP_EOL . "JUMLAH LINK BERITA: " . count($matches[1]) . PHP_EOL;

print_r(array_slice($matches[1], 0, 5));

$url = $matches[1][0];

$artikel = Illuminate\Support\Facades\Http::withHeaders([
    'User-Agent' => 'Mozilla/5.0'
])->timeout(20)->get($url);

echo PHP_EOL . "STATUS ARTIKEL: " . $artikel->status() . PHP_EOL;

preg_match(
    '~<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)~i',
    $artikel->body(),
    $foto
);

echo "FOTO ARTIKEL: " . ($foto[1] ?? 'TIDAK DITEMUKAN') . PHP_EOL;
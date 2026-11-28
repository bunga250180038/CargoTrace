<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CuacaController extends Controller
{
    public function index()
    {
        $latitude = -6.1040;
        $longitude = 106.8800;
        $namaLokasi = 'Pelabuhan Tanjung Priok, Jakarta';

        $cuaca = null;
        $prakiraan = [];
        $perJam = [];
        $pesanError = null;

        try {
            $response = Http::connectTimeout(30)
                ->timeout(60)
                ->retry(2, 1000)
                ->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'current' => 'temperature_2m,relative_humidity_2m,apparent_temperature,is_day,precipitation,weather_code,wind_speed_10m',
                    'hourly' => 'temperature_2m,precipitation_probability,weather_code,wind_speed_10m',
                    'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max',
                    'timezone' => 'Asia/Jakarta',
                    'forecast_days' => 7,
                ]);

            if ($response->successful()) {
                $data = $response->json();

                $cuaca = $data['current'] ?? null;
                $prakiraan = $data['daily'] ?? [];
                $perJam = $data['hourly'] ?? [];

                if (!$cuaca || empty($prakiraan['time'])) {
                    $pesanError = 'Data cuaca dari Open-Meteo belum tersedia.';
                    $cuaca = null;
                }
            } else {
                Log::error('Open-Meteo memberikan respons gagal.', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                $pesanError = 'Data cuaca sementara tidak dapat diambil dari layanan Open-Meteo.';
            }

        } catch (\Throwable $e) {
            Log::error('Gagal mengambil data cuaca CargoTrace: '.$e->getMessage());

            $pesanError = 'Tidak dapat terhubung ke layanan cuaca. Silakan coba beberapa saat lagi.';
        }

        return view('cuaca.index', compact(
            'cuaca',
            'prakiraan',
            'perJam',
            'namaLokasi',
            'pesanError'
        ));
    }
}

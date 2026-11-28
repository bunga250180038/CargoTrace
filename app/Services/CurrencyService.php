<?php

namespace App\Services;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CurrencyService
{
    public const SUPPORTED = ['IDR', 'USD', 'EUR', 'SGD', 'MYR', 'JPY', 'GBP', 'AUD'];

    public function selectedCurrency(): string
    {
        return Cache::remember('cargotrace_selected_currency', now()->addMinute(), function () {
            $currency = strtoupper((string) (SystemSetting::query()->value('currency') ?: 'IDR'));
            return in_array($currency, self::SUPPORTED, true) ? $currency : 'IDR';
        });
    }

    public function convert(float $amount, ?string $from = null, ?string $to = null): ?float
    {
        $from = strtoupper($from ?: 'IDR');
        $to = strtoupper($to ?: $this->selectedCurrency());

        if ($from === $to) {
            return $amount;
        }
        if (!in_array($from, self::SUPPORTED, true) || !in_array($to, self::SUPPORTED, true)) {
            return null;
        }

        try {
            $rates = Cache::remember('cargotrace_fx_rates_' . $from, now()->addHours(6), function () use ($from) {
                $response = Http::connectTimeout(5)->timeout(10)
                    ->acceptJson()
                    ->get("https://open.er-api.com/v6/latest/{$from}");
                $response->throw();
                $payload = $response->json();

                if (($payload['result'] ?? null) !== 'success' || !is_array($payload['rates'] ?? null)) {
                    throw new \RuntimeException('Respons kurs tidak valid.');
                }

                return $payload['rates'];
            });

            $rate = (float) ($rates[$to] ?? 0);
            return $rate > 0 ? $amount * $rate : null;
        } catch (\Throwable $e) {
            Log::warning('Konversi mata uang gagal; nilai asli dipertahankan.', [
                'from' => $from, 'to' => $to, 'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    public function format(float|int|string|null $amount, ?string $from = null): string
    {
        $target = $this->selectedCurrency();
        $from = strtoupper($from ?: $target);
        $original = (float) ($amount ?? 0);
        $converted = $this->convert($original, $from, $target);
        $displayCurrency = $converted === null ? $from : $target;
        $displayAmount = $converted ?? $original;
        $decimals = in_array($displayCurrency, ['IDR', 'JPY'], true) ? 0 : 2;

        return $displayCurrency . ' ' . number_format($displayAmount, $decimals, ',', '.');
    }
}

<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\SystemSetting;
use Carbon\CarbonInterface;

class EtaService
{
    public function severityForDelayHours(float $delayHours, int $lowMaxHours = 6, int $highThresholdHours = 24): string
    {
        return match (true) {
            $delayHours <= 0 => 'ON_TIME',
            $delayHours <= $lowMaxHours => 'LOW',
            $delayHours <= $highThresholdHours => 'MEDIUM',
            default => 'HIGH',
        };
    }

    /**
     * Hitung selisih ETA terhadap jadwal kedatangan yang dijanjikan.
     * Nilai positif berarti terlambat; nilai nol/negatif berarti tepat waktu.
     */
    public function analyze(Shipment $shipment): array
    {
        $eta = $shipment->estimated_arrival;
        $expected = $shipment->expected_arrival;

        if (!$eta || !$expected) {
            return [
                'available' => false,
                'delayed' => false,
                'delay_hours' => null,
                'severity' => null,
                'threshold_hours' => null,
                'threshold_exceeded' => false,
                'estimated_arrival' => $eta?->toIso8601String(),
                'expected_arrival' => $expected?->toIso8601String(),
                'reason' => 'ETA dan expected arrival harus tersedia untuk menghitung keterlambatan.',
            ];
        }

        $delayMinutes = $expected->diffInMinutes($eta, false);
        $delayHours = max(0, $delayMinutes / 60);
        $delayed = $delayMinutes > 0;

        $thresholdHours = (int) (SystemSetting::query()->value('delay_threshold_hours') ?? 24);
        $lowMaxHours = (int) config('cargotrace.low_max_hours', 6);
        $severity = $this->severityForDelayHours($delayHours, $lowMaxHours, $thresholdHours);

        return [
            'available' => true,
            'delayed' => $delayed,
            'delay_hours' => round($delayHours, 2),
            'severity' => $severity,
            'threshold_hours' => $thresholdHours,
            'threshold_exceeded' => $delayed && $delayHours > $thresholdHours,
            'estimated_arrival' => $eta->toIso8601String(),
            'expected_arrival' => $expected->toIso8601String(),
            'reason' => $delayed
                ? 'Estimated arrival melewati expected arrival.'
                : 'Estimated arrival tidak melewati expected arrival.',
        ];
    }
}

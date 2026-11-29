<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;

/**
 * KPI operasional yang tampil di dashboard.
 *
 * - On-time delivery rate: persentase shipment DELIVERED dengan actual_arrival <= expected_arrival.
 * - Rata-rata durasi keterlambatan: rata-rata (actual_arrival - expected_arrival) dalam jam, hanya shipment yang terlambat.
 * - Waktu penyelesaian exception: rata-rata (resolved_at - detected_at) dalam jam untuk exception RESOLVED.
 */
class KpiService
{
    public function forUser(User $user): array
    {
        $shipmentQuery = Shipment::query();
        if ($user->role === 'CUSTOMER') {
            $shipmentQuery->where('customer_id', $user->id);
        }

        $exceptionQuery = ShipmentException::query()->whereHas('shipment', function ($q) use ($user) {
            if ($user->role === 'CUSTOMER') {
                $q->where('customer_id', $user->id);
            }
        });

        $delivered = (clone $shipmentQuery)
            ->where('status', 'DELIVERED')
            ->whereNotNull('expected_arrival')
            ->whereNotNull('actual_arrival')
            ->get(['expected_arrival', 'actual_arrival']);

        $late = $delivered->filter(fn ($s) => $s->actual_arrival->greaterThan($s->expected_arrival));

        $resolved = (clone $exceptionQuery)
            ->where('status', 'RESOLVED')
            ->whereNotNull('detected_at')
            ->whereNotNull('resolved_at')
            ->get(['detected_at', 'resolved_at']);

        $deliveredTotal = $delivered->count();

        return [
            'delivered_total' => $deliveredTotal,
            'on_time_total' => $deliveredTotal - $late->count(),
            'on_time_rate' => $deliveredTotal > 0
                ? round(($deliveredTotal - $late->count()) / $deliveredTotal * 100, 1)
                : null,
            'late_total' => $late->count(),
            'avg_delay_hours' => $late->count() > 0
                ? round($late->avg(fn ($s) => ($s->actual_arrival->timestamp - $s->expected_arrival->timestamp) / 3600), 1)
                : null,
            'resolved_total' => $resolved->count(),
            'avg_resolution_hours' => $resolved->count() > 0
                ? round($resolved->avg(fn ($e) => ($e->resolved_at->timestamp - $e->detected_at->timestamp) / 3600), 1)
                : null,
        ];
    }
}

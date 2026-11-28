<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class TrackingService
{
    /**
     * Urutan status pengiriman yang diperbolehkan.
     */
    private array $statusTransitions = [
        'CREATED' => 'BOOKED',
        'BOOKED' => 'PICKED_UP',
        'PICKED_UP' => 'IN_TRANSIT',
        'IN_TRANSIT' => 'DELIVERED',
    ];

    /**
     * Menambahkan riwayat perjalanan dan memperbarui status pengiriman.
     */
    public function addEvent(Shipment $shipment, array $data): TrackingEvent
    {
        return DB::transaction(function () use ($shipment, $data) {

            // Ambil ulang data pengiriman dengan penguncian.
            $shipment = Shipment::whereKey($shipment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $statusBaru = $data['status'];

            // Pastikan pengiriman belum selesai.
            if ($shipment->status === 'DELIVERED') {
                throw ValidationException::withMessages([
                    'status' => 'Pengiriman sudah selesai dan tidak dapat diubah lagi.',
                ]);
            }

            // Pastikan timestamp event baru tidak lebih lama dari event terakhir.
            $eventTerakhir = $shipment->trackingEvents()->orderByDesc('event_time')->first();
            if ($eventTerakhir && Carbon::parse($data['event_time'])->lt($eventTerakhir->event_time)) {
                throw ValidationException::withMessages([
                    'event_time' => 'Waktu tracking harus sama atau lebih baru dari event sebelumnya.',
                ]);
            }

            // Pastikan status mengikuti urutan yang benar.
            $statusSeharusnya = $this->statusTransitions[$shipment->status] ?? null;

            if ($statusBaru !== $statusSeharusnya) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status tidak valid. Status berikutnya harus: '
                        . ($statusSeharusnya ?? 'tidak tersedia'),
                ]);
            }

            // Buat riwayat perjalanan.
            $event = TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => $data['event_type'] ?? $statusBaru,
                'status' => $statusBaru,
                'event_time' => $data['event_time'],
                'location_id' => $data['location_id'] ?? null,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'description' => $data['description'] ?? null,
                'created_by' => $data['created_by'] ?? null,
            ]);

            // Perbarui status utama pengiriman.
            $shipment->status = $statusBaru;
            $shipment->save();

            // Simpan waktu keberangkatan aktual.
            if ($statusBaru === 'PICKED_UP' && !$shipment->actual_departure) {
                $shipment->actual_departure = $data['event_time'];
                $shipment->save();
            }

            // Simpan waktu tiba aktual.
            if ($statusBaru === 'DELIVERED') {
                $shipment->actual_arrival = $data['event_time'];
                $shipment->save();
            }

            return $event;
        });
    }
}

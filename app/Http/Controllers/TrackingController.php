<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\Location;
use App\Models\AuditLog;
use App\Models\Notification;
use App\Services\TrackingService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TrackingController extends Controller
{
    protected TrackingService $trackingService;

    public function __construct(TrackingService $trackingService)
    {
        $this->trackingService = $trackingService;
    }

    /**
     * HALAMAN PELACAKAN
     */
    public function index(Request $request)
    {
        $nomorResi = $request->query('nomor_resi');

        $pengiriman = null;

        if ($nomorResi) {
            $pengiriman = Shipment::with([
                'customer',
                'carrier',
                'origin',
                'destination',
                'trackingEvents.location',
            ])
            ->where('shipment_number', $nomorResi)
            ->when(auth()->user()->role === 'CUSTOMER', fn ($query) => $query->where('customer_id', auth()->id()))
            ->first();
        }

        $daftarLokasi = Location::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('pelacakan.index', compact(
            'nomorResi',
            'pengiriman',
            'daftarLokasi'
        ));
    }

    /**
     * SIMPAN RIWAYAT PERJALANAN
     */
    public function store(Request $request)
    {
        abort_unless(in_array(auth()->user()->role, ['ADMIN', 'OPERATOR'], true), 403, 'Hanya admin/operator yang dapat menambahkan tracking.');
        $data = $request->validate([
            'shipment_id' => [
                'required',
                'exists:shipments,id',
            ],
            'status' => [
                'required',
                Rule::in([
                    'BOOKED',
                    'PICKED_UP',
                    'IN_TRANSIT',
                    'DELIVERED',
                ]),
            ],
            'event_type' => [
                'nullable',
                'string',
                'max:100',
            ],
            'event_time' => [
                'required',
                'date',
            ],
            'location_id' => [
                'nullable',
                'exists:locations,id',
            ],
            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
            ],
            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $pengiriman = Shipment::findOrFail($data['shipment_id']);

        // Simpan status sebelum proses pelacakan.
        $statusLama = $pengiriman->status;

        // Catat pengguna yang membuat riwayat pelacakan.
        $data['created_by'] = auth()->id();

        // Jalankan proses pelacakan yang sudah ada.
        $event = $this->trackingService->addEvent($pengiriman, $data);

        Notification::create([
            'user_id' => $pengiriman->customer_id,
            'shipment_id' => $pengiriman->id,
            'title' => 'Pembaruan status pengiriman',
            'message' => 'Status shipment '.$pengiriman->shipment_number.' berubah menjadi '.$event->status.'.',
            'type' => 'INFO',
        ]);

        // Ambil kembali data pengiriman setelah proses pelacakan.
        $pengiriman->refresh();

        // Catat aktivitas pelacakan ke audit_logs.
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'CREATE_TRACKING_EVENT',
            'entity_type' => Shipment::class,
            'entity_id' => $pengiriman->id,
            'description' => 'Menambahkan riwayat pelacakan pengiriman ' .
                $pengiriman->shipment_number .
                ' dengan status ' . $data['status'] .
                ($data['description']
                    ? '. Keterangan: ' . $data['description']
                    : ''),
            'old_values' => [
                'status' => $statusLama,
            ],
            'new_values' => [
                'status' => $pengiriman->status,
                'tracking_status' => $data['status'],
                'event_type' => $data['event_type'] ?? null,
                'event_time' => $data['event_time'],
                'location_id' => $data['location_id'] ?? null,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'description' => $data['description'] ?? null,
            ],
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('pelacakan.index', [
                'nomor_resi' => $pengiriman->shipment_number,
            ])
            ->with('success', 'Riwayat perjalanan berhasil ditambahkan.');
    }
}

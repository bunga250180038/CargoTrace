<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Carrier;
use App\Models\Location;
use App\Services\EtaService;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShipmentController extends Controller
{
    private function ensureOperator(): void
    {
        abort_unless(in_array(auth()->user()?->role, ['ADMIN', 'OPERATOR'], true), 403, 'Hanya admin/operator yang dapat mengelola shipment.');
    }

    /**
     * Menampilkan daftar pengiriman.
     */
    public function index(Request $request)
    {
        $query = Shipment::query();
        if (auth()->user()->role === 'CUSTOMER') {
            $query->where('customer_id', auth()->id());
        }

        $query->with(['customer', 'carrier', 'origin', 'destination'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search')->toString();
                $q->where(function ($sub) use ($search) {
                    $sub->where('shipment_number', 'like', "%{$search}%")
                        ->orWhere('cargo_type', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('carrier_id'), fn ($q) => $q->where('carrier_id', $request->integer('carrier_id')))
            ->when($request->filled('origin_id'), fn ($q) => $q->where('origin_id', $request->integer('origin_id')))
            ->when($request->filled('destination_id'), fn ($q) => $q->where('destination_id', $request->integer('destination_id')))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('expected_arrival', '>=', $request->input('date_from')))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('expected_arrival', '<=', $request->input('date_to')))
            ->when($request->input('delay_status') === 'delayed', function ($q) {
                $q->where('status', '!=', 'DELIVERED')->whereNotNull('expected_arrival')
                    ->where(function ($sub) {
                        $sub->whereColumn('estimated_arrival', '>', 'expected_arrival')
                            ->orWhere(function ($fallback) {
                                $fallback->whereNull('estimated_arrival')->where('expected_arrival', '<', now());
                            });
                    });
            })
            ->when($request->input('delay_status') === 'on_time', function ($q) {
                $q->whereNotNull('estimated_arrival')->whereNotNull('expected_arrival')
                    ->whereColumn('estimated_arrival', '<=', 'expected_arrival');
            });

        $allowedSorts = ['created_at', 'shipment_number', 'expected_arrival', 'status'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $direction = $request->input('direction') === 'asc' ? 'asc' : 'desc';

        $shipments = $query->orderBy($sort, $direction)->paginate(10)->withQueryString();
        $carriers = Carrier::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('pengiriman.index', compact('shipments', 'carriers', 'locations'));
    }

    /**
     * Menampilkan formulir tambah pengiriman.
     */
    public function create()
    {
        $this->ensureOperator();
        $carriers = Carrier::where('is_active', true)->get();
        $locations = Location::where('is_active', true)->get();

        return view('pengiriman.create', compact(
            'carriers',
            'locations'
        ));
    }

    /**
     * Menyimpan pengiriman baru.
     */
    public function store(Request $request)
    {
        $this->ensureOperator();
        $validated = $request->validate([
            'shipment_number' => 'required|string|max:255|unique:shipments,shipment_number',
            'customer_id' => 'required|exists:users,id',
            'carrier_id' => 'required|exists:carriers,id',
            'origin_id' => 'required|exists:locations,id|different:destination_id',
            'destination_id' => 'required|exists:locations,id',
            'cargo_type' => 'required|string|max:255',
            'weight' => 'nullable|numeric|min:0',
            'volume' => 'nullable|numeric|min:0',
            'shipping_price' => 'required|numeric|min:0',
            'currency_code' => 'required|string|size:3|in:IDR,USD,EUR,SGD,MYR,JPY,GBP,AUD',
            'expected_departure' => 'nullable|date',
            'expected_arrival' => 'nullable|date|after_or_equal:expected_departure',
            'estimated_arrival' => 'nullable|date',
        ]);

        $pengiriman = Shipment::create($validated + ['status' => 'CREATED']);

        // Catat aktivitas penambahan pengiriman.
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'CREATE_SHIPMENT',
            'entity_type' => Shipment::class,
            'entity_id' => $pengiriman->id,
            'description' => 'Menambahkan pengiriman dengan nomor ' .
                $pengiriman->shipment_number,
            'new_values' => $pengiriman->toArray(),
            'ip_address' => request()->ip(),
        ]);

        return redirect()
            ->route('pengiriman.index')
            ->with('success', 'Data pengiriman berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pengiriman.
     */
    public function show(Shipment $pengiriman, EtaService $etaService)
    {
        abort_if(auth()->user()->role === 'CUSTOMER' && $pengiriman->customer_id !== auth()->id(), 404);
        $pengiriman->load([
            'customer',
            'carrier',
            'origin',
            'destination',
            'trackingEvents.location',
            'exceptions',
            'items'
        ]);

        $etaAnalysis = $etaService->analyze($pengiriman);
        $mapPoints = [];

        if ($pengiriman->origin?->latitude !== null && $pengiriman->origin?->longitude !== null) {
            $mapPoints[] = ['label' => 'Origin: '.$pengiriman->origin->name, 'lat' => (float) $pengiriman->origin->latitude, 'lng' => (float) $pengiriman->origin->longitude];
        }
        foreach ($pengiriman->trackingEvents as $event) {
            $lat = $event->latitude ?? $event->location?->latitude;
            $lng = $event->longitude ?? $event->location?->longitude;
            if ($lat !== null && $lng !== null) {
                $mapPoints[] = ['label' => ($event->status ?? $event->event_type).' · '.($event->event_time?->format('d M H:i') ?? ''), 'lat' => (float) $lat, 'lng' => (float) $lng];
            }
        }
        if ($pengiriman->destination?->latitude !== null && $pengiriman->destination?->longitude !== null) {
            $mapPoints[] = ['label' => 'Destination: '.$pengiriman->destination->name, 'lat' => (float) $pengiriman->destination->latitude, 'lng' => (float) $pengiriman->destination->longitude];
        }

        return view('pengiriman.show', compact('pengiriman', 'etaAnalysis', 'mapPoints'));
    }

    /**
     * Menampilkan formulir edit pengiriman.
     */
    public function edit(Shipment $pengiriman)
    {
        $this->ensureOperator();
        $carriers = Carrier::where('is_active', true)->get();
        $locations = Location::where('is_active', true)->get();

        return view('pengiriman.edit', compact(
            'pengiriman',
            'carriers',
            'locations'
        ));
    }

    /**
     * Memperbarui data pengiriman.
     */
    public function update(Request $request, Shipment $pengiriman)
    {
        $this->ensureOperator();
        $validated = $request->validate([
            'shipment_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('shipments', 'shipment_number')
                    ->ignore($pengiriman->id),
            ],
            'customer_id' => 'required|exists:users,id',
            'carrier_id' => 'required|exists:carriers,id',
            'origin_id' => 'required|exists:locations,id|different:destination_id',
            'destination_id' => 'required|exists:locations,id',
            'cargo_type' => 'required|string|max:255',
            'weight' => 'nullable|numeric|min:0',
            'volume' => 'nullable|numeric|min:0',
            'shipping_price' => 'required|numeric|min:0',
            'currency_code' => 'required|string|size:3|in:IDR,USD,EUR,SGD,MYR,JPY,GBP,AUD',
            'expected_departure' => 'nullable|date',
            'expected_arrival' => 'nullable|date|after_or_equal:expected_departure',
            'estimated_arrival' => 'nullable|date',
        ]);

        // Simpan data lama sebelum diperbarui.
        $dataLama = $pengiriman->getOriginal();

        $pengiriman->update($validated);

        // Catat aktivitas pembaruan pengiriman.
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'UPDATE_SHIPMENT',
            'entity_type' => Shipment::class,
            'entity_id' => $pengiriman->id,
            'description' => 'Memperbarui data pengiriman dengan nomor ' .
                $pengiriman->shipment_number,
            'old_values' => $dataLama,
            'new_values' => $pengiriman->fresh()->toArray(),
            'ip_address' => request()->ip(),
        ]);

        return redirect()
            ->route('pengiriman.index')
            ->with('success', 'Data pengiriman berhasil diperbarui.');
    }

    /**
     * Menghapus data pengiriman.
     */
    public function destroy(Shipment $pengiriman)
    {
        abort_unless(auth()->user()->role === 'ADMIN', 403, 'Hanya admin yang dapat menghapus shipment.');
        // Simpan informasi sebelum data dihapus.
        $dataLama = $pengiriman->toArray();

        // Catat aktivitas penghapusan sebelum menghapus data.
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'DELETE_SHIPMENT',
            'entity_type' => Shipment::class,
            'entity_id' => $pengiriman->id,
            'description' => 'Menghapus pengiriman dengan nomor ' .
                $pengiriman->shipment_number,
            'old_values' => $dataLama,
            'ip_address' => request()->ip(),
        ]);

        $pengiriman->delete();

        return redirect()
            ->route('pengiriman.index')
            ->with('success', 'Data pengiriman berhasil dihapus.');
    }
}

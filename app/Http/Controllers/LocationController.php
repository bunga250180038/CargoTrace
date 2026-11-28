<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $query = Location::withCount([
            'originShipments',
            'destinationShipments',
            'trackingEvents'
        ])->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $locations = $query->paginate(10)->withQueryString();

        $totalLocation = Location::count();
        $locationAktif = Location::where('is_active', true)->count();
        $locationNonaktif = Location::where('is_active', false)->count();

        $totalPengiriman = Location::withCount([
            'originShipments',
            'destinationShipments'
        ])->get()->sum(function ($location) {
            return $location->origin_shipments_count
                + $location->destination_shipments_count;
        });

        $totalTracking = Location::has('trackingEvents')->count();

        $jenisLokasi = Location::whereNotNull('type')
            ->where('type', '!=', '')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        return view('admin.location.index', compact(
            'locations',
            'totalLocation',
            'locationAktif',
            'locationNonaktif',
            'totalPengiriman',
            'totalTracking',
            'jenisLokasi'
        ));
    }

    public function create()
    {
        return view('admin.location.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', 'unique:locations,code'],
            'type' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'is_active' => ['required', 'boolean'],
        ]);

        $location = Location::create($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'CREATE_LOCATION',
            'entity_type' => Location::class,
            'entity_id' => $location->id,
            'description' => 'Administrator menambahkan lokasi '.$location->name,
            'new_values' => $location->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('admin.location.index')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function show(Location $location)
    {
        $location->load([
            'originShipments.customer',
            'destinationShipments.customer',
            'trackingEvents.shipment'
        ]);

        return view('admin.location.show', compact('location'));
    }

    public function edit(Location $location)
    {
        return view('admin.location.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('locations', 'code')->ignore($location->id),
            ],
            'type' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'is_active' => ['required', 'boolean'],
        ]);

        $oldValues = $location->toArray();

        $location->update($validated);
        $location->refresh();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'UPDATE_LOCATION',
            'entity_type' => Location::class,
            'entity_id' => $location->id,
            'description' => 'Administrator memperbarui lokasi '.$location->name,
            'old_values' => $oldValues,
            'new_values' => $location->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('admin.location.index')
            ->with('success', 'Data lokasi berhasil diperbarui.');
    }

    public function destroy(Request $request, Location $location)
    {
        $masihDigunakan =
            $location->originShipments()->exists()
            || $location->destinationShipments()->exists()
            || $location->trackingEvents()->exists();

        if ($masihDigunakan) {
            return redirect()
                ->route('admin.location.index')
                ->with(
                    'error',
                    'Lokasi tidak dapat dihapus karena masih digunakan dalam data pengiriman atau tracking. Nonaktifkan lokasi jika tidak digunakan lagi.'
                );
        }

        $oldValues = $location->toArray();
        $namaLokasi = $location->name;

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'DELETE_LOCATION',
            'entity_type' => Location::class,
            'entity_id' => $location->id,
            'description' => 'Administrator menghapus lokasi '.$namaLokasi,
            'old_values' => $oldValues,
            'ip_address' => $request->ip(),
        ]);

        $location->delete();

        return redirect()
            ->route('admin.location.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }
}

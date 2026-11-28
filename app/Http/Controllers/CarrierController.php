<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CarrierController extends Controller
{
    /**
     * Menampilkan daftar perusahaan pengiriman.
     */
    public function index(Request $request)
    {
        $query = Carrier::withCount('shipments')->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('contact_email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('service_type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $carriers = $query->paginate(10)->withQueryString();

        $totalCarrier = Carrier::count();
        $carrierAktif = Carrier::where('is_active', true)->count();
        $carrierNonaktif = Carrier::where('is_active', false)->count();
        $totalPengiriman = Carrier::withCount('shipments')
            ->get()
            ->sum('shipments_count');

        return view('admin.carrier.index', compact(
            'carriers',
            'totalCarrier',
            'carrierAktif',
            'carrierNonaktif',
            'totalPengiriman'
        ));
    }

    /**
     * Form tambah perusahaan pengiriman.
     */
    public function create()
    {
        return view('admin.carrier.create');
    }

    /**
     * Menyimpan perusahaan pengiriman baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', 'unique:carriers,code'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'service_type' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        $carrier = Carrier::create($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'CREATE_CARRIER',
            'entity_type' => Carrier::class,
            'entity_id' => $carrier->id,
            'description' => 'Administrator menambahkan perusahaan pengiriman ' . $carrier->name,
            'new_values' => $carrier->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('admin.carrier.index')
            ->with('success', 'Perusahaan pengiriman berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail perusahaan pengiriman.
     */
    public function show(Carrier $carrier)
    {
        $carrier->load([
            'shipments.customer',
            'shipments.origin',
            'shipments.destination',
        ]);

        return view('admin.carrier.show', compact('carrier'));
    }

    /**
     * Form edit perusahaan pengiriman.
     */
    public function edit(Carrier $carrier)
    {
        return view('admin.carrier.edit', compact('carrier'));
    }

    /**
     * Memperbarui perusahaan pengiriman.
     */
    public function update(Request $request, Carrier $carrier)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('carriers', 'code')->ignore($carrier->id),
            ],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'service_type' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        $oldValues = $carrier->getOriginal();

        $carrier->update($validated);
        $carrier->refresh();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'UPDATE_CARRIER',
            'entity_type' => Carrier::class,
            'entity_id' => $carrier->id,
            'description' => 'Administrator memperbarui perusahaan pengiriman ' . $carrier->name,
            'old_values' => $oldValues,
            'new_values' => $carrier->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('admin.carrier.index')
            ->with('success', 'Data perusahaan pengiriman berhasil diperbarui.');
    }

    /**
     * Menghapus perusahaan pengiriman.
     */
    public function destroy(Request $request, Carrier $carrier)
    {
        if ($carrier->shipments()->exists()) {
            return redirect()
                ->route('admin.carrier.index')
                ->with('error', 'Perusahaan tidak dapat dihapus karena masih memiliki data pengiriman. Nonaktifkan perusahaan jika tidak digunakan lagi.');
        }

        $oldValues = $carrier->toArray();
        $namaCarrier = $carrier->name;

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'DELETE_CARRIER',
            'entity_type' => Carrier::class,
            'entity_id' => $carrier->id,
            'description' => 'Administrator menghapus perusahaan pengiriman ' . $namaCarrier,
            'old_values' => $oldValues,
            'ip_address' => $request->ip(),
        ]);

        $carrier->delete();

        return redirect()
            ->route('admin.carrier.index')
            ->with('success', 'Perusahaan pengiriman berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShipmentExceptionController extends Controller
{
    private function ensureOperator(): void
    {
        abort_unless(in_array(auth()->user()?->role, ['ADMIN', 'OPERATOR'], true), 403, 'Hanya admin/operator yang dapat mengelola exception.');
    }

    // MENGIRIM NOTIFIKASI KEPADA ADMIN DAN OPERATOR
    private function kirimNotifikasiAdminOperator(
        ShipmentException $pengecualian,
        string $judul,
        string $pesan,
        string $jenis = 'INFO'
    ): void {
        $penerima = User::whereIn('role', ['ADMIN', 'OPERATOR'])->get();

        foreach ($penerima as $user) {
            Notification::create([
                'user_id' => $user->id,
                'shipment_id' => $pengecualian->shipment_id,
                'title' => $judul,
                'message' => $pesan,
                'type' => $jenis,
            ]);
        }
    }
    // MENAMPILKAN DAFTAR PENGECUALIAN
    public function index(Request $request)
    {
        $query = ShipmentException::query();
        if (auth()->user()->role === 'CUSTOMER') {
            $query->whereHas('shipment', fn ($q) => $q->where('customer_id', auth()->id()));
        }

        $query->with([
            'shipment',
            'creator',
        ])->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('shipment', function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        $daftarPengecualian = $query->paginate(10)->withQueryString();

        return view('pengecualian.index', compact(
            'daftarPengecualian'
        ));
    }

    // FORM TAMBAH PENGECUALIAN
    public function create(Request $request)
    {
        $this->ensureOperator();
        $daftarPengiriman = Shipment::orderBy('shipment_number')->get();

        $shipmentIdAwal = $request->query('shipment_id');
        $shipmentIdAwal = Shipment::whereKey($shipmentIdAwal)->value('id');

        $severityAwal = $request->query('severity');
        if (!in_array($severityAwal, ['LOW', 'MEDIUM', 'HIGH'], true)) {
            $severityAwal = 'MEDIUM';
        }

        $exceptionTypeAwal = $request->filled('shipment_id')
            ? 'WEATHER_DELAY'
            : '';

        $deskripsiAwal = $request->query('description', '');

        return view('pengecualian.create', compact(
            'daftarPengiriman',
            'shipmentIdAwal',
            'severityAwal',
            'exceptionTypeAwal',
            'deskripsiAwal'
        ));
    }

    // MENYIMPAN PENGECUALIAN
    public function store(Request $request)
    {
        $this->ensureOperator();
        $data = $request->validate([
            'shipment_id' => [
                'required',
                'exists:shipments,id',
            ],
            'exception_type' => [
                'required',
                Rule::in([
                    'CUSTOMS_HOLD',
                    'WEATHER_DELAY',
                    'PORT_CONGESTION',
                    'DAMAGED',
                    'MISROUTED',
                    'DOCUMENTATION_ISSUE',
                ]),
            ],
            'severity' => [
                'required',
                Rule::in(['LOW', 'MEDIUM', 'HIGH']),
            ],
            'status' => [
                'required',
                Rule::in(['OPEN', 'INVESTIGATING', 'RESOLVED']),
            ],
            'description' => [
                'required',
                'string',
                'max:1000',
            ],
            'detected_at' => [
                'required',
                'date',
            ],
        ]);

        $data['created_by'] = auth()->id();

        if ($data['status'] === 'RESOLVED') {
            $data['resolved_at'] = $data['detected_at'];
        }

        $pengecualian = ShipmentException::create($data);

        $shipmentCustomerId = $pengecualian->shipment?->customer_id;
        if ($shipmentCustomerId) {
            Notification::create([
                'user_id' => $shipmentCustomerId,
                'shipment_id' => $pengecualian->shipment_id,
                'title' => 'Pengecualian pada pengiriman',
                'message' => 'Terdapat kendala '.$pengecualian->exception_type.' pada shipment '.$pengecualian->shipment->shipment_number.'.',
                'type' => 'EXCEPTION',
            ]);
        }

        // Kirim notifikasi kepada Admin dan Operator.
        $nomorPengiriman = $pengecualian->shipment->shipment_number ?? '-';

        $this->kirimNotifikasiAdminOperator(
            $pengecualian,
            'Pengecualian Pengiriman Baru',
            'Pengecualian baru untuk pengiriman ' . $nomorPengiriman .
                ' dengan jenis ' . $pengecualian->exception_type .
                ' dan tingkat keparahan ' . $pengecualian->severity . '.',
            'WARNING'
        );

        // Catat aktivitas pembuatan pengecualian.
        $pengecualian->load('shipment');

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'CREATE_EXCEPTION',
            'entity_type' => ShipmentException::class,
            'entity_id' => $pengecualian->id,
            'description' => 'Menambahkan pengecualian pengiriman ' .
                ($pengecualian->shipment->shipment_number ?? '-') .
                ' dengan jenis ' . $pengecualian->exception_type,
            'new_values' => $pengecualian->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('pengecualian.index')
            ->with('success', 'Pengecualian pengiriman berhasil ditambahkan.');
    }

    // FORM EDIT PENGECUALIAN
    public function edit(ShipmentException $pengecualian)
    {
        $this->ensureOperator();
        return view('pengecualian.edit', compact(
            'pengecualian'
        ));
    }

    // MEMPERBARUI STATUS PENGECUALIAN
    public function update(Request $request, ShipmentException $pengecualian)
    {
        $this->ensureOperator();
        $data = $request->validate([
            'severity' => [
                'required',
                Rule::in(['LOW', 'MEDIUM', 'HIGH']),
            ],
            'status' => [
                'required',
                Rule::in(['OPEN', 'INVESTIGATING', 'RESOLVED']),
            ],
            'description' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        // Simpan data lama sebelum diperbarui.
        $dataLama = $pengecualian->getOriginal();

        $statusLama = $pengecualian->status;

        if (
            $data['status'] === 'RESOLVED' &&
            $pengecualian->status !== 'RESOLVED'
        ) {
            $data['resolved_at'] = now();
        }

        if ($data['status'] !== 'RESOLVED') {
            $data['resolved_at'] = null;
        }

        $pengecualian->update($data);

        $pengecualian->refresh();
        $pengecualian->load('shipment');

        if ($pengecualian->shipment?->customer_id) {
            Notification::create([
                'user_id' => $pengecualian->shipment->customer_id,
                'shipment_id' => $pengecualian->shipment_id,
                'title' => 'Status exception diperbarui',
                'message' => 'Exception '.$pengecualian->exception_type.' untuk shipment '.$pengecualian->shipment->shipment_number.' sekarang '.$pengecualian->status.'.',
                'type' => $pengecualian->status === 'RESOLVED' ? 'SUCCESS' : 'INFO',
            ]);
        }

        // Tentukan jenis aktivitas berdasarkan perubahan status.
        $aksi = (
            $data['status'] === 'RESOLVED' &&
            $statusLama !== 'RESOLVED'
        ) ? 'RESOLVE_EXCEPTION' : 'UPDATE_EXCEPTION';

        // Catat aktivitas pembaruan pengecualian.
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $aksi,
            'entity_type' => ShipmentException::class,
            'entity_id' => $pengecualian->id,
            'description' => (
                $aksi === 'RESOLVE_EXCEPTION'
                    ? 'Menyelesaikan pengecualian pengiriman '
                    : 'Memperbarui pengecualian pengiriman '
            ) .
                ($pengecualian->shipment->shipment_number ?? '-') .
                ' dengan status ' . $pengecualian->status,
            'old_values' => $dataLama,
            'new_values' => $pengecualian->toArray(),
            'ip_address' => $request->ip(),
        ]);

        // Kirim notifikasi perubahan pengecualian.
        if ($aksi === 'RESOLVE_EXCEPTION') {
            $this->kirimNotifikasiAdminOperator(
                $pengecualian,
                'Pengecualian Berhasil Diselesaikan',
                'Pengecualian pengiriman ' .
                    ($pengecualian->shipment->shipment_number ?? '-') .
                    ' telah diselesaikan.',
                'SUCCESS'
            );
        } else {
            $this->kirimNotifikasiAdminOperator(
                $pengecualian,
                'Pengecualian Pengiriman Diperbarui',
                'Pengecualian pengiriman ' .
                    ($pengecualian->shipment->shipment_number ?? '-') .
                    ' telah diperbarui. Status: ' .
                    $pengecualian->status . '.',
                'INFO'
            );
        }

        return redirect()
            ->route('pengecualian.index')
            ->with('success', 'Pengecualian berhasil diperbarui.');
    }

    // MENGHAPUS PENGECUALIAN
    public function destroy(ShipmentException $pengecualian)
    {
        $this->ensureOperator();
        // Simpan informasi sebelum data dihapus.
        $pengecualian->load('shipment');

        $dataLama = $pengecualian->toArray();

        $nomorPengiriman = $pengecualian->shipment->shipment_number ?? '-';

        // Catat aktivitas penghapusan.
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'DELETE_EXCEPTION',
            'entity_type' => ShipmentException::class,
            'entity_id' => $pengecualian->id,
            'description' => 'Menghapus pengecualian pengiriman ' .
                $nomorPengiriman,
            'old_values' => $dataLama,
            'ip_address' => request()->ip(),
        ]);

        $pengecualian->delete();

        return redirect()
            ->route('pengecualian.index')
            ->with('success', 'Pengecualian berhasil dihapus.');
    }
}





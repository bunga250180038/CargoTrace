<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Shipment;
use Illuminate\Http\Request;

class AdminActivityLogController extends Controller
{
    /**
     * Menampilkan riwayat aktivitas seluruh pengguna.
     */
    public function index(Request $request)
    {
        $query = AuditLog::with('user')->latest();

        // Pencarian aktivitas
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('entity_type', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter jenis aktivitas
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        $aktivitas = $query->paginate(10)->withQueryString();

        // Hubungkan log pengiriman ke data pengiriman terkini sebagai fallback
        // untuk log lama yang dibuat sebelum harga pengiriman dicatat.
        $shipmentIds = $aktivitas
            ->filter(fn ($log) => $log->entity_type === Shipment::class && $log->entity_id)
            ->pluck('entity_id')
            ->unique()
            ->values();

        $shipmentPrices = Shipment::whereIn('id', $shipmentIds)
            ->get(['id', 'shipment_number', 'shipping_price', 'currency_code'])
            ->keyBy('id');

        $aktivitas->getCollection()->each(function ($log) use ($shipmentPrices) {
            $log->shipment_price_record = $shipmentPrices->get($log->entity_id);
        });

        // Statistik aktivitas
        $totalAktivitas = AuditLog::count();

        $aktivitasHariIni = AuditLog::whereDate(
            'created_at',
            today()
        )->count();

        $totalPengguna = AuditLog::distinct('user_id')
            ->whereNotNull('user_id')
            ->count('user_id');

        $aktivitasTerbaru = AuditLog::latest()
            ->limit(5)
            ->get();

        $recentShipmentIds = $aktivitasTerbaru
            ->filter(fn ($log) => $log->entity_type === Shipment::class && $log->entity_id)
            ->pluck('entity_id')
            ->unique()
            ->values();

        $recentShipmentPrices = Shipment::whereIn('id', $recentShipmentIds)
            ->get(['id', 'shipment_number', 'shipping_price', 'currency_code'])
            ->keyBy('id');

        $aktivitasTerbaru->each(function ($log) use ($recentShipmentPrices) {
            $log->shipment_price_record = $recentShipmentPrices->get($log->entity_id);
        });

        $daftarAksi = AuditLog::query()
            ->whereNotNull('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        return view('admin.log-aktivitas.index', compact(
            'aktivitas',
            'totalAktivitas',
            'aktivitasHariIni',
            'totalPengguna',
            'aktivitasTerbaru',
            'daftarAksi'
        ));
    }
}

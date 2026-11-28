<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    /**
     * Menampilkan seluruh notifikasi CargoTrace.
     */
    public function index(Request $request)
    {
        $query = Notification::with(['user', 'shipment'])
            ->latest();

        // Pencarian berdasarkan judul, pesan, atau nama pengguna.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter jenis notifikasi.
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter status baca.
        if ($request->status === 'read') {
            $query->whereNotNull('read_at');
        } elseif ($request->status === 'unread') {
            $query->whereNull('read_at');
        }

        $notifikasi = $query->paginate(10)->withQueryString();

        // Statistik keseluruhan notifikasi.
        $totalNotifikasi = Notification::count();

        $belumDibaca = Notification::whereNull('read_at')->count();

        $sudahDibaca = Notification::whereNotNull('read_at')->count();

        $totalInfo = Notification::where('type', 'INFO')->count();

        return view('admin.notifikasi.index', compact(
            'notifikasi',
            'totalNotifikasi',
            'belumDibaca',
            'sudahDibaca',
            'totalInfo'
        ));
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function markAsRead(Notification $notifikasi)
    {
        if (is_null($notifikasi->read_at)) {
            $notifikasi->update([
                'read_at' => now(),
            ]);
        }

        return redirect()
            ->route('admin.notifikasi.index')
            ->with('success', 'Notifikasi berhasil ditandai sudah dibaca.');
    }

    /**
     * Menandai seluruh notifikasi sebagai sudah dibaca.
     */
    public function markAllAsRead()
    {
        Notification::whereNull('read_at')->update([
            'read_at' => now(),
        ]);

        return redirect()
            ->route('admin.notifikasi.index')
            ->with('success', 'Seluruh notifikasi berhasil ditandai sudah dibaca.');
    }
}

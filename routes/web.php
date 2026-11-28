<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LanguageController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\CuacaController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\ShipmentExceptionController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminNotificationController;
use App\Http\Controllers\AdminActivityLogController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ConfigurationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Models\SystemSetting;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () { return redirect()->route('login'); })->name('language.choose');

Route::post('/pilih-bahasa', [LanguageController::class, 'simpan'])
    ->name('language.save');

Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');


/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    // Profil pribadi dan foto profil untuk semua role.
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::delete('/profil/foto', [ProfileController::class, 'destroyPhoto'])->name('profil.photo.destroy');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    Route::get('/laporan', function (\Illuminate\Http\Request $request) {
        $user = auth()->user();

        // Filter tanggal: default bulan berjalan; input yang tidak valid kembali ke default.
        try {
            $tanggalMulai = $request->filled('from')
                ? \Illuminate\Support\Carbon::parse($request->query('from'))->startOfDay()
                : now()->startOfMonth();
        } catch (\Throwable $e) {
            $tanggalMulai = now()->startOfMonth();
        }

        try {
            $tanggalAkhir = $request->filled('to')
                ? \Illuminate\Support\Carbon::parse($request->query('to'))->endOfDay()
                : now()->endOfDay();
        } catch (\Throwable $e) {
            $tanggalAkhir = now()->endOfDay();
        }

        if ($tanggalMulai->gt($tanggalAkhir)) {
            [$tanggalMulai, $tanggalAkhir] = [
                $tanggalAkhir->copy()->startOfDay(),
                $tanggalMulai->copy()->endOfDay(),
            ];
        }

        $tanggalMulaiInput = $tanggalMulai->toDateString();
        $tanggalAkhirInput = $tanggalAkhir->toDateString();

        // Semua laporan mengikuti batas akses customer jika akun berperan CUSTOMER.
        $query = \App\Models\Shipment::query()
            ->whereBetween('shipments.created_at', [$tanggalMulai, $tanggalAkhir]);

        if (strtoupper((string) $user->role) === 'CUSTOMER') {
            $query->where('customer_id', $user->id);
        }

        $totalPengiriman = (clone $query)->count();
        $terkirim = (clone $query)->where('status', 'DELIVERED')->count();
        $dalamPerjalanan = (clone $query)->where('status', 'IN_TRANSIT')->count();

        $terlambat = (clone $query)
            ->whereNotIn('status', ['DELIVERED'])
            ->whereNotNull('expected_arrival')
            ->where(function ($q) {
                $q->where('expected_arrival', '<', now())
                    ->orWhereColumn('estimated_arrival', '>', 'expected_arrival');
            })->count();

        $menunggu = (clone $query)
            ->whereIn('status', ['CREATED', 'BOOKED', 'PICKED_UP'])
            ->count();

        $exceptionQuery = \App\Models\ShipmentException::query()
            ->whereHas('shipment', function ($q) use ($user, $tanggalMulai, $tanggalAkhir) {
                $q->whereBetween('shipments.created_at', [$tanggalMulai, $tanggalAkhir]);
                if (strtoupper((string) $user->role) === 'CUSTOMER') {
                    $q->where('customer_id', $user->id);
                }
            });

        $pengecualianAktif = (clone $exceptionQuery)
            ->whereIn('status', ['OPEN', 'INVESTIGATING'])->count();
        $pengecualianSelesai = (clone $exceptionQuery)
            ->where('status', 'RESOLVED')->count();

        $perMataUang = (clone $query)
            ->selectRaw("COALESCE(currency_code, 'IDR') as currency_code, COUNT(*) as total, COALESCE(SUM(shipping_price), 0) as nilai")
            ->groupBy('currency_code')
            ->orderBy('currency_code')
            ->get();

        $statusSummary = (clone $query)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->orderBy('status')
            ->get();

        // Siapkan enam titik bulan agar grafik tetap konsisten meski bulan tanpa data.
        $monthlySummary = collect();
        $awalBulanGrafik = $tanggalAkhir->copy()->startOfMonth()->subMonths(5);
        $monthlyCounts = (clone $query)
            ->selectRaw("DATE_FORMAT(shipments.created_at, '%Y-%m') as periode, COUNT(*) as total")
            ->groupBy('periode')
            ->pluck('total', 'periode');

        for ($i = 0; $i < 6; $i++) {
            $bulan = $awalBulanGrafik->copy()->addMonths($i);
            $key = $bulan->format('Y-m');
            $monthlySummary->push((object) [
                'periode' => $bulan->translatedFormat('M Y'),
                'total' => (int) ($monthlyCounts[$key] ?? 0),
            ]);
        }

        $carrierSummary = (clone $query)
            ->leftJoin('carriers', 'shipments.carrier_id', '=', 'carriers.id')
            ->selectRaw("COALESCE(carriers.name, 'Belum ditentukan') as carrier_name, COUNT(shipments.id) as total")
            ->groupBy('carriers.name')
            ->orderByDesc('total')
            ->get();

        $pengirimanTerbaru = (clone $query)
            ->with(['customer', 'carrier', 'origin', 'destination'])
            ->latest('shipments.created_at')
            ->limit(10)
            ->get();

        return view('laporan.index', compact(
            'tanggalMulaiInput',
            'tanggalAkhirInput',
            'totalPengiriman',
            'terkirim',
            'dalamPerjalanan',
            'terlambat',
            'menunggu',
            'pengecualianAktif',
            'pengecualianSelesai',
            'perMataUang',
            'monthlySummary',
            'statusSummary',
            'carrierSummary',
            'pengirimanTerbaru'
        ))->with([
            'tanggalMulai' => $tanggalMulaiInput,
            'tanggalAkhir' => $tanggalAkhirInput,
        ]);
    })->name('laporan.index');

    // Notifikasi pribadi untuk semua role
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifikasi.read-all');
    Route::post('/notifikasi/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifikasi.read');


    /*
    |--------------------------------------------------------------------------
    | SHIPMENT MANAGEMENT
    |--------------------------------------------------------------------------
    */

    Route::resource('pengiriman', ShipmentController::class);


    /*
    |--------------------------------------------------------------------------
    | TRACKING & TIMELINE
    |--------------------------------------------------------------------------
    */

    Route::get('/pelacakan', [TrackingController::class, 'index'])
        ->name('pelacakan.index');

    Route::post('/pelacakan', [TrackingController::class, 'store'])
        ->name('pelacakan.store');


    /*
    |--------------------------------------------------------------------------
    | EXCEPTION MANAGEMENT
    |--------------------------------------------------------------------------
    */

    Route::resource('pengecualian', ShipmentExceptionController::class)->except(['show']);


    /*
    |--------------------------------------------------------------------------
    | WEATHER INFORMATION
    |--------------------------------------------------------------------------
    */

    Route::get('/cuaca', [CuacaController::class, 'index'])
        ->name('cuaca.index');


    /*
    |--------------------------------------------------------------------------
    | NEWS INFORMATION
    |--------------------------------------------------------------------------
    */

    Route::get('/berita/gambar', [BeritaController::class, 'proxyImage'])
        ->name('berita.image');

    Route::get('/berita', [BeritaController::class, 'index'])
        ->name('berita.index');


    /*
    |--------------------------------------------------------------------------
    | TEMPORARY SYSTEM SETTINGS TEST
    |--------------------------------------------------------------------------
    */

    Route::get('/test-system-settings', function () {

        $settings = SystemSetting::first();

        return response()->json([
            'locale' => app()->getLocale(),
            'timezone' => config('app.timezone'),
            'php_timezone' => date_default_timezone_get(),
            'database_timezone' => $settings?->timezone,
            'database_language' => $settings?->language,
        ]);

    })->name('test.system-settings');


    /*
    |--------------------------------------------------------------------------
    | ADMINISTRATOR ROUTES
    |--------------------------------------------------------------------------
    */

    Route::middleware('admin')->group(function () {

        // User Management
        Route::resource('admin/pengguna', AdminUserController::class)
            ->except(['show'])
            ->names('admin.pengguna');


        // Carrier Management
        Route::resource('admin/carrier', CarrierController::class)
            ->names('admin.carrier');


        // Location Management
        Route::resource('admin/location', LocationController::class)
            ->names('admin.location');


        // Configuration Management
        Route::get('/admin/configuration', [ConfigurationController::class, 'index'])
            ->name('admin.configuration.index');

        Route::put('/admin/configuration', [ConfigurationController::class, 'update'])
            ->name('admin.configuration.update');


        // Notification Management
        Route::get('/admin/notifikasi', [AdminNotificationController::class, 'index'])
            ->name('admin.notifikasi.index');

        Route::post('/admin/notifikasi/read-all', [AdminNotificationController::class, 'markAllAsRead'])
            ->name('admin.notifikasi.read-all');

        Route::post('/admin/notifikasi/{notifikasi}/read', [AdminNotificationController::class, 'markAsRead'])
            ->name('admin.notifikasi.read');


        // Audit Activity Logs
        Route::get('/admin/log-aktivitas', [AdminActivityLogController::class, 'index'])
            ->name('admin.log-aktivitas.index');

    });

});

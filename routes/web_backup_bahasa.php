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
use App\Models\SystemSetting;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [LanguageController::class, 'pilih'])
    ->name('language.choose');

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

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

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

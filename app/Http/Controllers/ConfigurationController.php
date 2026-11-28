<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class ConfigurationController extends Controller
{
    /**
     * Menampilkan halaman konfigurasi sistem.
     */
    public function index()
    {
        $settings = SystemSetting::first();

        // Membuat konfigurasi default jika belum tersedia.
        if (!$settings) {
            $settings = SystemSetting::create([
                'company_name' => 'CargoTrace',
                'language' => 'id',
                'timezone' => 'Asia/Jakarta',
                'currency' => 'IDR',
            ]);
        }

        return view('admin.configuration.index', compact('settings'));
    }

    /**
     * Memperbarui konfigurasi sistem.
     */
    public function update(Request $request)
    {
        $settings = SystemSetting::first();

        if (!$settings) {
            $settings = SystemSetting::create([
                'company_name' => 'CargoTrace',
                'language' => 'id',
                'timezone' => 'Asia/Jakarta',
                'currency' => 'IDR',
            ]);
        }

        $validated = $request->validate([
            'company_name' => [
                'required',
                'string',
                'max:255',
            ],

            'company_email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'company_phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'company_address' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'language' => [
                'required',
                Rule::in(['id', 'en']),
            ],

            'timezone' => [
                'required',
                'timezone',
            ],

            'currency' => [
                'required',
                Rule::in(['IDR', 'USD', 'EUR', 'SGD', 'MYR', 'JPY', 'GBP', 'AUD']),
            ],

            'email_notifications' => [
                'required',
                'boolean',
            ],

            'shipment_notifications' => [
                'required',
                'boolean',
            ],

            'exception_notifications' => [
                'required',
                'boolean',
            ],

            'default_eta_days' => [
                'required',
                'integer',
                'min:1',
                'max:365',
            ],

            'delay_threshold_hours' => [
                'required',
                'integer',
                'min:1',
                'max:720',
            ],

            'automatic_tracking' => [
                'required',
                'boolean',
            ],
        ]);

        DB::transaction(function () use ($settings, $validated) {

            $oldValues = $settings->getOriginal();

            $settings->update($validated);
            Cache::forget('cargotrace_selected_currency');

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'UPDATE_SYSTEM_CONFIGURATION',
                'entity_type' => 'SystemSetting',
                'entity_id' => $settings->id,
                'description' => 'Administrator memperbarui konfigurasi sistem CargoTrace.',
                'old_values' => $oldValues,
                'new_values' => $settings->fresh()->toArray(),
                'ip_address' => request()->ip(),
            ]);
        });

        return redirect()
            ->route('admin.configuration.index')
            ->with('success', 'Konfigurasi CargoTrace berhasil diperbarui.');
    }
}

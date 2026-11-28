<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();

            // Identitas perusahaan
            $table->string('company_name')->default('CargoTrace');
            $table->string('company_email')->nullable();
            $table->string('company_phone')->nullable();
            $table->text('company_address')->nullable();

            // Pengaturan regional
            $table->string('language')->default('id');
            $table->string('timezone')->default('Asia/Jakarta');
            $table->string('currency')->default('IDR');

            // Pengaturan notifikasi
            $table->boolean('email_notifications')->default(true);
            $table->boolean('shipment_notifications')->default(true);
            $table->boolean('exception_notifications')->default(true);

            // Pengaturan tracking dan ETA
            $table->unsignedInteger('default_eta_days')->default(3);
            $table->unsignedInteger('delay_threshold_hours')->default(24);
            $table->boolean('automatic_tracking')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};

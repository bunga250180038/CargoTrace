<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();

            $table->string('shipment_number')->unique();

            $table->foreignId('customer_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('carrier_id')
                ->constrained('carriers')
                ->restrictOnDelete();

            $table->foreignId('origin_id')
                ->constrained('locations')
                ->restrictOnDelete();

            $table->foreignId('destination_id')
                ->constrained('locations')
                ->restrictOnDelete();

            $table->string('cargo_type');
            $table->decimal('weight', 12, 2)->nullable();
            $table->decimal('volume', 12, 2)->nullable();

            $table->dateTime('expected_departure')->nullable();
            $table->dateTime('expected_arrival')->nullable();
            $table->dateTime('actual_departure')->nullable();
            $table->dateTime('actual_arrival')->nullable();

            $table->enum('status', [
                'CREATED',
                'BOOKED',
                'PICKED_UP',
                'IN_TRANSIT',
                'DELIVERED'
            ])->default('CREATED');

            $table->timestamps();

            $table->index('status');
            $table->index('expected_arrival');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};

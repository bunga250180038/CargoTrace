<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Services\KpiService;
use Tests\TestCase;

class DashboardKpiTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_kpi_values_are_computed_from_database(): void
    {
        $admin = User::create(['name' => 'Admin KPI', 'email' => 'kpi.admin@example.test', 'password' => 'Password123!', 'role' => 'ADMIN']);
        $carrier = Carrier::create(['name' => 'KPI Carrier', 'code' => 'KPI', 'service_type' => 'SEA', 'is_active' => true]);
        $a = Location::create(['name' => 'A', 'code' => 'AAA', 'type' => 'PORT', 'city' => 'Jakarta', 'country' => 'Indonesia', 'is_active' => true]);
        $b = Location::create(['name' => 'B', 'code' => 'BBB', 'type' => 'DEPOT', 'city' => 'Bandung', 'country' => 'Indonesia', 'is_active' => true]);

        $base = now()->subDays(5)->startOfHour();
        $make = fn (string $no, $actual) => Shipment::create([
            'shipment_number' => $no, 'customer_id' => $admin->id, 'carrier_id' => $carrier->id,
            'origin_id' => $a->id, 'destination_id' => $b->id, 'cargo_type' => 'Test', 'status' => 'DELIVERED',
            'expected_arrival' => $base, 'actual_arrival' => $actual,
        ]);

        $make('KPI-1', $base->copy()->subHours(2));  // tepat waktu
        $make('KPI-2', $base->copy()->addHours(4));  // terlambat 4 jam
        $s3 = $make('KPI-3', $base->copy()->addHours(8)); // terlambat 8 jam
        $make('KPI-4', $base->copy());               // tepat waktu (sama dengan expected)

        ShipmentException::create([
            'shipment_id' => $s3->id, 'exception_type' => 'WEATHER_DELAY', 'severity' => 'MEDIUM', 'status' => 'RESOLVED',
            'description' => 'x', 'detected_at' => $base, 'resolved_at' => $base->copy()->addHours(6), 'created_by' => $admin->id,
        ]);

        $kpi = app(KpiService::class)->forUser($admin);

        $this->assertSame(4, $kpi['delivered_total']);
        $this->assertSame(2, $kpi['on_time_total']);
        $this->assertSame(50.0, $kpi['on_time_rate']);
        $this->assertSame(6.0, $kpi['avg_delay_hours']);
        $this->assertSame(6.0, $kpi['avg_resolution_hours']);
    }
}
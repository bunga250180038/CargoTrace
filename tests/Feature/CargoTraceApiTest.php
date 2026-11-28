<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\TrackingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CargoTraceApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_user_requires_authentication(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_customer_can_login_and_receive_sanctum_token(): void
    {
        $user = User::create([
            'name' => 'API Customer',
            'email' => 'api.customer@example.test',
            'password' => 'Password123!',
            'role' => 'CUSTOMER',
        ]);

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'Password123!',
        ])->assertOk()->assertJsonPath('success', true)->assertJsonStructure(['data' => ['user', 'token']]);
    }

    public function test_customer_registration_creates_customer_role(): void
    {
        $this->postJson('/api/register', [
            'name' => 'New Customer',
            'email' => 'new.customer@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertCreated()->assertJsonPath('data.user.role', 'CUSTOMER');
    }

    public function test_customer_cannot_view_another_customers_shipment(): void
    {
        $customer = User::create(['name' => 'Customer A', 'email' => 'a@example.test', 'password' => 'Password123!', 'role' => 'CUSTOMER']);
        $otherCustomer = User::create(['name' => 'Customer B', 'email' => 'b@example.test', 'password' => 'Password123!', 'role' => 'CUSTOMER']);
        $carrier = Carrier::create(['name' => 'Test Carrier', 'code' => 'TST', 'service_type' => 'SEA', 'is_active' => true]);
        $origin = Location::create(['name' => 'Origin', 'code' => 'ORG', 'type' => 'PORT', 'city' => 'Jakarta', 'country' => 'Indonesia', 'is_active' => true]);
        $destination = Location::create(['name' => 'Destination', 'code' => 'DST', 'type' => 'PORT', 'city' => 'Medan', 'country' => 'Indonesia', 'is_active' => true]);
        $shipment = Shipment::create([
            'shipment_number' => 'CT-PRIVATE-01', 'customer_id' => $otherCustomer->id,
            'carrier_id' => $carrier->id, 'origin_id' => $origin->id, 'destination_id' => $destination->id,
            'cargo_type' => 'Test cargo', 'status' => 'CREATED',
        ]);

        Sanctum::actingAs($customer);
        $this->getJson('/api/shipments/'.$shipment->id)->assertNotFound();
    }

    public function test_tracking_service_rejects_invalid_status_transition(): void
    {
        $this->expectException(ValidationException::class);

        $customer = User::create(['name' => 'Customer', 'email' => 'owner@example.test', 'password' => 'Password123!', 'role' => 'CUSTOMER']);
        $carrier = Carrier::create(['name' => 'Test Carrier', 'code' => 'TST2', 'service_type' => 'SEA', 'is_active' => true]);
        $origin = Location::create(['name' => 'Origin', 'code' => 'ORG2', 'type' => 'PORT', 'city' => 'Jakarta', 'country' => 'Indonesia', 'is_active' => true]);
        $destination = Location::create(['name' => 'Destination', 'code' => 'DST2', 'type' => 'PORT', 'city' => 'Medan', 'country' => 'Indonesia', 'is_active' => true]);
        $shipment = Shipment::create([
            'shipment_number' => 'CT-INVALID-01', 'customer_id' => $customer->id,
            'carrier_id' => $carrier->id, 'origin_id' => $origin->id, 'destination_id' => $destination->id,
            'cargo_type' => 'Test cargo', 'status' => 'CREATED',
        ]);

        app(TrackingService::class)->addEvent($shipment, [
            'status' => 'IN_TRANSIT', 'event_time' => now(), 'created_by' => $customer->id,
        ]);
    }
    public function test_admin_can_create_shipment_through_api(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin.api@example.test', 'password' => 'Password123!', 'role' => 'ADMIN']);
        $customer = User::create(['name' => 'Customer', 'email' => 'customer.api@example.test', 'password' => 'Password123!', 'role' => 'CUSTOMER']);
        $carrier = Carrier::create(['name' => 'API Carrier', 'code' => 'APIC', 'service_type' => 'SEA', 'is_active' => true]);
        $origin = Location::create(['name' => 'API Origin', 'code' => 'APIO', 'type' => 'PORT', 'city' => 'Jakarta', 'country' => 'Indonesia', 'is_active' => true]);
        $destination = Location::create(['name' => 'API Destination', 'code' => 'APID', 'type' => 'PORT', 'city' => 'Medan', 'country' => 'Indonesia', 'is_active' => true]);

        Sanctum::actingAs($admin);
        $this->postJson('/api/shipments', [
            'shipment_number' => 'CT-API-CREATE-01',
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $destination->id,
            'cargo_type' => 'Electronics',
            'expected_arrival' => '2026-12-10 10:00:00',
            'estimated_arrival' => '2026-12-10 12:00:00',
        ])->assertCreated()->assertJsonPath('data.status', 'CREATED');

        $this->assertDatabaseHas('shipments', ['shipment_number' => 'CT-API-CREATE-01', 'status' => 'CREATED']);
    }

    public function test_customer_cannot_create_shipment_through_api(): void
    {
        $customer = User::create(['name' => 'Customer', 'email' => 'only.customer@example.test', 'password' => 'Password123!', 'role' => 'CUSTOMER']);
        Sanctum::actingAs($customer);
        $this->postJson('/api/shipments', [])->assertForbidden();
    }

    public function test_tracking_service_rejects_event_with_older_timestamp(): void
    {
        $customer = User::create(['name' => 'Customer', 'email' => 'time.owner@example.test', 'password' => 'Password123!', 'role' => 'CUSTOMER']);
        $carrier = Carrier::create(['name' => 'Time Carrier', 'code' => 'TIME', 'service_type' => 'SEA', 'is_active' => true]);
        $origin = Location::create(['name' => 'Origin', 'code' => 'TIME-O', 'type' => 'PORT', 'city' => 'Jakarta', 'country' => 'Indonesia', 'is_active' => true]);
        $destination = Location::create(['name' => 'Destination', 'code' => 'TIME-D', 'type' => 'PORT', 'city' => 'Medan', 'country' => 'Indonesia', 'is_active' => true]);
        $shipment = Shipment::create([
            'shipment_number' => 'CT-OLD-TIME-01', 'customer_id' => $customer->id,
            'carrier_id' => $carrier->id, 'origin_id' => $origin->id, 'destination_id' => $destination->id,
            'cargo_type' => 'Test cargo', 'status' => 'BOOKED',
        ]);
        $shipment->trackingEvents()->create([
            'event_type' => 'BOOKED', 'status' => 'BOOKED', 'event_time' => '2026-12-10 10:00:00',
            'created_by' => $customer->id,
        ]);

        $this->expectException(ValidationException::class);
        app(TrackingService::class)->addEvent($shipment, [
            'status' => 'PICKED_UP', 'event_time' => '2026-12-10 09:00:00', 'created_by' => $customer->id,
        ]);
    }

}

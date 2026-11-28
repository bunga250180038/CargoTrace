<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\EtaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CargoTraceApiExtendedTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $operator;
    private User $owner;
    private User $stranger;
    private Shipment $shipment;

    protected function setUp(): void
    {
        parent::setUp();
        $make = fn (string $role, string $email) => User::create(['name' => $role, 'email' => $email, 'password' => 'Password123!', 'role' => $role]);
        $this->admin = $make('ADMIN', 'admin@x.test');
        $this->operator = $make('OPERATOR', 'op@x.test');
        $this->owner = $make('CUSTOMER', 'owner@x.test');
        $this->stranger = $make('CUSTOMER', 'stranger@x.test');
        $carrier = Carrier::create(['name' => 'C', 'code' => 'C1', 'service_type' => 'SEA', 'is_active' => true]);
        $o = Location::create(['name' => 'O', 'code' => 'O1', 'type' => 'PORT', 'city' => 'Jakarta', 'country' => 'ID', 'is_active' => true]);
        $d = Location::create(['name' => 'D', 'code' => 'D1', 'type' => 'PORT', 'city' => 'Medan', 'country' => 'ID', 'is_active' => true]);
        $this->shipment = Shipment::create([
            'shipment_number' => 'CT-EXT-1', 'customer_id' => $this->owner->id, 'carrier_id' => $carrier->id,
            'origin_id' => $o->id, 'destination_id' => $d->id, 'cargo_type' => 'Goods', 'status' => 'CREATED',
            'expected_arrival' => '2026-12-01 00:00:00', 'estimated_arrival' => '2026-12-02 12:00:00',
        ]);
    }

    public function test_unauthenticated_requests_are_rejected_with_json_401(): void
    {
        $id = $this->shipment->id;
        $this->getJson('/api/shipments')->assertStatus(401)->assertJsonPath('success', false);
        $this->postJson('/api/shipments', [])->assertStatus(401);
        $this->getJson("/api/shipments/$id/tracking")->assertStatus(401);
        $this->patchJson('/api/exceptions/1', [])->assertStatus(401);
    }

    public function test_customer_cannot_access_other_customers_resources(): void
    {
        Sanctum::actingAs($this->stranger);
        $id = $this->shipment->id;
        $this->getJson('/api/shipments')->assertOk()->assertJsonPath('data.total', 0);
        $this->getJson("/api/shipments/$id")->assertNotFound();
        $this->getJson("/api/shipments/$id/tracking")->assertNotFound();
        $this->getJson("/api/shipments/$id/exceptions")->assertNotFound();
        $this->getJson("/api/shipments/$id/eta")->assertNotFound();
    }

    public function test_customer_cannot_write(): void
    {
        Sanctum::actingAs($this->owner);
        $id = $this->shipment->id;
        $this->postJson("/api/shipments/$id/tracking", [])->assertForbidden();
        $this->postJson("/api/shipments/$id/exceptions", [])->assertForbidden();
        $this->patchJson("/api/shipments/$id", [])->assertForbidden();
        $this->deleteJson("/api/shipments/$id")->assertForbidden();
        $this->postJson('/api/carriers', [])->assertForbidden();
        $this->postJson('/api/locations', [])->assertForbidden();
    }

    public function test_operator_cannot_delete_shipment_or_manage_master_data(): void
    {
        Sanctum::actingAs($this->operator);
        $this->deleteJson('/api/shipments/'.$this->shipment->id)->assertForbidden();
        $this->postJson('/api/carriers', [])->assertForbidden();
    }

    public function test_admin_can_delete_shipment(): void
    {
        Sanctum::actingAs($this->admin);
        $this->deleteJson('/api/shipments/'.$this->shipment->id)->assertOk();
        $this->assertDatabaseMissing('shipments', ['id' => $this->shipment->id]);
    }

    public function test_validation_errors_use_consistent_json_422(): void
    {
        Sanctum::actingAs($this->operator);
        $this->postJson('/api/shipments', [])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['message', 'errors' => ['shipment_number']]);
    }

    public function test_missing_resource_returns_json_404_without_stack_trace(): void
    {
        Sanctum::actingAs($this->operator);
        $response = $this->getJson('/api/shipments/999999')->assertNotFound()->assertJsonPath('success', false);
        $this->assertArrayNotHasKey('trace', $response->json());
        $this->assertArrayNotHasKey('file', $response->json());
    }

    public function test_tracking_events_are_chronological_and_status_flow_is_enforced(): void
    {
        Sanctum::actingAs($this->operator);
        $id = $this->shipment->id;

        $this->postJson("/api/shipments/$id/tracking", ['status' => 'IN_TRANSIT', 'event_time' => '2026-11-01 10:00:00'])->assertStatus(422);
        $this->postJson("/api/shipments/$id/tracking", ['status' => 'BOOKED', 'event_time' => '2026-11-01 10:00:00'])->assertCreated();
        $this->postJson("/api/shipments/$id/tracking", ['status' => 'PICKED_UP', 'event_time' => '2026-11-01 09:00:00'])->assertStatus(422);
        $this->postJson("/api/shipments/$id/tracking", ['status' => 'PICKED_UP', 'event_time' => '2026-11-02 09:00:00', 'latitude' => -6.1, 'longitude' => 106.8])->assertCreated();

        $times = collect($this->getJson("/api/shipments/$id/tracking")->assertOk()->json('data.data'))->pluck('event_time')->all();
        $this->assertCount(2, $times);
        $this->assertSame($times, collect($times)->sort()->values()->all());
        $this->assertSame('PICKED_UP', $this->shipment->fresh()->status);
    }

    public function test_delivered_shipment_cannot_receive_more_events(): void
    {
        $this->shipment->update(['status' => 'DELIVERED']);
        Sanctum::actingAs($this->operator);
        $this->postJson('/api/shipments/'.$this->shipment->id.'/tracking', ['status' => 'BOOKED', 'event_time' => '2026-11-05 10:00:00'])->assertStatus(422);
    }

    public function test_tracking_rejects_future_time_and_half_coordinates(): void
    {
        Sanctum::actingAs($this->operator);
        $id = $this->shipment->id;
        $this->postJson("/api/shipments/$id/tracking", ['status' => 'BOOKED', 'event_time' => now()->addYear()->toDateTimeString()])->assertStatus(422);
        $this->postJson("/api/shipments/$id/tracking", ['status' => 'BOOKED', 'event_time' => '2026-11-01 10:00:00', 'latitude' => -6.1])->assertStatus(422);
    }

    public function test_exception_lifecycle_sets_and_clears_resolved_at(): void
    {
        Sanctum::actingAs($this->operator);
        $id = $this->shipment->id;
        $this->postJson("/api/shipments/$id/exceptions", ['exception_type' => 'FOO', 'severity' => 'LOW', 'description' => 'x', 'detected_at' => '2026-11-01'])->assertStatus(422);
        $eid = $this->postJson("/api/shipments/$id/exceptions", ['exception_type' => 'CUSTOMS_HOLD', 'severity' => 'MEDIUM', 'description' => 'Held', 'detected_at' => '2026-11-01'])
            ->assertCreated()->assertJsonPath('data.status', 'OPEN')->json('data.id');
        $this->patchJson("/api/exceptions/$eid", ['status' => 'RESOLVED'])->assertOk()->assertJsonPath('data.status', 'RESOLVED');
        $this->assertNotNull(\App\Models\ShipmentException::find($eid)->resolved_at);
        $this->patchJson("/api/exceptions/$eid", ['status' => 'INVESTIGATING'])->assertOk();
        $this->assertNull(\App\Models\ShipmentException::find($eid)->resolved_at);
        $this->patchJson("/api/exceptions/$eid", ['status' => 'NOPE'])->assertStatus(422);
        $this->getJson("/api/shipments/$id/exceptions")->assertOk();
    }

    public function test_shipment_update_validates_dates(): void
    {
        Sanctum::actingAs($this->operator);
        $id = $this->shipment->id;
        $this->patchJson("/api/shipments/$id", ['expected_departure' => '2026-12-10', 'expected_arrival' => '2026-12-01'])->assertStatus(422);
        $this->patchJson("/api/shipments/$id", ['cargo_type' => 'Updated'])->assertOk();
        $this->patchJson("/api/shipments/$id", ['status' => 'DELIVERED'])->assertOk();
        $this->assertSame('CREATED', $this->shipment->fresh()->status);
    }

    public function test_eta_endpoint_reports_delay_with_reason_and_values(): void
    {
        Sanctum::actingAs($this->owner);
        $this->getJson('/api/shipments/'.$this->shipment->id.'/eta')->assertOk()
            ->assertJsonPath('data.delayed', true)
            ->assertJsonPath('data.delay_hours', 36)
            ->assertJsonPath('data.severity', 'HIGH')
            ->assertJsonPath('data.threshold_hours', 24);
    }

    public function test_delay_threshold_follows_system_setting(): void
    {
        SystemSetting::create(['delay_threshold_hours' => 48]);
        Sanctum::actingAs($this->owner);
        $this->getJson('/api/shipments/'.$this->shipment->id.'/eta')->assertOk()
            ->assertJsonPath('data.severity', 'MEDIUM')
            ->assertJsonPath('data.threshold_hours', 48)
            ->assertJsonPath('data.threshold_exceeded', false);

        $service = new EtaService();
        $this->assertSame('MEDIUM', $service->severityForDelayHours(10, 6, 12));
        $this->assertSame('HIGH', $service->severityForDelayHours(13, 6, 12));
    }

    public function test_shipment_list_supports_filter_and_pagination(): void
    {
        Sanctum::actingAs($this->admin);
        $this->getJson('/api/shipments?status=CREATED&delayed=1&per_page=5&search=EXT')->assertOk()
            ->assertJsonPath('data.per_page', 5)->assertJsonPath('data.total', 1);
        $this->getJson('/api/shipments?status=BOGUS')->assertStatus(422);
    }

    public function test_login_is_rate_limited(): void
    {
        $last = 0;
        for ($i = 0; $i < 7; $i++) {
            $last = $this->postJson('/api/login', ['email' => 'nobody@x.test', 'password' => 'wrong'])->getStatusCode();
        }
        $this->assertSame(429, $last);
    }

    public function test_logout_revokes_token(): void
    {
        $token = $this->postJson('/api/login', ['email' => 'owner@x.test', 'password' => 'Password123!'])->assertOk()->json('data.token');
        $this->withToken($token)->getJson('/api/user')->assertOk()->assertJsonPath('data.email', 'owner@x.test');
        $this->withToken($token)->postJson('/api/logout')->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}

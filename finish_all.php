<?php
// Jalankan dari root proyek:  php apply_fixes.php
function patch(string $file, callable $fn): void {
    if (!is_file($file)) { echo "SKIP (tidak ada): $file\n"; return; }
    $raw = file_get_contents($file);
    $crlf = str_contains($raw, "\r\n");
    $s = str_replace("\r\n", "\n", $raw);
    $new = $fn($s);
    if ($new === $s) { echo "TIDAK BERUBAH (sudah dipatch / pola tidak cocok): $file\n"; return; }
    copy($file, $file . '.before-api-fix');
    if ($crlf) $new = str_replace("\n", "\r\n", $new);
    file_put_contents($file, $new);
    echo "OK: $file\n";
}

// 1 & 2. Error JSON konsisten + tanpa stack trace
patch('bootstrap/app.php', function ($s) {
    if (str_contains($s, 'Validasi gagal.')) return $s;
    $add = <<<'PHP'

        $exceptions->render(function (\Illuminate\Validation\ValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['success' => false, 'message' => 'Validasi gagal.', 'errors' => $e->errors()], 422);
            }
        });
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
            }
        });
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['success' => false, 'message' => 'Resource tidak ditemukan.'], 404);
            }
        });
        $exceptions->render(function (\Throwable $e, Request $request) {
            if ($request->is('api/*')
                && ! $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface
                && ! $e instanceof \Illuminate\Validation\ValidationException
                && ! $e instanceof \Illuminate\Auth\AuthenticationException) {
                report($e);
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan pada server.'], 500);
            }
        });
PHP;
    return preg_replace('/(shouldRenderJsonWhen\(.*?\n\s*\);)/s', "$1\n" . $add, $s, 1) ?: $s;
});

// 4. Rate limit login/register
patch('routes/api.php', function ($s) {
    if (str_contains($s, 'throttle:5,1')) return $s;
    $s = str_replace("'register']);", "'register'])->middleware('throttle:10,1');", $s);
    return str_replace("'login']);", "'login'])->middleware('throttle:5,1');", $s);
});

// 3. Validasi tanggal pada update shipment
patch('app/Http/Controllers/Api/CargoTraceApiController.php', function ($s) {
    if (str_contains($s, 'Expected arrival tidak boleh lebih awal')) return $s;
    $add = <<<'PHP'
        $departure = array_key_exists('expected_departure', $data) ? $data['expected_departure'] : $shipment->expected_departure;
        $arrival = array_key_exists('expected_arrival', $data) ? $data['expected_arrival'] : $shipment->expected_arrival;
        if ($departure && $arrival && \Carbon\Carbon::parse($arrival)->lt(\Carbon\Carbon::parse($departure))) {
            throw ValidationException::withMessages(['expected_arrival' => 'Expected arrival tidak boleh lebih awal dari expected departure.']);
        }
PHP;
    return str_replace("        \$originId = \$data['origin_id'] ?? \$shipment->origin_id;", $add . "\n        \$originId = \$data['origin_id'] ?? \$shipment->origin_id;", $s);
});

// 1. APP_DEBUG di .env.example
patch('.env.example', fn ($s) => preg_replace('/^APP_DEBUG=true/m', 'APP_DEBUG=false', $s));


// ---- 5. Threshold delay configurable ----
if (!is_file('config/cargotrace.php')) {
    file_put_contents('config/cargotrace.php', <<<'PHP'
<?php

return [
    // Batas atas severity LOW (jam). Batas MEDIUM->HIGH mengikuti system_settings.delay_threshold_hours.
    'low_max_hours' => (int) env('CARGOTRACE_LOW_MAX_HOURS', 6),
];
PHP
    . "\n");
    echo "OK: config/cargotrace.php dibuat\n";
}
patch('app/Services/EtaService.php', function ($s) {
    if (str_contains($s, 'low_max_hours')) return $s;
    $s = preg_replace('/public function severityForDelayHours\(float \$delayHours\): string\s*\{.*?\n    \}\n/s', <<<'PHP'
public function severityForDelayHours(float $delayHours, int $lowMaxHours = 6, int $highThresholdHours = 24): string
    {
        return match (true) {
            $delayHours <= 0 => 'ON_TIME',
            $delayHours <= $lowMaxHours => 'LOW',
            $delayHours <= $highThresholdHours => 'MEDIUM',
            default => 'HIGH',
        };
    }

PHP, $s, 1);
    $s = str_replace(
        "        \$severity = \$this->severityForDelayHours(\$delayHours);\n        \$thresholdHours = (int) (SystemSetting::query()->value('delay_threshold_hours') ?? 24);\n",
        "        \$thresholdHours = (int) (SystemSetting::query()->value('delay_threshold_hours') ?? 24);\n        \$lowMaxHours = (int) config('cargotrace.low_max_hours', 6);\n        \$severity = \$this->severityForDelayHours(\$delayHours, \$lowMaxHours, \$thresholdHours);\n",
        $s);
    return $s;
});

// ---- 7. Validasi kecil + token expiry ----
patch('app/Http/Controllers/Api/CargoTraceApiController.php', function ($s) {
    $s = str_replace("'event_time' => ['required', 'date'],", "'event_time' => ['required', 'date', 'before_or_equal:now'],", $s);
    $s = str_replace("'latitude' => ['nullable', 'numeric', 'between:-90,90'],\n            'longitude' => ['nullable', 'numeric', 'between:-180,180'], 'description'", "'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],\n            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'], 'description'", $s);
    return $s;
});
patch('config/sanctum.php', fn ($s) => str_replace("'expiration' => null,", "'expiration' => (int) env('SANCTUM_EXPIRATION', 1440),", $s));
patch('.env.example', function ($s) {
    if (str_contains($s, 'CARGOTRACE_LOW_MAX_HOURS')) return $s;
    return rtrim($s) . "\n\nCARGOTRACE_LOW_MAX_HOURS=6\nSANCTUM_EXPIRATION=1440\n";
});

// ---- 6. Automated tests tambahan ----
$testFile = 'tests/Feature/CargoTraceApiExtendedTest.php';
if (!is_file($testFile)) {
    file_put_contents($testFile, <<<'PHP'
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
PHP
    . "\n");
    echo "OK: $testFile dibuat\n";
}

echo "\nSelesai. Jalankan: php artisan config:clear ; php artisan route:clear ; php artisan test\n";

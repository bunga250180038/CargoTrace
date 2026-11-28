<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Models\User;
use App\Services\EtaService;
use App\Services\TrackingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CargoTraceApiController extends Controller
{
    private function fail(string $message, int $status = 403)
    {
        return response()->json(['success' => false, 'message' => $message], $status);
    }

    private function canOperate(Request $request): bool
    {
        return in_array($request->user()?->role, ['ADMIN', 'OPERATOR'], true);
    }

    private function visibleShipments(Request $request)
    {
        $query = Shipment::query()->with(['customer:id,name,email', 'carrier', 'origin', 'destination', 'items']);
        if ($request->user()->role === 'CUSTOMER') {
            $query->where('customer_id', $request->user()->id);
        }
        return $query;
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        $user = User::create([...$data, 'role' => 'CUSTOMER']);
        return response()->json([
            'success' => true,
            'message' => 'Akun customer berhasil dibuat.',
            'data' => ['user' => $user, 'token' => $user->createToken('cargotrace-api')->plainTextToken],
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return $this->fail('Email atau password tidak sesuai.', 401);
        }
        return response()->json(['success' => true, 'data' => [
            'user' => $user,
            'token' => $user->createToken('cargotrace-api')->plainTextToken,
        ]]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();
        return response()->json(['success' => true, 'message' => 'Token berhasil dicabut.']);
    }

    public function user(Request $request)
    {
        return response()->json(['success' => true, 'data' => $request->user()]);
    }

    public function shipments(Request $request)
    {
        $request->validate([
            'status' => ['nullable', Rule::in(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'])],
            'carrier_id' => ['nullable', 'integer', 'exists:carriers,id'],
            'origin_id' => ['nullable', 'integer', 'exists:locations,id'],
            'destination_id' => ['nullable', 'integer', 'exists:locations,id'],
            'search' => ['nullable', 'string', 'max:100'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'delayed' => ['nullable', 'boolean'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = $this->visibleShipments($request)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('carrier_id'), fn ($q) => $q->where('carrier_id', $request->integer('carrier_id')))
            ->when($request->filled('origin_id'), fn ($q) => $q->where('origin_id', $request->integer('origin_id')))
            ->when($request->filled('destination_id'), fn ($q) => $q->where('destination_id', $request->integer('destination_id')))
            ->when($request->filled('search'), fn ($q) => $q->where('shipment_number', 'like', '%'.$request->input('search').'%'))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('expected_arrival', '>=', $request->input('date_from')))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('expected_arrival', '<=', $request->input('date_to')));

        if ($request->has('delayed') && $request->input('delayed') !== '') {
            if ($request->boolean('delayed')) {
                $query->whereNotNull('estimated_arrival')
                    ->whereNotNull('expected_arrival')
                    ->whereColumn('estimated_arrival', '>', 'expected_arrival');
            } else {
                $query->whereNotNull('estimated_arrival')
                    ->whereNotNull('expected_arrival')
                    ->whereColumn('estimated_arrival', '<=', 'expected_arrival');
            }
        }

        $query->latest();

        return response()->json([
            'success' => true,
            'data' => $query->paginate(min(max($request->integer('per_page', 10), 1), 100)),
        ]);
    }

    public function storeShipment(Request $request)
    {
        if (!$this->canOperate($request)) return $this->fail('Hanya admin/operator yang dapat membuat shipment.');
        $data = $request->validate([
            'shipment_number' => ['required', 'string', 'max:100', 'unique:shipments,shipment_number'],
            'customer_id' => ['required', 'exists:users,id'],
            'carrier_id' => ['required', 'exists:carriers,id'],
            'origin_id' => ['required', 'exists:locations,id', 'different:destination_id'],
            'destination_id' => ['required', 'exists:locations,id'],
            'cargo_type' => ['required', 'string', 'max:150'],
            'weight' => ['nullable', 'numeric', 'min:0'], 'volume' => ['nullable', 'numeric', 'min:0'],
            'expected_departure' => ['nullable', 'date'],
            'expected_arrival' => ['nullable', 'date', 'after_or_equal:expected_departure'],
            'estimated_arrival' => ['nullable', 'date'],
        ]);
        $shipment = Shipment::create($data + ['status' => 'CREATED']);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'API_CREATE_SHIPMENT', 'entity_type' => Shipment::class, 'entity_id' => $shipment->id, 'description' => 'API created '.$shipment->shipment_number, 'new_values' => $shipment->toArray(), 'ip_address' => $request->ip()]);
        return response()->json(['success' => true, 'data' => $shipment->load(['carrier', 'origin', 'destination'])], 201);
    }

    public function showShipment(Request $request, Shipment $shipment)
    {
        if ($request->user()->role === 'CUSTOMER' && $shipment->customer_id !== $request->user()->id) return $this->fail('Shipment tidak ditemukan.', 404);
        return response()->json(['success' => true, 'data' => $shipment->load(['customer:id,name,email', 'carrier', 'origin', 'destination', 'trackingEvents.location', 'exceptions', 'items'])]);
    }

    public function updateShipment(Request $request, Shipment $shipment)
    {
        if (!$this->canOperate($request)) return $this->fail('Hanya admin/operator yang dapat mengubah shipment.');
        $data = $request->validate([
            'shipment_number' => ['sometimes', 'required', 'string', 'max:100', Rule::unique('shipments')->ignore($shipment->id)],
            'customer_id' => ['sometimes', 'required', 'exists:users,id'], 'carrier_id' => ['sometimes', 'required', 'exists:carriers,id'],
            'origin_id' => ['sometimes', 'required', 'exists:locations,id'], 'destination_id' => ['sometimes', 'required', 'exists:locations,id'],
            'cargo_type' => ['sometimes', 'required', 'string', 'max:150'], 'weight' => ['nullable', 'numeric', 'min:0'], 'volume' => ['nullable', 'numeric', 'min:0'],
            'expected_departure' => ['nullable', 'date'], 'expected_arrival' => ['nullable', 'date'], 'estimated_arrival' => ['nullable', 'date'],
        ]);
        $departure = array_key_exists('expected_departure', $data) ? $data['expected_departure'] : $shipment->expected_departure;
        $arrival = array_key_exists('expected_arrival', $data) ? $data['expected_arrival'] : $shipment->expected_arrival;
        if ($departure && $arrival && \Carbon\Carbon::parse($arrival)->lt(\Carbon\Carbon::parse($departure))) {
            throw ValidationException::withMessages(['expected_arrival' => 'Expected arrival tidak boleh lebih awal dari expected departure.']);
        }
        $originId = $data['origin_id'] ?? $shipment->origin_id;
        $destinationId = $data['destination_id'] ?? $shipment->destination_id;

        if ((string) $originId === (string) $destinationId) {
            throw ValidationException::withMessages([
                'destination_id' => 'Origin dan destination harus berbeda.',
            ]);
        }
        $old = $shipment->getOriginal();
        $shipment->update($data);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'API_UPDATE_SHIPMENT', 'entity_type' => Shipment::class, 'entity_id' => $shipment->id, 'description' => 'API updated '.$shipment->shipment_number, 'old_values' => $old, 'new_values' => $shipment->fresh()->toArray(), 'ip_address' => $request->ip()]);
        return response()->json(['success' => true, 'data' => $shipment->fresh()->load(['carrier', 'origin', 'destination'])]);
    }

    public function deleteShipment(Request $request, Shipment $shipment)
    {
        if ($request->user()->role !== 'ADMIN') return $this->fail('Hanya admin yang dapat menghapus shipment.');
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'API_DELETE_SHIPMENT', 'entity_type' => Shipment::class, 'entity_id' => $shipment->id, 'description' => 'API deleted '.$shipment->shipment_number, 'old_values' => $shipment->toArray(), 'ip_address' => $request->ip()]);
        $shipment->delete();
        return response()->json(['success' => true, 'message' => 'Shipment berhasil dihapus.']);
    }

    public function tracking(Shipment $shipment, Request $request)
    {
        if ($request->user()->role === 'CUSTOMER' && $shipment->customer_id !== $request->user()->id) return $this->fail('Shipment tidak ditemukan.', 404);
        return response()->json(['success' => true, 'data' => $shipment->trackingEvents()->with(['location', 'creator:id,name'])->orderBy('event_time')->paginate(25)]);
    }

    public function addTracking(Request $request, Shipment $shipment, TrackingService $trackingService)
    {
        if (!$this->canOperate($request)) return $this->fail('Hanya admin/operator yang dapat menambah tracking.');
        $data = $request->validate([
            'status' => ['required', Rule::in(['BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'])],
            'event_type' => ['nullable', 'string', 'max:100'], 'event_time' => ['required', 'date', 'before_or_equal:now'],
            'location_id' => ['nullable', 'exists:locations,id'], 'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'], 'description' => ['nullable', 'string', 'max:2000'],
        ]);
        $data['created_by'] = $request->user()->id;
        $oldStatus = $shipment->status;
        $event = $trackingService->addEvent($shipment, $data);
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'API_CREATE_TRACKING_EVENT',
            'entity_type' => Shipment::class,
            'entity_id' => $shipment->id,
            'description' => 'API added tracking event '.$event->status.' for '.$shipment->shipment_number,
            'old_values' => ['status' => $oldStatus],
            'new_values' => $event->toArray(),
            'ip_address' => $request->ip(),
        ]);
        Notification::create([
            'user_id' => $shipment->customer_id,
            'shipment_id' => $shipment->id,
            'title' => 'Shipment tracking updated',
            'message' => 'Status shipment '.$shipment->shipment_number.' berubah menjadi '.$event->status.'.',
            'type' => 'INFO',
        ]);
        return response()->json(['success' => true, 'data' => $event->load('location')], 201);
    }

    public function carriers(Request $request)
    {
        return response()->json(['success' => true, 'data' => Carrier::query()->orderBy('name')->paginate(25)]);
    }

    public function storeCarrier(Request $request)
    {
        if ($request->user()->role !== 'ADMIN') return $this->fail('Hanya admin yang dapat menambah carrier.');
        $data = $request->validate(['name' => ['required','string','max:150'], 'code' => ['required','string','max:30','unique:carriers,code'], 'contact_email' => ['nullable','email'], 'phone' => ['nullable','string','max:40'], 'service_type' => ['required','string','max:50'], 'is_active' => ['sometimes','boolean']]);
        $carrier = Carrier::create($data);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'API_CREATE_CARRIER', 'entity_type' => Carrier::class, 'entity_id' => $carrier->id, 'description' => 'API created carrier '.$carrier->name, 'new_values' => $carrier->toArray(), 'ip_address' => $request->ip()]);
        return response()->json(['success' => true, 'data' => $carrier], 201);
    }

    public function locations(Request $request)
    {
        return response()->json(['success' => true, 'data' => Location::query()->orderBy('name')->paginate(25)]);
    }

    public function storeLocation(Request $request)
    {
        if ($request->user()->role !== 'ADMIN') return $this->fail('Hanya admin yang dapat menambah lokasi.');
        $data = $request->validate(['name' => ['required','string','max:150'], 'code' => ['required','string','max:30','unique:locations,code'], 'type' => ['required','string','max:40'], 'city' => ['required','string','max:100'], 'country' => ['required','string','max:100'], 'address' => ['nullable','string'], 'latitude' => ['nullable','numeric','between:-90,90'], 'longitude' => ['nullable','numeric','between:-180,180'], 'is_active' => ['sometimes','boolean']]);
        $location = Location::create($data);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'API_CREATE_LOCATION', 'entity_type' => Location::class, 'entity_id' => $location->id, 'description' => 'API created location '.$location->name, 'new_values' => $location->toArray(), 'ip_address' => $request->ip()]);
        return response()->json(['success' => true, 'data' => $location], 201);
    }

    public function exceptions(Request $request, Shipment $shipment)
    {
        if ($request->user()->role === 'CUSTOMER' && $shipment->customer_id !== $request->user()->id) return $this->fail('Shipment tidak ditemukan.', 404);
        return response()->json(['success' => true, 'data' => $shipment->exceptions()->with('creator:id,name')->latest('detected_at')->paginate(25)]);
    }

    public function storeException(Request $request, Shipment $shipment)
    {
        if (!$this->canOperate($request)) return $this->fail('Hanya admin/operator yang dapat membuat exception.');
        $data = $request->validate(['exception_type' => ['required', Rule::in(['CUSTOMS_HOLD','WEATHER_DELAY','PORT_CONGESTION','DAMAGED','MISROUTED','DOCUMENTATION_ISSUE'])], 'severity' => ['required', Rule::in(['LOW','MEDIUM','HIGH'])], 'description' => ['required','string','max:2000'], 'detected_at' => ['required','date']]);
        $exception = $shipment->exceptions()->create($data + ['status' => 'OPEN', 'created_by' => $request->user()->id]);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'API_CREATE_EXCEPTION', 'entity_type' => ShipmentException::class, 'entity_id' => $exception->id, 'description' => 'API created exception '.$exception->exception_type.' for '.$shipment->shipment_number, 'new_values' => $exception->toArray(), 'ip_address' => $request->ip()]);
        Notification::create(['user_id' => $shipment->customer_id, 'shipment_id' => $shipment->id, 'title' => 'Shipment exception', 'message' => 'Terdapat exception '.$exception->exception_type.' pada '.$shipment->shipment_number, 'type' => 'EXCEPTION']);
        return response()->json(['success' => true, 'data' => $exception], 201);
    }

    public function updateException(Request $request, ShipmentException $exception)
    {
        if (!$this->canOperate($request)) return $this->fail('Hanya admin/operator yang dapat memperbarui exception.');
        $data = $request->validate(['status' => ['required', Rule::in(['OPEN','INVESTIGATING','RESOLVED'])], 'severity' => ['sometimes', Rule::in(['LOW','MEDIUM','HIGH'])], 'description' => ['sometimes','nullable','string','max:2000']]);
        $oldValues = $exception->getOriginal();
        if (($data['status'] ?? null) === 'RESOLVED') $data['resolved_at'] = now();
        elseif (($data['status'] ?? null) !== 'RESOLVED') $data['resolved_at'] = null;
        $exception->update($data);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'API_UPDATE_EXCEPTION', 'entity_type' => ShipmentException::class, 'entity_id' => $exception->id, 'description' => 'API updated exception '.$exception->exception_type, 'old_values' => $oldValues, 'new_values' => $exception->fresh()->toArray(), 'ip_address' => $request->ip()]);
        return response()->json(['success' => true, 'data' => $exception->fresh()]);
    }

    public function eta(Request $request, Shipment $shipment, EtaService $etaService)
    {
        if ($request->user()->role === 'CUSTOMER' && $shipment->customer_id !== $request->user()->id) return $this->fail('Shipment tidak ditemukan.', 404);
        return response()->json(['success' => true, 'data' => $etaService->analyze($shipment)]);
    }
}

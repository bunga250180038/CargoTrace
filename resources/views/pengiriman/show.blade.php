<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail {{ $pengiriman->shipment_number }} | CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>#shipment-map{height:360px;border-radius:16px;z-index:1}</style>
    <link rel="stylesheet" href="{{ asset('css/cargotrace-theme.css') }}?v={{ filemtime(public_path('css/cargotrace-theme.css')) }}">
</head>
<body class="min-h-screen bg-[#F3F6FC] text-slate-800">
@include('partials.app-sidebar', ['active' => 'pengiriman'])

<div class="max-w-7xl mx-auto px-5 pt-5">
    <div class="rounded-xl border border-sky-100 bg-sky-50 px-5 py-4">
        <p class="text-xs font-semibold uppercase tracking-wide text-sky-700">Harga Pengiriman</p>
        <p class="mt-1 text-2xl font-extrabold text-slate-900">@money($pengiriman->shipping_price, $pengiriman->currency_code ?? 'IDR')</p>
    </div>
</div>

<div class="mx-auto max-w-6xl p-5 md:p-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('pengiriman.index') }}" class="text-sm text-sky-800 hover:underline">← Kembali ke daftar pengiriman</a>
            <h1 class="mt-3 text-3xl font-bold">{{ $pengiriman->shipment_number }}</h1>
            <p class="mt-1 text-slate-500">Detail shipment dan riwayat perjalanan</p>
        </div>
        @if(in_array(auth()->user()->role, ['ADMIN','OPERATOR'], true))
            <a href="{{ route('pengiriman.edit', $pengiriman) }}" class="rounded-xl bg-[#111827] px-5 py-3 font-semibold text-white">Edit Shipment</a>
        @endif
    </div>

    <div class="grid gap-5 lg:grid-cols-3">
        <section class="rounded-2xl bg-white p-6 shadow-sm lg:col-span-2">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-bold">Informasi Pengiriman</h2>
                <span class="rounded-full bg-sky-100 px-4 py-2 text-sm font-bold text-slate-900">{{ $pengiriman->status }}</span>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><p class="text-sm text-slate-500">Customer</p><p class="font-semibold">{{ $pengiriman->customer?->name ?? '-' }}</p></div>
                <div><p class="text-sm text-slate-500">Carrier</p><p class="font-semibold">{{ $pengiriman->carrier?->name ?? '-' }}</p></div>
                <div><p class="text-sm text-slate-500">Cargo type</p><p class="font-semibold">{{ $pengiriman->cargo_type }}</p></div>
                <div><p class="text-sm text-slate-500">Weight / Volume</p><p class="font-semibold">{{ $pengiriman->weight ?? '-' }} kg / {{ $pengiriman->volume ?? '-' }} m³</p></div>
                <div><p class="text-sm text-slate-500">Origin</p><p class="font-semibold">{{ $pengiriman->origin?->name }} — {{ $pengiriman->origin?->city }}, {{ $pengiriman->origin?->country }}</p></div>
                <div><p class="text-sm text-slate-500">Destination</p><p class="font-semibold">{{ $pengiriman->destination?->name }} — {{ $pengiriman->destination?->city }}, {{ $pengiriman->destination?->country }}</p></div>
                <div><p class="text-sm text-slate-500">Expected arrival</p><p class="font-semibold">{{ $pengiriman->expected_arrival?->format('d M Y H:i') ?? '-' }}</p></div>
                <div><p class="text-sm text-slate-500">Estimated arrival (ETA)</p><p class="font-semibold">{{ $pengiriman->estimated_arrival?->format('d M Y H:i') ?? '-' }}</p></div>
            </div>
        </section>

        <section class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-bold">Analisis ETA & Delay</h2>
            @if($etaAnalysis['available'])
                <div class="mb-3 inline-flex rounded-full px-3 py-1 text-sm font-bold {{ $etaAnalysis['delayed'] ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">{{ $etaAnalysis['severity'] }}</div>
                <p class="text-3xl font-bold">{{ number_format($etaAnalysis['delay_hours'], 2) }} <span class="text-base font-medium">jam</span></p>
                <p class="mt-2 text-sm text-slate-600">{{ $etaAnalysis['reason'] }}</p>
                @if($etaAnalysis['threshold_exceeded'])
                    <p class="mt-3 rounded-lg bg-red-50 p-3 text-sm font-semibold text-red-700">Melewati ambang keterlambatan sistem: {{ $etaAnalysis['threshold_hours'] }} jam.</p>
                @else
                    <p class="mt-3 text-xs text-slate-500">Ambang keterlambatan sistem: {{ $etaAnalysis['threshold_hours'] }} jam.</p>
                @endif
                <div class="mt-4 space-y-2 text-sm"><p>Expected: <strong>{{ $pengiriman->expected_arrival?->format('d M Y H:i') }}</strong></p><p>ETA: <strong>{{ $pengiriman->estimated_arrival?->format('d M Y H:i') }}</strong></p></div>
            @else
                <p class="rounded-xl bg-[#F3F6FC] p-4 text-sm text-slate-600">{{ $etaAnalysis['reason'] }}</p>
            @endif
            <p class="mt-4 text-xs text-slate-400">Rule: 0–6 jam LOW, lebih dari 6–24 jam MEDIUM, lebih dari 24 jam HIGH.</p>
        </section>
    </div>

    <section class="mt-5 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-bold">Peta Rute & Tracking</h2>
        <div id="shipment-map" aria-label="Peta rute shipment"></div>
        <p class="mt-2 text-xs text-slate-400">Map tiles © OpenStreetMap contributors.</p>
    </section>

    <section class="mt-5 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="mb-5 text-lg font-bold">Riwayat Pelacakan</h2>
        @forelse($pengiriman->trackingEvents->sortBy('event_time') as $event)
            <div class="relative border-l-2 border-sky-200 pb-6 pl-5 last:pb-0">
                <span class="absolute -left-[7px] top-1 h-3 w-3 rounded-full bg-[#0284C7]"></span>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="font-bold">{{ $event->status ?? $event->event_type }}</p>
                    <time class="text-sm text-slate-500">{{ $event->event_time?->format('d M Y H:i') }}</time>
                </div>
                <p class="mt-1 text-sm text-slate-600">{{ $event->location?->name ?? 'Lokasi tidak dicantumkan' }} — {{ $event->description }}</p>
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada tracking event untuk shipment ini.</p>
        @endforelse
    </section>

    <section class="mt-5 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-bold">Shipment Items</h2>
        @forelse($pengiriman->items as $item)
            <div class="mb-3 flex flex-wrap justify-between gap-2 rounded-xl border border-slate-200 p-4 last:mb-0">
                <div><strong>{{ $item->item_name }}</strong><p class="text-sm text-slate-500">SKU: {{ $item->sku ?? '-' }}</p></div>
                <div class="text-right text-sm"><p>Qty: <strong>{{ $item->quantity }}</strong></p><p class="text-slate-500">{{ $item->unit_weight ?? '-' }} kg/unit</p></div>
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada rincian barang untuk shipment ini.</p>
        @endforelse
    </section>

    <section class="mt-5 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-bold">Exceptions</h2>
        @forelse($pengiriman->exceptions->sortByDesc('detected_at') as $exception)
            <div class="mb-3 rounded-xl border border-slate-200 p-4 last:mb-0">
                <div class="flex flex-wrap justify-between gap-2"><strong>{{ $exception->exception_type }}</strong><span class="text-sm">{{ $exception->severity }} · {{ $exception->status }}</span></div>
                <p class="mt-1 text-sm text-slate-600">{{ $exception->description }}</p>
                <p class="mt-1 text-xs text-slate-400">Detected: {{ $exception->detected_at?->format('d M Y H:i') }} @if($exception->resolved_at) · Resolved: {{ $exception->resolved_at->format('d M Y H:i') }} @endif</p>
            </div>
        @empty
            <p class="text-sm text-slate-500">Tidak ada exception untuk shipment ini.</p>
        @endforelse
    </section>
</div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const points = @json($mapPoints);
const map = L.map('shipment-map').setView([0, 0], 2);
const streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19, attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);
const satelliteLayer = L.tileLayer(
    'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
    { maxZoom: 19, attribution: 'Tiles &copy; Esri — Source: Esri, Maxar, Earthstar Geographics' }
);
L.control.layers({ 'Peta Jalan': streetLayer, 'Satelit': satelliteLayer }).addTo(map);
const deliveryIcon = L.divIcon({
    className: 'cargotrace-delivery-marker',
    html: '<span style="display:grid;place-items:center;width:36px;height:36px;border:2px solid white;border-radius:50%;background:#111827;box-shadow:0 2px 9px #0008;font-size:21px;">🚚</span>',
    iconSize: [36, 36], iconAnchor: [18, 18]
});
if (points.length) {
    const line = points.map(p => [p.lat, p.lng]);
    points.forEach(p => L.marker([p.lat, p.lng], { icon: deliveryIcon }).addTo(map).bindPopup(p.label));
    if (line.length > 1) L.polyline(line, { color: '#2563eb', weight: 4 }).addTo(map);
    map.fitBounds(line, { padding: [30, 30] });
}
</script>
</body>
</html>

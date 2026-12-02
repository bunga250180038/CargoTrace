<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelacakan Pengiriman | CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/cargotrace-theme.css') }}?v={{ filemtime(public_path('css/cargotrace-theme.css')) }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>

<body class="bg-[#F3F6FC] text-slate-800">
@include('partials.app-sidebar', ['active' => 'pelacakan'])


<div class="min-h-screen">

    <!-- HEADER -->
    <header class="bg-[#111827] text-white px-6 py-5 shadow-lg">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="bg-[#0EA5E9] w-11 h-11 rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-box text-xl"></i>
                </div>

                <div>
                    <h1 class="text-xl font-bold">CargoTrace</h1>
                    <p class="text-xs text-slate-400">Global Shipment Visibility</p>
                </div>
            </div>

            <a href="{{ route('dashboard') }}"
               class="text-sm text-slate-300 hover:text-white">
                <i class="fa-solid fa-arrow-left mr-2"></i>
                Dashboard
            </a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-5 py-10">

        <!-- JUDUL -->
        <div class="text-center mb-8">
            <p class="text-sky-600 font-semibold text-sm uppercase tracking-widest">
                Shipment Tracking
            </p>

            <h2 class="text-3xl font-bold text-slate-900 mt-2">
                Lacak Pengiriman Anda
            </h2>

            <p class="text-slate-500 mt-2">
                Masukkan nomor resi untuk melihat informasi dan perjalanan kargo.
            </p>
        </div>

        <!-- PESAN BERHASIL -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 mb-6">
                <i class="fa-solid fa-circle-check mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- PESAN ERROR -->
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6">
                <p class="font-semibold mb-2">
                    <i class="fa-solid fa-circle-exclamation mr-2"></i>
                    Data belum berhasil disimpan:
                </p>

                <ul class="list-disc pl-6 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM PENCARIAN -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-8">

            <form action="{{ route('pelacakan.index') }}" method="GET">

                <label class="block text-sm font-semibold mb-2">
                    Nomor Resi Pengiriman
                </label>

                <div class="flex flex-col sm:flex-row gap-3">

                    <div class="relative flex-1">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-4 text-slate-400"></i>

                        <input
                            type="text"
                            name="nomor_resi"
                            value="{{ $nomorResi }}"
                            placeholder="Contoh: CT-2026-001"
                            required
                            class="w-full border border-slate-300 rounded-xl py-3 pl-11 pr-4 outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <button type="submit"
                            class="bg-[#0284C7] hover:bg-[#0284C7] text-white px-8 py-3 rounded-xl font-semibold">
                        <i class="fa-solid fa-location-dot mr-2"></i>
                        Lacak
                    </button>

                </div>
            </form>
        </div>

        @if($nomorResi && !$pengiriman)
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-5">
                <i class="fa-solid fa-circle-exclamation mr-2"></i>
                Nomor resi <strong>{{ $nomorResi }}</strong> tidak ditemukan.
                Periksa kembali nomor resi Anda.
            </div>
        @endif

        @if($pengiriman)

            @php
                $statusLabels = [
                    'CREATED' => 'Dibuat',
                    'BOOKED' => 'Dipesan',
                    'PICKED_UP' => 'Telah Dijemput',
                    'IN_TRANSIT' => 'Dalam Perjalanan',
                    'DELIVERED' => 'Terkirim',
                ];

                $statusColors = [
                    'CREATED' => 'bg-[#F3F6FC] text-slate-700',
                    'BOOKED' => 'bg-sky-100 text-sky-700',
                    'PICKED_UP' => 'bg-indigo-100 text-indigo-700',
                    'IN_TRANSIT' => 'bg-amber-100 text-amber-700',
                    'DELIVERED' => 'bg-green-100 text-green-700',
                ];

                $nextStatuses = [
                    'CREATED' => 'BOOKED',
                    'BOOKED' => 'PICKED_UP',
                    'PICKED_UP' => 'IN_TRANSIT',
                    'IN_TRANSIT' => 'DELIVERED',
                ];

                $nextStatus = $nextStatuses[$pengiriman->status] ?? null;
            @endphp

            <!-- INFORMASI PENGIRIMAN -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">

                <div class="flex flex-col sm:flex-row justify-between gap-4 mb-6">

                    <div>
                        <p class="text-sm text-slate-500">Nomor Resi</p>

                        <h3 class="text-2xl font-bold text-slate-900">
                            {{ $pengiriman->shipment_number }}
                        </h3>
                    </div>

                    <div>
                        <span class="text-xs text-slate-500 block mb-2">
                            Status Pengiriman
                        </span>

                        <span class="inline-block px-4 py-2 rounded-full text-sm font-bold
                            {{ $statusColors[$pengiriman->status] ?? 'bg-[#F3F6FC] text-slate-700' }}">
                            {{ $statusLabels[$pengiriman->status] ?? $pengiriman->status }}
                        </span>
                    </div>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-slate-100 pt-6">

                    <div>
                        <p class="text-xs text-slate-400 uppercase mb-2">
                            Asal Pengiriman
                        </p>

                        <div class="flex gap-3">
                            <i class="fa-solid fa-location-dot text-sky-600 mt-1"></i>

                            <div>
                                <p class="font-semibold">
                                    {{ $pengiriman->origin->name ?? '-' }}
                                </p>

                                <p class="text-sm text-slate-500">
                                    {{ $pengiriman->origin->city ?? '-' }},
                                    {{ $pengiriman->origin->country ?? '' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 uppercase mb-2">
                            Tujuan Pengiriman
                        </p>

                        <div class="flex gap-3">
                            <i class="fa-solid fa-flag-checkered text-green-600 mt-1"></i>

                            <div>
                                <p class="font-semibold">
                                    {{ $pengiriman->destination->name ?? '-' }}
                                </p>

                                <p class="text-sm text-slate-500">
                                    {{ $pengiriman->destination->city ?? '-' }},
                                    {{ $pengiriman->destination->country ?? '' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 uppercase mb-1">
                            Perusahaan Pengiriman
                        </p>

                        <p class="font-medium">
                            {{ $pengiriman->carrier->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 uppercase mb-1">
                            Jenis Kargo
                        </p>

                        <p class="font-medium">
                            {{ $pengiriman->cargo_type }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 uppercase mb-1">
                            Berat
                        </p>

                        <p class="font-medium">
                            {{ $pengiriman->weight ?? '-' }} kg
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 uppercase mb-1">
                            Estimasi Tiba
                        </p>

                        <p class="font-medium">
                            {{ $pengiriman->expected_arrival
                                ? $pengiriman->expected_arrival->format('d M Y, H:i')
                                : '-' }}
                        </p>
                    </div>

                </div>
            </div>


            <!-- FORM TAMBAH RIWAYAT -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">

                <div class="mb-6">
                    <h3 class="text-lg font-bold text-slate-900">
                        <i class="fa-solid fa-plus-circle text-sky-600 mr-2"></i>
                        Tambah Riwayat Perjalanan
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Masukkan aktivitas terbaru pengiriman ini.
                    </p>
                </div>

                @if($nextStatus)

                    <form action="{{ route('pelacakan.store') }}" method="POST">

                        @csrf

                        <input type="hidden"
                               name="shipment_id"
                               value="{{ $pengiriman->id }}">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <!-- STATUS -->
                            <div>
                                <label class="block text-sm font-semibold mb-2">
                                    Status Berikutnya
                                </label>

                                <select name="status" required
                                        class="w-full border border-slate-300 rounded-xl p-3 outline-none focus:ring-2 focus:ring-blue-500">

                                    <option value="{{ $nextStatus }}">
                                        {{ $statusLabels[$nextStatus] }}
                                    </option>

                                </select>

                                <p class="text-xs text-slate-400 mt-1">
                                    Status harus mengikuti urutan perjalanan.
                                </p>
                            </div>

                            <!-- WAKTU -->
                            <div>
                                <label class="block text-sm font-semibold mb-2">
                                    Tanggal dan Waktu
                                </label>

                                <input
                                    type="datetime-local"
                                    name="event_time"
                                    value="{{ now()->format('Y-m-d\TH:i') }}"
                                    max="{{ now()->format('Y-m-d\TH:i') }}"
                                    required
                                    class="w-full border border-slate-300 rounded-xl p-3 outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <!-- LOKASI -->
                            <div>
                                <label class="block text-sm font-semibold mb-2">
                                    Lokasi Kejadian
                                </label>

                                <select name="location_id"
                                        class="w-full border border-slate-300 rounded-xl p-3 outline-none focus:ring-2 focus:ring-blue-500">

                                    <option value="">
                                        Pilih lokasi
                                    </option>

                                    @foreach($daftarLokasi as $lokasi)
                                        <option value="{{ $lokasi->id }}">
                                            {{ $lokasi->name }} - {{ $lokasi->city }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <!-- JENIS AKTIVITAS -->
                            <div>
                                <label class="block text-sm font-semibold mb-2">
                                    Jenis Aktivitas
                                </label>

                                <input
                                    type="text"
                                    name="event_type"
                                    value="{{ $nextStatus }}"
                                    maxlength="100"
                                    placeholder="Contoh: Shipment Departed"
                                    class="w-full border border-slate-300 rounded-xl p-3 outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <!-- LATITUDE -->
                            <div>
                                <label class="block text-sm font-semibold mb-2">
                                    Latitude (Opsional)
                                </label>

                                <input
                                    type="number"
                                    step="any"
                                    name="latitude"
                                    min="-90"
                                    max="90"
                                    placeholder="Contoh: -6.1040"
                                    class="w-full border border-slate-300 rounded-xl p-3 outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <!-- LONGITUDE -->
                            <div>
                                <label class="block text-sm font-semibold mb-2">
                                    Longitude (Opsional)
                                </label>

                                <input
                                    type="number"
                                    step="any"
                                    name="longitude"
                                    min="-180"
                                    max="180"
                                    placeholder="Contoh: 106.8800"
                                    class="w-full border border-slate-300 rounded-xl p-3 outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <!-- KETERANGAN -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold mb-2">
                                    Keterangan Perjalanan
                                </label>

                                <textarea
                                    name="description"
                                    rows="3"
                                    maxlength="1000"
                                    placeholder="Masukkan keterangan aktivitas pengiriman..."
                                    class="w-full border border-slate-300 rounded-xl p-3 outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            </div>

                        </div>

                        <div class="flex justify-end mt-6">

                            <button type="submit"
                                    class="bg-[#0284C7] hover:bg-[#0284C7] text-white px-6 py-3 rounded-xl font-semibold">
                                <i class="fa-solid fa-floppy-disk mr-2"></i>
                                Simpan Riwayat
                            </button>

                        </div>

                    </form>

                @else

                    <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-5">
                        <i class="fa-solid fa-circle-check mr-2"></i>
                        Pengiriman ini sudah selesai. Tidak ada perubahan status berikutnya.
                    </div>

                @endif

            </div>


            <!-- PETA POSISI PAKET -->
            @php
                $petaTitik = function ($lat, $lng, $nama, $jenis, $waktu = null, $status = null) {
                    if (!is_numeric($lat) || !is_numeric($lng)) return null;
                    return ['lat' => (float) $lat, 'lng' => (float) $lng, 'name' => $nama, 'type' => $jenis, 'time' => $waktu, 'status' => $status];
                };
                $petaData = ['points' => [], 'mode' => $pengiriman->carrier->service_type ?? '', 'number' => $pengiriman->shipment_number];
                if ($pengiriman->origin) {
                    $petaData['points'][] = $petaTitik($pengiriman->origin->latitude, $pengiriman->origin->longitude, $pengiriman->origin->name, 'origin');
                }
                foreach ($pengiriman->trackingEvents->sortBy('event_time') as $ev) {
                    $petaData['points'][] = $petaTitik(
                        $ev->latitude ?? $ev->location?->latitude,
                        $ev->longitude ?? $ev->location?->longitude,
                        $ev->location?->name ?? 'Lokasi tracking', 'event',
                        optional($ev->event_time)->format('d M Y H:i'), $ev->status
                    );
                }
                if ($pengiriman->destination) {
                    $petaData['points'][] = $petaTitik($pengiriman->destination->latitude, $pengiriman->destination->longitude, $pengiriman->destination->name, 'destination');
                }
                $petaData['points'] = array_values(array_filter($petaData['points']));
            @endphp
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
                <div class="mb-4">
                    <h3 class="text-lg font-bold text-slate-900">
                        <i class="fa-solid fa-map-location-dot text-sky-600 mr-2"></i>
                        Peta Keberadaan Paket
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Ikon kendaraan menunjukkan posisi terakhir paket. Garis menunjukkan rute dari asal ke tujuan.
                    </p>
                </div>
                @if(count($petaData['points']) > 0)
                    <div id="peta-pelacakan" style="height:420px;border-radius:16px;overflow:hidden;"></div>
                @else
                    <div class="text-sm text-slate-500">Koordinat lokasi belum tersedia untuk pengiriman ini.</div>
                @endif
            </div>

            <!-- RIWAYAT PERJALANAN -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

                <div class="mb-6">
                    <h3 class="text-lg font-bold text-slate-900">
                        <i class="fa-solid fa-clock-rotate-left text-sky-600 mr-2"></i>
                        Riwayat Perjalanan
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Riwayat aktivitas pengiriman berdasarkan data tracking.
                    </p>
                </div>

                @if($pengiriman->trackingEvents->isNotEmpty())

                    <div class="relative ml-3 border-l-2 border-sky-100 space-y-7 pl-7">

                        @foreach($pengiriman->trackingEvents->sortByDesc('event_time') as $event)

                            <div class="relative">

                                <div class="absolute -left-[36px] top-1 w-4 h-4 rounded-full bg-[#0EA5E9] border-4 border-sky-100"></div>

                                <p class="font-bold text-slate-800">
                                    {{ $statusLabels[$event->status] ?? $event->event_type }}
                                </p>

                                <p class="text-sm text-slate-500 mt-1">
                                    {{ $event->event_time?->format('d M Y, H:i') ?? '-' }}
                                </p>

                                @if($event->location)
                                    <p class="text-sm text-sky-700 mt-2">
                                        <i class="fa-solid fa-location-dot mr-1"></i>
                                        {{ $event->location->name }}
                                    </p>
                                @endif

                                @if($event->description)
                                    <p class="text-sm text-slate-600 mt-1">
                                        {{ $event->description }}
                                    </p>
                                @endif

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="text-center py-10">
                        <i class="fa-solid fa-clock text-4xl text-slate-300 mb-3"></i>

                        <p class="font-semibold text-slate-700">
                            Belum Ada Riwayat Perjalanan
                        </p>

                        <p class="text-sm text-slate-500 mt-1">
                            Tambahkan aktivitas perjalanan melalui formulir di atas.
                        </p>
                    </div>

                @endif

            </div>

        @endif

        @if(!$nomorResi)
            <div class="text-center text-sm text-slate-500 mt-8">
                <i class="fa-solid fa-shield-halved mr-1"></i>
                Informasi pelacakan ditampilkan berdasarkan nomor resi yang terdaftar.
            </div>
        @endif

    </main>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    const el = document.getElementById('peta-pelacakan');
    if (!el || typeof L === 'undefined') return;
    const data = @json($petaData ?? ['points' => []]);
    const pts = data.points;
    if (!pts.length) return;

    const map = L.map(el, { scrollWheelZoom: false });
    const road = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' });
    const sat = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19, attribution: 'Tiles &copy; Esri' });
    road.addTo(map);
    L.control.layers({ 'Jalan': road, 'Satelit': sat }).addTo(map);

    const xy = pts.map(p => [p.lat, p.lng]);
    const km = (a, b) => {
        const r = Math.PI / 180, dLa = (b[0]-a[0])*r, dLo = (b[1]-a[1])*r;
        const h = Math.sin(dLa/2)**2 + Math.cos(a[0]*r)*Math.cos(b[0]*r)*Math.sin(dLo/2)**2;
        return 6371 * 2 * Math.asin(Math.sqrt(h));
    };
    const t = String(data.mode || '').toLowerCase();
    const base = /multi/.test(t) ? 'MULTI' : /air|udara|pesawat/.test(t) ? 'AIR' : /sea|laut|kapal|ship/.test(t) ? 'SEA' : /rail|kereta|train/.test(t) ? 'RAIL' : 'LAND';
    const info = {
        AIR:  { e: '✈️', l: 'Udara',  c: '#A78BFA', d: '10 8' },
        SEA:  { e: '🚢', l: 'Laut',   c: '#06B6D4', d: '3 8' },
        RAIL: { e: '🚆', l: 'Kereta', c: '#F59E0B', d: '2 6' },
        LAND: { e: '🚚', l: 'Darat',  c: '#2563EB', d: '9 7' }
    };
    const legs = [];
    for (let i = 0; i < xy.length - 1; i++) {
        legs.push(base === 'MULTI' ? (km(xy[i], xy[i+1]) >= 700 ? 'AIR' : 'LAND') : base);
    }
    const curve = (a, b) => {
        const arch = Math.min(Math.max(Math.hypot(b[0]-a[0], b[1]-a[1]) * 0.16, 0.2), 7.5);
        const c = [(a[0]+b[0])/2 + arch, (a[1]+b[1])/2], out = [];
        for (let i = 0; i <= 36; i++) {
            const s = i/36, m = 1 - s;
            out.push([m*m*a[0] + 2*m*s*c[0] + s*s*b[0], m*m*a[1] + 2*m*s*c[1] + s*s*b[1]]);
        }
        return out;
    };
    legs.forEach((m, i) => {
        const seg = m === 'AIR' ? curve(xy[i], xy[i+1]) : [xy[i], xy[i+1]];
        L.polyline(seg, { color: info[m].c, weight: 9, opacity: .2 }).addTo(map);
        L.polyline(seg, { color: info[m].c, weight: 3.5, dashArray: info[m].d }).addTo(map);
    });

    const label = { origin: 'ASAL', destination: 'TUJUAN', event: 'TRACKING' };
    pts.forEach(p => {
        L.circleMarker([p.lat, p.lng], {
            radius: p.type === 'event' ? 6 : 8, weight: 2, color: '#fff',
            fillColor: p.type === 'destination' ? '#16A34A' : (p.type === 'origin' ? '#0EA5E9' : '#F59E0B'), fillOpacity: 1
        }).addTo(map).bindPopup('<b>' + label[p.type] + '</b><br>' + p.name + (p.time ? '<br>' + p.time : '') + (p.status ? '<br>' + p.status : ''));
    });

    // Posisi paket = titik tracking terakhir; jika belum ada, titik asal.
    let idx = 0;
    pts.forEach((p, i) => { if (p.type === 'event') idx = i; });
    const m = info[legs[Math.min(idx, legs.length - 1)] || base] || info.LAND;
    const icon = L.divIcon({
        className: '',
        html: '<span style="display:block;font-size:30px;line-height:36px;filter:drop-shadow(0 2px 5px rgba(0,0,0,.7));">' + m.e + '</span>',
        iconSize: [36, 36], iconAnchor: [18, 18]
    });
    L.marker(xy[idx], { icon: icon, zIndexOffset: 1000 }).addTo(map)
        .bindPopup('<b>Posisi paket saat ini</b><br>' + data.number + '<br>Moda: ' + m.l + '<br>' + pts[idx].name).openPopup();

    map.fitBounds(xy, { padding: [40, 40], maxZoom: 9 });
})();
</script>

</body>
</html>

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Laporan Pengiriman | CargoTrace</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="{{ asset('css/cargotrace-theme.css') }}?v={{ filemtime(public_path('css/cargotrace-theme.css')) }}">
</head>
<body class="min-h-screen bg-[#0B1220] text-slate-100">
@include('partials.app-sidebar', ['active' => 'laporan'])

<main class="mx-auto max-w-7xl px-4 py-7 md:px-7 md:py-10">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-sky-300 hover:text-white"><i class="fa-solid fa-arrow-left mr-2"></i>Kembali ke Dashboard</a>
        <button onclick="window.print()" class="rounded-xl border border-white/15 bg-white/5 px-4 py-2 text-sm font-semibold hover:bg-white/10"><i class="fa-solid fa-print mr-2"></i>Cetak Laporan</button>
    </div>
    <header class="mt-7 flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-xs font-bold uppercase tracking-[.25em] text-sky-300">CargoTrace Analytics</p><h1 class="mt-2 text-3xl font-extrabold md:text-4xl">Laporan Pengiriman</h1><p class="mt-2 text-sm text-slate-400">Ringkasan operasional, status, biaya, ekspedisi, dan riwayat pengiriman.</p></div>
        <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-300"><i class="fa-regular fa-calendar mr-2 text-sky-300"></i>{{ now()->format('d M Y') }}</div>
    </header>

    <form method="GET" action="{{ route('laporan.index') }}" class="mt-7 grid gap-3 rounded-2xl border border-white/10 bg-white/[.04] p-4 md:grid-cols-[1fr_1fr_auto_auto] md:items-end">
        <div><label class="mb-1 block text-xs font-semibold text-slate-400">Dari tanggal</label><input type="date" name="from" value="{{ $tanggalMulai }}" class="w-full rounded-lg border border-white/10 bg-[#111827] px-3 py-2.5 text-sm text-white"></div>
        <div><label class="mb-1 block text-xs font-semibold text-slate-400">Sampai tanggal</label><input type="date" name="to" value="{{ $tanggalAkhir }}" class="w-full rounded-lg border border-white/10 bg-[#111827] px-3 py-2.5 text-sm text-white"></div>
        <button class="rounded-lg bg-[#38BDF8] px-5 py-2.5 text-sm font-bold text-slate-950 hover:bg-sky-400"><i class="fa-solid fa-filter mr-2"></i>Terapkan</button>
        <a href="{{ route('laporan.index') }}" class="rounded-lg border border-white/15 px-5 py-2.5 text-center text-sm font-semibold text-slate-300 hover:bg-white/10">Reset</a>
    </form>

    <section class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-7">
        @foreach([
            ['Total Pengiriman',$totalPengiriman,'fa-boxes-stacked','sky'],
            ['Terkirim',$terkirim,'fa-circle-check','emerald'],
            ['Dalam Perjalanan',$dalamPerjalanan,'fa-truck-fast','blue'],
            ['Terlambat',$terlambat,'fa-clock','amber'],
            ['Menunggu Proses',$menunggu,'fa-hourglass-half','violet'],
            ['Pengecualian Aktif',$pengecualianAktif,'fa-triangle-exclamation','rose'],
            ['Pengecualian Selesai',$pengecualianSelesai,'fa-shield-check','emerald'],
        ] as [$label,$value,$icon,$tone])
        <div class="rounded-2xl border border-white/10 bg-white/[.05] p-5">
            <div class="flex items-center justify-between"><span class="text-xs font-semibold text-slate-400">{{ $label }}</span><i class="fa-solid {{ $icon }} text-lg text-{{ $tone }}-300"></i></div>
            <p class="mt-3 text-3xl font-extrabold">{{ number_format($value) }}</p>
        </div>
        @endforeach
    </section>

    <section class="mt-6 grid gap-4 xl:grid-cols-2">
        <div class="rounded-2xl border border-white/10 bg-white/[.04] p-5">
            <h2 class="font-bold">Tren Pengiriman Bulanan</h2><p class="mt-1 text-xs text-slate-400">Enam bulan terakhir dalam rentang data terpilih.</p>
            <div class="mt-4 h-64"><canvas id="monthlyChart"></canvas></div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-white/[.04] p-5">
            <h2 class="font-bold">Komposisi Status</h2><p class="mt-1 text-xs text-slate-400">Jumlah pengiriman berdasarkan status terkini.</p>
            <div class="mt-4 h-64"><canvas id="statusChart"></canvas></div>
        </div>
    </section>

    <section class="mt-6 grid gap-4 xl:grid-cols-2">
        <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/[.04]">
            <div class="border-b border-white/10 px-5 py-4"><h2 class="font-bold">Ringkasan Biaya per Mata Uang</h2><p class="mt-1 text-xs text-slate-400">Seluruh biaya dikonversi ke mata uang pilihan pada Pengaturan Sistem.</p></div>
            <div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-white/5 text-xs text-slate-400"><tr><th class="px-5 py-3">Mata Uang</th><th class="px-5 py-3">Pengiriman</th><th class="px-5 py-3">Total Biaya</th></tr></thead><tbody>
            @forelse($perMataUang as $item)<tr class="border-t border-white/10"><td class="px-5 py-3 font-bold text-sky-200">{{ $item->currency_code }}</td><td class="px-5 py-3">{{ number_format($item->total) }}</td><td class="px-5 py-3 font-semibold">@money($item->nilai, $item->currency_code)</td></tr>
            @empty<tr><td colspan="3" class="px-5 py-8 text-center text-slate-400">Belum ada data biaya.</td></tr>@endforelse
            </tbody></table></div>
        </div>
        <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/[.04]">
            <div class="border-b border-white/10 px-5 py-4"><h2 class="font-bold">Performa Ekspedisi</h2><p class="mt-1 text-xs text-slate-400">Jumlah pengiriman per perusahaan kurir.</p></div>
            <div class="divide-y divide-white/10">
            @forelse($carrierSummary as $carrier)
                <div class="flex items-center justify-between gap-4 px-5 py-3"><span class="text-sm text-slate-300">{{ $carrier->carrier_name }}</span><span class="rounded-lg bg-sky-400/10 px-3 py-1 text-sm font-bold text-sky-200">{{ number_format($carrier->total) }} pengiriman</span></div>
            @empty<div class="px-5 py-8 text-center text-sm text-slate-400">Belum ada data ekspedisi.</div>@endforelse
            </div>
        </div>
    </section>

    <section class="mt-6 overflow-hidden rounded-2xl border border-white/10 bg-white/[.04]">
        <div class="border-b border-white/10 px-5 py-4"><h2 class="font-bold">Rincian Pengiriman Terbaru</h2><p class="mt-1 text-xs text-slate-400">Sepuluh data terakhir sesuai rentang dan hak akses akun.</p></div>
        <div class="overflow-x-auto"><table class="w-full min-w-[850px] text-left text-sm">
            <thead class="bg-white/5 text-xs text-slate-400"><tr><th class="px-5 py-3">Nomor</th><th class="px-5 py-3">Pelanggan</th><th class="px-5 py-3">Ekspedisi</th><th class="px-5 py-3">Rute</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Harga</th><th class="px-5 py-3">Dibuat</th></tr></thead>
            <tbody>
            @forelse($pengirimanTerbaru as $shipment)
                <tr class="border-t border-white/10 hover:bg-white/[.03]">
                    <td class="px-5 py-3 font-bold text-sky-200">{{ $shipment->shipment_number }}</td>
                    <td class="px-5 py-3">{{ $shipment->customer?->name ?? '—' }}</td>
                    <td class="px-5 py-3">{{ $shipment->carrier?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-xs text-slate-300">{{ $shipment->origin?->name ?? '—' }} → {{ $shipment->destination?->name ?? '—' }}</td>
                    <td class="px-5 py-3"><span class="rounded-full bg-sky-400/10 px-2.5 py-1 text-xs font-bold text-sky-200">{{ $shipment->status }}</span></td>
                    <td class="px-5 py-3 whitespace-nowrap">@money($shipment->shipping_price, $shipment->currency_code ?? 'IDR')</td>
                    <td class="px-5 py-3 whitespace-nowrap text-xs text-slate-400">{{ $shipment->created_at?->format('d/m/Y') }}</td>
                </tr>
            @empty<tr><td colspan="7" class="px-5 py-10 text-center text-slate-400">Belum ada data pengiriman.</td></tr>@endforelse
            </tbody>
        </table></div>
    </section>
    <footer class="py-8 text-center text-xs text-slate-500">© {{ date('Y') }} CargoTrace · Global Shipment Visibility & Tracking Platform</footer>
</main>
<script>
const monthly = @json($monthlySummary);
const statuses = @json($statusSummary);
new Chart(document.getElementById('monthlyChart'), {
    type:'bar',
    data:{labels:monthly.map(x=>x.periode),datasets:[{label:'Pengiriman',data:monthly.map(x=>Number(x.total)),backgroundColor:'#38BDF8',borderRadius:7,maxBarThickness:34}]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{x:{ticks:{color:'#94A3B8'},grid:{display:false}},y:{beginAtZero:true,ticks:{precision:0,color:'#94A3B8'},grid:{color:'rgba(255,255,255,.08)'}}}}
});
new Chart(document.getElementById('statusChart'), {
    type:'doughnut',
    data:{labels:statuses.map(x=>x.status),datasets:[{data:statuses.map(x=>Number(x.total)),backgroundColor:['#38BDF8','#34D399','#818CF8','#FBBF24','#FB7185','#A78BFA'],borderColor:'#0F172A',borderWidth:3}]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom',labels:{color:'#CBD5E1',padding:15}}}}
});
</script>
</body></html>

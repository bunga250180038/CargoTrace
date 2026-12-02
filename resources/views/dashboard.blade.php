<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }
        body { font-family: Inter,sans-serif; background:#F3F6FC; color:#172554; }
        .sidebar { background:linear-gradient(180deg,#111827 0%,#0B1220 100%); }
        .menu-link { display:flex; align-items:center; gap:13px; padding:12px 14px; border-radius:10px; color:#A9B7CB; font-size:12px; font-weight:500; transition:.2s; }
        .menu-link:hover { color:#fff; background:rgba(255,255,255,.08); }
        .menu-active { color:#38BDF8; background:rgba(66,214,164,.13); font-weight:700; border-left:3px solid #38BDF8; }
        .menu-link i { width:19px; text-align:center; font-size:14px; }
        .panel { background:#fff; border:1px solid #E2E8F0; border-radius:15px; box-shadow:0 3px 12px rgba(20,40,70,.035); }
        .section-title { font-size:14px; font-weight:800; color:#172554; }
        .small-label { color:#8996A8; font-size:10px; }
        .stat-icon { width:43px; height:43px; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
        .soft-input { width:100%; padding:12px 14px; border:1px solid #E1E8F0; border-radius:9px; background:#F8FAFC; outline:none; font-size:12px; color:#172554; }
        .soft-input:focus { border-color:#38BDF8; box-shadow:0 0 0 3px rgba(66,214,164,.12); background:#fff; }
        .mint-button { background:#38BDF8; color:#111827; padding:11px 16px; border-radius:9px; font-size:11px; font-weight:800; transition:.2s; }
        .mint-button:hover { background:#65E4B8; }
        .news-card { border:1px solid #E2E8F0; border-radius:12px; overflow:hidden; background:#fff; transition:.2s; }
        .news-card:hover { transform:translateY(-3px); box-shadow:0 8px 20px rgba(20,40,70,.08); }
        .news-image { width:100%; height:125px; object-fit:cover; background:#E9EEF4; }
        .news-no-image { height:125px; display:flex; justify-content:center; align-items:center; background:#EDF2F7; color:#8996A8; font-size:11px; }
        #map { width:100%; height:290px; border-radius:11px; z-index:1; }

        /* Customer-only premium satellite map: midnight navy + magenta glow. */
        body.customer-map-theme #map {
            height:320px;
            overflow:hidden;
            border:1px solid rgba(192,132,252,.42);
            border-radius:16px;
            background:#090D2B;
            box-shadow:0 0 0 1px rgba(217,70,239,.08), 0 12px 35px rgba(10,8,45,.28), inset 0 0 35px rgba(168,85,247,.12);
        }
        /* Pertahankan warna citra satelit asli; aksen violet hanya pada rute dan marker. */
        body.customer-map-theme #map::after { display:none !important; }
        body.customer-map-theme #map .leaflet-tile-pane { filter:none !important; }
        body.customer-map-theme #map .leaflet-control-layers,
        body.customer-map-theme #map .leaflet-bar a {
            background:rgba(13,17,49,.94); color:#E9D5FF; border-color:rgba(192,132,252,.42);
        }
        body.customer-map-theme #map .leaflet-control-attribution {
            background:rgba(8,11,35,.78); color:#D8B4FE; border-radius:6px 0 0 0;
        }
        body.customer-map-theme #map .leaflet-control-attribution a { color:#F0ABFC; }
        body.customer-map-theme #map .leaflet-control-layers-expanded { padding:9px 11px; border-radius:11px; }
        body.customer-map-theme #map .leaflet-popup-content-wrapper,
        body.customer-map-theme #map .leaflet-popup-tip {
            background:#111536; color:#F5EFFF; border:1px solid rgba(217,70,239,.4);
            box-shadow:0 8px 28px rgba(0,0,0,.38);
        }
        body.customer-map-theme #map .leaflet-popup-content { font-size:11px; line-height:1.65; }
        body.customer-map-theme #map .customer-neon-marker { filter:drop-shadow(0 0 5px #E879F9) drop-shadow(0 0 12px rgba(217,70,239,.85)); }
        body.customer-map-theme #map .customer-neon-route-glow { filter:drop-shadow(0 0 7px rgba(217,70,239,.95)); }
        body.customer-map-theme .customer-map-caption { color:#C4B5FD !important; }
        .status-badge { display:inline-block; padding:5px 9px; border-radius:6px; font-size:9px; font-weight:800; }
        .table-row:hover { background:#F5FAF8; }

        /* Dashboard compact mode: keep key modules visible with less scrolling. */
        .dashboard-compact .panel { border-radius:13px; }
        .dashboard-compact .section-title { font-size:13px; }
        .dashboard-compact .stat-icon { width:39px; height:39px; border-radius:11px; }
        .dashboard-compact .news-feature-image,
        .dashboard-compact .news-feature-placeholder { height:185px; }
        .dashboard-compact .news-side-item { min-height:58px; padding:6px; }
        .dashboard-compact .news-side-image,
        .dashboard-compact .news-side-placeholder { width:78px; height:52px; }
        .dashboard-compact #map { height:250px !important; }
        .dashboard-compact .chart-container,
        .dashboard-compact canvas { max-height:250px; }
        .dashboard-compact section { scroll-margin-top:12px; }

        .weather-box { background:#F3F8F7; border:1px solid #E5F0EC; border-radius:10px; padding:11px; }

        .news-filter { border:1px solid #E2E8F0; background:#fff; color:#718096; padding:8px 13px; border-radius:999px; font-size:10px; font-weight:700; white-space:nowrap; transition:.2s; }
        .news-filter:hover { border-color:#38BDF8; color:#0284C7; }
        .news-filter.active { background:#2563EB; border-color:#2563EB; color:#fff; }
        .news-feature { min-width:0; border-radius:13px; overflow:hidden; position:relative; background:#E9EEF4; height:185px; }
        .news-feature .news-feature-image { width:100%; height:185px; object-fit:cover; display:block; }
        .news-feature-placeholder { height:185px; display:flex; align-items:center; justify-content:center; color:#BFDBFE; background:linear-gradient(135deg,#1E3A8A,#0284C7); }
        .news-feature-overlay { position:absolute; inset:25% 0 0; padding:15px; display:flex; flex-direction:column; justify-content:flex-end; color:#fff; background:linear-gradient(180deg,transparent 0%,rgba(8,20,39,.88) 100%); }
        .news-side { display:flex; flex-direction:column; gap:10px; min-width:0; }
        .news-side-item { display:flex; gap:10px; align-items:center; min-height:65px; padding:7px; border:1px solid #E2E8F0; border-radius:13px; background:#fff; transition:.2s; }
        .news-side-item:hover { border-color:#C9D8E8; box-shadow:0 5px 15px rgba(20,40,70,.06); }
        .news-side-image { width:88px; height:58px; flex-shrink:0; object-fit:cover; border-radius:9px; background:#EDF2F7; }
        .news-side-placeholder { width:88px; height:58px; flex-shrink:0; display:flex; align-items:center; justify-content:center; border-radius:9px; background:linear-gradient(135deg,#1E3A8A,#0284C7); color:#BFDBFE; }
        .news-extra { display:none; }
        .news-extra.show { display:grid; }
        @media(max-width:900px) { .news-layout { grid-template-columns:1fr !important; } .news-feature,.news-feature .news-feature-image,.news-feature-placeholder { height:185px; min-height:185px; } }
        @media(max-width:520px) { .news-side-image,.news-side-placeholder { width:88px; height:66px; } .news-feature-overlay { padding:15px; } }


        @media(max-width:767px) {
            .sidebar { width:68px; padding:14px 8px; }
            .brand-text,.menu-text,.menu-heading,.profile-text,.sidebar-footer { display:none; }
            .menu-link { justify-content:center; padding:13px 5px; }
            .menu-link i { font-size:16px; }
        }
            /* MODAL PILIH BAHASA */
        .language-modal {
            position:fixed; inset:0; z-index:9999;
            display:flex; align-items:center; justify-content:center;
            padding:20px; background:rgba(5,15,32,.72);
            backdrop-filter:blur(4px);
        }
        .language-modal.hidden { display:none; }
        .language-box {
            width:100%; max-width:420px; background:#fff;
            border-radius:18px; overflow:hidden;
            box-shadow:0 20px 60px rgba(0,0,0,.25);
        }
        .language-header {
            background:#111827; color:#fff;
            padding:22px 24px; display:flex;
            align-items:center; justify-content:space-between;
        }
        .language-close {
            width:34px; height:34px; border:1px solid rgba(255,255,255,.25);
            border-radius:9px; color:#fff; background:transparent;
            cursor:pointer;
        }
        .language-select {
            width:100%; padding:13px; border:1px solid #D8E1ED;
            border-radius:10px; background:#fff; color:#142642;
            outline:none; font-size:13px;
        }
        .language-select:focus { border-color:#111827; box-shadow:0 0 0 3px rgba(16,33,60,.1); }
        .language-submit {
            width:100%; padding:13px; border-radius:10px;
            background:#111827; color:#fff; font-size:12px;
            font-weight:800; cursor:pointer; transition:.2s;
        }
        .language-submit:hover { background:#1E3A8A; }
    </style>
    <link rel="stylesheet" href="{{ asset('css/cargotrace-theme.css') }}?v={{ filemtime(public_path('css/cargotrace-theme.css')) }}">
</head>

<body class="{{ strtoupper((string) auth()->user()->role) === 'CUSTOMER' ? 'customer-map-theme' : '' }}">
<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="sidebar w-64 shrink-0 flex flex-col p-4 text-white">

        <div class="flex items-center gap-3 px-2 py-3 mb-7">
            <div class="w-10 h-10 rounded-xl bg-[#38BDF8] text-[#111827] flex items-center justify-center">
                <i class="fa-solid fa-ship text-xl"></i>
            </div>
            <div class="brand-text">
                <h1 class="font-extrabold text-lg tracking-wide">CargoTrace</h1>
                <p class="text-[9px] text-[#8FA2BB] tracking-wider">GLOBAL SHIPMENT PLATFORM</p>
            </div>
        </div>

        <a href="{{ route('profil.edit') }}" class="profile-text bg-white/5 hover:bg-white/10 transition rounded-xl p-3 mb-7 flex items-center gap-3" title="Kelola profil dan foto">
            <div class="w-10 h-10 shrink-0 rounded-full overflow-hidden bg-gradient-to-br from-violet-500 to-indigo-700 text-white flex items-center justify-center ring-2 ring-violet-300/40">
                @if(auth()->user()->profile_photo_path)
                    <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" alt="Foto {{ auth()->user()->name }}" class="w-full h-full object-cover">
                @else
                    <span class="font-bold text-base">{{ mb_strtoupper(mb_substr(auth()->user()->name ?? 'U', 0, 1)) }}</span>
                @endif
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold truncate">{{ auth()->user()->name ?? 'Pengguna' }}</p>
                <p class="text-[9px] text-[#B9A7F5]">{{ auth()->user()->role ?? 'USER' }}</p>
                <p class="text-[9px] text-slate-400 mt-0.5">Lihat / ubah profil</p>
            </div>
            <i class="fa-solid fa-pen-to-square text-violet-300 text-xs"></i>
        </a>

        <p class="menu-heading text-[9px] font-bold text-[#7387A2] tracking-widest px-3 mb-3">{{ __("Main Menu") }}</p>

        <nav class="space-y-1">
            <a href="{{ route('dashboard') }}" class="menu-link menu-active">
                <i class="fa-solid fa-house"></i><span class="menu-text">Dashboard</span>
            </a>
            <a href="{{ route('pengiriman.index') }}" class="menu-link">
                <i class="fa-solid fa-box"></i><span class="menu-text">{{ __("Shipments") }}</span>
            </a>
            @unless(strtoupper((string) auth()->user()->role) === 'CUSTOMER')
            <a href="{{ route('laporan.index') }}" class="menu-link">
                <i class="fa-solid fa-chart-column"></i><span class="menu-text">Laporan</span>
            </a>
            @endunless
            <a href="{{ route('pelacakan.index') }}" class="menu-link">
                <i class="fa-solid fa-location-dot"></i><span class="menu-text">{{ __("Tracking") }}</span>
            </a>
            <a href="{{ route('pengecualian.index') }}" class="menu-link">
                <i class="fa-solid fa-triangle-exclamation"></i><span class="menu-text">{{ __("Exceptions") }}</span>
            </a>
            <a href="{{ route('notifikasi.index') }}" class="menu-link">
                <i class="fa-solid fa-bell"></i><span class="menu-text">{{ __("My Notifications") }}</span>
            </a>
            <a href="{{ route('cuaca.index') }}" class="menu-link">
                <i class="fa-solid fa-cloud-sun"></i><span class="menu-text">{{ __("Weather Information") }}</span>
            </a>
            <a href="{{ route('berita.index') }}" class="menu-link">
                <i class="fa-solid fa-newspaper"></i><span class="menu-text">{{ __("Global News") }}</span>
            </a>
        </nav>

        @if(auth()->user()->role === 'ADMIN')
        <p class="menu-heading text-[9px] font-bold text-[#7387A2] tracking-widest px-3 mt-8 mb-3">{{ __("Management") }}</p>

        <nav class="space-y-1">
            <a href="{{ route('admin.pengguna.index') }}" class="menu-link">
                <i class="fa-solid fa-users"></i><span class="menu-text">{{ __("Users") }}</span>
            </a>
            <a href="{{ route('admin.carrier.index') }}" class="menu-link">
                <i class="fa-solid fa-truck"></i><span class="menu-text">Carrier</span>
            </a>
            <a href="{{ route('admin.location.index') }}" class="menu-link">
                <i class="fa-solid fa-map-location-dot"></i><span class="menu-text">Lokasi</span>
            </a>
            <a href="{{ route('admin.configuration.index') }}" class="menu-link">
                <i class="fa-solid fa-gear"></i><span class="menu-text">{{ __("System Configuration") }}</span>
            </a>
            <a href="{{ route('admin.notifikasi.index') }}" class="menu-link">
                <i class="fa-solid fa-bell-concierge"></i><span class="menu-text">{{ __("All Notifications") }}</span>
            </a>

            <a href="{{ route('admin.log-aktivitas.index') }}" class="menu-link">
                <i class="fa-solid fa-clock-rotate-left"></i><span class="menu-text">{{ __("Activity Log") }}</span>
            </a>
        </nav>

        @endif
        <div class="mt-auto pt-5 sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-link w-full text-left hover:bg-red-500/10 hover:text-red-300">
                    <i class="fa-solid fa-right-from-bracket"></i><span class="menu-text">{{ __("Logout") }}</span>
                </button>
            </form>
        </div>
    </aside>


    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0">

        <header class="bg-white border-b border-[#E2E8F0] px-4 md:px-5 py-3 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-extrabold text-[#142642]">Dashboard</h2>
                <p class="text-[10px] text-[#8B98AA] mt-1">{{ __("Global shipment monitoring center CargoTrace") }}</p>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-flex items-center gap-2 text-[10px] font-bold text-[#0284C7] bg-[#E0F2FE] rounded-full px-3 py-2">
                    <i class="fa-solid fa-circle text-[6px]"></i>SYSTEM ONLINE
                </span>
                <div class="w-9 h-9 rounded-full bg-[#111827] text-[#38BDF8] flex items-center justify-center font-bold text-xs">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A',0,1)) }}
                </div>
            </div>
        </header>

        <div class="p-3 md:p-4 space-y-3">

            <!-- WELCOME -->
            <section class="rounded-2xl p-4 md:p-5 text-white bg-gradient-to-r from-[#111827] to-[#1E3A8A] relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-[#38BDF8] text-[10px] font-bold tracking-widest mb-2">GLOBAL SHIPMENT VISIBILITY</p>
                    <h2 class="text-xl md:text-2xl font-extrabold">Selamat Datang, {{ auth()->user()->name ?? 'Administrator' }}!</h2>
                    <p class="text-xs text-[#DBEAFE] mt-2 max-w-xl">
                        Pantau seluruh aktivitas pengiriman, status perjalanan, dan informasi logistik global melalui CargoTrace.
                    </p>
                </div>
                <i class="fa-solid fa-earth-americas absolute -right-5 -bottom-12 text-[180px] text-white/5"></i>
            </section>

            <!-- LIMA KARTU STATISTIK -->
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">

                <div class="panel p-3 flex items-center gap-2.5">
                    <div class="stat-icon bg-[#E9F0FA] text-[#315B91]"><i class="fa-solid fa-box text-lg"></i></div>
                    <div><p class="text-[10px] text-[#8996A8]">Total Pengiriman</p><h3 class="text-2xl font-extrabold text-[#172554] mt-1">{{ $totalPengiriman }}</h3></div>
                </div>

                <div class="panel p-3 flex items-center gap-2.5">
                    <div class="stat-icon bg-[#E8F7F2] text-[#0284C7]"><i class="fa-solid fa-truck-fast text-lg"></i></div>
                    <div><p class="text-[10px] text-[#8996A8]">Dalam Perjalanan</p><h3 class="text-2xl font-extrabold text-[#172554] mt-1">{{ $dalamPerjalanan }}</h3></div>
                </div>

                <div class="panel p-3 flex items-center gap-2.5">
                    <div class="stat-icon bg-[#E8F7F2] text-[#0284C7]"><i class="fa-solid fa-circle-check text-lg"></i></div>
                    <div><p class="text-[10px] text-[#8996A8]">Terkirim</p><h3 class="text-2xl font-extrabold text-[#172554] mt-1">{{ $terkirim }}</h3></div>
                </div>

                <div class="panel p-3 flex items-center gap-2.5">
                    <div class="stat-icon bg-[#FFF3E8] text-[#E58B35]"><i class="fa-solid fa-clock text-lg"></i></div>
                    <div><p class="text-[10px] text-[#8996A8]">Terlambat</p><h3 class="text-2xl font-extrabold text-[#172554] mt-1">{{ $terlambat }}</h3></div>
                </div>

                <div class="panel p-3 flex items-center gap-2.5">
                    <div class="stat-icon bg-[#FFF0F0] text-[#D9534F]"><i class="fa-solid fa-triangle-exclamation text-lg"></i></div>
                    <div><p class="text-[10px] text-[#8996A8]">Pengecualian Aktif</p><h3 class="text-2xl font-extrabold text-[#172554] mt-1">{{ $pengecualianAktif }}</h3></div>
                </div>

            </section>

            <!-- KPI OPERASIONAL -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-2.5">

                <div class="panel p-4 flex items-center gap-3">
                    <div class="stat-icon bg-[#E8F7F2] text-[#0284C7]"><i class="fa-solid fa-bullseye text-lg"></i></div>
                    <div>
                        <p class="text-[10px] text-[#8996A8]">KPI: On-Time Delivery Rate</p>
                        <h3 class="text-2xl font-extrabold text-[#172554] mt-1">{{ $kpi['on_time_rate'] !== null ? number_format($kpi['on_time_rate'], 1) . '%' : '-' }}</h3>
                        <p class="text-[10px] text-[#8996A8] mt-1">{{ $kpi['on_time_total'] }} dari {{ $kpi['delivered_total'] }} pengiriman terkirim tiba tepat waktu</p>
                    </div>
                </div>

                <div class="panel p-4 flex items-center gap-3">
                    <div class="stat-icon bg-[#FFF3E8] text-[#E58B35]"><i class="fa-solid fa-hourglass-half text-lg"></i></div>
                    <div>
                        <p class="text-[10px] text-[#8996A8]">Rata-rata Durasi Keterlambatan</p>
                        <h3 class="text-2xl font-extrabold text-[#172554] mt-1">{{ $kpi['avg_delay_hours'] !== null ? number_format($kpi['avg_delay_hours'], 1) . ' jam' : '-' }}</h3>
                        <p class="text-[10px] text-[#8996A8] mt-1">Dari {{ $kpi['late_total'] }} pengiriman terkirim yang terlambat</p>
                    </div>
                </div>

                <div class="panel p-4 flex items-center gap-3">
                    <div class="stat-icon bg-[#FFF0F0] text-[#D9534F]"><i class="fa-solid fa-screwdriver-wrench text-lg"></i></div>
                    <div>
                        <p class="text-[10px] text-[#8996A8]">Waktu Penyelesaian Exception</p>
                        <h3 class="text-2xl font-extrabold text-[#172554] mt-1">{{ $kpi['avg_resolution_hours'] !== null ? number_format($kpi['avg_resolution_hours'], 1) . ' jam' : '-' }}</h3>
                        <p class="text-[10px] text-[#8996A8] mt-1">Rata-rata dari {{ $kpi['resolved_total'] }} exception yang selesai</p>
                    </div>
                </div>

            </section>
            <!-- PENCARIAN GLOBAL -->
            <section class="panel p-4">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-[#E0F2FE] text-[#0284C7] flex items-center justify-center">
                        <i class="fa-solid fa-earth-americas text-lg"></i>
                    </div>
                    <div>
                        <h3 class="section-title">{{ __("Global Information Search") }}</h3>
                        <p class="small-label mt-1">Cari berita, cuaca, dan waktu berdasarkan lokasi.</p>
                    </div>
                </div>

                <form action="{{ route('dashboard') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">
                    <div class="md:col-span-5">
                        <label class="block text-[10px] font-bold text-[#53647A] mb-2">{{ __("Country or City") }}</label>
                        <input type="text" name="lokasi" value="{{ $pencarianLokasi }}" class="soft-input" placeholder="Contoh: Tokyo, Jepang..." required>
                    </div>
                    <div class="md:col-span-5">
                        <label class="block text-[10px] font-bold text-[#53647A] mb-2">{{ __("News Keyword") }}</label>
                        <input type="text" name="kata_kunci" value="{{ $kataKunciBerita }}" class="soft-input" placeholder="Contoh: logistics, cargo...">
                    </div>
                    <div class="md:col-span-2 flex items-end">
                        <button type="submit" class="mint-button w-full">
                            <i class="fa-solid fa-magnifying-glass mr-1"></i>Cari
                        </button>
                    </div>
                </form>

                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <span class="text-[9px] text-[#8996A8] font-bold">{{ __("QUICK SEARCH:") }}</span>
                    @foreach (['Indonesia','Arab Saudi','Singapura','Jepang','Amerika Serikat','Malaysia','Inggris','Australia'] as $negaraCepat)
                        <a href="{{ route('dashboard', ['lokasi'=>$negaraCepat,'kata_kunci'=>$kataKunciBerita]) }}" class="text-[9px] font-semibold px-3 py-2 rounded-lg bg-[#F1F5F9] text-[#53647A] hover:bg-[#E0F2FE] hover:text-[#0284C7]">
                            {{ $negaraCepat }}
                        </a>
                    @endforeach
                </div>

                @if($pesanLokasi)
                    <div class="mt-4 p-3 rounded-lg bg-red-50 border border-red-100 text-xs text-red-700">
                        <i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $pesanLokasi }}
                    </div>
                @endif
            </section>

            <!-- CUACA, LOKASI DAN WAKTU -->
            @if($lokasiInfo)
                <section class="grid grid-cols-1 xl:grid-cols-3 gap-4">

                    <div class="panel p-4">
                        <div class="flex justify-between items-center mb-4">
                            <div>
                                <p class="small-label">LOKASI DIPILIH</p>
                                <h3 class="font-extrabold text-[#172554] mt-2">{{ $lokasiInfo['nama'] }}</h3>
                                <p class="text-xs text-[#8996A8] mt-1">{{ $lokasiInfo['negara'] }}</p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-[#E0F2FE] text-[#0284C7] flex items-center justify-center">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                        </div>
                        <div class="border-t border-[#EDF0F4] pt-4 space-y-3">
                            <div class="flex justify-between text-xs">
                                <span class="text-[#8996A8]">Zona waktu</span>
                                <span class="font-bold text-[#0284C7]">{{ $zonaWaktu }}</span>
                            </div>
                            <div class="flex justify-between text-xs">
                                <span class="text-[#8996A8]">Koordinat</span>
                                <span class="font-semibold text-[#53647A]">{{ number_format($lokasiInfo['latitude'],3) }}, {{ number_format($lokasiInfo['longitude'],3) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="panel p-4">
                        <div class="flex justify-between items-center">
                            <div><p class="small-label">INFORMASI LINGKUNGAN</p><h3 class="font-bold text-[#172554] mt-1">{{ __("Current Weather") }}</h3></div>
                            <div class="w-10 h-10 rounded-xl bg-[#E0F2FE] text-[#0284C7] flex items-center justify-center"><i class="fa-solid fa-cloud-sun text-lg"></i></div>
                        </div>

                        @if($cuacaGlobal)
                            @php
                                $kodeCuaca = (int)($cuacaGlobal['weather_code'] ?? -1);
                                $kondisiCuaca = match(true) {
                                    $kodeCuaca===0 => 'Cerah',
                                    in_array($kodeCuaca,[1,2]) => 'Cerah Berawan',
                                    $kodeCuaca===3 => 'Berawan',
                                    in_array($kodeCuaca,[45,48]) => 'Berkabut',
                                    in_array($kodeCuaca,[51,53,55,56,57]) => 'Gerimis',
                                    in_array($kodeCuaca,[61,63,65,66,67]) => 'Hujan',
                                    in_array($kodeCuaca,[71,73,75,77]) => 'Salju',
                                    in_array($kodeCuaca,[80,81,82]) => 'Hujan Lebat',
                                    in_array($kodeCuaca,[95,96,99]) => 'Badai Petir',
                                    default => 'Tidak diketahui'
                                };
                                $ikonCuaca = match(true) {
                                    $kodeCuaca===0 => 'fa-sun',
                                    in_array($kodeCuaca,[1,2]) => 'fa-cloud-sun',
                                    $kodeCuaca===3 => 'fa-cloud',
                                    in_array($kodeCuaca,[45,48]) => 'fa-smog',
                                    in_array($kodeCuaca,[51,53,55,56,57,61,63,65,66,67,80,81,82]) => 'fa-cloud-rain',
                                    in_array($kodeCuaca,[95,96,99]) => 'fa-cloud-bolt',
                                    default => 'fa-cloud'
                                };
                            @endphp

                            <div class="flex items-center gap-4 mt-5">
                                <i class="fa-solid {{ $ikonCuaca }} text-4xl text-[#0EA5E9]"></i>
                                <div>
                                    <p class="text-3xl font-extrabold text-[#172554]">{{ round($cuacaGlobal['temperature_2m'] ?? 0,1) }}°C</p>
                                    <p class="text-xs text-[#8996A8]">{{ $kondisiCuaca }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-2 mt-5">
                                <div class="weather-box">
                                    <i class="fa-solid fa-droplet text-[#0284C7] text-xs"></i>
                                    <p class="text-[9px] text-[#8996A8] mt-2">Kelembapan</p>
                                    <p class="text-xs font-bold mt-1">{{ $cuacaGlobal['relative_humidity_2m'] ?? '-' }}%</p>
                                </div>
                                <div class="weather-box">
                                    <i class="fa-solid fa-wind text-[#0284C7] text-xs"></i>
                                    <p class="text-[9px] text-[#8996A8] mt-2">Angin</p>
                                    <p class="text-xs font-bold mt-1">{{ $cuacaGlobal['wind_speed_10m'] ?? '-' }} km/j</p>
                                </div>
                                <div class="weather-box">
                                    <i class="fa-solid fa-temperature-half text-[#0284C7] text-xs"></i>
                                    <p class="text-[9px] text-[#8996A8] mt-2">Terasa</p>
                                    <p class="text-xs font-bold mt-1">{{ $cuacaGlobal['apparent_temperature'] ?? '-' }}°C</p>
                                </div>
                            </div>
                            <p class="text-[9px] text-[#9AA6B5] mt-3">Sumber: Open-Meteo API · Cache maksimal 5 menit.</p>
                        @else
                            <div class="mt-5 bg-orange-50 rounded-xl p-4 text-xs text-orange-700">
                                {{ $pesanCuaca ?? 'Data cuaca belum tersedia.' }}
                            </div>
                        @endif
                    </div>

                    <div class="panel p-4">
                        <div class="flex justify-between items-center">
                            <div><p class="small-label">WAKTU SETEMPAT</p><h3 class="font-bold text-[#172554] mt-1">{{ __("Local Time") }}</h3></div>
                            <div class="w-10 h-10 rounded-xl bg-[#E0F2FE] text-[#0284C7] flex items-center justify-center"><i class="fa-regular fa-clock text-lg"></i></div>
                        </div>

                        @if($waktuLokal)
                            <div class="mt-6">
                                <p id="jamLokal" class="text-4xl font-extrabold tracking-tight text-[#0284C7]">{{ $waktuLokal->format('H:i:s') }}</p>
                                <p id="tanggalLokal" class="text-xs text-[#8996A8] mt-2">{{ $waktuLokal->translatedFormat('l, d F Y') }}</p>
                            </div>
                            <div class="mt-5 pt-4 border-t border-[#EDF0F4]">
                                <p class="text-[9px] text-[#8996A8]">ZONA WAKTU LOKASI</p>
                                <p class="text-xs font-bold text-[#0284C7] mt-1">{{ $zonaWaktu }}</p>
                            </div>
                            <script>
                                window.cargoTime = {
                                    timestamp: {{ $waktuLokal->timestamp }},
                                    timezone: @json($zonaWaktu)
                                };
                            </script>
                        @endif
                    </div>

                </section>
            @endif

            <!-- BERITA GLOBAL: PREVIEW RINGKAS -->
            <section class="panel p-4 md:p-5" id="beritaGlobalSection">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#E0F2FE] text-[#0284C7] flex items-center justify-center">
                            <i class="fa-regular fa-newspaper"></i>
                        </div>
                        <div>
                            <h3 class="section-title">{{ __("Latest News") }}</h3>
                            <p class="small-label mt-1">Ringkasan berita logistik dan informasi global.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-[9px] bg-[#E0F2FE] text-[#0284C7] px-3 py-2 rounded-lg font-bold">
                            {{ count($beritaGlobal) }} BERITA
                        </span>
                        <a href="{{ route('berita.index') }}" class="text-[10px] font-bold text-[#2563EB] bg-[#EAF2FF] hover:bg-[#DCEAFF] px-3 py-2 rounded-lg">
                            Lihat semua <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>

                @if($pesanBerita)
                    <div class="bg-orange-50 border border-orange-100 rounded-xl p-4 text-xs text-orange-700">
                        <i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $pesanBerita }}
                    </div>
                @elseif(count($beritaGlobal) > 0)
                    @php
                        $formatTanggalBerita = function ($nilai) use ($zonaWaktu) {
                            try {
                                return \Carbon\Carbon::parse($nilai)->timezone($zonaWaktu ?? 'UTC')->format('d M Y');
                            } catch (\Throwable $e) {
                                return 'Tanggal tidak tersedia';
                            }
                        };
                        $beritaUtama = $beritaGlobal[0] ?? null;
                        $beritaSamping = array_slice($beritaGlobal, 1, 3);
                    @endphp

                    <div class="news-layout grid grid-cols-1 xl:grid-cols-[1.15fr_1fr] gap-3">
                        @if($beritaUtama)
                            <article class="news-feature">
                                @if(!empty($beritaUtama['gambar']))
                                    <img src="{{ $beritaUtama['gambar'] }}" data-proxy-src="{{ route('berita.image', ['src' => rtrim(strtr(base64_encode($beritaUtama['gambar']), '+/', '-_'), '=')]) }}" alt="{{ $beritaUtama['judul'] }}" class="news-feature-image" loading="lazy" referrerpolicy="no-referrer"
                                         onerror="if(this.dataset.proxySrc && this.src !== this.dataset.proxySrc){this.src=this.dataset.proxySrc;}else{this.style.display='none';this.nextElementSibling.style.display='flex';}">
                                    <div class="news-feature-placeholder" style="display:none;"><div class="text-center"><i class="fa-solid fa-ship text-3xl mb-2"></i><p class="text-xs font-bold">{{ $beritaUtama['sumber'] ?? 'CargoTrace News' }}</p></div></div>
                                @else
                                    <div class="news-feature-placeholder"><div class="text-center"><i class="fa-solid fa-ship text-3xl mb-2"></i><p class="text-xs font-bold">{{ $beritaUtama['sumber'] ?? 'CargoTrace News' }}</p></div></div>
                                @endif
                                <a href="{{ $beritaUtama['tautan'] }}" target="_blank" rel="noopener noreferrer" class="news-feature-overlay">
                                    <span class="self-start text-[9px] font-extrabold bg-[#2563EB] text-white px-2.5 py-1 rounded-md mb-2">{{ $beritaUtama['sumber'] ?? 'Berita Global' }}</span>
                                    <h4 class="text-sm md:text-base font-extrabold leading-snug line-clamp-2">{{ $beritaUtama['judul'] }}</h4>
                                    <span class="text-[9px] text-white/75 mt-2">{{ $formatTanggalBerita($beritaUtama['tanggal'] ?? null) }} · Baca berita</span>
                                </a>
                            </article>
                        @endif

                        <div class="news-side">
                            @foreach($beritaSamping as $berita)
                                <article class="news-side-item">
                                    <a href="{{ $berita['tautan'] }}" target="_blank" rel="noopener noreferrer" class="shrink-0">
                                        @if(!empty($berita['gambar']))
                                            <img src="{{ $berita['gambar'] }}" data-proxy-src="{{ route('berita.image', ['src' => rtrim(strtr(base64_encode($berita['gambar']), '+/', '-_'), '=')]) }}" alt="{{ $berita['judul'] }}" class="news-side-image" loading="lazy" referrerpolicy="no-referrer"
                                                 onerror="if(this.dataset.proxySrc && this.src !== this.dataset.proxySrc){this.src=this.dataset.proxySrc;}else{this.style.display='none';this.nextElementSibling.style.display='flex';}">
                                            <span class="news-side-placeholder" style="display:none;"><i class="fa-solid fa-ship"></i></span>
                                        @else
                                            <span class="news-side-placeholder"><i class="fa-solid fa-ship"></i></span>
                                        @endif
                                    </a>
                                    <a href="{{ $berita['tautan'] }}" target="_blank" rel="noopener noreferrer" class="min-w-0 flex-1">
                                        <p class="text-[9px] font-bold text-[#0284C7] mb-1">{{ $berita['sumber'] ?? 'Berita Global' }}</p>
                                        <h4 class="text-[10px] font-bold text-[#172554] leading-snug line-clamp-2">{{ $berita['judul'] }}</h4>
                                        <p class="text-[8px] text-[#8996A8] mt-1">{{ $formatTanggalBerita($berita['tanggal'] ?? null) }}</p>
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="rounded-xl bg-[#F3F6FA] p-6 text-center text-xs text-[#8996A8]">{{ __("No news available.") }}</div>
                @endif

                <p class="text-[9px] text-[#9AA6B5] mt-3">Berita lengkap, pencarian, kategori, dan foto dari sumber penerbit tersedia di halaman Berita.</p>
            </section>

            <!-- GRAFIK DAN PETA -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-4">

                <!-- GRAFIK STATUS -->
                <div class="panel p-4 lg:col-span-4">

                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="section-title">{{ __("Shipment Statistics") }}</h3>
                            <p class="small-label mt-1">Distribusi status pengiriman</p>
                        </div>

                        <i class="fa-solid fa-chart-column text-[#0284C7]"></i>
                    </div>

                    <div class="h-64 mt-5">
                        <canvas id="shipmentChart"></canvas>
                    </div>

                </div>


                <!-- GRAFIK PENGECUALIAN -->
                <div class="panel p-4 lg:col-span-4">

                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="section-title">{{ __("Exception Analysis") }}</h3>
                            <p class="small-label mt-1">Tingkat keparahan pengecualian</p>
                        </div>

                        <i class="fa-solid fa-chart-pie text-[#0284C7]"></i>
                    </div>

                    <div class="h-64 mt-5">
                        <canvas id="delayChart"></canvas>
                    </div>

                </div>


                <!-- PETA -->
                <div class="panel p-4 lg:col-span-4">

                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="section-title">Peta Pelacakan</h3>
                            <p class="small-label mt-1">Lokasi asal dan tujuan pengiriman</p>
                        </div>

                        <i class="fa-solid fa-map-location-dot text-[#0284C7]"></i>
                    </div>

                    <div id="map"></div>

                    <p class="text-[9px] text-[#9AA6B5] mt-2 customer-map-caption">
                        {{ strtoupper((string) auth()->user()->role) === 'CUSTOMER' ? 'Citra Satelit • Warna Alami' : 'Peta OpenStreetMap' }}
                    </p>

                </div>

            </section>


                        <!-- SHIPMENT ANALYTICS PANEL -->
            <section class="grid grid-cols-1 xl:grid-cols-2 gap-4">

                <!-- SHIPMENT TREND -->
                <div class="panel p-4">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="section-title">Shipment Performance</h3>
                            <p class="small-label mt-1">Tren pengiriman selama 7 hari terakhir</p>
                        </div>
                        <i class="fa-solid fa-chart-line text-[#0284C7]"></i>
                    </div>
                    <div class="h-64">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>

                <!-- CARRIER PERFORMANCE -->
                <div class="panel p-4">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="section-title">Carrier Performance</h3>
                            <p class="small-label mt-1">Perbandingan pengiriman setiap ekspedisi</p>
                        </div>
                        <i class="fa-solid fa-truck-fast text-[#0284C7]"></i>
                    </div>
                    <div class="h-64">
                        <canvas id="carrierChart"></canvas>
                    </div>
                </div>

            </section>

            <!-- LATEST TRACKING -->
            <section class="panel p-4">
                <div class="flex justify-between items-center mb-5">
                    <div>
                        <h3 class="section-title">Latest Shipment Tracking</h3>
                        <p class="small-label mt-1">{{ __("Latest tracking updates from database") }}</p>
                    </div>
                    <i class="fa-solid fa-location-crosshairs text-[#0284C7]"></i>
                </div>

                <div class="space-y-3">
                    @forelse($trackingTerakhir as $tracking)
                        <div class="flex items-center gap-3 border-b border-[#EDF0F4] pb-3 last:border-0">

                            <div class="w-10 h-10 rounded-xl bg-[#E0F2FE] text-[#0284C7] flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold text-[#344761]">
                                    {{ $tracking->shipment?->shipment_number ?? 'Pengiriman tidak tersedia' }}
                                </p>

                                <p class="text-[10px] text-[#64748B] mt-1">
                                    {{ $tracking->location?->name ?? 'Lokasi belum dicatat' }}
                                </p>

                                <p class="text-[9px] text-[#8996A8] mt-1">
                                    {{ $tracking->event_time?->format('d/m/Y H:i') ?? '-' }}
                                    · {{ $tracking->status ?? 'Status tidak tersedia' }}
                                </p>
                            </div>

                            <div class="text-right shrink-0">
                                @if($tracking->latitude !== null && $tracking->longitude !== null)
                                    <span class="text-[9px] font-bold text-[#0284C7]">Koordinat tersedia</span>
                                    <p class="text-[9px] text-[#8996A8] mt-1">
                                        {{ $tracking->latitude }}, {{ $tracking->longitude }}
                                    </p>
                                @else
                                    <span class="text-[9px] text-[#8996A8]">Belum ada koordinat</span>
                                @endif
                            </div>

                        </div>
                    @empty
                        <div class="text-center py-7">
                            <i class="fa-solid fa-location-dot text-2xl text-[#A9B7CB]"></i>
                            <p class="text-xs text-[#8996A8] mt-3">
                                Belum ada riwayat tracking.
                            </p>
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- SMART WEATHER & SHIPMENT ALERT -->
            <section class="panel p-4" id="peringatanCuacaPengiriman">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#E0F2FE] text-[#0284C7] flex items-center justify-center">
                            <i class="fa-solid fa-cloud-bolt text-lg"></i>
                        </div>
                        <div>
                            <h3 class="section-title">Peringatan Cuaca Pengiriman</h3>
                            <p class="small-label mt-1">Analisis potensi risiko cuaca berdasarkan lokasi tracking</p>
                        </div>
                    </div>
                    <span class="text-[9px] font-bold text-[#0284C7] bg-[#E0F2FE] px-3 py-2 rounded-lg">
                        <i class="fa-solid fa-satellite-dish mr-1"></i> OPEN-METEO
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse($peringatanCuacaPengiriman as $peringatan)
                        @php
                            $tampilanRisiko = match ($peringatan['risiko']) {
                                'TINGGI' => [
                                    'warna' => 'text-red-600',
                                    'latar' => 'bg-red-50',
                                    'label' => 'RISIKO TINGGI',
                                    'ikon' => 'fa-triangle-exclamation',
                                ],
                                'SEDANG' => [
                                    'warna' => 'text-amber-600',
                                    'latar' => 'bg-amber-50',
                                    'label' => 'RISIKO SEDANG',
                                    'ikon' => 'fa-cloud-rain',
                                ],
                                'RENDAH' => [
                                    'warna' => 'text-emerald-600',
                                    'latar' => 'bg-emerald-50',
                                    'label' => 'RISIKO RENDAH',
                                    'ikon' => 'fa-circle-check',
                                ],
                                default => [
                                    'warna' => 'text-slate-500',
                                    'latar' => 'bg-slate-100',
                                    'label' => 'TIDAK DIKETAHUI',
                                    'ikon' => 'fa-circle-question',
                                ],
                            };
                        @endphp

                        <div class="border border-[#EDF0F4] rounded-xl p-4">
                            <div class="flex flex-wrap justify-between items-start gap-3">
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-extrabold text-[#344761]">
                                        {{ $peringatan['shipment_number'] }}
                                    </p>
                                    <p class="text-[10px] text-[#64748B] mt-1">
                                        <i class="fa-solid fa-location-dot mr-1 text-[#0284C7]"></i>
                                        {{ $peringatan['lokasi'] }}
                                    </p>
                                </div>

                                <span class="text-[9px] font-extrabold {{ $tampilanRisiko['warna'] }} {{ $tampilanRisiko['latar'] }} px-3 py-2 rounded-lg whitespace-nowrap">
                                    <i class="fa-solid {{ $tampilanRisiko['ikon'] }} mr-1"></i>
                                    {{ $tampilanRisiko['label'] }}
                                </span>
                            </div>

                            <p class="text-[10px] text-[#64748B] mt-3">
                                {{ $peringatan['alasan'] }}
                            </p>

                            @if($peringatan['risiko'] !== 'TIDAK_DIKETAHUI')
                                <div class="grid grid-cols-2 gap-3 mt-3">
                                    <div class="bg-[#F7F9FC] rounded-lg p-3">
                                        <p class="text-[9px] text-[#8996A8]">Peluang Hujan</p>
                                        <p class="text-sm font-extrabold text-[#344761] mt-1">
                                            {{ $peringatan['peluang_hujan'] }}%
                                        </p>
                                    </div>
                                    <div class="bg-[#F7F9FC] rounded-lg p-3">
                                        <p class="text-[9px] text-[#8996A8]">Angin Maksimum</p>
                                        <p class="text-sm font-extrabold text-[#344761] mt-1">
                                            {{ $peringatan['angin_maksimum'] }} km/jam
                                        </p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-7">
                            <i class="fa-solid fa-cloud-sun text-2xl text-[#A9B7CB]"></i>
                            <p class="text-xs text-[#8996A8] mt-3">
                                Belum ada data tracking untuk dianalisis.
                            </p>
                        </div>
                    @endforelse
                </div>

                <p class="text-[9px] text-[#8996A8] mt-4">
                    <i class="fa-solid fa-circle-info mr-1"></i>
                    Indikator berdasarkan prakiraan cuaca 24 jam. Risiko merupakan estimasi operasional, bukan kepastian keterlambatan pengiriman.
                </p>
            </section>
            <!-- PENGECUALIAN TERBARU -->
            <section class="panel p-4">

                <div class="flex justify-between items-center mb-5">
                    <div>
                        <h3 class="section-title">Pengecualian Terbaru</h3>
                        <p class="small-label mt-1">Daftar masalah dalam proses pengiriman</p>
                    </div>

                    <i class="fa-solid fa-triangle-exclamation text-[#E58B35]"></i>
                </div>

                <div class="space-y-3">

                    @forelse($daftarPengecualian as $exception)

                        <div class="flex items-center gap-3 border-b border-[#EDF0F4] pb-3 last:border-0">

                            <div class="w-10 h-10 rounded-xl bg-[#FFF3E8] text-[#E58B35] flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                            </div>

                            <div class="min-w-0 flex-1">

                                <p class="text-xs font-bold text-[#344761]">
                                    {{ str_replace('_', ' ', $exception->exception_type) }}
                                </p>

                                <p class="text-[9px] text-[#8996A8] mt-1">
                                    {{ $exception->shipment?->shipment_number ?? 'Pengiriman tidak tersedia' }}
                                </p>

                                <p class="text-[9px] text-[#64748B] mt-1">
                                    {{ $exception->severity }} · {{ $exception->status }}
                                </p>

                            </div>

                            <span class="text-[9px] font-bold text-[#E58B35]">
                                {{ $exception->severity }}
                            </span>

                        </div>

                    @empty

                        <div class="text-center py-7">
                            <i class="fa-solid fa-circle-check text-3xl text-[#38BDF8]"></i>
                            <p class="text-xs text-[#8996A8] mt-3">
                                Belum ada pengecualian aktif.
                            </p>
                        </div>

                    @endforelse

                </div>

            </section>


            <!-- TABEL AKTIVITAS PENGIRIMAN -->
            <section class="panel p-4">

                <div class="flex flex-wrap justify-between items-center gap-3 mb-5">

                    <div>
                        <h3 class="section-title">{{ __("Shipment Activity") }}</h3>
                        <p class="small-label mt-1">{{ __("Recent CargoTrace shipments") }}</p>
                    </div>

                    <a href="{{ route('pengiriman.index') }}" class="mint-button">
                        Lihat Semua
                        <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-left whitespace-nowrap">

                        <thead>
                            <tr class="bg-[#F3F6FA] text-[#64748B] text-[10px]">
                                <th class="p-3 rounded-l-lg">No. Pengiriman</th>
                                <th class="p-3">Pelanggan</th>
                                <th class="p-3">Kurir</th>
                                <th class="p-3">Asal</th>
                                <th class="p-3">Tujuan</th>
                                <th class="p-3">Estimasi Tiba</th>
                                <th class="p-3 rounded-r-lg">Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($pengirimanTerbaru as $shipment)

                                @php
                                    $statusColors = [
                                        'CREATED' => 'bg-slate-100 text-slate-700',
                                        'BOOKED' => 'bg-sky-100 text-sky-700',
                                        'PICKED_UP' => 'bg-indigo-100 text-indigo-700',
                                        'IN_TRANSIT' => 'bg-[#E0F2FE] text-[#0284C7]',
                                        'DELIVERED' => 'bg-[#E0F2FE] text-[#0284C7]',
                                    ];
                                @endphp

                                <tr class="table-row border-b border-[#EDF0F4] text-[10px]">

                                    <td class="p-3 font-bold text-[#0284C7]">
                                        {{ $shipment->shipment_number }}
                                    </td>

                                    <td class="p-3 text-[#53647A]">
                                        {{ $shipment->customer?->name ?? '-' }}
                                    </td>

                                    <td class="p-3 text-[#53647A]">
                                        {{ $shipment->carrier?->name ?? '-' }}
                                    </td>

                                    <td class="p-3 text-[#53647A]">
                                        {{ $shipment->origin?->name ?? '-' }}
                                    </td>

                                    <td class="p-3 text-[#53647A]">
                                        {{ $shipment->destination?->name ?? '-' }}
                                    </td>

                                    <td class="p-3 text-[#53647A]">
                                        {{ $shipment->expected_arrival?->format('d/m/Y H:i') ?? '-' }}
                                    </td>

                                    <td class="p-3">
                                        <span class="status-badge {{ $statusColors[$shipment->status] ?? 'bg-slate-100 text-slate-700' }}">
                                            {{ str_replace('_', ' ', $shipment->status) }}
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="p-8 text-center text-[#8996A8] text-xs">
                                        {{ __("No shipment data available.") }}
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>


            <!-- FOOTER -->
            <footer class="text-center text-[9px] text-[#9AA6B5] py-4">
                © {{ date('Y') }} CargoTrace — Global Shipment Visibility & Tracking Platform
            </footer>

        </div>
    </main>

</div>


<!-- JAM LOKAL -->
<script>
    if (window.cargoTime) {

        const zona = window.cargoTime.timezone;
        const waktuAwal = window.cargoTime.timestamp * 1000;
        const mulai = Date.now();

        function perbaruiJam() {

            const waktuSekarang = new Date(
                waktuAwal + (Date.now() - mulai)
            );

            const jam = document.getElementById('jamLokal');
            const tanggal = document.getElementById('tanggalLokal');

            if (jam) {
                jam.textContent = new Intl.DateTimeFormat('en-GB', {
                    timeZone: zona,
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false
                }).format(waktuSekarang);
            }

            if (tanggal) {
                tanggal.textContent = new Intl.DateTimeFormat('id-ID', {
                    timeZone: zona,
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                }).format(waktuSekarang);
            }
        }

        perbaruiJam();
        setInterval(perbaruiJam, 1000);
    }
</script>


<!-- CHART.JS -->
<script>
    const shipmentCanvas = document.getElementById('shipmentChart');

    if (shipmentCanvas) {

        new Chart(shipmentCanvas, {

            type: 'bar',

            data: {
                labels: @json($chartStatusLabels),

                datasets: [{
                    label: 'Jumlah Pengiriman',
                    data: @json($chartStatusData),

                    backgroundColor: [
                        '#B7C5D8',
                        '#8BA8CC',
                        '#38BDF8',
                        '#E8A45D',
                        '#0284C7'
                    ],

                    borderRadius: 7,
                    maxBarThickness: 35
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {

                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0,
                            color: '#8996A8',
                            font: { size: 9 }
                        },

                        grid: {
                            color: '#EDF0F4'
                        }
                    },

                    x: {
                        ticks: {
                            color: '#64748B',
                            font: { size: 9 }
                        },

                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }


    const delayCanvas = document.getElementById('delayChart');

    if (delayCanvas) {

        new Chart(delayCanvas, {

            type: 'doughnut',

            data: {
                labels: @json($chartDelayLabels),

                datasets: [{
                    data: @json($chartDelayData),

                    backgroundColor: [
                        '#38BDF8',
                        '#E8A45D',
                        '#D9534F'
                    ],

                    borderWidth: 3,
                    borderColor: '#FFFFFF',
                    hoverOffset: 5
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',

                plugins: {
                    legend: {
                        position: 'bottom',

                        labels: {
                            usePointStyle: true,
                            padding: 16,
                            color: '#64748B',
                            font: { size: 10 }
                        }
                    }
                }
            }
        });
    }
</script>


<!-- CARGOTRACE NEW ANALYTICS CHARTS -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Grafik tren pengiriman tujuh hari.
    const trendCanvas = document.getElementById('trendChart');

    if (trendCanvas) {
        new Chart(trendCanvas, {
            type: 'line',
            data: {
                labels: @json($trendLabels),
                datasets: [{
                    label: 'Pengiriman',
                    data: @json($trendData),
                    borderColor: '#0284C7',
                    backgroundColor: 'rgba(66,214,164,0.15)',
                    fill: true,
                    tension: 0.38,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointBackgroundColor: '#38BDF8'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#8996A8'
                        },
                        grid: { color: '#EDF0F4' }
                    },
                    x: {
                        ticks: { color: '#64748B' },
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // Grafik performa perusahaan ekspedisi.
    const carrierCanvas = document.getElementById('carrierChart');

    if (carrierCanvas) {
        new Chart(carrierCanvas, {
            type: 'bar',
            data: {
                labels: @json($carrierPerformance->pluck('name')->values()),
                datasets: [
                    {
                        label: 'Total Pengiriman',
                        data: @json($carrierPerformance->pluck('total_pengiriman')->values()),
                        backgroundColor: '#8BA8CC',
                        borderRadius: 5
                    },
                    {
                        label: 'Terkirim',
                        data: @json($carrierPerformance->pluck('total_terkirim')->values()),
                        backgroundColor: '#38BDF8',
                        borderRadius: 5
                    },
                    {
                        label: 'Terlambat',
                        data: @json($carrierPerformance->pluck('total_terlambat')->values()),
                        backgroundColor: '#E8A45D',
                        borderRadius: 5
                    }
                ]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            color: '#64748B',
                            font: { size: 9 }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#8996A8'
                        },
                        grid: { color: '#EDF0F4' }
                    },
                    y: {
                        ticks: { color: '#64748B' },
                        grid: { display: false }
                    }
                }
            }
        });
    }

});
</script>

<!-- LEAFLET MAP -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    const mapElement = document.getElementById('map');

    if (mapElement && typeof L !== 'undefined') {

        const isCustomerMap = {{ strtoupper((string) auth()->user()->role) === 'CUSTOMER' ? 'true' : 'false' }};
        const map = L.map('map', { zoomControl: true }).setView([-2.5, 118], 4);

        const roadLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        });

        // Citra satelit Esri sungguhan, bukan gambar dekorasi.
        const satelliteLayer = L.tileLayer(
            'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
            { maxZoom: 19, attribution: 'Tiles &copy; Esri — Source: Esri, Maxar, Earthstar Geographics' }
        );

        // Tema internasional khusus Admin dan Operator. Customer tetap memakai
        // konfigurasi peta lamanya tanpa perubahan.
        const hybridLabels = L.tileLayer(
            'https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}',
            { maxZoom: 19, opacity: 0.95, attribution: 'Labels &copy; Esri' }
        );
        const satelliteHybridLayer = L.layerGroup([satelliteLayer, hybridLabels]);
        document.head.insertAdjacentHTML('beforeend', '<style>.dark-osm-tiles{filter:invert(1) hue-rotate(180deg) brightness(.95) contrast(.9);}</style>');
        const darkNavigationLayer = L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
            { maxZoom: 19, className: 'dark-osm-tiles', attribution: '&copy; OpenStreetMap contributors' }
        );
        const aviationBaseLayer = L.tileLayer(
            'https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Base/MapServer/tile/{z}/{y}/{x}',
            { maxZoom: 16, attribution: 'Tiles &copy; Esri' }
        );
        const aviationLabels = L.tileLayer(
            'https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}',
            { maxZoom: 19, opacity: 0.85, attribution: 'Transportation &copy; Esri' }
        );
        const aviationMapLayer = L.layerGroup([aviationBaseLayer, aviationLabels]);
        const maritimeBaseLayer = L.tileLayer(
            'https://server.arcgisonline.com/ArcGIS/rest/services/Ocean/World_Ocean_Base/MapServer/tile/{z}/{y}/{x}',
            { maxZoom: 13, attribution: 'Ocean Basemap &copy; Esri' }
        );
        const maritimeLabels = L.tileLayer(
            'https://server.arcgisonline.com/ArcGIS/rest/services/Ocean/World_Ocean_Reference/MapServer/tile/{z}/{y}/{x}',
            { maxZoom: 13, attribution: 'Ocean Reference &copy; Esri' }
        );
        const maritimeMapLayer = L.layerGroup([maritimeBaseLayer, maritimeLabels]);

        if (isCustomerMap) {
            satelliteLayer.addTo(map);
            L.control.layers(
                { 'Satelit': satelliteLayer, 'Peta Jalan': roadLayer },
                null,
                { position: 'topright', collapsed: false }
            ).addTo(map);
        } else {
            satelliteHybridLayer.addTo(map);
            L.control.layers({
                'Satellite Hybrid': satelliteHybridLayer,
                'Dark Navigation': darkNavigationLayer,
                'Aviation Map': aviationMapLayer,
                'Nautical / Maritime Map': maritimeMapLayer,
                'Standard Map': roadLayer
            }, null, { position: 'topright', collapsed: false }).addTo(map);
        }
// Tombol untuk melihat peta dalam layar penuh
const fullscreenStyle = document.createElement('style');
fullscreenStyle.textContent = `
    #map:fullscreen {
        width: 100vw !important;
        height: 100vh !important;
        background: white;
    }
    #map:-webkit-full-screen {
        width: 100vw !important;
        height: 100vh !important;
    }
    .map-fullscreen-button {
        width: 36px;
        height: 36px;
        border: 0;
        border-radius: 5px;
        background: white;
        color: #2563eb;
        font-size: 22px;
        font-weight: bold;
        cursor: pointer;
        box-shadow: 0 1px 5px rgba(0,0,0,.35);
    }
`;
document.head.appendChild(fullscreenStyle);

const fullscreenControl = L.control({ position: 'topright' });

fullscreenControl.onAdd = function() {
    const button = L.DomUtil.create('button', 'map-fullscreen-button');
    button.type = 'button';
    button.title = 'Lihat peta layar penuh';
    button.setAttribute('aria-label', 'Lihat peta layar penuh');
    button.innerHTML = '⛶';

    L.DomEvent.disableClickPropagation(button);

    L.DomEvent.on(button, 'click', function() {
        const container = map.getContainer();

        if (!document.fullscreenElement) {
            if (container.requestFullscreen) {
                container.requestFullscreen();
            }
        } else {
            document.exitFullscreen();
        }
    });

    return button;
};

fullscreenControl.addTo(map);

document.addEventListener('fullscreenchange', function() {
    setTimeout(function() {
        map.invalidateSize();
    }, 150);
});

        const shipments = @json($pengirimanTerbaru);
        const bounds = [];

        function validCoordinates(latitude, longitude) {
            if (latitude === null || longitude === null ||
                latitude === undefined || longitude === undefined) {
                return false;
            }

            const lat = Number(latitude);
            const lng = Number(longitude);

            return Number.isFinite(lat) &&
                Number.isFinite(lng) &&
                lat >= -90 && lat <= 90 &&
                lng >= -180 && lng <= 180;
        }

        function createPopup(title, details) {
            const container = document.createElement('div');
            const heading = document.createElement('strong');
            heading.textContent = title;
            container.appendChild(heading);

            details.forEach(function(detail) {
                const line = document.createElement('div');
                line.textContent = detail;
                container.appendChild(line);
            });

            return container;
        }

        function addRoutePoint(routePoints, title, details, latitude, longitude) {
            if (!validCoordinates(latitude, longitude)) {
                return;
            }

            const lat = Number(latitude);
            const lng = Number(longitude);
            const point = [lat, lng];

            routePoints.push(point);
            bounds.push(point);

            if (isCustomerMap) {
                L.circleMarker(point, {
                    radius: 8,
                    color: '#F0ABFC',
                    weight: 2.5,
                    fillColor: '#D946EF',
                    fillOpacity: 1,
                    className: 'customer-neon-marker'
                }).addTo(map).bindPopup(createPopup(title, details));
            } else {
                L.marker(point)
                    .addTo(map)
                    .bindPopup(createPopup(title, details));
            }
        }

        // Jalur langit untuk pengiriman udara: kurva visual statis di atas rute.
        // Tidak memakai animasi/GPS; ikon pesawat tetap agar peta stabil.
        function buildSkyLane(points) {
            if (!Array.isArray(points) || points.length < 2) return points || [];
            const start = points[0];
            const end = points[points.length - 1];
            const dx = end[1] - start[1];
            const dy = end[0] - start[0];
            const distance = Math.sqrt(dx * dx + dy * dy);
            if (!Number.isFinite(distance) || distance < 0.0001) return points;

            // Control point sedikit ke utara agar jalur tampak seperti koridor udara.
            const arch = Math.min(Math.max(distance * 0.16, 0.35), 7.5);
            const control = [
                (start[0] + end[0]) / 2 + arch,
                (start[1] + end[1]) / 2
            ];
            const curve = [];
            for (let i = 0; i <= 36; i++) {
                const t = i / 36;
                const oneMinus = 1 - t;
                const lat = oneMinus * oneMinus * start[0] + 2 * oneMinus * t * control[0] + t * t * end[0];
                const lng = oneMinus * oneMinus * start[1] + 2 * oneMinus * t * control[1] + t * t * end[1];
                curve.push([lat, lng]);
            }
            return curve;
        }

        // Menentukan moda dari teks layanan kurir.
        function resolveMode(text) {
            const t = String(text || '').toLowerCase();
            if (/multi/.test(t)) return 'MULTI';
            if (/air|plane|flight|udara|pesawat/.test(t)) return 'AIR';
            if (/sea|ship|maritime|laut|kapal/.test(t)) return 'SEA';
            if (/rail|train|kereta/.test(t)) return 'RAIL';
            return 'LAND';
        }

        // Jarak antar dua titik [lat, lng] dalam km (haversine).
        function distanceKm(a, b) {
            const rad = Math.PI / 180;
            const dLat = (b[0] - a[0]) * rad, dLng = (b[1] - a[1]) * rad;
            const h = Math.sin(dLat / 2) ** 2 + Math.cos(a[0] * rad) * Math.cos(b[0] * rad) * Math.sin(dLng / 2) ** 2;
            return 6371 * 2 * Math.asin(Math.sqrt(h));
        }

        // Rute setiap pengiriman
        shipments.forEach(function(shipment) {

            const routePoints = [];
            const shipmentNumber = shipment.shipment_number ?? '-';

            // Titik asal
            if (shipment.origin) {
                addRoutePoint(
                    routePoints,
                    'LOKASI ASAL',
                    [
                        'Pengiriman: ' + shipmentNumber,
                        'Lokasi: ' + (shipment.origin.name ?? '-')
                    ],
                    shipment.origin.latitude,
                    shipment.origin.longitude
                );
            }

            // Titik tracking berdasarkan urutan waktu
            (shipment.tracking_events ?? []).forEach(function(event) {

                const latitude = event.latitude ?? event.location?.latitude;
                const longitude = event.longitude ?? event.location?.longitude;

                addRoutePoint(
                    routePoints,
                    'LOKASI TRACKING',
                    [
                        'Pengiriman: ' + shipmentNumber,
                        'Status: ' + (event.status ?? event.event_type ?? '-'),
                        'Waktu: ' + (event.event_time ?? '-'),
                        'Lokasi: ' + (event.location?.name ?? 'Tidak tercatat')
                    ],
                    latitude,
                    longitude
                );
            });

            // Titik tujuan
            if (shipment.destination) {
                addRoutePoint(
                    routePoints,
                    'LOKASI TUJUAN',
                    [
                        'Pengiriman: ' + shipmentNumber,
                        'Lokasi: ' + (shipment.destination.name ?? '-')
                    ],
                    shipment.destination.latitude,
                    shipment.destination.longitude
                );
            }

            // Rute Customer memakai garis violet bercahaya; role lain tetap biru.
            if (routePoints.length > 1) {
                // Moda diambil dari jenis layanan kurir (AIR/SEA/LAND/RAIL/MULTIMODAL).
                const modeText = String(shipment.carrier?.service_type ?? shipment.transport_mode ?? shipment.shipping_method ?? shipment.service_type ?? '');
                const baseMode = resolveMode(modeText);

                // Setiap ruas rute punya moda sendiri; MULTIMODAL: jarak jauh = pesawat, dekat = darat.
                const legModes = [];
                for (let i = 0; i < routePoints.length - 1; i++) {
                    legModes.push(baseMode === 'MULTI'
                        ? (distanceKm(routePoints[i], routePoints[i + 1]) >= 700 ? 'AIR' : 'LAND')
                        : baseMode);
                }

                legModes.forEach(function(mode, i) {
                    const seg = [routePoints[i], routePoints[i + 1]];
                    if (mode === 'AIR') {
                        const lane = buildSkyLane(seg);
                        L.polyline(lane, { color: '#A78BFA', weight: 11, opacity: 0.20, lineCap: 'round', lineJoin: 'round' }).addTo(map);
                        L.polyline(lane, { color: '#C4B5FD', weight: 3.5, opacity: 1, dashArray: '10 8', lineCap: 'round', lineJoin: 'round' }).addTo(map);
                    } else {
                        const color = mode === 'SEA' ? '#06B6D4'
                            : (mode === 'RAIL' ? '#F59E0B' : (isCustomerMap ? '#E879F9' : '#2563EB'));
                        L.polyline(seg, { color: color, weight: 8, opacity: 0.20, lineCap: 'round' }).addTo(map);
                        L.polyline(seg, {
                            color: color, weight: 3.5, opacity: 0.95, lineCap: 'round',
                            dashArray: mode === 'SEA' ? '3 8' : (mode === 'RAIL' ? '2 6' : '9 7')
                        }).addTo(map);
                    }
                });

                // Posisi kendaraan = tracking terakhir yang punya koordinat valid.
                const latestTracking = (shipment.tracking_events ?? [])
                    .filter(event => validCoordinates(
                        event.latitude ?? event.location?.latitude,
                        event.longitude ?? event.location?.longitude
                    ))
                    .sort((a, b) => new Date(b.event_time) - new Date(a.event_time))[0];
                const vehiclePosition = latestTracking
                    ? [
                        Number(latestTracking.latitude ?? latestTracking.location.latitude),
                        Number(latestTracking.longitude ?? latestTracking.location.longitude)
                    ]
                    : routePoints[0];

                // Moda ruas tempat kendaraan berada (titik rute terdekat).
                let nearest = 0, best = Infinity;
                routePoints.forEach(function(p, i) {
                    const d = distanceKm(p, vehiclePosition);
                    if (d < best) { best = d; nearest = i; }
                });
                const vehicleMode = legModes[Math.min(nearest, legModes.length - 1)];
                const modeInfo = {
                    AIR:  { emoji: '✈️', label: 'Udara',  title: 'PESAWAT • JALUR UDARA', note: 'Koridor udara ditampilkan sebagai jalur melengkung' },
                    SEA:  { emoji: '🚢', label: 'Laut',   title: 'KAPAL • JALUR LAUT',    note: 'Jalur laut ditampilkan sebagai garis putus-putus' },
                    RAIL: { emoji: '🚆', label: 'Kereta', title: 'KERETA • JALUR REL',    note: 'Jalur rel ditampilkan sebagai garis titik' },
                    LAND: { emoji: '🚚', label: 'Darat',  title: 'TRUK • JALUR DARAT',    note: 'Ikon kendaraan tetap di rute' }
                }[vehicleMode];

                const vehicleIcon = L.divIcon({
                    className: 'ct-static-vehicle',
                    html: '<span style="display:block;font-size:' + (vehicleMode === 'AIR' ? '27px' : '23px') + ';line-height:30px;filter:drop-shadow(0 2px 5px rgba(0,0,0,.75));">' + modeInfo.emoji + '</span>',
                    iconSize: [34, 34], iconAnchor: [17, 17]
                });
                L.marker(vehiclePosition, {
                    icon: vehicleIcon, zIndexOffset: 1200, interactive: true
                }).addTo(map).bindPopup(createPopup(modeInfo.title, [
                    'Pengiriman: ' + shipmentNumber,
                    'Moda: ' + modeInfo.label + (baseMode === 'MULTI' ? ' (Multimoda)' : ''),
                    modeInfo.note
                ]));
            }
        });

        // Marker hijau untuk posisi tracking terakhir
        const trackingEvents = @json($trackingTerakhir);

        trackingEvents.forEach(function(event) {

            const latitude = event.latitude ?? event.location?.latitude;
            const longitude = event.longitude ?? event.location?.longitude;

            if (!validCoordinates(latitude, longitude)) {
                return;
            }

            const point = [Number(latitude), Number(longitude)];

            L.circleMarker(point, {
                radius: isCustomerMap ? 10 : 9,
                color: isCustomerMap ? '#F5D0FE' : '#087F5B',
                fillColor: isCustomerMap ? '#C026D3' : '#38BDF8',
                fillOpacity: 1,
                weight: 3,
                className: isCustomerMap ? 'customer-neon-marker' : ''
            })
            .addTo(map)
            .bindPopup(createPopup('POSISI TRACKING TERAKHIR', [
                'Pengiriman: ' + (event.shipment?.shipment_number ?? '-'),
                'Status: ' + (event.status ?? '-'),
                'Lokasi: ' + (event.location?.name ?? 'Tidak tercatat')
            ]));

            bounds.push(point);
        });

        if (bounds.length > 0) {
            map.fitBounds(bounds, {
                padding: [25, 25],
                maxZoom: 7
            });
        }
    }
</script>

</body>
</html>


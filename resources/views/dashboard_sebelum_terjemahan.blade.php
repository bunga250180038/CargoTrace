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
        body { font-family: Inter,sans-serif; background:#F4F6FA; color:#172B49; }
        .sidebar { background:linear-gradient(180deg,#101D35 0%,#0B172B 100%); }
        .menu-link { display:flex; align-items:center; gap:13px; padding:12px 14px; border-radius:10px; color:#A9B7CB; font-size:12px; font-weight:500; transition:.2s; }
        .menu-link:hover { color:#fff; background:rgba(255,255,255,.08); }
        .menu-active { color:#42D6A4; background:rgba(66,214,164,.13); font-weight:700; border-left:3px solid #42D6A4; }
        .menu-link i { width:19px; text-align:center; font-size:14px; }
        .panel { background:#fff; border:1px solid #E7ECF2; border-radius:15px; box-shadow:0 3px 12px rgba(20,40,70,.035); }
        .section-title { font-size:14px; font-weight:800; color:#172B49; }
        .small-label { color:#8996A8; font-size:10px; }
        .stat-icon { width:43px; height:43px; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
        .soft-input { width:100%; padding:12px 14px; border:1px solid #E1E8F0; border-radius:9px; background:#F8FAFC; outline:none; font-size:12px; color:#172B49; }
        .soft-input:focus { border-color:#42D6A4; box-shadow:0 0 0 3px rgba(66,214,164,.12); background:#fff; }
        .mint-button { background:#42D6A4; color:#10213C; padding:11px 16px; border-radius:9px; font-size:11px; font-weight:800; transition:.2s; }
        .mint-button:hover { background:#65E4B8; }
        .news-card { border:1px solid #E7ECF2; border-radius:12px; overflow:hidden; background:#fff; transition:.2s; }
        .news-card:hover { transform:translateY(-3px); box-shadow:0 8px 20px rgba(20,40,70,.08); }
        .news-image { width:100%; height:125px; object-fit:cover; background:#E9EEF4; }
        .news-no-image { height:125px; display:flex; justify-content:center; align-items:center; background:#EDF2F7; color:#8996A8; font-size:11px; }
        #map { width:100%; height:290px; border-radius:11px; z-index:1; }
        .status-badge { display:inline-block; padding:5px 9px; border-radius:6px; font-size:9px; font-weight:800; }
        .table-row:hover { background:#F5FAF8; }
        .weather-box { background:#F3F8F7; border:1px solid #E5F0EC; border-radius:10px; padding:11px; }

        .news-filter { border:1px solid #E7ECF2; background:#fff; color:#718096; padding:8px 13px; border-radius:999px; font-size:10px; font-weight:700; white-space:nowrap; transition:.2s; }
        .news-filter:hover { border-color:#42D6A4; color:#159A78; }
        .news-filter.active { background:#2563EB; border-color:#2563EB; color:#fff; }
        .news-feature { min-width:0; border-radius:13px; overflow:hidden; position:relative; background:#E9EEF4; height:220px; }
        .news-feature .news-feature-image { width:100%; height:220px; object-fit:cover; display:block; }
        .news-feature-placeholder { height:220px; display:flex; align-items:center; justify-content:center; color:#8996A8; background:#EDF2F7; }
        .news-feature-overlay { position:absolute; inset:25% 0 0; padding:15px; display:flex; flex-direction:column; justify-content:flex-end; color:#fff; background:linear-gradient(180deg,transparent 0%,rgba(8,20,39,.88) 100%); }
        .news-side { display:flex; flex-direction:column; gap:10px; min-width:0; }
        .news-side-item { display:flex; gap:10px; align-items:center; min-height:65px; padding:7px; border:1px solid #E7ECF2; border-radius:13px; background:#fff; transition:.2s; }
        .news-side-item:hover { border-color:#C9D8E8; box-shadow:0 5px 15px rgba(20,40,70,.06); }
        .news-side-image { width:88px; height:58px; flex-shrink:0; object-fit:cover; border-radius:9px; background:#EDF2F7; }
        .news-side-placeholder { width:88px; height:58px; flex-shrink:0; display:flex; align-items:center; justify-content:center; border-radius:9px; background:#EDF2F7; color:#8996A8; }
        .news-extra { display:none; }
        .news-extra.show { display:grid; }
        @media(max-width:900px) { .news-layout { grid-template-columns:1fr !important; } .news-feature,.news-feature .news-feature-image,.news-feature-placeholder { height:210px; min-height:210px; } }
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
            background:#10213C; color:#fff;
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
        .language-select:focus { border-color:#10213C; box-shadow:0 0 0 3px rgba(16,33,60,.1); }
        .language-submit {
            width:100%; padding:13px; border-radius:10px;
            background:#10213C; color:#fff; font-size:12px;
            font-weight:800; cursor:pointer; transition:.2s;
        }
        .language-submit:hover { background:#1D3B5D; }
    </style>
</head>

<body>
<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="sidebar w-64 shrink-0 flex flex-col p-4 text-white">

        <div class="flex items-center gap-3 px-2 py-3 mb-7">
            <div class="w-10 h-10 rounded-xl bg-[#42D6A4] text-[#10213C] flex items-center justify-center">
                <i class="fa-solid fa-ship text-xl"></i>
            </div>
            <div class="brand-text">
                <h1 class="font-extrabold text-lg tracking-wide">CargoTrace</h1>
                <p class="text-[9px] text-[#8FA2BB] tracking-wider">GLOBAL SHIPMENT PLATFORM</p>
            </div>
        </div>

        <div class="profile-text bg-white/5 rounded-xl p-3 mb-7 flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-[#42D6A4] text-[#10213C] flex items-center justify-center">
                <i class="fa-solid fa-user"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-bold truncate">{{ auth()->user()->name ?? 'Administrator' }}</p>
                <p class="text-[9px] text-[#91A2B8]">{{ auth()->user()->role ?? 'ADMIN' }}</p>
            </div>
        </div>

        <p class="menu-heading text-[9px] font-bold text-[#7387A2] tracking-widest px-3 mb-3">MENU UTAMA</p>

        <nav class="space-y-1">
            <a href="{{ route('dashboard') }}" class="menu-link menu-active">
                <i class="fa-solid fa-house"></i><span class="menu-text">Dashboard</span>
            </a>
            <a href="{{ route('pengiriman.index') }}" class="menu-link">
                <i class="fa-solid fa-box"></i><span class="menu-text">Pengiriman</span>
            </a>
            <a href="{{ route('pelacakan.index') }}" class="menu-link">
                <i class="fa-solid fa-location-dot"></i><span class="menu-text">Pelacakan</span>
            </a>
            <a href="{{ route('pengecualian.index') }}" class="menu-link">
                <i class="fa-solid fa-triangle-exclamation"></i><span class="menu-text">Pengecualian</span>
            </a>
            <a href="{{ route('notifikasi.index') }}" class="menu-link">
                <i class="fa-solid fa-bell"></i><span class="menu-text">Notifikasi Saya</span>
            </a>
            <a href="{{ route('cuaca.index') }}" class="menu-link">
                <i class="fa-solid fa-cloud-sun"></i><span class="menu-text">Informasi Cuaca</span>
            </a>
            <a href="{{ route('berita.index') }}" class="menu-link">
                <i class="fa-solid fa-newspaper"></i><span class="menu-text">Berita Global</span>
            </a>
        </nav>

        @if(auth()->user()->role === 'ADMIN')
        <p class="menu-heading text-[9px] font-bold text-[#7387A2] tracking-widest px-3 mt-8 mb-3">PENGELOLAAN</p>

        <nav class="space-y-1">
            <a href="{{ route('admin.pengguna.index') }}" class="menu-link">
                <i class="fa-solid fa-users"></i><span class="menu-text">Pengguna</span>
            </a>
            <a href="{{ route('admin.carrier.index') }}" class="menu-link">
                <i class="fa-solid fa-truck"></i><span class="menu-text">Carrier</span>
            </a>
            <a href="{{ route('admin.location.index') }}" class="menu-link">
                <i class="fa-solid fa-map-location-dot"></i><span class="menu-text">Lokasi</span>
            </a>
            <a href="{{ route('admin.configuration.index') }}" class="menu-link">
                <i class="fa-solid fa-gear"></i><span class="menu-text">Konfigurasi Sistem</span>
            </a>
            <a href="{{ route('admin.notifikasi.index') }}" class="menu-link">
                <i class="fa-solid fa-bell-concierge"></i><span class="menu-text">Semua Notifikasi</span>
            </a>

            <a href="{{ route('admin.log-aktivitas.index') }}" class="menu-link">
                <i class="fa-solid fa-clock-rotate-left"></i><span class="menu-text">Log Aktivitas</span>
            </a>
        </nav>

        @endif
        <div class="mt-auto pt-5 sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-link w-full text-left hover:bg-red-500/10 hover:text-red-300">
                    <i class="fa-solid fa-right-from-bracket"></i><span class="menu-text">Keluar</span>
                </button>
            </form>
        </div>
    </aside>


    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0">

        <header class="bg-white border-b border-[#E7ECF2] px-5 md:px-7 py-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-extrabold text-[#142642]">Dashboard</h2>
                <p class="text-[10px] text-[#8B98AA] mt-1">Pusat pemantauan pengiriman global CargoTrace</p>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-flex items-center gap-2 text-[10px] font-bold text-[#159A78] bg-[#E8F8F2] rounded-full px-3 py-2">
                    <i class="fa-solid fa-circle text-[6px]"></i>SYSTEM ONLINE
                </span>
                <button type="button" id="languageOpenBtn" title="Pilih Bahasa" aria-label="Pilih Bahasa" class="w-9 h-9 rounded-lg border border-[#D8E1ED] flex items-center justify-center text-[#142642] hover:bg-[#10213C] hover:text-white transition">
                    <i class="fa-solid fa-globe"></i>
                </button>
                <div class="w-9 h-9 rounded-full bg-[#10213C] text-[#42D6A4] flex items-center justify-center font-bold text-xs">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A',0,1)) }}
                </div>
            </div>
        </header>

        <div class="p-4 md:p-6 space-y-5">

            <!-- WELCOME -->
            <section class="rounded-2xl p-5 md:p-6 text-white bg-gradient-to-r from-[#10213C] to-[#1D3B5D] relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-[#42D6A4] text-[10px] font-bold tracking-widest mb-2">GLOBAL SHIPMENT VISIBILITY</p>
                    <h2 class="text-xl md:text-2xl font-extrabold">Selamat Datang, {{ auth()->user()->name ?? 'Administrator' }}!</h2>
                    <p class="text-xs text-[#C0CCDA] mt-2 max-w-xl">
                        Pantau seluruh aktivitas pengiriman, status perjalanan, dan informasi logistik global melalui CargoTrace.
                    </p>
                </div>
                <i class="fa-solid fa-earth-americas absolute -right-5 -bottom-12 text-[180px] text-white/5"></i>
            </section>

            <!-- LIMA KARTU STATISTIK -->
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">

                <div class="panel p-4 flex items-center gap-3">
                    <div class="stat-icon bg-[#E9F0FA] text-[#315B91]"><i class="fa-solid fa-box text-lg"></i></div>
                    <div><p class="text-[10px] text-[#8996A8]">Total Pengiriman</p><h3 class="text-2xl font-extrabold text-[#172B49] mt-1">{{ $totalPengiriman }}</h3></div>
                </div>

                <div class="panel p-4 flex items-center gap-3">
                    <div class="stat-icon bg-[#E8F7F2] text-[#159A78]"><i class="fa-solid fa-truck-fast text-lg"></i></div>
                    <div><p class="text-[10px] text-[#8996A8]">Dalam Perjalanan</p><h3 class="text-2xl font-extrabold text-[#172B49] mt-1">{{ $dalamPerjalanan }}</h3></div>
                </div>

                <div class="panel p-4 flex items-center gap-3">
                    <div class="stat-icon bg-[#E8F7F2] text-[#159A78]"><i class="fa-solid fa-circle-check text-lg"></i></div>
                    <div><p class="text-[10px] text-[#8996A8]">Terkirim</p><h3 class="text-2xl font-extrabold text-[#172B49] mt-1">{{ $terkirim }}</h3></div>
                </div>

                <div class="panel p-4 flex items-center gap-3">
                    <div class="stat-icon bg-[#FFF3E8] text-[#E58B35]"><i class="fa-solid fa-clock text-lg"></i></div>
                    <div><p class="text-[10px] text-[#8996A8]">Terlambat</p><h3 class="text-2xl font-extrabold text-[#172B49] mt-1">{{ $terlambat }}</h3></div>
                </div>

                <div class="panel p-4 flex items-center gap-3">
                    <div class="stat-icon bg-[#FFF0F0] text-[#D9534F]"><i class="fa-solid fa-triangle-exclamation text-lg"></i></div>
                    <div><p class="text-[10px] text-[#8996A8]">Pengecualian Aktif</p><h3 class="text-2xl font-extrabold text-[#172B49] mt-1">{{ $pengecualianAktif }}</h3></div>
                </div>

            </section>

            <!-- PENCARIAN GLOBAL -->
            <section class="panel p-5">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-[#E8F8F2] text-[#159A78] flex items-center justify-center">
                        <i class="fa-solid fa-earth-americas text-lg"></i>
                    </div>
                    <div>
                        <h3 class="section-title">Pencarian Informasi Global</h3>
                        <p class="small-label mt-1">Cari berita, cuaca, dan waktu berdasarkan lokasi.</p>
                    </div>
                </div>

                <form action="{{ route('dashboard') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">
                    <div class="md:col-span-5">
                        <label class="block text-[10px] font-bold text-[#53647A] mb-2">Negara atau Kota</label>
                        <input type="text" name="lokasi" value="{{ $pencarianLokasi }}" class="soft-input" placeholder="Contoh: Tokyo, Jepang..." required>
                    </div>
                    <div class="md:col-span-5">
                        <label class="block text-[10px] font-bold text-[#53647A] mb-2">Kata Kunci Berita</label>
                        <input type="text" name="kata_kunci" value="{{ $kataKunciBerita }}" class="soft-input" placeholder="Contoh: logistics, cargo...">
                    </div>
                    <div class="md:col-span-2 flex items-end">
                        <button type="submit" class="mint-button w-full">
                            <i class="fa-solid fa-magnifying-glass mr-1"></i>Cari
                        </button>
                    </div>
                </form>

                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <span class="text-[9px] text-[#8996A8] font-bold">PENCARIAN CEPAT:</span>
                    @foreach (['Indonesia','Arab Saudi','Singapura','Jepang','Amerika Serikat','Malaysia','Inggris','Australia'] as $negaraCepat)
                        <a href="{{ route('dashboard', ['lokasi'=>$negaraCepat,'kata_kunci'=>$kataKunciBerita]) }}" class="text-[9px] font-semibold px-3 py-2 rounded-lg bg-[#F1F5F9] text-[#53647A] hover:bg-[#E8F8F2] hover:text-[#159A78]">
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

                    <div class="panel p-5">
                        <div class="flex justify-between items-center mb-4">
                            <div>
                                <p class="small-label">LOKASI DIPILIH</p>
                                <h3 class="font-extrabold text-[#172B49] mt-2">{{ $lokasiInfo['nama'] }}</h3>
                                <p class="text-xs text-[#8996A8] mt-1">{{ $lokasiInfo['negara'] }}</p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-[#E8F8F2] text-[#159A78] flex items-center justify-center">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                        </div>
                        <div class="border-t border-[#EDF0F4] pt-4 space-y-3">
                            <div class="flex justify-between text-xs">
                                <span class="text-[#8996A8]">Zona waktu</span>
                                <span class="font-bold text-[#159A78]">{{ $zonaWaktu }}</span>
                            </div>
                            <div class="flex justify-between text-xs">
                                <span class="text-[#8996A8]">Koordinat</span>
                                <span class="font-semibold text-[#53647A]">{{ number_format($lokasiInfo['latitude'],3) }}, {{ number_format($lokasiInfo['longitude'],3) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="panel p-5">
                        <div class="flex justify-between items-center">
                            <div><p class="small-label">INFORMASI LINGKUNGAN</p><h3 class="font-bold text-[#172B49] mt-1">Cuaca Saat Ini</h3></div>
                            <div class="w-10 h-10 rounded-xl bg-[#E8F8F2] text-[#159A78] flex items-center justify-center"><i class="fa-solid fa-cloud-sun text-lg"></i></div>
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
                                <i class="fa-solid {{ $ikonCuaca }} text-4xl text-[#20B98A]"></i>
                                <div>
                                    <p class="text-3xl font-extrabold text-[#172B49]">{{ round($cuacaGlobal['temperature_2m'] ?? 0,1) }}°C</p>
                                    <p class="text-xs text-[#8996A8]">{{ $kondisiCuaca }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-2 mt-5">
                                <div class="weather-box">
                                    <i class="fa-solid fa-droplet text-[#159A78] text-xs"></i>
                                    <p class="text-[9px] text-[#8996A8] mt-2">Kelembapan</p>
                                    <p class="text-xs font-bold mt-1">{{ $cuacaGlobal['relative_humidity_2m'] ?? '-' }}%</p>
                                </div>
                                <div class="weather-box">
                                    <i class="fa-solid fa-wind text-[#159A78] text-xs"></i>
                                    <p class="text-[9px] text-[#8996A8] mt-2">Angin</p>
                                    <p class="text-xs font-bold mt-1">{{ $cuacaGlobal['wind_speed_10m'] ?? '-' }} km/j</p>
                                </div>
                                <div class="weather-box">
                                    <i class="fa-solid fa-temperature-half text-[#159A78] text-xs"></i>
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

                    <div class="panel p-5">
                        <div class="flex justify-between items-center">
                            <div><p class="small-label">WAKTU SETEMPAT</p><h3 class="font-bold text-[#172B49] mt-1">Jam Lokal</h3></div>
                            <div class="w-10 h-10 rounded-xl bg-[#E8F8F2] text-[#159A78] flex items-center justify-center"><i class="fa-regular fa-clock text-lg"></i></div>
                        </div>

                        @if($waktuLokal)
                            <div class="mt-6">
                                <p id="jamLokal" class="text-4xl font-extrabold tracking-tight text-[#159A78]">{{ $waktuLokal->format('H:i:s') }}</p>
                                <p id="tanggalLokal" class="text-xs text-[#8996A8] mt-2">{{ $waktuLokal->translatedFormat('l, d F Y') }}</p>
                            </div>
                            <div class="mt-5 pt-4 border-t border-[#EDF0F4]">
                                <p class="text-[9px] text-[#8996A8]">ZONA WAKTU LOKASI</p>
                                <p class="text-xs font-bold text-[#159A78] mt-1">{{ $zonaWaktu }}</p>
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

            <!-- WEATHER CENTER: PRAKIRAAN PER JAM DAN 7 HARI -->
            @if($lokasiInfo && !empty($cuacaGlobal))
                @php
                    $jamCuaca = $cuacaPerJam['time'] ?? [];
                    $suhuJam = $cuacaPerJam['temperature_2m'] ?? [];
                    $hujanJam = $cuacaPerJam['precipitation_probability'] ?? [];
                    $anginJam = $cuacaPerJam['wind_speed_10m'] ?? [];

                    $hariCuaca = $prakiraanHarian['time'] ?? [];
                    $suhuMaks = $prakiraanHarian['temperature_2m_max'] ?? [];
                    $suhuMin = $prakiraanHarian['temperature_2m_min'] ?? [];
                    $hujanHarian = $prakiraanHarian['precipitation_probability_max'] ?? [];
                    $kelembapanHarian = $prakiraanHarian['relative_humidity_2m_mean'] ?? [];
                    $curahHujanHarian = $prakiraanHarian['precipitation_sum'] ?? [];
                    $anginMaksHarian = $prakiraanHarian['wind_speed_10m_max'] ?? [];
                    $kodeHari = $prakiraanHarian['weather_code'] ?? [];
                    $kodeJam = $cuacaPerJam['weather_code'] ?? [];

                    // Pemetaan kode cuaca WMO Open-Meteo ke ikon.
                    $tentukanIkonCuaca = function ($kode) {
                        return match ((int) $kode) {
                            0 => ['ikon' => 'fa-sun', 'warna' => 'text-amber-500'],
                            1, 2 => ['ikon' => 'fa-cloud-sun', 'warna' => 'text-amber-500'],
                            3 => ['ikon' => 'fa-cloud', 'warna' => 'text-slate-500'],
                            45, 48 => ['ikon' => 'fa-smog', 'warna' => 'text-slate-500'],
                            51, 53, 55, 56, 57 => ['ikon' => 'fa-cloud-rain', 'warna' => 'text-sky-500'],
                            61, 63, 65, 66, 67, 80, 81, 82 => ['ikon' => 'fa-cloud-showers-heavy', 'warna' => 'text-sky-600'],
                            71, 73, 75, 77, 85, 86 => ['ikon' => 'fa-snowflake', 'warna' => 'text-cyan-500'],
                            95, 96, 99 => ['ikon' => 'fa-cloud-bolt', 'warna' => 'text-violet-600'],
                            default => ['ikon' => 'fa-cloud', 'warna' => 'text-slate-500'],
                        };
                    };

                    $risikoHujan = max(array_slice($hujanJam, 0, 24) ?: [0]);
                    $anginMaks = max(array_slice($anginJam, 0, 24) ?: [0]);
                @endphp

                <section class="panel p-5 space-y-6" id="weatherCenter">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#E8F8F2] text-[#159A78] flex items-center justify-center">
                                <i class="fa-solid fa-cloud-sun text-lg"></i>
                            </div>
                            <div>
                                <h3 class="section-title">Weather Center</h3>
                                <p class="small-label mt-1">Prakiraan cuaca untuk {{ $lokasiInfo['nama'] ?? 'lokasi terpilih' }}</p>
                            </div>
                        </div>
                        <span class="text-[9px] font-bold text-[#159A78] bg-[#E8F8F2] px-3 py-2 rounded-lg">
                            <i class="fa-solid fa-satellite-dish mr-1"></i> OPEN-METEO
                        </span>
                    </div>

                    <!-- INDIKATOR RISIKO CUACA -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="rounded-xl border border-[#EDF0F4] bg-[#F8FAFC] p-4">
                            <p class="text-[10px] font-bold text-[#8996A8] uppercase">Peluang Hujan Maks. 24 Jam</p>
                            <div class="flex items-center justify-between mt-2">
                                <p class="text-2xl font-extrabold text-[#172B49]">{{ round($risikoHujan) }}%</p>
                                <i class="fa-solid fa-cloud-rain text-xl text-[#5594CF]"></i>
                            </div>
                            <p class="text-[10px] mt-2 {{ $risikoHujan >= 70 ? 'text-orange-600' : 'text-[#159A78]' }}">
                                {{ $risikoHujan >= 70 ? 'Potensi hujan tinggi' : ($risikoHujan >= 40 ? 'Potensi hujan sedang' : 'Potensi hujan rendah') }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-[#EDF0F4] bg-[#F8FAFC] p-4">
                            <p class="text-[10px] font-bold text-[#8996A8] uppercase">Kecepatan Angin Maks. 24 Jam</p>
                            <div class="flex items-center justify-between mt-2">
                                <p class="text-2xl font-extrabold text-[#172B49]">{{ round($anginMaks, 1) }} <span class="text-xs">km/jam</span></p>
                                <i class="fa-solid fa-wind text-xl text-[#5594CF]"></i>
                            </div>
                            <p class="text-[10px] mt-2 {{ $anginMaks >= 40 ? 'text-orange-600' : 'text-[#159A78]' }}">
                                {{ $anginMaks >= 40 ? 'Angin relatif kencang' : 'Kecepatan angin relatif normal' }}
                            </p>
                        </div>
                    </div>

                    <!-- PRAKIRAAN PER JAM -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-sm font-bold text-[#172B49]">Prakiraan Per Jam</h4>
                            <span class="text-[9px] text-[#8996A8]">12 jam berikutnya · Waktu lokal</span>
                        </div>

                        @if(count($jamCuaca) > 0)
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2">
                                @for($i = 0; $i < min(12, count($jamCuaca)); $i++)
                                    <div class="rounded-xl bg-[#F8FAFC] border border-[#EDF0F4] p-3 text-center">
                                        <p class="text-[10px] text-[#8996A8] font-semibold">
                                            {{ \Carbon\Carbon::parse($jamCuaca[$i])->format('H:i') }}
                                        </p>
                                        @php $ikonJam = $tentukanIkonCuaca($kodeJam[$i] ?? -1); @endphp
                                        <i class="fa-solid {{ $ikonJam['ikon'] }} {{ $ikonJam['warna'] }} text-2xl my-3"></i>
                                        <p class="text-lg font-extrabold text-[#172B49]">
                                            {{ round($suhuJam[$i] ?? 0) }}°
                                        </p>
                                        <p class="text-[9px] text-[#5594CF] mt-1">
                                            <i class="fa-solid fa-cloud-rain"></i>
                                            {{ $hujanJam[$i] ?? 0 }}%
                                        </p>
                                        <p class="text-[9px] text-[#8996A8] mt-1">
                                            Angin {{ round($anginJam[$i] ?? 0) }}
                                        </p>
                                    </div>
                                @endfor
                            </div>
                        @else
                            <p class="text-xs text-[#8996A8] bg-[#F8FAFC] rounded-xl p-4">
                                Data prakiraan per jam belum tersedia.
                            </p>
                        @endif
                    </div>

                    <!-- PRAKIRAAN 7 HARI -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-sm font-bold text-[#172B49]">Prakiraan 7 Hari</h4>
                            <span class="text-[9px] text-[#8996A8]">Suhu dan peluang hujan</span>
                        </div>

                        @if(count($hariCuaca) > 0)
                            <div class="space-y-2">
                                @for($i = 0; $i < min(7, count($hariCuaca)); $i++)
                                    <div class="rounded-xl bg-[#F8FAFC] border border-[#EDF0F4] px-4 py-3 space-y-3">
                                        <div class="grid grid-cols-[1fr_auto_auto] items-center gap-3">
                                        <div class="flex items-center gap-3">
                                            @php $ikonHari = $tentukanIkonCuaca($kodeHari[$i] ?? -1); @endphp
                                            <i class="fa-solid {{ $ikonHari['ikon'] }} {{ $ikonHari['warna'] }} text-xl"></i>
                                            <div>
                                                <p class="text-xs font-bold text-[#172B49]">
                                                    {{ \Carbon\Carbon::parse($hariCuaca[$i])->translatedFormat('l, d M') }}
                                                </p>
                                                <p class="text-[9px] text-[#8996A8] mt-1">
                                                    Peluang hujan {{ $hujanHarian[$i] ?? 0 }}%
                                                </p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-xs font-bold text-[#172B49]">{{ round($suhuMaks[$i] ?? 0) }}°</p>
                                            <p class="text-[9px] text-[#8996A8]">Maks.</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-xs font-bold text-[#8996A8]">{{ round($suhuMin[$i] ?? 0) }}°</p>
                                            <p class="text-[9px] text-[#8996A8]">Min.</p>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-[10px] font-bold text-[#159A78]">
                                                {{ round($hujanHarian[$i] ?? 0) }}%
                                            </span>
                                        </div>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 border-t border-[#EDF0F4] pt-3">
                                            <p class="text-[10px] text-[#64748B]">
                                                <i class="fa-solid fa-droplet text-sky-500 mr-1"></i>
                                                Kelembapan:
                                                <strong class="text-[#172B49]">{{ round($kelembapanHarian[$i] ?? 0) }}%</strong>
                                            </p>
                                            <p class="text-[10px] text-[#64748B]">
                                                <i class="fa-solid fa-cloud-rain text-sky-500 mr-1"></i>
                                                Curah hujan:
                                                <strong class="text-[#172B49]">{{ number_format((float) ($curahHujanHarian[$i] ?? 0), 1) }} mm</strong>
                                            </p>
                                            <p class="text-[10px] text-[#64748B]">
                                                <i class="fa-solid fa-wind text-sky-500 mr-1"></i>
                                                Angin maks.:
                                                <strong class="text-[#172B49]">{{ round($anginMaksHarian[$i] ?? 0, 1) }} km/jam</strong>
                                            </p>
                                        </div>
                                    </div>
                                @endfor
                            </div>
                        @else
                            <p class="text-xs text-[#8996A8] bg-[#F8FAFC] rounded-xl p-4">
                                Data prakiraan 7 hari belum tersedia.
                            </p>
                        @endif
                    </div>

                    <p class="text-[9px] text-[#9AA6B5]">
                        Sumber: Open-Meteo API. Indikator risiko merupakan perkiraan berdasarkan data prakiraan, bukan peringatan resmi cuaca.
                    </p>
                </section>
            @endif
            <!-- BERITA GLOBAL: PREVIEW RINGKAS -->
            <section class="panel p-4 md:p-5" id="beritaGlobalSection">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#E8F8F2] text-[#159A78] flex items-center justify-center">
                            <i class="fa-regular fa-newspaper"></i>
                        </div>
                        <div>
                            <h3 class="section-title">Berita Terkini</h3>
                            <p class="small-label mt-1">Ringkasan berita logistik dan informasi global.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-[9px] bg-[#E8F8F2] text-[#159A78] px-3 py-2 rounded-lg font-bold">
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
                                    <img src="{{ $beritaUtama['gambar'] }}" alt="{{ $beritaUtama['judul'] }}" class="news-feature-image" loading="lazy" referrerpolicy="no-referrer"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="news-feature-placeholder" style="display:none;"><div class="text-center"><i class="fa-regular fa-image text-2xl mb-2"></i><p class="text-xs">Foto sumber tidak tersedia</p></div></div>
                                @else
                                    <div class="news-feature-placeholder"><div class="text-center"><i class="fa-regular fa-image text-2xl mb-2"></i><p class="text-xs">Foto sumber tidak tersedia</p></div></div>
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
                                            <img src="{{ $berita['gambar'] }}" alt="{{ $berita['judul'] }}" class="news-side-image" loading="lazy" referrerpolicy="no-referrer"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <span class="news-side-placeholder" style="display:none;"><i class="fa-regular fa-image"></i></span>
                                        @else
                                            <span class="news-side-placeholder"><i class="fa-regular fa-image"></i></span>
                                        @endif
                                    </a>
                                    <a href="{{ $berita['tautan'] }}" target="_blank" rel="noopener noreferrer" class="min-w-0 flex-1">
                                        <p class="text-[9px] font-bold text-[#159A78] mb-1">{{ $berita['sumber'] ?? 'Berita Global' }}</p>
                                        <h4 class="text-[10px] font-bold text-[#172B49] leading-snug line-clamp-2">{{ $berita['judul'] }}</h4>
                                        <p class="text-[8px] text-[#8996A8] mt-1">{{ $formatTanggalBerita($berita['tanggal'] ?? null) }}</p>
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="rounded-xl bg-[#F3F6FA] p-6 text-center text-xs text-[#8996A8]">Belum ada berita yang dapat ditampilkan.</div>
                @endif

                <p class="text-[9px] text-[#9AA6B5] mt-3">Berita lengkap, pencarian, kategori, dan foto dari sumber penerbit tersedia di halaman Berita.</p>
            </section>

            <!-- GRAFIK DAN PETA -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-4">

                <!-- GRAFIK STATUS -->
                <div class="panel p-5 lg:col-span-4">

                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="section-title">Statistik Pengiriman</h3>
                            <p class="small-label mt-1">Distribusi status pengiriman</p>
                        </div>

                        <i class="fa-solid fa-chart-column text-[#159A78]"></i>
                    </div>

                    <div class="h-64 mt-5">
                        <canvas id="shipmentChart"></canvas>
                    </div>

                </div>


                <!-- GRAFIK PENGECUALIAN -->
                <div class="panel p-5 lg:col-span-4">

                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="section-title">Analisis Pengecualian</h3>
                            <p class="small-label mt-1">Tingkat keparahan pengecualian</p>
                        </div>

                        <i class="fa-solid fa-chart-pie text-[#159A78]"></i>
                    </div>

                    <div class="h-64 mt-5">
                        <canvas id="delayChart"></canvas>
                    </div>

                </div>


                <!-- PETA -->
                <div class="panel p-5 lg:col-span-4">

                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="section-title">Peta Pelacakan</h3>
                            <p class="small-label mt-1">Lokasi asal dan tujuan pengiriman</p>
                        </div>

                        <i class="fa-solid fa-map-location-dot text-[#159A78]"></i>
                    </div>

                    <div id="map"></div>

                    <p class="text-[9px] text-[#9AA6B5] mt-2">
                        Peta OpenStreetMap
                    </p>

                </div>

            </section>


                        <!-- SHIPMENT ANALYTICS PANEL -->
            <section class="grid grid-cols-1 xl:grid-cols-2 gap-4">

                <!-- SHIPMENT TREND -->
                <div class="panel p-5">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="section-title">Shipment Performance</h3>
                            <p class="small-label mt-1">Tren pengiriman selama 7 hari terakhir</p>
                        </div>
                        <i class="fa-solid fa-chart-line text-[#159A78]"></i>
                    </div>
                    <div class="h-64">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>

                <!-- CARRIER PERFORMANCE -->
                <div class="panel p-5">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="section-title">Carrier Performance</h3>
                            <p class="small-label mt-1">Perbandingan pengiriman setiap ekspedisi</p>
                        </div>
                        <i class="fa-solid fa-truck-fast text-[#159A78]"></i>
                    </div>
                    <div class="h-64">
                        <canvas id="carrierChart"></canvas>
                    </div>
                </div>

            </section>

            <!-- LATEST TRACKING -->
            <section class="panel p-5">
                <div class="flex justify-between items-center mb-5">
                    <div>
                        <h3 class="section-title">Latest Shipment Tracking</h3>
                        <p class="small-label mt-1">Pembaruan tracking terakhir dari database</p>
                    </div>
                    <i class="fa-solid fa-location-crosshairs text-[#159A78]"></i>
                </div>

                <div class="space-y-3">
                    @forelse($trackingTerakhir as $tracking)
                        <div class="flex items-center gap-3 border-b border-[#EDF0F4] pb-3 last:border-0">

                            <div class="w-10 h-10 rounded-xl bg-[#E8F8F2] text-[#159A78] flex items-center justify-center shrink-0">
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
                                    <span class="text-[9px] font-bold text-[#159A78]">Koordinat tersedia</span>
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
            <section class="panel p-5" id="peringatanCuacaPengiriman">
                <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#E8F8F2] text-[#159A78] flex items-center justify-center">
                            <i class="fa-solid fa-cloud-bolt text-lg"></i>
                        </div>
                        <div>
                            <h3 class="section-title">Peringatan Cuaca Pengiriman</h3>
                            <p class="small-label mt-1">Analisis potensi risiko cuaca berdasarkan lokasi tracking</p>
                        </div>
                    </div>
                    <span class="text-[9px] font-bold text-[#159A78] bg-[#E8F8F2] px-3 py-2 rounded-lg">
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
                                        <i class="fa-solid fa-location-dot mr-1 text-[#159A78]"></i>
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
            <section class="panel p-5">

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
                            <i class="fa-solid fa-circle-check text-3xl text-[#42D6A4]"></i>
                            <p class="text-xs text-[#8996A8] mt-3">
                                Belum ada pengecualian aktif.
                            </p>
                        </div>

                    @endforelse

                </div>

            </section>


            <!-- TABEL AKTIVITAS PENGIRIMAN -->
            <section class="panel p-5">

                <div class="flex flex-wrap justify-between items-center gap-3 mb-5">

                    <div>
                        <h3 class="section-title">Aktivitas Pengiriman</h3>
                        <p class="small-label mt-1">Daftar pengiriman terbaru CargoTrace</p>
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
                                        'BOOKED' => 'bg-blue-100 text-blue-700',
                                        'PICKED_UP' => 'bg-indigo-100 text-indigo-700',
                                        'IN_TRANSIT' => 'bg-[#E8F8F2] text-[#159A78]',
                                        'DELIVERED' => 'bg-[#E8F8F2] text-[#159A78]',
                                    ];
                                @endphp

                                <tr class="table-row border-b border-[#EDF0F4] text-[10px]">

                                    <td class="p-3 font-bold text-[#159A78]">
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
                                        Belum ada data pengiriman.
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
                        '#42D6A4',
                        '#E8A45D',
                        '#159A78'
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
                        '#42D6A4',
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
                    borderColor: '#159A78',
                    backgroundColor: 'rgba(66,214,164,0.15)',
                    fill: true,
                    tension: 0.38,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointBackgroundColor: '#42D6A4'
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
                        backgroundColor: '#42D6A4',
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

        const map = L.map('map').setView([-2.5, 118], 4);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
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

            L.marker(point)
                .addTo(map)
                .bindPopup(createPopup(title, details));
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

            // Garis rute biru untuk pengiriman ini saja
            if (routePoints.length > 1) {
                L.polyline(routePoints, {
                    color: '#2563eb',
                    weight: 4,
                    opacity: 0.85
                }).addTo(map);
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
                radius: 9,
                color: '#087F5B',
                fillColor: '#42D6A4',
                fillOpacity: 1,
                weight: 3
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

    <!-- MODAL PILIH BAHASA -->
    <div id="languageModal" class="language-modal hidden" role="dialog" aria-modal="true" aria-labelledby="languageTitle">
        <div class="language-box">
            <div class="language-header">
                <div>
                    <h3 id="languageTitle" class="text-lg font-extrabold">Pengaturan Bahasa</h3>
                    <p class="text-xs text-slate-300 mt-1">Pilih bahasa CargoTrace</p>
                </div>
                <button type="button" id="languageCloseBtn" class="language-close" aria-label="Tutup">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="{{ route('language.save') }}" method="POST" class="p-6">
                @csrf
                <label for="languageSelect" class="block text-xs font-bold text-[#142642] mb-2">Pilih Bahasa</label>
                <select name="language" id="languageSelect" class="language-select" required>
                    <option value="id" @if(app()->getLocale() === 'id') selected @endif>🇮🇩 Bahasa Indonesia</option>
                    <option value="en" @if(app()->getLocale() === 'en') selected @endif>🇬🇧 English</option>
                </select>

                <button type="submit" class="language-submit mt-5">
                    <i class="fa-solid fa-check mr-2"></i>Simpan Bahasa
                </button>
            </form>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('languageModal');
            const openBtn = document.getElementById('languageOpenBtn');
            const closeBtn = document.getElementById('languageCloseBtn');

            if (!modal || !openBtn || !closeBtn) return;

            openBtn.addEventListener('click', function () {
                modal.classList.remove('hidden');
            });

            closeBtn.addEventListener('click', function () {
                modal.classList.add('hidden');
            });

            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    modal.classList.add('hidden');
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    modal.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>


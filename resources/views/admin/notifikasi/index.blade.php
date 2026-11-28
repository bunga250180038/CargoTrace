<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi | CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            font-family: Inter, sans-serif;
            background: #F3F6FC;
            color: #172B49;
        }

        .sidebar {
            background: linear-gradient(180deg,#111827 0%,#0B1220 100%);
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            border-radius: 10px;
            color: #A9B7CB;
            font-size: 12px;
            font-weight: 500;
            transition: .2s;
        }

        .menu-link:hover {
            color: white;
            background: rgba(255,255,255,.08);
        }

        .menu-active {
            color: #38BDF8;
            background: rgba(56,189,248,.13);
            font-weight: 700;
            border-left: 3px solid #38BDF8;
        }

        .menu-link i {
            width: 19px;
            text-align: center;
        }

        .panel {
            background: white;
            border: 1px solid #E7ECF2;
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(20,40,70,.035);
        }

        .soft-input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #E1E8F0;
            border-radius: 9px;
            background: #F8FAFC;
            outline: none;
            font-size: 11px;
            color: #172B49;
        }

        .soft-input:focus {
            border-color: #38BDF8;
            box-shadow: 0 0 0 3px rgba(56,189,248,.12);
        }

        .mint-button {
            background: #38BDF8;
            color: #111827;
            padding: 11px 16px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 800;
            transition: .2s;
        }

        .mint-button:hover {
            background: #7DD3FC;
        }

        .notification-item {
            border: 1px solid #EDF0F4;
            border-radius: 12px;
            padding: 16px;
            transition: .2s;
        }

        .notification-item:hover {
            background: #F8FBFA;
            border-color: #D9F1E8;
        }

        .unread {
            border-left: 4px solid #38BDF8;
            background: #FAFEFC;
        }

        .read {
            opacity: .78;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        @media(max-width:767px) {
            .sidebar {
                width: 68px;
                padding: 14px 8px;
            }

            .brand-text,
            .menu-text,
            .menu-heading,
            .profile-text,
            .sidebar-footer {
                display: none;
            }

            .menu-link {
                justify-content: center;
                padding: 13px 5px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/cargotrace-theme.css') }}">
</head>

<body>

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

        <div class="profile-text bg-white/5 rounded-xl p-3 mb-7 flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-[#38BDF8] text-[#111827] flex items-center justify-center">
                <i class="fa-solid fa-user"></i>
            </div>

            <div class="min-w-0">
                <p class="text-xs font-bold truncate">{{ auth()->user()->name }}</p>
                <p class="text-[9px] text-[#91A2B8]">{{ auth()->user()->role }}</p>
            </div>
        </div>

        <p class="menu-heading text-[9px] font-bold text-[#7387A2] tracking-widest px-3 mb-3">
            MENU UTAMA
        </p>

        <nav class="space-y-1">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="fa-solid fa-house"></i>
                <span class="menu-text">Dashboard</span>
            </a>

            <a href="{{ route('pengiriman.index') }}" class="menu-link">
                <i class="fa-solid fa-box"></i>
                <span class="menu-text">Pengiriman</span>
            </a>

            <a href="{{ route('pelacakan.index') }}" class="menu-link">
                <i class="fa-solid fa-location-dot"></i>
                <span class="menu-text">Pelacakan</span>
            </a>

            <a href="{{ route('pengecualian.index') }}" class="menu-link">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span class="menu-text">Pengecualian</span>
            </a>
        </nav>

        <p class="menu-heading text-[9px] font-bold text-[#7387A2] tracking-widest px-3 mt-8 mb-3">
            PENGELOLAAN
        </p>

        <nav class="space-y-1">
            <a href="{{ route('admin.pengguna.index') }}" class="menu-link">
                <i class="fa-solid fa-users"></i>
                <span class="menu-text">Pengguna</span>
            </a>

            <a href="{{ route('admin.notifikasi.index') }}" class="menu-link menu-active">
                <i class="fa-solid fa-bell"></i>
                <span class="menu-text">Notifikasi</span>
            </a>

            <a href="#" class="menu-link">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span class="menu-text">Log Aktivitas</span>
            </a>
        </nav>

        <div class="mt-auto pt-5 sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-link w-full text-left hover:bg-red-500/10 hover:text-red-300">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span class="menu-text">Keluar</span>
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0">

        <!-- HEADER -->
        <header class="bg-white border-b border-[#E7ECF2] px-5 md:px-7 py-4 flex justify-between items-center gap-3">
            <div>
                <h2 class="text-xl font-extrabold text-[#142642]">
                    Notifikasi
                </h2>

                <p class="text-[10px] text-[#8B98AA] mt-1">
                    Pusat informasi dan pemberitahuan CargoTrace
                </p>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-flex items-center gap-2 text-[10px] font-bold text-[#0284C7] bg-[#E0F2FE] rounded-full px-3 py-2">
                    <i class="fa-solid fa-circle text-[6px]"></i>
                    SYSTEM ONLINE
                </span>

                <div class="w-9 h-9 rounded-full bg-[#111827] text-[#38BDF8] flex items-center justify-center font-bold text-xs">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <div class="p-4 md:p-6 space-y-5">

            <!-- WELCOME -->
            <section class="rounded-2xl p-5 md:p-6 text-white bg-gradient-to-r from-[#111827] to-[#1D3B5D] relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-[#38BDF8] text-[10px] font-bold tracking-widest mb-2">
                        NOTIFICATION CENTER
                    </p>

                    <h2 class="text-xl md:text-2xl font-extrabold">
                        Pusat Notifikasi CargoTrace
                    </h2>

                    <p class="text-xs text-[#C0CCDA] mt-2 max-w-xl">
                        Pantau pemberitahuan aktivitas, informasi pengiriman,
                        dan pembaruan sistem CargoTrace.
                    </p>
                </div>

                <i class="fa-solid fa-bell absolute -right-5 -bottom-12 text-[150px] text-white/5"></i>
            </section>

            <!-- ALERT -->
            @if(session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-xs text-green-700">
                    <i class="fa-solid fa-circle-check mr-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <!-- STATISTICS -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">

                <div class="panel p-4 flex items-center gap-3">
                    <div class="stat-icon bg-[#E9F0FA] text-[#315B91]">
                        <i class="fa-solid fa-bell text-lg"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-[#8996A8]">Total Notifikasi</p>
                        <h3 class="text-2xl font-extrabold mt-1">{{ $totalNotifikasi }}</h3>
                    </div>
                </div>

                <div class="panel p-4 flex items-center gap-3">
                    <div class="stat-icon bg-[#FFF3E8] text-[#E58B35]">
                        <i class="fa-solid fa-envelope text-lg"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-[#8996A8]">Belum Dibaca</p>
                        <h3 class="text-2xl font-extrabold mt-1">{{ $belumDibaca }}</h3>
                    </div>
                </div>

                <div class="panel p-4 flex items-center gap-3">
                    <div class="stat-icon bg-[#E0F2FE] text-[#0284C7]">
                        <i class="fa-solid fa-envelope-open text-lg"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-[#8996A8]">Sudah Dibaca</p>
                        <h3 class="text-2xl font-extrabold mt-1">{{ $sudahDibaca }}</h3>
                    </div>
                </div>

                <div class="panel p-4 flex items-center gap-3">
                    <div class="stat-icon bg-[#E9F0FA] text-[#315B91]">
                        <i class="fa-solid fa-circle-info text-lg"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-[#8996A8]">Informasi</p>
                        <h3 class="text-2xl font-extrabold mt-1">{{ $totalInfo }}</h3>
                    </div>
                </div>

            </section>

            <!-- NOTIFICATION LIST -->
            <section class="panel p-5">

                <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
                    <div>
                        <h3 class="text-sm font-extrabold text-[#172B49]">
                            Daftar Notifikasi
                        </h3>

                        <p class="text-[10px] text-[#8996A8] mt-1">
                            Seluruh pemberitahuan yang tersimpan di database.
                        </p>
                    </div>

                    @if($belumDibaca > 0)
                        <form action="{{ route('admin.notifikasi.read-all') }}" method="POST">
                            @csrf

                            <button type="submit" class="mint-button">
                                <i class="fa-solid fa-check-double mr-1"></i>
                                Tandai Semua Dibaca
                            </button>
                        </form>
                    @endif
                </div>

                <!-- SEARCH AND FILTER -->
                <form method="GET"
                      action="{{ route('admin.notifikasi.index') }}"
                      class="grid grid-cols-1 md:grid-cols-12 gap-3 mb-5">

                    <div class="md:col-span-5">
                        <input type="text"
                               name="search"
                               class="soft-input"
                               placeholder="Cari judul, pesan, atau pengguna..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="md:col-span-3">
                        <select name="type" class="soft-input">
                            <option value="">Semua Jenis</option>
                            <option value="INFO" @selected(request('type') === 'INFO')>Informasi</option>
                            <option value="SUCCESS" @selected(request('type') === 'SUCCESS')>Berhasil</option>
                            <option value="WARNING" @selected(request('type') === 'WARNING')>Peringatan</option>
                            <option value="ERROR" @selected(request('type') === 'ERROR')>Kesalahan</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <select name="status" class="soft-input">
                            <option value="">Semua Status</option>
                            <option value="unread" @selected(request('status') === 'unread')>Belum Dibaca</option>
                            <option value="read" @selected(request('status') === 'read')>Sudah Dibaca</option>
                        </select>
                    </div>

                    <div class="md:col-span-2 flex gap-2">
                        <button type="submit" class="mint-button flex-1">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            Cari
                        </button>
                        <a href="{{ route('admin.notifikasi.index') }}"
                           class="px-3 py-3 rounded-lg border border-[#E1E8F0] text-[#64748B] text-[11px] font-bold">
                            Reset
                        </a>
                    </div>

                </form>

                <!-- LIST -->
                <div class="space-y-3">

                    @forelse($notifikasi as $item)

                        <article class="notification-item {{ is_null($item->read_at) ? 'unread' : 'read' }}">

                            <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">

                                <div class="flex gap-3 min-w-0">

                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0
                                        @if($item->type === 'SUCCESS') bg-[#E0F2FE] text-[#0284C7]
                                        @elseif($item->type === 'WARNING') bg-[#FFF3E8] text-[#E58B35]
                                        @elseif($item->type === 'ERROR') bg-[#FFF0F0] text-[#D9534F]
                                        @else bg-[#E9F0FA] text-[#315B91]
                                        @endif">

                                        @if($item->type === 'SUCCESS')
                                            <i class="fa-solid fa-circle-check"></i>
                                        @elseif($item->type === 'WARNING')
                                            <i class="fa-solid fa-triangle-exclamation"></i>
                                        @elseif($item->type === 'ERROR')
                                            <i class="fa-solid fa-circle-exclamation"></i>
                                        @else
                                            <i class="fa-solid fa-circle-info"></i>
                                        @endif

                                    </div>

                                    <div class="min-w-0">

                                        <div class="flex flex-wrap items-center gap-2">
                                            <h4 class="text-xs font-extrabold text-[#172B49]">
                                                {{ $item->title }}
                                            </h4>

                                            @if(is_null($item->read_at))
                                                <span class="rounded-full bg-[#E0F2FE] text-[#0284C7] px-2 py-1 text-[8px] font-extrabold">
                                                    BARU
                                                </span>
                                            @else
                                                <span class="rounded-full bg-[#F1F4F7] text-[#7A899B] px-2 py-1 text-[8px] font-bold">
                                                    SUDAH DIBACA
                                                </span>
                                            @endif
                                        </div>

                                        <p class="text-[11px] text-[#64748B] mt-2 leading-relaxed">
                                            {{ $item->message }}
                                        </p>

                                        <div class="flex flex-wrap gap-x-4 gap-y-1 mt-3 text-[9px] text-[#8996A8]">
                                            <span>
                                                <i class="fa-solid fa-user mr-1"></i>
                                                {{ $item->user?->name ?? 'Pengguna tidak tersedia' }}
                                            </span>

                                            @if($item->shipment)
                                                <span>
                                                    <i class="fa-solid fa-box mr-1"></i>
                                                    {{ $item->shipment->shipment_number ?? 'Pengiriman terkait' }}
                                                </span>
                                            @endif

                                            <span>
                                                <i class="fa-regular fa-clock mr-1"></i>
                                                {{ $item->created_at?->format('d/m/Y H:i') ?? '-' }}
                                            </span>
                                        </div>

                                    </div>

                                </div>

                                @if(is_null($item->read_at))
                                    <form action="{{ route('admin.notifikasi.read', $item) }}" method="POST">
                                        @csrf

                                        <button type="submit"
                                                class="shrink-0 px-3 py-2 rounded-lg bg-[#E0F2FE] text-[#0284C7] hover:bg-[#BAE6FD] text-[10px] font-bold">
                                            <i class="fa-solid fa-check mr-1"></i>
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @endif

                            </div>

                        </article>

                    @empty

                        <div class="text-center py-12">
                            <div class="w-14 h-14 rounded-full bg-[#F1F5F9] text-[#A5B2C2] flex items-center justify-center mx-auto">
                                <i class="fa-solid fa-bell-slash text-xl"></i>
                            </div>

                            <h4 class="text-sm font-bold text-[#53647A] mt-4">
                                Belum Ada Notifikasi
                            </h4>

                            <p class="text-[10px] text-[#8996A8] mt-2">
                                Notifikasi yang tersimpan akan ditampilkan di halaman ini.
                            </p>
                        </div>

                    @endforelse

                </div>

                <!-- PAGINATION -->
                <div class="mt-5 text-xs">
                    {{ $notifikasi->links() }}
                </div>

            </section>

            <footer class="text-center text-[9px] text-[#9AA6B5] py-4">
                © {{ date('Y') }} CargoTrace — Global Shipment Visibility & Tracking Platform
            </footer>

        </div>
    </main>

</div>

</body>
</html>

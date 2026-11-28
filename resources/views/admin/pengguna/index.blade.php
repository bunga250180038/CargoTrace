<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna | CargoTrace</title>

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
            background: white;
        }

        .table-row:hover {
            background: #F0F9FF;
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

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 800;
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
            <a href="{{ route('admin.pengguna.index') }}" class="menu-link menu-active">
                <i class="fa-solid fa-users"></i>
                <span class="menu-text">Pengguna</span>
            </a>

            <a href="#" class="menu-link">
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
                    Manajemen Pengguna
                </h2>

                <p class="text-[10px] text-[#8B98AA] mt-1">
                    Pengelolaan akun pengguna CargoTrace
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
                        USER MANAGEMENT
                    </p>

                    <h2 class="text-xl md:text-2xl font-extrabold">
                        Kelola Pengguna CargoTrace
                    </h2>

                    <p class="text-xs text-[#C0CCDA] mt-2 max-w-xl">
                        Pantau dan kelola akun Administrator, Logistics Operator,
                        serta Customer dalam satu halaman.
                    </p>
                </div>

                <i class="fa-solid fa-users absolute -right-5 -bottom-12 text-[150px] text-white/5"></i>
            </section>

            <!-- NOTIFICATIONS -->
            @if(session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-xs text-green-700">
                    <i class="fa-solid fa-circle-check mr-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-700">
                    <i class="fa-solid fa-circle-exclamation mr-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- STATISTICS -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">

                <div class="panel p-4 flex items-center gap-3">
                    <div class="stat-icon bg-[#E9F0FA] text-[#315B91]">
                        <i class="fa-solid fa-users text-lg"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-[#8996A8]">Total Pengguna</p>
                        <h3 class="text-2xl font-extrabold mt-1">{{ $totalPengguna }}</h3>
                    </div>
                </div>

                <div class="panel p-4 flex items-center gap-3">
                    <div class="stat-icon bg-[#E0F2FE] text-[#0284C7]">
                        <i class="fa-solid fa-user-shield text-lg"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-[#8996A8]">Administrator</p>
                        <h3 class="text-2xl font-extrabold mt-1">{{ $totalAdmin }}</h3>
                    </div>
                </div>

                <div class="panel p-4 flex items-center gap-3">
                    <div class="stat-icon bg-[#FFF3E8] text-[#E58B35]">
                        <i class="fa-solid fa-user-gear text-lg"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-[#8996A8]">Operator</p>
                        <h3 class="text-2xl font-extrabold mt-1">{{ $totalOperator }}</h3>
                    </div>
                </div>

                <div class="panel p-4 flex items-center gap-3">
                    <div class="stat-icon bg-[#E9F0FA] text-[#315B91]">
                        <i class="fa-solid fa-user text-lg"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-[#8996A8]">Customer</p>
                        <h3 class="text-2xl font-extrabold mt-1">{{ $totalCustomer }}</h3>
                    </div>
                </div>

            </section>

            <!-- USER TABLE -->
            <section class="panel p-5">

                <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
                    <div>
                        <h3 class="text-sm font-extrabold text-[#172B49]">
                            Daftar Pengguna
                        </h3>

                        <p class="text-[10px] text-[#8996A8] mt-1">
                            Data seluruh akun yang terdaftar di CargoTrace.
                        </p>
                    </div>

                    <a href="{{ route('admin.pengguna.create') }}" class="mint-button">
                        <i class="fa-solid fa-plus mr-1"></i>
                        Tambah Pengguna
                    </a>
                </div>

                <!-- SEARCH AND FILTER -->
                <form method="GET"
                      action="{{ route('admin.pengguna.index') }}"
                      class="grid grid-cols-1 md:grid-cols-12 gap-3 mb-5">

                    <div class="md:col-span-6">
                        <input type="text"
                               name="search"
                               class="soft-input"
                               placeholder="Cari nama atau email pengguna..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="md:col-span-3">
                        <select name="role" class="soft-input">
                            <option value="">Semua Role</option>
                            <option value="ADMIN" @selected(request('role') === 'ADMIN')>Administrator</option>
                            <option value="OPERATOR" @selected(request('role') === 'OPERATOR')>Operator</option>
                            <option value="CUSTOMER" @selected(request('role') === 'CUSTOMER')>Customer</option>
                        </select>
                    </div>

                    <div class="md:col-span-3 flex gap-2">
                        <button type="submit" class="mint-button flex-1">
                            <i class="fa-solid fa-magnifying-glass mr-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('admin.pengguna.index') }}"
                           class="px-4 py-3 rounded-lg border border-[#E1E8F0] text-[#64748B] text-[11px] font-bold hover:bg-[#F3F6FC]">
                            Reset
                        </a>
                    </div>

                </form>

                <!-- TABLE -->
                <div class="overflow-x-auto">

                    <table class="w-full text-left whitespace-nowrap">

                        <thead>
                            <tr class="bg-[#F3F6FA] text-[#64748B] text-[10px]">
                                <th class="p-3 rounded-l-lg">No.</th>
                                <th class="p-3">Nama Pengguna</th>
                                <th class="p-3">Email</th>
                                <th class="p-3">Role</th>
                                <th class="p-3">Tanggal Bergabung</th>
                                <th class="p-3 rounded-r-lg text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($pengguna as $index => $user)

                                <tr class="table-row border-b border-[#EDF0F4] text-[10px]">

                                    <td class="p-3 text-[#8996A8]">
                                        {{ $pengguna->firstItem() + $index }}
                                    </td>

                                    <td class="p-3 font-bold text-[#344761]">
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 rounded-full bg-[#E0F2FE] text-[#0284C7] flex items-center justify-center font-bold">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            {{ $user->name }}
                                        </div>
                                    </td>

                                    <td class="p-3 text-[#64748B]">
                                        {{ $user->email }}
                                    </td>

                                    <td class="p-3">
                                        @if($user->role === 'ADMIN')
                                            <span class="status-badge bg-[#E0F2FE] text-[#0284C7]">ADMINISTRATOR</span>
                                        @elseif($user->role === 'OPERATOR')
                                            <span class="status-badge bg-[#FFF3E8] text-[#C27A2C]">OPERATOR</span>
                                        @else
                                            <span class="status-badge bg-[#E9F0FA] text-[#315B91]">CUSTOMER</span>
                                        @endif
                                    </td>

                                    <td class="p-3 text-[#64748B]">
                                        {{ $user->created_at?->format('d/m/Y') ?? '-' }}
                                    </td>

                                    <td class="p-3 text-center">
                                        <div class="flex justify-center items-center gap-2">

                                            <a href="{{ route('admin.pengguna.edit', $user) }}"
                                               class="px-3 py-2 rounded-lg bg-[#E0F2FE] text-[#0284C7] hover:bg-[#BAE6FD] font-bold">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                                Edit
                                            </a>

                                            @if($user->id !== auth()->id())
                                                <form action="{{ route('admin.pengguna.destroy', $user) }}"
                                                      method="POST">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="px-3 py-2 rounded-lg bg-[#FFF0F0] text-[#D9534F] hover:bg-[#FFE1E1] font-bold">
                                                        <i class="fa-solid fa-trash"></i>
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="p-10 text-center">
                                        <i class="fa-solid fa-users text-3xl text-[#C5CFDA]"></i>
                                        <p class="text-xs text-[#8996A8] mt-3">
                                            Belum ada data pengguna.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>

                </div>

                <!-- PAGINATION -->
                <div class="mt-5 text-xs">
                    {{ $pengguna->links() }}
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

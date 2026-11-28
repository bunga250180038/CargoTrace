<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas | CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; background: #F3F6FC; }
        .sidebar {
            background: linear-gradient(180deg, #111827 0%, #0B1220 100%);
        }
        .menu-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 13px;
            color: #B8C7DD;
            transition: .2s;
        }
        .menu-link:hover { background: rgba(255,255,255,.08); color: white; }
        .menu-active {
            background: rgba(56,189,248,.15);
            color: #38BDF8;
            border-left: 3px solid #38BDF8;
        }
        .card {
            background: white;
            border: 1px solid #E7ECF3;
            border-radius: 18px;
            box-shadow: 0 5px 18px rgba(15,35,65,.035);
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/cargotrace-theme.css') }}">
</head>

<body class="text-[#172B49]">

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="sidebar w-[280px] min-h-screen flex flex-col text-white shrink-0">

        <div class="px-7 py-8 flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-[#38BDF8] flex items-center justify-center text-[#111827] text-xl">
                <i class="fa-solid fa-ship"></i>
            </div>
            <div>
                <h1 class="font-extrabold text-xl">CargoTrace</h1>
                <p class="text-[10px] tracking-widest text-blue-300 mt-1">GLOBAL SHIPMENT PLATFORM</p>
            </div>
        </div>

        <div class="mx-6 mb-7 p-4 rounded-2xl bg-white/5 flex items-center gap-3">
            <div class="w-11 h-11 rounded-full bg-[#38BDF8] text-[#111827] flex items-center justify-center text-lg">
                <i class="fa-solid fa-user"></i>
            </div>
            <div>
                <p class="font-bold text-sm">{{ auth()->user()->name }}</p>
                <p class="text-xs text-blue-300">ADMIN</p>
            </div>
        </div>

        <nav class="px-6 flex-1">

            <p class="text-[11px] font-bold tracking-widest text-blue-300 mb-4 px-3">MENU UTAMA</p>

            <a href="{{ route('dashboard') }}" class="menu-link mb-2">
                <i class="fa-solid fa-house w-5"></i> Dashboard
            </a>

            <a href="{{ route('pengiriman.index') }}" class="menu-link mb-2">
                <i class="fa-solid fa-box w-5"></i> Pengiriman
            </a>

            <a href="{{ route('pelacakan.index') }}" class="menu-link mb-2">
                <i class="fa-solid fa-location-dot w-5"></i> Pelacakan
            </a>

            <a href="{{ route('pengecualian.index') }}" class="menu-link mb-2">
                <i class="fa-solid fa-triangle-exclamation w-5"></i> Pengecualian
            </a>

            <p class="text-[11px] font-bold tracking-widest text-blue-300 mt-9 mb-4 px-3">PENGELOLAAN</p>

            <a href="{{ route('admin.pengguna.index') }}" class="menu-link mb-2">
                <i class="fa-solid fa-users w-5"></i> Pengguna
            </a>

            <a href="{{ route('admin.notifikasi.index') }}" class="menu-link mb-2">
                <i class="fa-solid fa-bell w-5"></i> Notifikasi
            </a>

            <a href="{{ route('admin.log-aktivitas.index') }}" class="menu-link menu-active mb-2">
                <i class="fa-solid fa-clock-rotate-left w-5"></i> Log Aktivitas
            </a>

        </nav>

        <div class="px-6 pb-7">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-link w-full text-left">
                    <i class="fa-solid fa-right-from-bracket w-5"></i> Keluar
                </button>
            </form>
        </div>
    </aside>


    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0">

        <!-- HEADER -->
        <header class="bg-white px-8 py-6 border-b border-gray-100 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-extrabold">Log Aktivitas</h2>
                <p class="text-sm text-slate-400 mt-1">Riwayat aktivitas pengguna CargoTrace</p>
            </div>

            <div class="flex items-center gap-4">
                <div class="bg-[#E0F2FE] text-emerald-600 rounded-full px-4 py-2 text-xs font-bold">
                    <i class="fa-solid fa-circle text-[8px] mr-2"></i>
                    SYSTEM ONLINE
                </div>
                <div class="w-11 h-11 bg-[#111827] text-[#38BDF8] rounded-full flex items-center justify-center font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>


        <div class="p-7 lg:p-8">

            <!-- WELCOME BANNER -->
            <section class="rounded-[20px] p-8 text-white mb-6"
                style="background:linear-gradient(110deg,#111827,#203F60);">

                <p class="text-[#38BDF8] text-xs font-extrabold tracking-widest mb-3">
                    ACTIVITY MONITORING
                </p>

                <h1 class="text-3xl font-extrabold mb-3">
                    Riwayat Aktivitas CargoTrace
                </h1>

                <p class="text-blue-100 text-sm">
                    Pantau dan tinjau seluruh aktivitas pengguna yang tercatat di sistem CargoTrace.
                </p>
            </section>


            <!-- STATISTICS -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-7">

                <div class="card p-5 flex items-center gap-4">
                    <div class="w-13 h-13 min-w-13 h-13 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Total Aktivitas</p>
                        <h3 class="text-3xl font-extrabold mt-1">{{ number_format($totalAktivitas) }}</h3>
                    </div>
                </div>

                <div class="card p-5 flex items-center gap-4">
                    <div class="w-13 h-13 min-w-13 h-13 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-calendar-day"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Aktivitas Hari Ini</p>
                        <h3 class="text-3xl font-extrabold mt-1">{{ number_format($aktivitasHariIni) }}</h3>
                    </div>
                </div>

                <div class="card p-5 flex items-center gap-4">
                    <div class="w-13 h-13 min-w-13 h-13 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Pengguna Beraktivitas</p>
                        <h3 class="text-3xl font-extrabold mt-1">{{ number_format($totalPengguna) }}</h3>
                    </div>
                </div>

            </section>


            <!-- ACTIVITY TABLE -->
            <section class="card p-6">

                <div class="mb-5">
                    <h3 class="font-extrabold text-lg">Daftar Log Aktivitas</h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Seluruh riwayat aktivitas yang tersimpan di database.
                    </p>
                </div>

                <!-- SEARCH AND FILTER -->
                <form action="{{ route('admin.log-aktivitas.index') }}" method="GET"
                    class="grid grid-cols-1 lg:grid-cols-12 gap-3 mb-6">

                    <div class="lg:col-span-6">
                        <input type="text" name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari pengguna, aktivitas, atau deskripsi..."
                            class="w-full h-12 px-4 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-emerald-400">
                    </div>

                    <div class="lg:col-span-3">
                        <select name="action"
                            class="w-full h-12 px-4 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-emerald-400">
                            <option value="">Semua Aktivitas</option>
                            @foreach($daftarAksi as $aksi)
                                <option value="{{ $aksi }}" {{ request('action') == $aksi ? 'selected' : '' }}>
                                    {{ $aksi }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-3 flex gap-2">
                        <button type="submit"
                            class="flex-1 h-12 rounded-xl bg-[#38BDF8] text-[#111827] font-bold text-sm hover:bg-emerald-400">
                            <i class="fa-solid fa-magnifying-glass mr-1"></i> Cari
                        </button>

                        <a href="{{ route('admin.log-aktivitas.index') }}"
                            class="h-12 px-4 flex items-center justify-center rounded-xl border border-slate-200 text-slate-500 text-sm font-semibold">
                            Reset
                        </a>
                    </div>
                </form>


                <!-- TABLE -->
                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-slate-50 text-slate-500">
                            <tr>
                                <th class="p-4 rounded-l-xl font-semibold">Pengguna</th>
                                <th class="p-4 font-semibold">Aktivitas</th>
                                <th class="p-4 font-semibold">Deskripsi</th>
                                <th class="p-4 font-semibold">Objek</th>
                                <th class="p-4 font-semibold">Harga Pengiriman</th>
                                <th class="p-4 rounded-r-xl font-semibold">Waktu</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse($aktivitas as $item)

                                <tr class="hover:bg-slate-50/70">

                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-sky-50 text-sky-700 flex items-center justify-center font-bold">
                                                {{ strtoupper(substr($item->user->name ?? 'S', 0, 1)) }}
                                            </div>

                                            <div>
                                                <p class="font-bold text-slate-700">
                                                    {{ $item->user->name ?? 'Pengguna Tidak Tersedia' }}
                                                </p>
                                                <p class="text-xs text-slate-400">
                                                    {{ $item->user->role ?? '-' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="p-4">
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-sky-50 text-sky-700 text-xs font-bold">
                                            {{ $item->action }}
                                        </span>
                                    </td>

                                    <td class="p-4 max-w-xs">
                                        <p class="text-slate-600 leading-relaxed">
                                            {{ $item->description ?: 'Tidak ada deskripsi' }}
                                        </p>
                                    </td>

                                    <td class="p-4">
                                        <p class="font-semibold text-slate-600">
                                            {{ $item->entity_type ?: '-' }}
                                        </p>
                                        @if($item->entity_id)
                                            <p class="text-xs text-slate-400">
                                                ID: {{ $item->entity_id }}
                                            </p>
                                        @endif
                                    </td>

                                    <td class="p-4 whitespace-nowrap">
                                        @php
                                            $nilaiHarga = $item->new_values['shipping_price'] ?? $item->old_values['shipping_price'] ?? $item->shipment_price_record?->shipping_price;
                                            $mataUangHarga = $item->new_values['currency_code'] ?? $item->old_values['currency_code'] ?? $item->shipment_price_record?->currency_code ?? 'IDR';
                                        @endphp
                                        @if($nilaiHarga !== null && $nilaiHarga !== '')
                                            <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-extrabold">
                                                @money($nilaiHarga, $mataUangHarga)
                                            </span>
                                        @else
                                            <span class="text-slate-400 text-xs">—</span>
                                        @endif
                                    </td>

                                    <td class="p-4 whitespace-nowrap">
                                        <p class="font-semibold text-slate-600">
                                            {{ $item->created_at?->format('d/m/Y') }}
                                        </p>
                                        <p class="text-xs text-slate-400 mt-1">
                                            {{ $item->created_at?->format('H:i:s') }}
                                        </p>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="py-20 text-center">
                                        <div class="w-16 h-16 mx-auto rounded-full bg-[#F3F6FC] flex items-center justify-center text-slate-400 text-2xl mb-4">
                                            <i class="fa-solid fa-clock-rotate-left"></i>
                                        </div>

                                        <h4 class="font-bold text-slate-600 text-base">
                                            Belum Ada Log Aktivitas
                                        </h4>

                                        <p class="text-xs text-slate-400 mt-2">
                                            Aktivitas yang tercatat di sistem akan ditampilkan di halaman ini.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <!-- PAGINATION -->
                @if($aktivitas->hasPages())
                    <div class="mt-6 pt-5 border-t border-slate-100">
                        {{ $aktivitas->links() }}
                    </div>
                @endif

            </section>


            <!-- RECENT ACTIVITIES -->
            <section class="card p-6 mt-6">

                <h3 class="font-extrabold text-lg">Aktivitas Terbaru</h3>
                <p class="text-xs text-slate-400 mt-1 mb-5">
                    Lima aktivitas terakhir yang tercatat dalam sistem.
                </p>

                @forelse($aktivitasTerbaru as $recent)

                    <div class="flex gap-4 py-4 border-b border-slate-100 last:border-0">

                        <div class="w-10 h-10 shrink-0 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <i class="fa-solid fa-bolt"></i>
                        </div>

                        <div class="flex-1">
                            <p class="font-bold text-sm text-slate-700">
                                {{ $recent->action }}
                            </p>

                            <p class="text-xs text-slate-500 mt-1">
                                {{ $recent->description ?: 'Tidak ada deskripsi' }}
                            </p>
                            @php
                                $hargaRecent = $recent->new_values['shipping_price'] ?? $recent->old_values['shipping_price'] ?? $recent->shipment_price_record?->shipping_price;
                                $currencyRecent = $recent->new_values['currency_code'] ?? $recent->old_values['currency_code'] ?? $recent->shipment_price_record?->currency_code ?? 'IDR';
                            @endphp
                            @if($hargaRecent !== null && $hargaRecent !== '')
                                <p class="text-xs font-bold text-emerald-700 mt-2">
                                    <i class="fa-solid fa-money-bill-wave mr-1"></i>
                                    Harga Pengiriman: @money($hargaRecent, $currencyRecent)
                                </p>
                            @endif

                            <p class="text-xs text-slate-400 mt-2">
                                {{ $recent->created_at?->format('d M Y, H:i:s') }}
                            </p>
                        </div>

                    </div>

                @empty

                    <div class="py-8 text-center text-sm text-slate-400">
                        Belum ada aktivitas terbaru.
                    </div>

                @endforelse

            </section>

            <footer class="text-center text-xs text-slate-400 py-8">
                © {{ date('Y') }} CargoTrace — Global Shipment Visibility & Tracking Platform
            </footer>

        </div>
    </main>

</div>

</body>
</html>

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Global | CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * { box-sizing: border-box; }
        body { font-family: Inter,sans-serif; background:#F3F6FC; color:#172554; }
        .sidebar { background:linear-gradient(180deg,#111827 0%,#0B1220 100%); }
        .menu-link { display:flex; align-items:center; gap:13px; padding:12px 14px; border-radius:10px; color:#A9B7CB; font-size:12px; font-weight:500; transition:.2s; }
        .menu-link:hover { color:#fff; background:rgba(255,255,255,.08); }
        .menu-active { color:#38BDF8; background:rgba(56,189,248,.13); font-weight:700; border-left:3px solid #38BDF8; }
        .menu-link i { width:19px; text-align:center; font-size:14px; }
        .panel { background:#fff; border:1px solid #E2E8F0; border-radius:15px; box-shadow:0 3px 12px rgba(20,40,70,.035); }
        .soft-input { width:100%; padding:12px 14px; border:1px solid #E1E8F0; border-radius:9px; background:#F8FAFC; outline:none; font-size:12px; color:#172554; }
        .soft-input:focus { border-color:#38BDF8; box-shadow:0 0 0 3px rgba(56,189,248,.15); background:#fff; }
        .mint-button { background:#38BDF8; color:#111827; padding:11px 16px; border-radius:9px; font-size:11px; font-weight:800; transition:.2s; }
        .mint-button:hover { background:#7DD3FC; }
        .chip { border:1px solid #E2E8F0; background:#fff; color:#718096; padding:8px 13px; border-radius:999px; font-size:10px; font-weight:700; white-space:nowrap; transition:.2s; }
        .chip:hover { border-color:#38BDF8; color:#0284C7; }
        .chip.active { background:#2563EB; border-color:#2563EB; color:#fff; }

        .news-card { transition:.2s ease; }
        .news-card:hover { transform:translateY(-3px); box-shadow:0 8px 20px rgba(20,40,70,.08); }
        .photo-frame { height:190px; overflow:hidden; background:#E9EEF4; position:relative; }
        .news-photo { width:100%; height:190px; object-fit:cover; display:block; transition:transform .35s ease; }
        .news-card:hover .news-photo { transform:scale(1.035); }
        .photo-empty { position:absolute; inset:0; display:none; align-items:center; justify-content:center; flex-direction:column; gap:8px; color:#8996A8; background:#EDF2F7; font-size:11px; }
        .photo-empty.show { display:flex; }
        .news-title { display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; min-height:60px; }

        @media(max-width:767px) {
            .sidebar { width:68px; padding:14px 8px; }
            .brand-text,.menu-text,.menu-heading,.profile-text,.sidebar-footer { display:none; }
            .menu-link { justify-content:center; padding:13px 5px; }
            .menu-link i { font-size:16px; }
            .photo-frame,.news-photo { height:180px; }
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
                <p class="text-xs font-bold truncate">{{ auth()->user()->name ?? 'Administrator' }}</p>
                <p class="text-[9px] text-[#91A2B8]">{{ auth()->user()->role ?? 'ADMIN' }}</p>
            </div>
        </div>

        <p class="menu-heading text-[9px] font-bold text-[#7387A2] tracking-widest px-3 mb-3">{{ __("Main Menu") }}</p>

        <nav class="space-y-1">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="fa-solid fa-house"></i><span class="menu-text">Dashboard</span>
            </a>
            <a href="{{ route('pengiriman.index') }}" class="menu-link">
                <i class="fa-solid fa-box"></i><span class="menu-text">{{ __("Shipments") }}</span>
            </a>
            <a href="{{ route('laporan.index') }}" class="menu-link">
                <i class="fa-solid fa-chart-column"></i><span class="menu-text">Laporan</span>
            </a>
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
            <a href="{{ route('berita.index') }}" class="menu-link menu-active">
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

    <!-- MAIN -->
    <main class="flex-1 min-w-0">

        <header class="bg-white border-b border-[#E2E8F0] px-4 md:px-5 py-3 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-extrabold text-[#142642]">Berita Global</h2>
                <p class="text-[10px] text-[#8B98AA] mt-1">CargoTrace / Informasi logistik dunia</p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('berita.index', ['kategori' => $pilihan, 'negara' => $pilihanNegara, 'q' => $pencarian]) }}"
                   class="mint-button"><i class="fa-solid fa-rotate-right mr-1"></i> Muat Ulang</a>
                <div class="w-9 h-9 rounded-full bg-[#111827] text-[#38BDF8] flex items-center justify-center font-bold text-xs">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A',0,1)) }}
                </div>
            </div>
        </header>

        <div class="p-3 md:p-5 space-y-4 max-w-screen-2xl mx-auto">

            <!-- INTRO -->
            <section class="rounded-2xl p-4 md:p-5 text-white bg-gradient-to-r from-[#111827] to-[#1E3A8A] relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-[#38BDF8] text-[10px] font-bold tracking-widest mb-2">CARGOTRACE INFORMATION CENTER</p>
                    <h3 class="text-xl md:text-2xl font-extrabold">Informasi Logistik Dunia</h3>
                    <p class="text-xs text-[#DBEAFE] mt-2 max-w-xl leading-relaxed">
                        Berita terbaru seputar logistik, pengiriman, pelabuhan, bandara, ekspor, dan impor
                        dari berbagai negara, lengkap dengan foto asli dari penerbit.
                    </p>
                </div>
                <i class="fa-solid fa-newspaper absolute -right-4 -bottom-10 text-[170px] text-white/5"></i>
            </section>

            <!-- PENCARIAN -->
            <section class="panel p-5">
                <h3 class="text-sm font-extrabold text-[#172554] mb-1">Pencarian Berita Global</h3>
                <p class="text-[11px] text-[#8996A8] mb-4">Cari informasi logistik dari berbagai negara.</p>

                <form method="GET" action="{{ route('berita.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <input type="hidden" name="kategori" value="{{ $pilihan }}">
                    <input type="hidden" name="negara" value="{{ $pilihanNegara }}">

                    <input type="text" name="q" value="{{ $pencarian }}"
                           placeholder="Cari berita, contoh: global shipping, cargo, logistics..."
                           class="soft-input flex-1 min-w-0">

                    <button type="submit" class="mint-button">Cari Berita</button>

                    <a href="{{ route('berita.index', ['negara' => $pilihanNegara]) }}"
                       class="px-5 py-3 rounded-[9px] bg-[#F1F5F9] text-[#64748B] text-[11px] font-extrabold text-center hover:bg-[#E2E8F0]">
                        Reset
                    </a>
                </form>

                <div class="mt-5">
                    <p class="text-[10px] font-bold text-[#53647A] mb-2 tracking-wider">PILIH NEGARA</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($negara as $kode => $dataNegara)
                            <a href="{{ route('berita.index', ['kategori' => $pilihan, 'negara' => $kode, 'q' => $pencarian]) }}"
                               class="chip {{ $pilihanNegara === $kode ? 'active' : '' }}">
                                {{ $dataNegara['nama'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- KATEGORI -->
            <section>
                <h3 class="text-sm font-extrabold text-[#172554] mb-1">Kategori Berita</h3>
                <p class="text-[11px] text-[#8996A8] mb-3">Pilih topik yang ingin ditampilkan.</p>

                <div class="flex flex-wrap gap-2">
                    @foreach ($kategori as $slug => $nama)
                        <a href="{{ route('berita.index', ['kategori' => $slug, 'negara' => $pilihanNegara, 'q' => $pencarian]) }}"
                           class="chip {{ $pilihan === $slug ? 'active' : '' }}">
                            {{ $nama }}
                        </a>
                    @endforeach
                </div>
            </section>

            <!-- JUDUL BERITA -->
            <div class="flex flex-wrap justify-between items-end gap-3">
                <div>
                    <h3 class="text-base font-extrabold text-[#172554]">Berita Terbaru</h3>
                    <p class="text-[11px] text-[#8996A8] mt-1">
                        Negara: {{ $negara[$pilihanNegara]['nama'] ?? 'Seluruh Dunia' }}
                        &nbsp;·&nbsp;
                        <span class="text-[#0284C7]">Kata kunci: {{ $pencarian !== '' ? $pencarian : $kategori[$pilihan] }}</span>
                    </p>
                </div>

                <span class="text-[10px] font-bold bg-[#E0F2FE] text-[#0284C7] px-3 py-2 rounded-full">
                    {{ count($berita) }} berita ditemukan
                </span>
            </div>

            @if ($pesanError)

                <div class="bg-[#FFF0EF] border border-[#F3BEC7] rounded-xl p-5">
                    <h4 class="font-bold text-[#C94E49] text-sm">Berita Tidak Tersedia</h4>
                    <p class="text-xs text-[#D45B55] mt-2">{{ $pesanError }}</p>
                </div>

            @else

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

                    @forelse ($berita as $item)

                        @php
                            $fotoProxy = null;
                            if (!empty($item['gambar'])) {
                                $fotoProxy = route('berita.image', ['src' => rtrim(strtr(base64_encode($item['gambar']), '+/', '-_'), '=')]);
                            }
                        @endphp

                        <article class="news-card panel overflow-hidden flex flex-col">

                            <!-- FOTO ASLI PENERBIT -->
                            <a href="{{ $item['tautan'] }}" target="_blank" rel="noopener noreferrer"
                               class="photo-frame block" aria-label="Buka artikel: {{ $item['judul'] }}">
                                @if ($fotoProxy)
                                    <img src="{{ $fotoProxy }}"
                                         data-direct="{{ $item['gambar'] }}"
                                         alt="{{ $item['judul'] }}"
                                         class="news-photo" loading="lazy" referrerpolicy="no-referrer"
                                         onerror="if(!this.dataset.retry && this.dataset.direct){this.dataset.retry='1';this.src=this.dataset.direct;}else{this.style.display='none';this.nextElementSibling.classList.add('show');}">
                                    <div class="photo-empty">
                                        <i class="fa-regular fa-image text-2xl"></i>
                                        <span>Foto tidak dapat dimuat</span>
                                    </div>
                                @else
                                    <div class="photo-empty show">
                                        <i class="fa-regular fa-image text-2xl"></i>
                                        <span>Foto tidak disediakan penerbit</span>
                                    </div>
                                @endif
                            </a>

                            <!-- ISI BERITA -->
                            <div class="p-4 flex flex-col flex-1">

                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <span class="text-[10px] font-bold text-[#0284C7] bg-[#E0F2FE] px-3 py-1.5 rounded-full">
                                        {{ $item['sumber'] ?: 'Penerbit Berita' }}
                                    </span>

                                    <span class="text-[10px] text-[#8996A8]">
                                        @php
                                            try {
                                                $tanggalBerita = \Carbon\Carbon::parse($item['tanggal'])
                                                    ->timezone('Asia/Jakarta')
                                                    ->format('d M Y, H:i');
                                            } catch (\Throwable $e) {
                                                $tanggalBerita = $item['tanggal'] ?? 'Tanggal tidak tersedia';
                                            }
                                        @endphp
                                        {{ $tanggalBerita }}
                                    </span>
                                </div>

                                <h4 class="news-title text-sm font-bold text-[#172554] leading-relaxed">
                                    {{ $item['judul'] }}
                                </h4>

                                <div class="mt-auto pt-4 border-t border-[#EDF2F7] flex items-center justify-between gap-2">
                                    <span class="text-[10px] text-[#8996A8]">Sumber eksternal</span>
                                    <a href="{{ $item['tautan'] }}" target="_blank" rel="noopener noreferrer"
                                       class="text-[11px] font-bold text-[#0284C7] hover:text-[#0369A1] whitespace-nowrap">
                                        Baca Selengkapnya →
                                    </a>
                                </div>
                            </div>
                        </article>

                    @empty

                        <div class="sm:col-span-2 xl:col-span-3 panel p-10 text-center">
                            <h4 class="font-bold text-[#172554]">Belum Ada Berita</h4>
                            <p class="text-xs text-[#8996A8] mt-2">Coba kata kunci atau negara lainnya.</p>
                        </div>

                    @endforelse

                </div>
            @endif

            <footer class="mt-6 border-t border-[#E2E8F0] pt-5 text-center">
                <p class="text-[11px] text-[#8996A8]">
                    © {{ date('Y') }} CargoTrace. Berita bersumber dari Google News RSS.
                </p>
                <p class="text-[10px] text-[#A9B7CB] mt-1">Data berita disimpan dalam cache selama 10 menit.</p>
            </footer>

        </div>
    </main>
</div>

</body>
</html>

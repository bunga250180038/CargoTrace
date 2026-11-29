{{-- Sidebar bersama CargoTrace. Pakai: @include('partials.app-sidebar', ['active' => 'carrier']) --}}
@php
    $ctUser   = auth()->user();
    $ctRole   = strtoupper((string) ($ctUser->role ?? ''));
    $ctActive = $active ?? '';
    $ctIs     = fn (string $k) => $ctActive === $k ? 'is-active' : '';
@endphp
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body{padding-left:256px !important}
    .main{margin-left:0 !important}
    .ctsb{position:fixed;top:0;left:0;bottom:0;width:256px;z-index:50;display:flex;flex-direction:column;padding:16px;overflow-y:auto;color:#fff;background:linear-gradient(180deg,#0B1230,#070B1E);font-family:Inter,system-ui,-apple-system,"Segoe UI",Arial,sans-serif;box-sizing:border-box}
    .ctsb *{box-sizing:border-box}
    .ctsb-brand{display:flex;align-items:center;gap:12px;margin-bottom:18px}
    .ctsb-logo{width:40px;height:40px;border-radius:12px;background:#38BDF8;color:#0B1230;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}
    .ctsb-brand h1{font-size:17px;font-weight:800;margin:0;letter-spacing:.3px}
    .ctsb-brand p{font-size:9px;color:#8FA2BB;margin:2px 0 0;letter-spacing:1px}
    .ctsb-profile{display:flex;align-items:center;gap:10px;padding:10px;border-radius:12px;background:rgba(255,255,255,.06);margin-bottom:22px;color:#fff;text-decoration:none}
    .ctsb-profile:hover{background:rgba(255,255,255,.1)}
    .ctsb-avatar{width:38px;height:38px;border-radius:999px;overflow:hidden;background:linear-gradient(135deg,#8B5CF6,#4338CA);display:flex;align-items:center;justify-content:center;font-weight:700;flex-shrink:0}
    .ctsb-avatar img{width:100%;height:100%;object-fit:cover}
    .ctsb-pname{font-size:12px;font-weight:700;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:130px}
    .ctsb-prole{font-size:9px;color:#B9A7F5;margin:2px 0 0}
    .ctsb-head{font-size:9px;font-weight:700;letter-spacing:1.6px;color:#7387A2;margin:18px 10px 8px;text-transform:uppercase}
    .ctsb-link{display:flex;align-items:center;gap:12px;padding:10px 12px;margin-bottom:3px;border-radius:10px;color:#D5DEEC;text-decoration:none;font-size:13px;font-weight:500;background:none;border:0;width:100%;text-align:left;cursor:pointer;font-family:inherit}
    .ctsb-link i{width:18px;text-align:center;flex-shrink:0}
    .ctsb-link:hover{background:rgba(255,255,255,.09);color:#fff}
    .ctsb-link.is-active{background:linear-gradient(90deg,#5B21B6,#3B1F7A);color:#fff;box-shadow:inset 3px 0 0 #A78BFA}
    .ctsb-foot{margin-top:auto;padding-top:16px}
    .ctsb-foot .ctsb-link:hover{background:rgba(239,68,68,.12);color:#FCA5A5}
    @media (max-width:900px){
        body{padding-left:64px !important}
        .ctsb{width:64px;padding:12px 8px}
        .ctsb-brand h1,.ctsb-brand p,.ctsb-profile>div:not(.ctsb-avatar),.ctsb-profile>i,.ctsb-head,.ctsb-link span{display:none}
        .ctsb-link{justify-content:center;padding:11px 0}
        .ctsb-profile{justify-content:center;padding:8px 0}
    }
    @media print{.ctsb{display:none}body{padding-left:0 !important}}
</style>
<aside class="ctsb" aria-label="Menu utama">
    <div class="ctsb-brand">
        <div class="ctsb-logo"><i class="fa-solid fa-ship"></i></div>
        <div>
            <h1>CargoTrace</h1>
            <p>GLOBAL SHIPMENT PLATFORM</p>
        </div>
    </div>

    <a href="{{ route('profil.edit') }}" class="ctsb-profile" title="Kelola profil dan foto">
        <div class="ctsb-avatar">
            @if(!empty($ctUser->profile_photo_path))
                <img src="{{ asset('storage/' . $ctUser->profile_photo_path) }}" alt="Foto {{ $ctUser->name }}">
            @else
                <span>{{ mb_strtoupper(mb_substr($ctUser->name ?? 'U', 0, 1)) }}</span>
            @endif
        </div>
        <div style="min-width:0;flex:1">
            <p class="ctsb-pname">{{ $ctUser->name ?? 'Pengguna' }}</p>
            <p class="ctsb-prole">{{ $ctUser->role ?? 'USER' }}</p>
        </div>
        <i class="fa-solid fa-pen-to-square" style="color:#C4B5FD;font-size:12px"></i>
    </a>

    <p class="ctsb-head">Menu Utama</p>
    <nav>
        <a href="{{ route('dashboard') }}" class="ctsb-link {{ $ctIs('dashboard') }}"><i class="fa-solid fa-house"></i><span>Dashboard</span></a>
        <a href="{{ route('pengiriman.index') }}" class="ctsb-link {{ $ctIs('pengiriman') }}"><i class="fa-solid fa-box"></i><span>Pengiriman</span></a>
        @unless($ctRole === 'CUSTOMER')
        <a href="{{ route('laporan.index') }}" class="ctsb-link {{ $ctIs('laporan') }}"><i class="fa-solid fa-chart-column"></i><span>Laporan</span></a>
        @endunless
        <a href="{{ route('pelacakan.index') }}" class="ctsb-link {{ $ctIs('pelacakan') }}"><i class="fa-solid fa-location-dot"></i><span>Pelacakan</span></a>
        <a href="{{ route('pengecualian.index') }}" class="ctsb-link {{ $ctIs('pengecualian') }}"><i class="fa-solid fa-triangle-exclamation"></i><span>Pengecualian</span></a>
        <a href="{{ route('notifikasi.index') }}" class="ctsb-link {{ $ctIs('notifikasi') }}"><i class="fa-solid fa-bell"></i><span>Notifikasi Saya</span></a>
        <a href="{{ route('cuaca.index') }}" class="ctsb-link {{ $ctIs('cuaca') }}"><i class="fa-solid fa-cloud-sun"></i><span>Informasi Cuaca</span></a>
        <a href="{{ route('berita.index') }}" class="ctsb-link {{ $ctIs('berita') }}"><i class="fa-solid fa-newspaper"></i><span>Berita Global</span></a>
    </nav>

    @if($ctRole === 'ADMIN')
    <p class="ctsb-head">Pengelolaan</p>
    <nav>
        <a href="{{ route('admin.pengguna.index') }}" class="ctsb-link {{ $ctIs('pengguna') }}"><i class="fa-solid fa-users"></i><span>Pengguna</span></a>
        <a href="{{ route('admin.carrier.index') }}" class="ctsb-link {{ $ctIs('carrier') }}"><i class="fa-solid fa-truck"></i><span>Carrier</span></a>
        <a href="{{ route('admin.location.index') }}" class="ctsb-link {{ $ctIs('lokasi') }}"><i class="fa-solid fa-map-location-dot"></i><span>Lokasi</span></a>
        <a href="{{ route('admin.configuration.index') }}" class="ctsb-link {{ $ctIs('konfigurasi') }}"><i class="fa-solid fa-gear"></i><span>Konfigurasi Sistem</span></a>
        <a href="{{ route('admin.notifikasi.index') }}" class="ctsb-link {{ $ctIs('notifikasi-admin') }}"><i class="fa-solid fa-bell-concierge"></i><span>Semua Notifikasi</span></a>
        <a href="{{ route('admin.log-aktivitas.index') }}" class="ctsb-link {{ $ctIs('log') }}"><i class="fa-solid fa-clock-rotate-left"></i><span>Log Aktivitas</span></a>
    </nav>
    @endif

    <div class="ctsb-foot">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="ctsb-link"><i class="fa-solid fa-right-from-bracket"></i><span>Keluar</span></button>
        </form>
    </div>
</aside>
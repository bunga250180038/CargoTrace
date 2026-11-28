<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Lokasi | CargoTrace</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:Arial,sans-serif;background:#F3F6FC;color:#172b49}
        .sidebar{position:fixed;inset:0 auto 0 0;width:245px;background:linear-gradient(180deg,#111827,#0B1220);padding:28px 18px;color:white;overflow-y:auto}
        .brand{font-size:23px;font-weight:800;margin:0 10px 8px}
        .brand span{color:#38BDF8}
        .sub{font-size:11px;color:#b9c7dc;margin:0 10px 35px;letter-spacing:1px}
        .nav-label{font-size:10px;color:#91a5c2;margin:22px 12px 12px;letter-spacing:1.5px}
        .nav-link{display:flex;gap:13px;align-items:center;padding:13px 14px;color:#d5deec;text-decoration:none;border-radius:9px;font-size:13px;margin:5px 0}
        .nav-link i{width:18px;text-align:center}
        .nav-link:hover,.nav-link.active{background:#ffffff1c;color:white}
        .nav-link.active{border-left:3px solid #38BDF8}

        .main{margin-left:245px;padding:32px 35px}
        .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px}
        h1{font-size:24px}
        .subtitle{font-size:12px;color:#8390a5;margin-top:7px}
        .admin{background:white;padding:12px 16px;border-radius:10px;font-size:12px}
        .admin i{color:#0EA5E9;margin-right:7px}
        .breadcrumb{font-size:12px;color:#8a96a9;margin-bottom:20px}
        .breadcrumb a{color:#0369A1;text-decoration:none}

        .actions{display:flex;gap:9px;justify-content:flex-end;margin-bottom:20px}
        .btn{display:inline-block;padding:11px 16px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;border:0;cursor:pointer}
        .primary{background:#111827;color:white}
        .secondary{background:#eef1f5;color:#53647d}

        .panel{background:white;border-radius:14px;padding:25px;box-shadow:0 4px 18px #172b4909;margin-bottom:20px}
        .profile{display:flex;align-items:center;gap:17px;padding-bottom:22px;border-bottom:1px solid #edf0f5}
        .logo{width:65px;height:65px;border-radius:15px;background:#E0F2FE;color:#0284C7;display:grid;place-items:center;font-size:27px}
        .profile h2{margin:0 0 7px;font-size:20px}
        .code{font-size:12px;color:#8390a5}
        .status{padding:7px 11px;border-radius:20px;font-size:10px;font-weight:bold;margin-left:auto}
        .active{background:#e4f8ef;color:#159568}
        .inactive{background:#fff0ef;color:#d45b55}

        .details{display:grid;grid-template-columns:repeat(2,1fr);gap:22px;margin-top:22px}
        .detail-label{font-size:11px;color:#8995a8;margin-bottom:8px}
        .detail-value{font-size:13px;font-weight:600;color:#263954;overflow-wrap:anywhere}
        .coordinate-box{background:#f6f9fc;border-radius:10px;padding:16px;margin-top:20px}
        .coordinate-box h3{font-size:13px;margin-bottom:14px}
        .coordinate-grid{display:grid;grid-template-columns:1fr 1fr;gap:15px}
        .coordinate-grid span{font-size:11px;color:#8995a8}
        .coordinate-grid strong{display:block;font-size:13px;margin-top:6px}

        .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:15px;margin-bottom:20px}
        .stat{background:white;padding:20px;border-radius:12px;box-shadow:0 4px 18px #172b4909}
        .stat p{font-size:12px;color:#8995a8}
        .stat h3{font-size:25px;margin-top:10px}
        .panel h2{font-size:16px;margin-bottom:20px}
        .table-wrap{overflow-x:auto}
        table{width:100%;border-collapse:collapse;white-space:nowrap}
        th{text-align:left;background:#f7f9fc;color:#8290a5;font-size:10px;padding:13px}
        td{padding:14px 13px;border-bottom:1px solid #edf0f5;font-size:12px}
        .pill{padding:6px 9px;border-radius:20px;background:#edf2fa;color:#345276;font-size:10px}
        .empty{text-align:center;padding:30px;color:#8995a8}
        .section-icon{color:#0EA5E9;margin-right:8px}

        @media(max-width:900px){.stats{grid-template-columns:repeat(2,1fr)}}
        @media(max-width:700px){
            .sidebar{width:65px;padding:20px 8px}
            .brand{font-size:0}.brand:after{content:"CT";font-size:19px}
            .sub,.nav-label,.nav-link span{display:none}
            .nav-link{justify-content:center}
            .main{margin-left:65px;padding:20px}
            .details{grid-template-columns:1fr}
            .topbar{align-items:flex-start;gap:12px;flex-direction:column}
            .profile{flex-wrap:wrap}
            .stats{grid-template-columns:1fr}
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/cargotrace-theme.css') }}">
</head>

<body>

<aside class="sidebar">
    <div class="brand">CARGO<span>TRACE</span></div>
    <div class="sub">SHIPMENT VISIBILITY SYSTEM</div>

    <div class="nav-label">MENU UTAMA</div>

    <a href="{{ route('dashboard') }}" class="nav-link">
        <i class="fas fa-chart-pie"></i><span>Dashboard</span>
    </a>
    <a href="{{ route('admin.pengguna.index') }}" class="nav-link">
        <i class="fas fa-users"></i><span>User Management</span>
    </a>
    <a href="{{ route('admin.carrier.index') }}" class="nav-link">
        <i class="fas fa-truck-fast"></i><span>Carrier Management</span>
    </a>
    <a href="{{ route('admin.location.index') }}" class="nav-link active">
        <i class="fas fa-map-marker-alt"></i><span>Location Management</span>
    </a>
    <a href="{{ route('pengiriman.index') }}" class="nav-link">
        <i class="fas fa-box"></i><span>Shipment Management</span>
    </a>
    <a href="{{ route('pelacakan.index') }}" class="nav-link">
        <i class="fas fa-route"></i><span>Tracking & Timeline</span>
    </a>
    <a href="{{ route('pengecualian.index') }}" class="nav-link">
        <i class="fas fa-triangle-exclamation"></i><span>Exception Management</span>
    </a>

    <div class="nav-label">SISTEM</div>
    <a href="#" class="nav-link">
        <i class="fas fa-sliders"></i><span>Configuration</span>
    </a>
    <a href="{{ route('admin.log-aktivitas.index') }}" class="nav-link">
        <i class="fas fa-clock-rotate-left"></i><span>Audit Logs</span>
    </a>
    <a href="{{ route('admin.notifikasi.index') }}" class="nav-link">
        <i class="fas fa-bell"></i><span>Notifications</span>
    </a>

    <div class="nav-label">AKUN</div>
    <a href="#" class="nav-link">
        <i class="fas fa-user-circle"></i><span>My Profile</span>
    </a>
    <a href="{{ route('logout') }}" class="nav-link"
       onclick="event.preventDefault();document.getElementById('logout-form').submit();">
        <i class="fas fa-sign-out-alt"></i><span>Logout</span>
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">
        @csrf
    </form>
</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h1>Detail Lokasi</h1>
            <p class="subtitle">Informasi lengkap lokasi dalam sistem CargoTrace</p>
        </div>

        <div class="admin">
            <i class="fas fa-user-shield"></i>
            {{ auth()->user()->name ?? 'Administrator' }}
        </div>
    </header>

    <div class="breadcrumb">
        <a href="{{ route('admin.location.index') }}">Location Management</a>
        / Detail Lokasi
    </div>

    <div class="actions">
        <a href="{{ route('admin.location.index') }}" class="btn secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <a href="{{ route('admin.location.edit',$location) }}" class="btn primary">
            <i class="fas fa-pen"></i> Edit Lokasi
        </a>
    </div>

    <section class="panel">

        <div class="profile">
            <div class="logo">
                <i class="fas fa-location-dot"></i>
            </div>

            <div>
                <h2>{{ $location->name }}</h2>
                <div class="code">Kode Lokasi: {{ $location->code }}</div>
            </div>

            <span class="status {{ $location->is_active ? 'active' : 'inactive' }}">
                {{ $location->is_active ? '● Aktif' : '● Nonaktif' }}
            </span>
        </div>

        <div class="details">
            <div>
                <div class="detail-label">Nama Lokasi</div>
                <div class="detail-value">{{ $location->name }}</div>
            </div>

            <div>
                <div class="detail-label">Kode Lokasi</div>
                <div class="detail-value">{{ $location->code }}</div>
            </div>

            <div>
                <div class="detail-label">Jenis Lokasi</div>
                <div class="detail-value">{{ $location->type ?: '-' }}</div>
            </div>

            <div>
                <div class="detail-label">Status Lokasi</div>
                <div class="detail-value">{{ $location->is_active ? 'Aktif' : 'Nonaktif' }}</div>
            </div>

            <div>
                <div class="detail-label">Kota</div>
                <div class="detail-value">{{ $location->city ?: '-' }}</div>
            </div>

            <div>
                <div class="detail-label">Negara</div>
                <div class="detail-value">{{ $location->country }}</div>
            </div>

            <div>
                <div class="detail-label">Alamat Lengkap</div>
                <div class="detail-value">{{ $location->address ?: '-' }}</div>
            </div>

            <div>
                <div class="detail-label">Tanggal Terdaftar</div>
                <div class="detail-value">{{ $location->created_at?->format('d M Y H:i') ?? '-' }}</div>
            </div>

            <div>
                <div class="detail-label">Terakhir Diperbarui</div>
                <div class="detail-value">{{ $location->updated_at?->format('d M Y H:i') ?? '-' }}</div>
            </div>
        </div>

        <div class="coordinate-box">
            <h3><i class="fas fa-location-crosshairs section-icon"></i>Koordinat Geografis</h3>

            <div class="coordinate-grid">
                <div>
                    <span>Latitude</span>
                    <strong>{{ $location->latitude ?? 'Belum tersedia' }}</strong>
                </div>

                <div>
                    <span>Longitude</span>
                    <strong>{{ $location->longitude ?? 'Belum tersedia' }}</strong>
                </div>
            </div>

            @if($location->latitude !== null && $location->longitude !== null)
                <div style="margin-top:15px">
                    <a href="https://www.google.com/maps?q={{ $location->latitude }},{{ $location->longitude }}"
                       target="_blank" rel="noopener noreferrer"
                       class="btn primary">
                        <i class="fas fa-map"></i> Lihat di Google Maps
                    </a>
                </div>
            @endif
        </div>

    </section>

    <section class="stats">
        <div class="stat">
            <p><i class="fas fa-box section-icon"></i>Pengiriman Asal</p>
            <h3>{{ $location->originShipments->count() }}</h3>
        </div>

        <div class="stat">
            <p><i class="fas fa-truck section-icon"></i>Pengiriman Tujuan</p>
            <h3>{{ $location->destinationShipments->count() }}</h3>
        </div>

        <div class="stat">
            <p><i class="fas fa-route section-icon"></i>Total Tracking</p>
            <h3>{{ $location->trackingEvents->count() }}</h3>
        </div>
    </section>

    <section class="panel">
        <h2><i class="fas fa-box section-icon"></i>Pengiriman dari Lokasi Ini</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NOMOR PENGIRIMAN</th>
                        <th>NAMA BARANG</th>
                        <th>PELANGGAN</th>
                        <th>TUJUAN</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($location->originShipments as $index => $shipment)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $shipment->shipment_number ?? '-' }}</strong></td>
                            <td>{{ $shipment->shipment_name ?? '-' }}</td>
                            <td>{{ $shipment->customer->name ?? '-' }}</td>
                            <td>{{ $shipment->destination->name ?? '-' }}</td>
                            <td><span class="pill">{{ $shipment->status ?? '-' }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada pengiriman yang berangkat dari lokasi ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <h2><i class="fas fa-flag-checkered section-icon"></i>Pengiriman Menuju Lokasi Ini</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NOMOR PENGIRIMAN</th>
                        <th>NAMA BARANG</th>
                        <th>PELANGGAN</th>
                        <th>ASAL</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($location->destinationShipments as $index => $shipment)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $shipment->shipment_number ?? '-' }}</strong></td>
                            <td>{{ $shipment->shipment_name ?? '-' }}</td>
                            <td>{{ $shipment->customer->name ?? '-' }}</td>
                            <td>{{ $shipment->origin->name ?? '-' }}</td>
                            <td><span class="pill">{{ $shipment->status ?? '-' }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada pengiriman dengan tujuan lokasi ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <h2><i class="fas fa-clock-rotate-left section-icon"></i>Riwayat Tracking Lokasi</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NOMOR PENGIRIMAN</th>
                        <th>STATUS</th>
                        <th>KETERANGAN</th>
                        <th>WAKTU</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($location->trackingEvents->sortByDesc('event_time') as $index => $event)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $event->shipment->shipment_number ?? '-' }}</td>
                            <td><span class="pill">{{ $event->status ?? '-' }}</span></td>
                            <td>{{ $event->description ?? '-' }}</td>
                            <td>{{ $event->event_time ? \Illuminate\Support\Carbon::parse($event->event_time)->format('d M Y H:i') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada aktivitas tracking di lokasi ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</main>

</body>
</html>

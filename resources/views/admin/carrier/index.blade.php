<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrier Management | CargoTrace</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:Arial,sans-serif;background:#F3F6FC;color:#172b49}
        .sidebar{position:fixed;left:0;top:0;width:245px;height:100vh;background:linear-gradient(180deg,#111827,#0B1220);padding:28px 18px;color:white}
        .brand{font-size:23px;font-weight:800;margin:0 10px 8px}
        .brand span{color:#38BDF8}
        .brand-sub{font-size:11px;color:#b9c7dc;margin:0 10px 35px;letter-spacing:1px}
        .nav-label{font-size:10px;color:#91a5c2;margin:22px 12px 12px;letter-spacing:1.5px}
        .nav-link{display:flex;align-items:center;gap:13px;padding:13px 14px;color:#d5deec;text-decoration:none;border-radius:9px;font-size:13px;margin:5px 0}
        .nav-link:hover,.nav-link.active{background:#ffffff1c;color:white}
        .nav-link.active{border-left:3px solid #38BDF8}
        .nav-link i{width:18px;text-align:center}
        .main{margin-left:245px;padding:30px 35px}
        .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px}
        .topbar h1{font-size:24px}
        .topbar p{font-size:12px;color:#8390a5;margin-top:7px}
        .admin{background:white;padding:11px 16px;border-radius:10px;font-size:12px;box-shadow:0 3px 15px #172b4910}
        .admin i{color:#0EA5E9;margin-right:7px}
        .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:17px;margin-bottom:25px}
        .stat{background:white;padding:20px;border-radius:13px;box-shadow:0 4px 18px #172b4909}
        .stat-top{display:flex;justify-content:space-between;align-items:center}
        .stat-icon{width:40px;height:40px;border-radius:11px;background:#E0F2FE;color:#0284C7;display:grid;place-items:center}
        .stat h2{font-size:25px;margin-top:15px}
        .stat p{font-size:12px;color:#8a96a9;margin-top:6px}
        .panel{background:white;border-radius:14px;padding:23px;box-shadow:0 4px 18px #172b4909}
        .panel-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:22px}
        .panel-head h2{font-size:17px}
        .panel-head p{font-size:12px;color:#8995a8;margin-top:6px}
        .btn{display:inline-block;border:0;border-radius:8px;padding:11px 15px;font-size:12px;font-weight:600;text-decoration:none;cursor:pointer}
        .btn-primary{background:#111827;color:white}
        .btn-primary:hover{background:#1E3A8A}
        .filters{display:flex;gap:10px;margin-bottom:20px}
        .filters input,.filters select{padding:11px 13px;border:1px solid #e1e6ee;border-radius:8px;font-size:12px;outline:none;background:white;color:#263954}
        .filters input{width:280px}
        .filters input:focus,.filters select:focus{border-color:#0EA5E9}
        .btn-search{background:#E0F2FE;color:#0284C7}
        .btn-reset{background:#f0f2f6;color:#52627a}
        .table-wrap{overflow-x:auto}
        table{width:100%;border-collapse:collapse;white-space:nowrap}
        th{text-align:left;background:#f7f9fc;color:#8290a5;font-size:10px;letter-spacing:.6px;padding:14px 12px}
        td{padding:15px 12px;border-bottom:1px solid #edf0f5;font-size:12px}
        .carrier-name{font-weight:700;color:#243a5b}
        .muted{color:#8995a8;font-size:11px;margin-top:5px}
        .code{background:#edf2fa;color:#345276;padding:6px 8px;border-radius:5px;font-size:11px}
        .status{padding:6px 9px;border-radius:20px;font-size:10px;font-weight:700}
        .active-status{background:#e4f8ef;color:#159568}
        .inactive-status{background:#fff0ef;color:#d45b55}
        .actions{display:flex;gap:6px}
        .action{width:29px;height:29px;border-radius:7px;display:grid;place-items:center;text-decoration:none;border:0;cursor:pointer;font-size:11px}
        .view{background:#edf3ff;color:#4774bd}
        .edit{background:#fff5e6;color:#d28a24}
        .delete{background:#fff0ef;color:#d45b55}
        .delete-form{display:inline}
        .alert{padding:13px 16px;border-radius:8px;margin-bottom:17px;font-size:12px}
        .success{background:#e5f8ef;color:#16865e}
        .error{background:#fff0ef;color:#c94e49}
        .empty{text-align:center;padding:40px;color:#8a96a9}
        .pagination{margin-top:20px}
        .pagination nav{display:flex;justify-content:space-between;align-items:center;font-size:12px}
        .pagination a,.pagination span{padding:7px 10px;border:1px solid #e3e8ef;border-radius:6px;text-decoration:none;color:#435674;margin:2px}
        @media(max-width:1000px){.stats{grid-template-columns:repeat(2,1fr)}.main{padding:22px}}
        @media(max-width:650px){
            .sidebar{width:65px;padding:20px 8px}
            .brand{font-size:0}.brand:after{content:"CT";font-size:19px}
            .brand-sub,.nav-label,.nav-link span{display:none}
            .nav-link{justify-content:center;padding:14px 5px}
            .main{margin-left:65px;padding:17px}
            .stats{grid-template-columns:1fr 1fr}
            .topbar h1{font-size:19px}
            .filters{flex-wrap:wrap}
            .filters input{width:100%}
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/cargotrace-theme.css') }}">
</head>
<body>

<aside class="sidebar">
    <div class="brand">CARGO<span>TRACE</span></div>
    <div class="brand-sub">SHIPMENT VISIBILITY SYSTEM</div>

    <div class="nav-label">MENU UTAMA</div>
    <a href="{{ route('dashboard') }}" class="nav-link"><i class="fas fa-chart-pie"></i><span>Dashboard</span></a>
    <a href="{{ route('admin.pengguna.index') }}" class="nav-link"><i class="fas fa-users"></i><span>User Management</span></a>
    <a href="{{ route('admin.carrier.index') }}" class="nav-link active"><i class="fas fa-truck-fast"></i><span>Carrier Management</span></a>
    <a href="#" class="nav-link"><i class="fas fa-map-marker-alt"></i><span>Location Management</span></a>
    <a href="{{ route('pengiriman.index') }}" class="nav-link"><i class="fas fa-box"></i><span>Shipment Management</span></a>
    <a href="{{ route('pelacakan.index') }}" class="nav-link"><i class="fas fa-route"></i><span>Tracking & Timeline</span></a>
    <a href="{{ route('pengecualian.index') }}" class="nav-link"><i class="fas fa-triangle-exclamation"></i><span>Exception Management</span></a>

    <div class="nav-label">SISTEM</div>
    <a href="#" class="nav-link"><i class="fas fa-sliders"></i><span>Configuration</span></a>
    <a href="{{ route('admin.log-aktivitas.index') }}" class="nav-link"><i class="fas fa-clock-rotate-left"></i><span>Audit Logs</span></a>
    <a href="{{ route('admin.notifikasi.index') }}" class="nav-link"><i class="fas fa-bell"></i><span>Notifications</span></a>

    <div class="nav-label">AKUN</div>
    <a href="#" class="nav-link"><i class="fas fa-user-circle"></i><span>My Profile</span></a>
    <a href="{{ route('logout') }}" class="nav-link" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
        <i class="fas fa-sign-out-alt"></i><span>Logout</span>
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
</aside>

<main class="main">
    <header class="topbar">
        <div>
            <h1>Carrier Management</h1>
            <p>Kelola perusahaan ekspedisi dan layanan pengiriman CargoTrace</p>
        </div>
        <div class="admin"><i class="fas fa-user-shield"></i>{{ auth()->user()->name ?? 'Administrator' }}</div>
    </header>

    @if(session('success'))
        <div class="alert success"><i class="fas fa-circle-check"></i> {{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error"><i class="fas fa-circle-exclamation"></i> {{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="stats">
        <div class="stat">
            <div class="stat-top"><span>Total Carrier</span><span class="stat-icon"><i class="fas fa-truck"></i></span></div>
            <h2>{{ number_format($totalCarrier) }}</h2>
            <p>Seluruh perusahaan pengiriman</p>
        </div>
        <div class="stat">
            <div class="stat-top"><span>Carrier Aktif</span><span class="stat-icon"><i class="fas fa-circle-check"></i></span></div>
            <h2>{{ number_format($carrierAktif) }}</h2>
            <p>Perusahaan berstatus aktif</p>
        </div>
        <div class="stat">
            <div class="stat-top"><span>Carrier Nonaktif</span><span class="stat-icon"><i class="fas fa-circle-pause"></i></span></div>
            <h2>{{ number_format($carrierNonaktif) }}</h2>
            <p>Perusahaan tidak aktif</p>
        </div>
        <div class="stat">
            <div class="stat-top"><span>Total Pengiriman</span><span class="stat-icon"><i class="fas fa-boxes-stacked"></i></span></div>
            <h2>{{ number_format($totalPengiriman) }}</h2>
            <p>Pengiriman terkait seluruh carrier</p>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>Daftar Perusahaan Pengiriman</h2>
                <p>Data carrier yang tersimpan dalam database CargoTrace</p>
            </div>
            <a href="{{ route('admin.carrier.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Carrier
            </a>
        </div>

        <form method="GET" action="{{ route('admin.carrier.index') }}" class="filters">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, kode, email, telepon...">
            <select name="status">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <button type="submit" class="btn btn-search"><i class="fas fa-search"></i> Cari</button>
            <a href="{{ route('admin.carrier.index') }}" class="btn btn-reset"><i class="fas fa-rotate-left"></i> Reset</a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>PERUSAHAAN</th>
                        <th>KODE CARRIER</th>
                        <th>JENIS LAYANAN</th>
                        <th>KONTAK</th>
                        <th>PENGIRIMAN</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($carriers as $index => $carrier)
                        <tr>
                            <td>{{ $carriers->firstItem() + $index }}</td>
                            <td>
                                <div class="carrier-name">{{ $carrier->name }}</div>
                                <div class="muted">Terdaftar {{ $carrier->created_at?->format('d M Y') ?? '-' }}</div>
                            </td>
                            <td><span class="code">{{ $carrier->code }}</span></td>
                            <td>{{ $carrier->service_type ?: 'Belum diatur' }}</td>
                            <td>
                                <div>{{ $carrier->contact_email ?: '-' }}</div>
                                <div class="muted">{{ $carrier->phone ?: '-' }}</div>
                            </td>
                            <td><strong>{{ $carrier->shipments_count }}</strong></td>
                            <td>
                                @if($carrier->is_active)
                                    <span class="status active-status">● Aktif</span>
                                @else
                                    <span class="status inactive-status">● Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.carrier.show',$carrier) }}" class="action view" title="Detail"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.carrier.edit',$carrier) }}" class="action edit" title="Edit"><i class="fas fa-pen"></i></a>

                                    <form class="delete-form" action="{{ route('admin.carrier.destroy',$carrier) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action delete" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                <i class="fas fa-truck-fast" style="font-size:28px;margin-bottom:12px"></i>
                                <p>Belum ada data perusahaan pengiriman.</p>
                                <p class="muted">Tambahkan carrier untuk mulai mengelola layanan pengiriman.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">{{ $carriers->links() }}</div>
    </section>
</main>
</body>
</html>

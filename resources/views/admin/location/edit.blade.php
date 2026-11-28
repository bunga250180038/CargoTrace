<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lokasi | CargoTrace</title>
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
        .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:27px}
        h1{font-size:24px}
        .subtitle{font-size:12px;color:#8390a5;margin-top:7px}
        .admin{background:white;padding:12px 16px;border-radius:10px;font-size:12px}
        .admin i{color:#0EA5E9;margin-right:7px}

        .breadcrumb{font-size:12px;color:#8a96a9;margin-bottom:20px}
        .breadcrumb a{color:#0369A1;text-decoration:none}

        .panel{background:white;border-radius:14px;padding:27px;box-shadow:0 4px 18px #172b4909;max-width:1050px}
        .panel h2{font-size:17px;margin-bottom:7px}
        .panel-desc{font-size:12px;color:#8995a8;margin-bottom:25px}

        .section-title{display:flex;align-items:center;gap:10px;font-size:13px;font-weight:700;color:#344763;margin-bottom:18px}
        .section-title i{color:#0EA5E9}

        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:21px}
        .field{display:flex;flex-direction:column;gap:9px}
        .field.full{grid-column:1/-1}

        label{font-size:12px;font-weight:700;color:#344763}
        label span{color:#e05b57}

        input,select,textarea{width:100%;padding:13px;border:1px solid #e0e6ef;border-radius:8px;font-size:12px;color:#263954;background:white;outline:none;font-family:Arial,sans-serif}
        input:focus,select:focus,textarea:focus{border-color:#0EA5E9;box-shadow:0 0 0 3px #42b99015}
        textarea{resize:vertical;min-height:85px}

        .hint{font-size:10px;color:#929daf}
        .error{font-size:11px;color:#d34d4d}

        .divider{border-top:1px solid #edf0f5;margin:25px 0}
        .buttons{display:flex;justify-content:flex-end;gap:10px;margin-top:27px}
        .btn{padding:12px 18px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;border:0;cursor:pointer}
        .cancel{background:#eef1f5;color:#53647d}
        .save{background:#111827;color:white}
        .save:hover{background:#1E3A8A}

        .alert{background:#fff0ef;color:#c94e49;padding:13px;border-radius:8px;margin-bottom:18px;font-size:12px}
        .info{background:#edf7ff;color:#416b91;padding:13px;border-radius:8px;margin-bottom:22px;font-size:12px;line-height:1.6}
        .location-icon{width:40px;height:40px;border-radius:10px;background:#E0F2FE;color:#0284C7;display:grid;place-items:center}

        @media(max-width:700px){
            .sidebar{width:65px;padding:20px 8px}
            .brand{font-size:0}.brand:after{content:"CT";font-size:19px}
            .sub,.nav-label,.nav-link span{display:none}
            .nav-link{justify-content:center}
            .main{margin-left:65px;padding:20px}
            .form-grid{grid-template-columns:1fr}
            .field.full{grid-column:1}
            .topbar{align-items:flex-start;gap:12px;flex-direction:column}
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
            <h1>Edit Lokasi</h1>
            <p class="subtitle">Perbarui informasi lokasi dalam sistem CargoTrace</p>
        </div>

        <div class="admin">
            <i class="fas fa-user-shield"></i>
            {{ auth()->user()->name ?? 'Administrator' }}
        </div>
    </header>

    <div class="breadcrumb">
        <a href="{{ route('admin.location.index') }}">Location Management</a>
        /
        <a href="{{ route('admin.location.show', $location) }}">Detail Lokasi</a>
        / Edit Lokasi
    </div>

    <section class="panel">

        <div style="display:flex;align-items:center;gap:13px;margin-bottom:22px">
            <div class="location-icon">
                <i class="fas fa-pen-to-square"></i>
            </div>

            <div>
                <h2>Perbarui Informasi Lokasi</h2>
                <p class="panel-desc" style="margin:5px 0 0">
                    Ubah informasi lokasi sesuai kondisi dan data terbaru.
                </p>
            </div>
        </div>

        <div class="info">
            <i class="fas fa-circle-info"></i>
            Sedang mengedit lokasi:
            <strong>{{ $location->name }}</strong>
            ({{ $location->code }}).
            Data akan diperbarui pada database CargoTrace.
        </div>

        @if($errors->any())
            <div class="alert">
                <strong>Periksa kembali data yang dimasukkan:</strong>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.location.update', $location) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="section-title">
                <i class="fas fa-building"></i>
                IDENTITAS LOKASI
            </div>

            <div class="form-grid">

                <div class="field">
                    <label>Nama Lokasi <span>*</span></label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $location->name) }}"
                        placeholder="Nama lokasi"
                        required
                    >
                    @error('name')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label>Kode Lokasi <span>*</span></label>
                    <input
                        type="text"
                        name="code"
                        value="{{ old('code', $location->code) }}"
                        placeholder="Kode lokasi"
                        required
                    >
                    @error('code')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label>Jenis Lokasi</label>
                    <select name="type">
                        <option value="">Pilih jenis lokasi</option>

                        @foreach(['PORT','AIRPORT','WAREHOUSE','DISTRIBUTION_CENTER','FACTORY','TERMINAL','OTHER'] as $type)
                            <option value="{{ $type }}"
                                {{ old('type', $location->type) === $type ? 'selected' : '' }}>
                                {{ str_replace('_', ' ', $type) }}
                            </option>
                        @endforeach
                    </select>
                    @error('type')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label>Status Lokasi <span>*</span></label>
                    <select name="is_active" required>
                        <option value="1" {{ (string)old('is_active', (int)$location->is_active) === '1' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="0" {{ (string)old('is_active', (int)$location->is_active) === '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>
                    @error('is_active')<span class="error">{{ $message }}</span>@enderror
                </div>

            </div>

            <div class="divider"></div>

            <div class="section-title">
                <i class="fas fa-earth-asia"></i>
                INFORMASI GEOGRAFIS
            </div>

            <div class="form-grid">

                <div class="field">
                    <label>Kota</label>
                    <input
                        type="text"
                        name="city"
                        value="{{ old('city', $location->city) }}"
                        placeholder="Nama kota"
                    >
                    @error('city')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label>Negara <span>*</span></label>
                    <input
                        type="text"
                        name="country"
                        value="{{ old('country', $location->country) }}"
                        placeholder="Nama negara"
                        required
                    >
                    @error('country')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="field full">
                    <label>Alamat Lengkap</label>
                    <textarea
                        name="address"
                        placeholder="Masukkan alamat lengkap lokasi..."
                    >{{ old('address', $location->address) }}</textarea>
                    @error('address')<span class="error">{{ $message }}</span>@enderror
                </div>

            </div>

            <div class="divider"></div>

            <div class="section-title">
                <i class="fas fa-location-crosshairs"></i>
                KOORDINAT PETA
            </div>

            <div class="info">
                Periksa koordinat lokasi sebelum menyimpan perubahan.
                Latitude dan longitude harus sesuai dengan posisi geografis sebenarnya.
            </div>

            <div class="form-grid">

                <div class="field">
                    <label>Latitude</label>
                    <input
                        type="number"
                        name="latitude"
                        value="{{ old('latitude', $location->latitude) }}"
                        step="any"
                        min="-90"
                        max="90"
                        placeholder="Contoh: 3.5952000"
                    >
                    <span class="hint">Rentang nilai: -90 sampai 90</span>
                    @error('latitude')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="field">
                    <label>Longitude</label>
                    <input
                        type="number"
                        name="longitude"
                        value="{{ old('longitude', $location->longitude) }}"
                        step="any"
                        min="-180"
                        max="180"
                        placeholder="Contoh: 98.6722000"
                    >
                    <span class="hint">Rentang nilai: -180 sampai 180</span>
                    @error('longitude')<span class="error">{{ $message }}</span>@enderror
                </div>

            </div>

            <div class="divider"></div>

            <div class="buttons">
                <a href="{{ route('admin.location.index') }}" class="btn cancel">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>

                <button type="submit" class="btn save">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>

        </form>
    </section>

</main>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuration Management | CargoTrace</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --navy: #172B49;
            --navy-dark: #102039;
            --mint: #38BDF8;
            --background: #F3F6FC;
            --text: #25344A;
            --muted: #8792A5;
            --border: #E8ECF2;
            --purple: #9186D8;
            --white: #FFFFFF;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text);
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: linear-gradient(180deg, #172B49, #102039);
            color: white;
            padding: 25px 17px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 30px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            background: var(--mint);
            color: var(--navy);
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 800;
        }

        .brand-subtitle {
            color: #AAB8CC;
            font-size: 10px;
            margin-top: 4px;
        }

        .menu-label {
            color: #8293AC;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.3px;
            padding: 15px 12px 9px;
        }

        .menu a {
            text-decoration: none;
            color: #C1CCDA;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 13px;
            border-radius: 9px;
            margin-bottom: 5px;
            font-size: 12px;
            font-weight: 500;
            transition: .2s;
        }

        .menu a i {
            width: 18px;
            text-align: center;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.12);
            color: white;
        }

        .menu a.active {
            border-left: 3px solid var(--mint);
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.12);
            padding-top: 17px;
        }

        .main {
            margin-left: 260px;
            padding: 30px 35px 50px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            gap: 15px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 8px;
        }

        .breadcrumb strong {
            color: var(--navy);
        }

        .page-title {
            color: var(--navy);
            font-size: 25px;
            font-weight: 800;
        }

        .admin {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            border: 1px solid var(--border);
            padding: 9px 14px;
            border-radius: 12px;
        }

        .avatar {
            width: 35px;
            height: 35px;
            background: #EAE8FA;
            color: var(--purple);
            border-radius: 50%;
            display: grid;
            place-items: center;
        }

        .admin strong {
            display: block;
            font-size: 11px;
        }

        .admin small {
            color: var(--muted);
            font-size: 10px;
        }

        .intro {
            background: linear-gradient(115deg, #172B49, #28476E);
            border-radius: 17px;
            padding: 26px 28px;
            color: white;
            margin-bottom: 23px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .intro h2 {
            font-size: 20px;
            margin-bottom: 9px;
        }

        .intro p {
            font-size: 12px;
            color: #D1DBE8;
            line-height: 1.7;
        }

        .intro-icon {
            width: 65px;
            height: 65px;
            border-radius: 18px;
            background: rgba(56,189,248,.16);
            color: var(--mint);
            display: grid;
            place-items: center;
            font-size: 27px;
            flex-shrink: 0;
        }

        .success {
            padding: 14px 17px;
            border-radius: 10px;
            color: #16764E;
            background: #E7F8F0;
            border: 1px solid #BDEBD5;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .errors {
            padding: 14px 18px;
            border-radius: 10px;
            color: #A52E37;
            background: #FFF0F0;
            border: 1px solid #F4CACA;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .errors ul {
            padding-left: 18px;
            margin-top: 8px;
            line-height: 1.8;
        }

        .section {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(20,40,70,.025);
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            padding-bottom: 19px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 21px;
        }

        .section-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #F0EEFC;
            color: var(--purple);
            display: grid;
            place-items: center;
            font-size: 17px;
        }

        .section-heading h3 {
            font-size: 14px;
            color: var(--navy);
            margin-bottom: 5px;
        }

        .section-heading p {
            font-size: 11px;
            color: var(--muted);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 19px;
        }

        .field {
            min-width: 0;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #40516A;
            margin-bottom: 9px;
        }

        label span {
            color: #E05B65;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid #DDE3EC;
            border-radius: 9px;
            padding: 12px 13px;
            background: white;
            font-family: inherit;
            font-size: 12px;
            color: var(--text);
            outline: none;
            transition: .2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #7D9BC1;
            box-shadow: 0 0 0 3px rgba(125,155,193,.12);
        }

        textarea {
            min-height: 85px;
            resize: vertical;
        }

        .hint {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 7px;
            line-height: 1.6;
        }

        .toggle-list {
            display: grid;
            gap: 13px;
        }

        .toggle-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border: 1px solid var(--border);
            border-radius: 11px;
        }

        .toggle-item strong {
            display: block;
            font-size: 12px;
            color: var(--navy);
            margin-bottom: 5px;
        }

        .toggle-item small {
            display: block;
            font-size: 10px;
            color: var(--muted);
            line-height: 1.5;
        }

        .switch {
            position: relative;
            width: 43px;
            height: 24px;
            flex-shrink: 0;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            inset: 0;
            background: #D6DCE5;
            border-radius: 30px;
            cursor: pointer;
            transition: .2s;
        }

        .slider:before {
            content: "";
            position: absolute;
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background: white;
            border-radius: 50%;
            transition: .2s;
        }

        .switch input:checked + .slider {
            background: #42C99A;
        }

        .switch input:checked + .slider:before {
            transform: translateX(19px);
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 7px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border-radius: 9px;
            padding: 12px 19px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }

        .btn-secondary {
            background: white;
            color: #5B687B;
            border: 1px solid var(--border);
        }

        .btn-primary {
            background: var(--navy);
            color: white;
        }

        .btn-primary:hover {
            background: #28476E;
        }

        @media(max-width: 950px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                padding: 25px 20px;
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px 14px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .field.full {
                grid-column: auto;
            }

            .section {
                padding: 18px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/cargotrace-theme.css') }}">
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="fa-solid fa-truck-fast"></i>
        </div>
        <div>
            <div class="brand-name">CargoTrace</div>
            <div class="brand-subtitle">GLOBAL SHIPMENT VISIBILITY</div>
        </div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <nav class="menu">
        <a href="{{ route('dashboard') }}">
            <i class="fa-solid fa-chart-pie"></i> Dashboard
        </a>

        <a href="{{ route('admin.pengguna.index') }}">
            <i class="fa-solid fa-users"></i> User Management
        </a>

        <a href="{{ route('admin.carrier.index') }}">
            <i class="fa-solid fa-truck"></i> Carrier Management
        </a>

        <a href="{{ route('admin.location.index') }}">
            <i class="fa-solid fa-location-dot"></i> Location Management
        </a>

        <a href="{{ route('pengiriman.index') }}">
            <i class="fa-solid fa-box"></i> Shipment Management
        </a>

        <a href="{{ route('pelacakan.index') }}">
            <i class="fa-solid fa-route"></i> Tracking & Timeline
        </a>

        <a href="{{ route('pengecualian.index') }}">
            <i class="fa-solid fa-triangle-exclamation"></i> Exception Management
        </a>

        <a href="{{ route('admin.configuration.index') }}" class="active">
            <i class="fa-solid fa-gear"></i> Configuration
        </a>

        <a href="{{ route('admin.log-aktivitas.index') }}">
            <i class="fa-solid fa-clock-rotate-left"></i> Audit Logs
        </a>

        <a href="{{ route('admin.notifikasi.index') }}">
            <i class="fa-solid fa-bell"></i> Notifications
        </a>
    </nav>

    <div class="sidebar-bottom menu">
        <a href="{{ route('dashboard') }}">
            <i class="fa-solid fa-user"></i> My Profile
        </a>

        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </div>

</aside>


<main class="main">

    <header class="topbar">
        <div>
            <div class="breadcrumb">
                Administrator / <strong>Configuration Management</strong>
            </div>
            <h1 class="page-title">Configuration Management</h1>
        </div>

        <div class="admin">
            <div class="avatar">
                <i class="fa-solid fa-user-shield"></i>
            </div>
            <div>
                <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                <small>Administrator CargoTrace</small>
            </div>
        </div>
    </header>


    <section class="intro">
        <div>
            <h2>Pengaturan Sistem CargoTrace</h2>
            <p>
                Kelola identitas perusahaan, pengaturan regional, notifikasi,
                serta konfigurasi tracking dan estimasi pengiriman.
            </p>
        </div>

        <div class="intro-icon">
            <i class="fa-solid fa-sliders"></i>
        </div>
    </section>


    @if(session('success'))
        <div class="success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="errors">
            <strong><i class="fa-solid fa-circle-exclamation"></i> Periksa kembali data berikut:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="{{ route('admin.configuration.update') }}" method="POST">
        @csrf
        @method('PUT')


        <!-- COMPANY INFORMATION -->

        <section class="section">

            <div class="section-heading">
                <div class="section-icon">
                    <i class="fa-solid fa-building"></i>
                </div>
                <div>
                    <h3>Identitas Perusahaan</h3>
                    <p>Informasi dasar perusahaan dan identitas CargoTrace.</p>
                </div>
            </div>

            <div class="form-grid">

                <div class="field">
                    <label>Nama Perusahaan <span>*</span></label>
                    <input type="text"
                           name="company_name"
                           value="{{ old('company_name', $settings->company_name) }}"
                           required>
                </div>

                <div class="field">
                    <label>Email Perusahaan</label>
                    <input type="email"
                           name="company_email"
                           value="{{ old('company_email', $settings->company_email) }}"
                           placeholder="admin@cargotrace.com">
                </div>

                <div class="field">
                    <label>Nomor Telepon</label>
                    <input type="text"
                           name="company_phone"
                           value="{{ old('company_phone', $settings->company_phone) }}"
                           placeholder="+62 812 0000 0000">
                </div>

                <div class="field">
                    <label>Alamat Perusahaan</label>
                    <textarea name="company_address"
                              placeholder="Masukkan alamat perusahaan">{{ old('company_address', $settings->company_address) }}</textarea>
                </div>

            </div>
        </section>


        <!-- REGIONAL SETTINGS -->

        <section class="section">

            <div class="section-heading">
                <div class="section-icon">
                    <i class="fa-solid fa-globe"></i>
                </div>
                <div>
                    <h3>Regional & Pengaturan Waktu</h3>
                    <p>Atur bahasa, zona waktu, dan mata uang sistem.</p>
                </div>
            </div>

            <div class="form-grid">

                <div class="field">
                    <label>Bahasa Sistem <span>*</span></label>
                    <select name="language" required>
                        <option value="id" {{ old('language', $settings->language) == 'id' ? 'selected' : '' }}>
                            Bahasa Indonesia
                        </option>
                        <option value="en" {{ old('language', $settings->language) == 'en' ? 'selected' : '' }}>
                            English
                        </option>
                    </select>
                </div>

                <div class="field">
                    <label>Zona Waktu <span>*</span></label>
                    <select name="timezone" required>
                        @foreach([
                            'Asia/Jakarta' => 'WIB - Jakarta',
                            'Asia/Makassar' => 'WITA - Makassar',
                            'Asia/Jayapura' => 'WIT - Jayapura',
                            'Asia/Singapore' => 'Singapore',
                            'UTC' => 'UTC'
                        ] as $value => $label)
                            <option value="{{ $value }}"
                                {{ old('timezone', $settings->timezone) == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Mata Uang <span>*</span></label>
                    <select name="currency" required>
                        @foreach([
                            'IDR' => 'IDR - Rupiah Indonesia',
                            'USD' => 'USD - US Dollar',
                            'EUR' => 'EUR - Euro',
                            'SGD' => 'SGD - Singapore Dollar',
                            'MYR' => 'MYR - Malaysian Ringgit',
                            'JPY' => 'JPY - Japanese Yen',
                            'GBP' => 'GBP - British Pound',
                            'AUD' => 'AUD - Australian Dollar'
                        ] as $value => $label)
                            <option value="{{ $value }}"
                                {{ old('currency', $settings->currency) == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>
        </section>


        <!-- NOTIFICATION SETTINGS -->

        <section class="section">

            <div class="section-heading">
                <div class="section-icon">
                    <i class="fa-solid fa-bell"></i>
                </div>
                <div>
                    <h3>Pengaturan Notifikasi</h3>
                    <p>Atur jenis pemberitahuan yang digunakan sistem.</p>
                </div>
            </div>

            <div class="toggle-list">

                @foreach([
                    'email_notifications' => [
                        'title' => 'Notifikasi Email',
                        'description' => 'Mengaktifkan pengiriman pemberitahuan melalui email.'
                    ],
                    'shipment_notifications' => [
                        'title' => 'Notifikasi Pengiriman',
                        'description' => 'Memberikan informasi perubahan status pengiriman.'
                    ],
                    'exception_notifications' => [
                        'title' => 'Notifikasi Pengecualian',
                        'description' => 'Memberikan pemberitahuan jika terjadi keterlambatan atau masalah.'
                    ]
                ] as $field => $item)

                    <div class="toggle-item">
                        <div>
                            <strong>{{ $item['title'] }}</strong>
                            <small>{{ $item['description'] }}</small>
                        </div>

                        <label class="switch">
                            <input type="hidden" name="{{ $field }}" value="0">
                            <input type="checkbox"
                                   name="{{ $field }}"
                                   value="1"
                                   {{ old($field, $settings->$field) ? 'checked' : '' }}>
                            <span class="slider"></span>
                        </label>
                    </div>

                @endforeach

            </div>
        </section>


        <!-- TRACKING AND ETA SETTINGS -->

        <section class="section">

            <div class="section-heading">
                <div class="section-icon">
                    <i class="fa-solid fa-route"></i>
                </div>
                <div>
                    <h3>Tracking & Estimasi Pengiriman</h3>
                    <p>Atur estimasi waktu pengiriman dan batas keterlambatan.</p>
                </div>
            </div>

            <div class="form-grid">

                <div class="field">
                    <label>Default Estimasi Pengiriman (Hari) <span>*</span></label>
                    <input type="number"
                           name="default_eta_days"
                           min="1"
                           max="365"
                           value="{{ old('default_eta_days', $settings->default_eta_days) }}"
                           required>
                    <small class="hint">Estimasi default jika belum ada ETA khusus.</small>
                </div>

                <div class="field">
                    <label>Batas Keterlambatan (Jam) <span>*</span></label>
                    <input type="number"
                           name="delay_threshold_hours"
                           min="1"
                           max="720"
                           value="{{ old('delay_threshold_hours', $settings->delay_threshold_hours) }}"
                           required>
                    <small class="hint">Batas waktu sebelum pengiriman dianggap terlambat.</small>
                </div>

                <div class="field full">
                    <div class="toggle-item">
                        <div>
                            <strong>Automatic Tracking</strong>
                            <small>
                                Mengaktifkan pengaturan tracking otomatis pada sistem CargoTrace.
                            </small>
                        </div>

                        <label class="switch">
                            <input type="hidden" name="automatic_tracking" value="0">
                            <input type="checkbox"
                                   name="automatic_tracking"
                                   value="1"
                                   {{ old('automatic_tracking', $settings->automatic_tracking) ? 'checked' : '' }}>
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>

            </div>
        </section>


        <!-- FORM ACTIONS -->

        <div class="actions">

            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Konfigurasi
            </button>

        </div>

    </form>

</main>

</body>
</html>

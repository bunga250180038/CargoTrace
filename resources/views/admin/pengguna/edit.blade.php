<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengguna | CargoTrace</title>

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
            padding: 12px 14px;
            border: 1px solid #E1E8F0;
            border-radius: 9px;
            background: #F8FAFC;
            outline: none;
            font-size: 12px;
            color: #172B49;
        }

        .soft-input:focus {
            border-color: #38BDF8;
            box-shadow: 0 0 0 3px rgba(56,189,248,.12);
            background: white;
        }

        .mint-button {
            background: #38BDF8;
            color: #111827;
            padding: 12px 18px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 800;
            transition: .2s;
        }

        .mint-button:hover {
            background: #7DD3FC;
        }

        .secondary-button {
            background: white;
            color: #64748B;
            border: 1px solid #E1E8F0;
            padding: 12px 18px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 700;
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
                    Edit Pengguna
                </h2>
                <p class="text-[10px] text-[#8B98AA] mt-1">
                    Perbarui informasi akun CargoTrace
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
                        Perbarui Data Pengguna
                    </h2>

                    <p class="text-xs text-[#C0CCDA] mt-2">
                        Ubah informasi akun yang terdaftar di CargoTrace.
                    </p>
                </div>

                <i class="fa-solid fa-user-pen absolute -right-5 -bottom-12 text-[150px] text-white/5"></i>
            </section>

            <!-- VALIDATION ERRORS -->
            @if($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-700">
                    <strong>Periksa kembali data berikut:</strong>
                    <ul class="list-disc pl-5 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM -->
            <section class="panel p-5 md:p-6">

                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-[#E0F2FE] text-[#0284C7] flex items-center justify-center">
                        <i class="fa-solid fa-user-pen text-lg"></i>
                    </div>

                    <div>
                        <h3 class="text-sm font-extrabold text-[#172B49]">
                            Informasi Akun Pengguna
                        </h3>
                        <p class="text-[10px] text-[#8996A8] mt-1">
                            Akun yang sedang diedit: {{ $pengguna->name }}
                        </p>
                    </div>
                </div>

                <form action="{{ route('admin.pengguna.update', $pengguna) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-[11px] font-bold text-[#53647A] mb-2">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                   name="name"
                                   class="soft-input"
                                   value="{{ old('name', $pengguna->name) }}"
                                   placeholder="Masukkan nama lengkap"
                                   required>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-[#53647A] mb-2">
                                Alamat Email
                            </label>

                            <input type="email"
                                   name="email"
                                   class="soft-input"
                                   value="{{ old('email', $pengguna->email) }}"
                                   placeholder="contoh@email.com"
                                   required>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-[#53647A] mb-2">
                                Role Pengguna
                            </label>

                            <select name="role" class="soft-input" required>
                                <option value="ADMIN" @selected(old('role', $pengguna->role) === 'ADMIN')>
                                    Administrator
                                </option>

                                <option value="OPERATOR" @selected(old('role', $pengguna->role) === 'OPERATOR')>
                                    Logistics Operator
                                </option>

                                <option value="CUSTOMER" @selected(old('role', $pengguna->role) === 'CUSTOMER')>
                                    Customer
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-[#53647A] mb-2">
                                Password Baru
                            </label>

                            <input type="password"
                                   name="password"
                                   class="soft-input"
                                   placeholder="Kosongkan jika tidak ingin mengganti">
                            <p class="text-[9px] text-[#8996A8] mt-2">
                                Minimal 8 karakter jika ingin mengganti password.
                            </p>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-[11px] font-bold text-[#53647A] mb-2">
                                Konfirmasi Password Baru
                            </label>

                            <input type="password"
                                   name="password_confirmation"
                                   class="soft-input"
                                   placeholder="Masukkan ulang password baru">
                        </div>

                    </div>

                    <div class="border-t border-[#EDF0F4] mt-6 pt-5 flex flex-wrap gap-3">

                        <button type="submit" class="mint-button">
                            <i class="fa-solid fa-floppy-disk mr-1"></i>
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('admin.pengguna.index') }}"
                           class="secondary-button">
                            <i class="fa-solid fa-arrow-left mr-1"></i>
                            Kembali
                        </a>

                    </div>

                </form>

            </section>

            <footer class="text-center text-[9px] text-[#9AA6B5] py-4">
                © {{ date('Y') }} CargoTrace — Global Shipment Visibility & Tracking Platform
            </footer>

        </div>
    </main>

</div>

</body>
</html>

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Saya | CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/cargotrace-theme.css') }}?v={{ filemtime(public_path('css/cargotrace-theme.css')) }}">
</head>
<body class="min-h-screen bg-[#080B20] text-slate-100">
    <main class="max-w-4xl mx-auto px-4 py-8 md:py-12">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-violet-300 hover:text-violet-200">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
        </a>
        <section class="mt-6 overflow-hidden rounded-3xl bg-[#111936] shadow-xl shadow-black/30 border border-violet-500/20">
            <div class="relative bg-gradient-to-r from-[#080B20] via-[#15133B] to-[#312064] px-7 py-8 text-white">
                <div class="absolute -right-8 -top-14 h-52 w-52 rounded-full border border-white/10"></div>
                <div class="absolute right-16 -bottom-20 h-48 w-48 rounded-full border border-white/10"></div>
                <p class="text-xs font-bold uppercase tracking-[.25em] text-violet-300">CargoTrace Account</p>
                <h1 class="mt-2 text-3xl font-extrabold">Profil Saya</h1>
                <p class="mt-2 text-sm text-violet-100">Kelola identitas dan foto profil akun CargoTrace.</p>
            </div>

            <div class="grid gap-8 p-6 md:grid-cols-[220px_1fr] md:p-8">
                <div class="flex flex-col items-center text-center">
                    <div class="h-36 w-36 overflow-hidden rounded-full border-4 border-[#111936] bg-[#0B1028] shadow-lg ring-4 ring-violet-500/20">
                        @if($user->profile_photo_path)
                            <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="Foto profil {{ $user->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-[#312064] to-[#6D3CCB] text-5xl font-extrabold text-white">
                                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <h2 class="mt-4 text-lg font-extrabold">{{ $user->name }}</h2>
                    <p class="text-sm text-slate-400">{{ $user->email }}</p>
                    <span class="mt-3 rounded-full bg-sky-50 px-3 py-1 text-xs font-bold text-sky-700">{{ $user->role }}</span>
                    @if($user->profile_photo_path)
                        <form action="{{ route('profil.photo.destroy') }}" method="POST" class="mt-4" onsubmit="return confirm('Hapus foto profil?')">
                            @csrf @method('DELETE')
                            <button class="text-xs font-semibold text-rose-600 hover:text-rose-800"><i class="fa-regular fa-trash-can mr-1"></i>Hapus foto</button>
                        </form>
                    @endif
                </div>

                <div>
                    @if(session('success'))
                        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700"><i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                        </div>
                    @endif

                    <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf @method('PUT')
                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-200">Foto Profil</label>
                            <label for="photo" class="flex cursor-pointer items-center gap-4 rounded-2xl border-2 border-dashed border-violet-400/30 bg-violet-500/10 p-4 hover:border-violet-300">
                                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-xl text-violet-300 shadow-sm"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                                <span><strong class="block text-sm text-slate-100">Pilih foto dari perangkat</strong><small class="text-xs text-slate-400">JPG, PNG, atau WEBP · maksimal 2 MB</small></span>
                            </label>
                            <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm text-slate-400">
                            <img id="photoPreview" class="mt-3 hidden h-24 w-24 rounded-2xl object-cover ring-4 ring-violet-500/20" alt="Pratinjau foto">
                        </div>
                        <div>
                            <label for="name" class="mb-2 block text-sm font-bold text-slate-200">Nama Lengkap</label>
                            <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-sky-500 focus:ring-4 focus:ring-violet-500/20">
                        </div>
                        <div>
                            <label for="email" class="mb-2 block text-sm font-bold text-slate-200">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-sky-500 focus:ring-4 focus:ring-violet-500/20">
                        </div>
                        <button type="submit" class="rounded-xl bg-gradient-to-r from-[#5B21B6] to-[#7C3AED] px-6 py-3 text-sm font-bold text-white shadow-lg shadow-blue-900/15 hover:-translate-y-0.5 transition">
                            <i class="fa-solid fa-floppy-disk mr-2"></i>Simpan Profil
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>
    <script>
        document.getElementById('photo')?.addEventListener('change', function (event) {
            const file = event.target.files?.[0];
            const preview = document.getElementById('photoPreview');
            if (!file || !preview) return;
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        });
    </script>
</body>
</html>

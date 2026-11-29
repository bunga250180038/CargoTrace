<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengecualian | CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/cargotrace-theme.css') }}?v={{ filemtime(public_path('css/cargotrace-theme.css')) }}">
</head>

<body class="bg-[#F3F6FC] min-h-screen text-slate-800">
@include('partials.app-sidebar', ['active' => 'pengecualian'])


<header class="bg-[#111827] text-white px-6 py-5 shadow-lg">
    <div class="max-w-5xl mx-auto flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="bg-[#0EA5E9] w-11 h-11 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-truck-fast text-xl"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold">CargoTrace</h1>
                <p class="text-xs text-blue-200">Manajemen Pengiriman</p>
            </div>
        </div>

        <a href="{{ route('pengecualian.index') }}"
           class="text-sm text-slate-300 hover:text-white">
            <i class="fa-solid fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>
</header>

<main class="max-w-5xl mx-auto px-5 py-10">

    <div class="mb-7">
        <p class="text-sm text-sky-700 font-semibold uppercase tracking-wider">
            Shipment Exception
        </p>

        <h2 class="text-2xl font-bold mt-1">
            Edit Pengecualian Pengiriman
        </h2>

        <p class="text-sm text-slate-500 mt-1">
            Perbarui tingkat keparahan dan status penanganan kendala.
        </p>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6">
            <p class="font-semibold mb-2">Periksa kembali data berikut:</p>
            @foreach($errors->all() as $error)
                <p class="text-sm">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('pengecualian.update', $pengecualian->id) }}"
          method="POST"
          class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <!-- NOMOR RESI -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-2">
                    Nomor Pengiriman
                </label>

                <input type="text"
                       value="{{ $pengecualian->shipment?->shipment_number ?? '-' }}"
                       readonly
                       class="w-full border border-slate-200 bg-slate-50 rounded-xl p-3 text-slate-500">
            </div>

            <!-- JENIS KENDALA -->
            <div>
                <label class="block text-sm font-semibold mb-2">
                    Jenis Kendala
                </label>

                <input type="text"
                       value="{{ str_replace('_', ' ', $pengecualian->exception_type) }}"
                       readonly
                       class="w-full border border-slate-200 bg-slate-50 rounded-xl p-3 text-slate-500">
            </div>

            <!-- TANGGAL -->
            <div>
                <label class="block text-sm font-semibold mb-2">
                    Waktu Terdeteksi
                </label>

                <input type="text"
                       value="{{ $pengecualian->detected_at?->format('d M Y, H:i') ?? '-' }}"
                       readonly
                       class="w-full border border-slate-200 bg-slate-50 rounded-xl p-3 text-slate-500">
            </div>

            <!-- KEPARAHAN -->
            <div>
                <label class="block text-sm font-semibold mb-2">
                    Tingkat Keparahan <span class="text-red-500">*</span>
                </label>

                <select name="severity" required
                        class="w-full border border-slate-300 rounded-xl p-3 outline-none focus:ring-2 focus:ring-blue-500">

                    <option value="LOW"
                        @selected(old('severity', $pengecualian->severity) === 'LOW')>
                        LOW - Rendah
                    </option>

                    <option value="MEDIUM"
                        @selected(old('severity', $pengecualian->severity) === 'MEDIUM')>
                        MEDIUM - Sedang
                    </option>

                    <option value="HIGH"
                        @selected(old('severity', $pengecualian->severity) === 'HIGH')>
                        HIGH - Tinggi
                    </option>

                </select>
            </div>

            <!-- STATUS -->
            <div>
                <label class="block text-sm font-semibold mb-2">
                    Status Penanganan <span class="text-red-500">*</span>
                </label>

                <select name="status" required
                        class="w-full border border-slate-300 rounded-xl p-3 outline-none focus:ring-2 focus:ring-blue-500">

                    <option value="OPEN"
                        @selected(old('status', $pengecualian->status) === 'OPEN')>
                        OPEN - Belum Ditangani
                    </option>

                    <option value="INVESTIGATING"
                        @selected(old('status', $pengecualian->status) === 'INVESTIGATING')>
                        INVESTIGATING - Sedang Diselidiki
                    </option>

                    <option value="RESOLVED"
                        @selected(old('status', $pengecualian->status) === 'RESOLVED')>
                        RESOLVED - Selesai
                    </option>

                </select>
            </div>

            <!-- DESKRIPSI -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-2">
                    Deskripsi Kendala <span class="text-red-500">*</span>
                </label>

                <textarea name="description"
                          rows="5"
                          maxlength="1000"
                          required
                          class="w-full border border-slate-300 rounded-xl p-3 outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $pengecualian->description) }}</textarea>
            </div>

        </div>

        <div class="flex flex-wrap justify-end gap-3 mt-7 border-t pt-5">

            <a href="{{ route('pengecualian.index') }}"
               class="border border-slate-300 hover:bg-slate-50 px-6 py-3 rounded-xl text-sm font-semibold">
                Batal
            </a>

            <button type="submit"
                    class="bg-[#111827] hover:bg-[#0284C7] text-white px-6 py-3 rounded-xl text-sm font-semibold">
                <i class="fa-solid fa-floppy-disk mr-2"></i>
                Simpan Perubahan
            </button>

        </div>

    </form>

</main>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengecualian | CargoTrace</title>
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
        <a href="{{ route('pengecualian.index') }}" class="text-sm text-slate-300 hover:text-white">
            <i class="fa-solid fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>
</header>

<main class="max-w-5xl mx-auto px-5 py-10">

    <div class="mb-7">
        <p class="text-sm text-sky-700 font-semibold uppercase tracking-wider">
            Shipment Exception
        </p>
        <h2 class="text-2xl font-bold mt-1">Tambah Pengecualian Pengiriman</h2>
        <p class="text-sm text-slate-500 mt-1">
            Catat kendala yang terjadi selama proses pengiriman kargo.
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

    <form action="{{ route('pengecualian.store') }}" method="POST"
          class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <!-- NOMOR PENGIRIMAN -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-2">
                    Nomor Pengiriman <span class="text-red-500">*</span>
                </label>

                <select name="shipment_id" required
                        class="w-full border border-slate-300 rounded-xl p-3 outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Pilih nomor pengiriman</option>

                    @foreach($daftarPengiriman as $shipment)
                        <option value="{{ $shipment->id }}"
                            @selected(old('shipment_id', $shipmentIdAwal ?? '') == $shipment->id)>
                            {{ $shipment->shipment_number }} -
                            {{ $shipment->cargo_type }} ({{ $shipment->status }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- JENIS KENDALA -->
            <div>
                <label class="block text-sm font-semibold mb-2">
                    Jenis Kendala <span class="text-red-500">*</span>
                </label>

                <select name="exception_type" required
                        class="w-full border border-slate-300 rounded-xl p-3 outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Pilih jenis kendala</option>
                    <option value="CUSTOMS_HOLD" @selected(old('exception_type') === 'CUSTOMS_HOLD')>Customs Hold - Tertahan Bea Cukai</option>
                    <option value="WEATHER_DELAY" @selected(old('exception_type', $exceptionTypeAwal ?? '') === 'WEATHER_DELAY')>Weather Delay - Keterlambatan Cuaca</option>
                    <option value="PORT_CONGESTION" @selected(old('exception_type') === 'PORT_CONGESTION')>Port Congestion - Kemacetan Pelabuhan</option>
                    <option value="DAMAGED" @selected(old('exception_type') === 'DAMAGED')>Damaged - Barang Rusak</option>
                    <option value="MISROUTED" @selected(old('exception_type') === 'MISROUTED')>Misrouted - Salah Rute</option>
                    <option value="DOCUMENTATION_ISSUE" @selected(old('exception_type') === 'DOCUMENTATION_ISSUE')>Documentation Issue - Masalah Dokumen</option>
                </select>
            </div>

            <!-- TINGKAT KEPARAHAN -->
            <div>
                <label class="block text-sm font-semibold mb-2">
                    Tingkat Keparahan <span class="text-red-500">*</span>
                </label>

                <select name="severity" required
                        class="w-full border border-slate-300 rounded-xl p-3 outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Pilih tingkat keparahan</option>
                    <option value="LOW" @selected(old('severity', $severityAwal ?? 'MEDIUM') === 'LOW')>LOW - Rendah</option>
                    <option value="MEDIUM" @selected(old('severity', $severityAwal ?? 'MEDIUM') === 'MEDIUM')>MEDIUM - Sedang</option>
                    <option value="HIGH" @selected(old('severity', $severityAwal ?? 'MEDIUM') === 'HIGH')>HIGH - Tinggi</option>
                </select>
            </div>

            <!-- STATUS -->
            <div>
                <label class="block text-sm font-semibold mb-2">
                    Status Penanganan <span class="text-red-500">*</span>
                </label>

                <select name="status" required
                        class="w-full border border-slate-300 rounded-xl p-3 outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="OPEN" @selected(old('status', 'OPEN') === 'OPEN')>OPEN - Belum Ditangani</option>
                    <option value="INVESTIGATING" @selected(old('status') === 'INVESTIGATING')>INVESTIGATING - Sedang Diselidiki</option>
                    <option value="RESOLVED" @selected(old('status') === 'RESOLVED')>RESOLVED - Selesai</option>
                </select>
            </div>

            <!-- WAKTU -->
            <div>
                <label class="block text-sm font-semibold mb-2">
                    Waktu Terdeteksi <span class="text-red-500">*</span>
                </label>

                <input type="datetime-local"
                       name="detected_at"
                       value="{{ old('detected_at', now()->format('Y-m-d\TH:i')) }}"
                       max="{{ now()->format('Y-m-d\TH:i') }}"
                       required
                       class="w-full border border-slate-300 rounded-xl p-3 outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- KETERANGAN -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-2">
                    Deskripsi Kendala <span class="text-red-500">*</span>
                </label>

                <textarea name="description" rows="5" required maxlength="1000"
                          placeholder="Jelaskan kendala yang terjadi pada pengiriman..."
                          class="w-full border border-slate-300 rounded-xl p-3 outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $deskripsiAwal ?? '') }}</textarea>
            </div>

        </div>

        <div class="flex flex-wrap justify-end gap-3 mt-7 border-t pt-5">
            <a href="{{ route('pengecualian.index') }}"
               class="border border-slate-300 hover:bg-slate-50 px-6 py-3 rounded-xl text-sm font-semibold">
                Batal
            </a>

            <button type="submit"
                    class="bg-[#111827] hover:bg-[#0284C7] text-white px-6 py-3 rounded-xl text-sm font-semibold">
                <i class="fa-solid fa-floppy-disk mr-2"></i>Simpan Pengecualian
            </button>
        </div>

    </form>

</main>

</body>
</html>

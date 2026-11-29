<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Cuaca | CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/cargotrace-theme.css') }}?v={{ filemtime(public_path('css/cargotrace-theme.css')) }}">
</head>

<body class="bg-[#F3F6FC] min-h-screen text-slate-800">
@include('partials.app-sidebar', ['active' => 'cuaca'])


<header class="bg-gradient-to-r from-[#111827] via-[#172554] to-[#1E3A8A] text-white px-6 py-5 shadow-lg">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="bg-[#38BDF8] w-11 h-11 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-cloud-sun text-xl"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold">CargoTrace</h1>
                <p class="text-xs text-blue-200">Weather Monitoring</p>
            </div>
        </div>

        <a href="{{ route('dashboard') }}" class="text-sm text-slate-300 hover:text-white">
            <i class="fa-solid fa-arrow-left mr-2"></i>Dashboard
        </a>
    </div>
</header>

<main class="max-w-7xl mx-auto p-5 md:p-8">

    <div class="mb-7">
        <p class="text-sm text-sky-700 font-semibold uppercase tracking-wider">
            Environmental Monitoring
        </p>
        <h2 class="text-2xl font-bold mt-1">Informasi Cuaca</h2>
        <p class="text-sm text-slate-500 mt-1">
            Pantau kondisi cuaca untuk mendukung aktivitas pengiriman kargo.
        </p>
    </div>

    @if($pesanError)
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-6">
            <i class="fa-solid fa-triangle-exclamation mr-2"></i>
            {{ $pesanError }}
        </div>
    @endif

    @if($cuaca)
        @php
            $kodeCuaca = $cuaca['weather_code'] ?? -1;

            $kondisiCuaca = match(true) {
                $kodeCuaca === 0 => 'Cerah',
                in_array($kodeCuaca, [1, 2, 3]) => 'Cerah Berawan',
                in_array($kodeCuaca, [45, 48]) => 'Berkabut',
                in_array($kodeCuaca, [51, 53, 55, 56, 57]) => 'Gerimis',
                in_array($kodeCuaca, [61, 63, 65, 66, 67]) => 'Hujan',
                in_array($kodeCuaca, [71, 73, 75, 77]) => 'Salju',
                in_array($kodeCuaca, [80, 81, 82]) => 'Hujan Lokal',
                in_array($kodeCuaca, [85, 86]) => 'Hujan Salju',
                in_array($kodeCuaca, [95, 96, 99]) => 'Badai Petir',
                default => 'Tidak diketahui',
            };

            $ikonCuaca = match(true) {
                $kodeCuaca === 0 => 'fa-sun',
                in_array($kodeCuaca, [1, 2, 3]) => 'fa-cloud-sun',
                in_array($kodeCuaca, [45, 48]) => 'fa-smog',
                in_array($kodeCuaca, [95, 96, 99]) => 'fa-cloud-bolt',
                in_array($kodeCuaca, [51,53,55,56,57,61,63,65,66,67,80,81,82]) => 'fa-cloud-rain',
                default => 'fa-cloud',
            };
        @endphp

        <div class="bg-gradient-to-r from-[#111827] to-[#1E3A8A] text-white rounded-3xl p-7 md:p-10 shadow-lg mb-7">

            <div class="flex flex-wrap justify-between items-start gap-5">
                <div>
                    <p class="text-blue-200 text-sm">
                        <i class="fa-solid fa-location-dot mr-2"></i>
                        {{ $namaLokasi }}
                    </p>

                    <h3 class="text-2xl font-bold mt-3">Cuaca Saat Ini</h3>

                    <p class="text-blue-200 text-sm mt-2">
                        Data aktual dari Open-Meteo
                    </p>
                </div>

                <div class="text-center">
                    <i class="fa-solid {{ $ikonCuaca }} text-6xl text-yellow-300"></i>
                    <p class="mt-3 font-semibold">{{ $kondisiCuaca }}</p>
                </div>
            </div>

            <div class="mt-8">
                <p class="text-6xl font-bold">
                    {{ round($cuaca['temperature_2m'] ?? 0) }}°C
                </p>
                <p class="text-blue-200 mt-2">
                    Terasa seperti {{ round($cuaca['apparent_temperature'] ?? 0) }}°C
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-9">

                <div class="bg-white/10 rounded-2xl p-4">
                    <i class="fa-solid fa-droplet text-blue-300 text-xl"></i>
                    <p class="text-blue-200 text-xs mt-3">Kelembapan</p>
                    <p class="text-xl font-bold mt-1">
                        {{ $cuaca['relative_humidity_2m'] ?? '-' }}%
                    </p>
                </div>

                <div class="bg-white/10 rounded-2xl p-4">
                    <i class="fa-solid fa-wind text-blue-300 text-xl"></i>
                    <p class="text-blue-200 text-xs mt-3">Kecepatan Angin</p>
                    <p class="text-xl font-bold mt-1">
                        {{ $cuaca['wind_speed_10m'] ?? '-' }} km/jam
                    </p>
                </div>

                <div class="bg-white/10 rounded-2xl p-4">
                    <i class="fa-solid fa-cloud-rain text-blue-300 text-xl"></i>
                    <p class="text-blue-200 text-xs mt-3">Curah Hujan</p>
                    <p class="text-xl font-bold mt-1">
                        {{ $cuaca['precipitation'] ?? '-' }} mm
                    </p>
                </div>

                <div class="bg-white/10 rounded-2xl p-4">
                    <i class="fa-solid fa-clock text-blue-300 text-xl"></i>
                    <p class="text-blue-200 text-xs mt-3">Pembaruan Data</p>
                    <p class="text-sm font-bold mt-2">
                        {{ $cuaca['time'] ?? '-' }}
                    </p>
                </div>

            </div>
        </div>

        <!-- WEATHER CENTER -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-7">
            <div class="p-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <div><p class="text-xs font-bold uppercase tracking-widest text-sky-600">Environmental Intelligence</p>
                    <h3 class="text-xl font-extrabold text-slate-900 mt-1">Weather Center</h3>
                    <p class="text-sm text-slate-500 mt-1">Prakiraan per jam dan pemantauan kondisi cuaca untuk operasional pengiriman</p></div>
                <span class="rounded-full bg-sky-50 px-3 py-2 text-xs font-bold text-sky-700"><i class="fa-solid fa-satellite-dish mr-1"></i> Live data · Open-Meteo</span>
            </div>
            <div class="p-5">
                <h4 class="font-bold text-slate-800 mb-3"><i class="fa-regular fa-clock text-sky-600 mr-2"></i>Prakiraan Per Jam</h4>
                <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-3">
                    @php $jamSekarang = now('Asia/Jakarta')->format('Y-m-d H:00'); $jamMulai = array_search($jamSekarang, $perJam['time'] ?? []); $jamMulai = $jamMulai === false ? 0 : $jamMulai; @endphp
                    @for($i = $jamMulai; $i < min($jamMulai + 12, count($perJam['time'] ?? [])); $i++)
                        <div class="rounded-xl bg-slate-50 border border-slate-100 p-3">
                            <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($perJam['time'][$i])->format('H:i') }}</p>
                            <p class="text-xl font-extrabold text-slate-900 mt-2">{{ round($perJam['temperature_2m'][$i] ?? 0) }}°</p>
                            <p class="text-xs text-sky-700 mt-1"><i class="fa-solid fa-cloud-rain mr-1"></i>{{ $perJam['precipitation_probability'][$i] ?? 0 }}%</p>
                            <p class="text-[11px] text-slate-500 mt-1"><i class="fa-solid fa-wind mr-1"></i>{{ round($perJam['wind_speed_10m'][$i] ?? 0) }} km/j</p>
                        </div>
                    @endfor
                </div>
                <div class="mt-5 rounded-xl bg-sky-50 border border-sky-100 p-4">
                    <p class="text-sm font-bold text-sky-900"><i class="fa-solid fa-shield-halved mr-2"></i>Indikator Operasional</p>
                    <p class="text-xs text-sky-800 mt-1">Pantau peluang hujan dan kecepatan angin sebelum keberangkatan. Kondisi aktual dapat berubah sewaktu-waktu.</p>
                </div>
            </div>
        </section>

        <!-- PRAKIRAAN 7 HARI -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="p-5 border-b border-slate-100">
                <h3 class="font-bold text-lg">
                    <i class="fa-solid fa-calendar-days text-sky-700 mr-2"></i>
                    Prakiraan Cuaca 7 Hari
                </h3>
                <p class="text-sm text-slate-400 mt-1">
                    Perkiraan kondisi cuaca harian berdasarkan Open-Meteo.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="p-4">Tanggal</th>
                            <th class="p-4">Kondisi</th>
                            <th class="p-4">Suhu Maksimum</th>
                            <th class="p-4">Suhu Minimum</th>
                            <th class="p-4">Peluang Hujan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach(($prakiraan['time'] ?? []) as $index => $tanggal)
                            @php
                                $kode = $prakiraan['weather_code'][$index] ?? -1;

                                $kondisi = match(true) {
                                    $kode === 0 => 'Cerah',
                                    in_array($kode, [1,2,3]) => 'Berawan',
                                    in_array($kode, [45,48]) => 'Berkabut',
                                    in_array($kode, [51,53,55,56,57,61,63,65,66,67,80,81,82]) => 'Hujan',
                                    in_array($kode, [95,96,99]) => 'Badai Petir',
                                    default => 'Kondisi lainnya',
                                };
                            @endphp

                            <tr class="border-t hover:bg-slate-50">
                                <td class="p-4 font-semibold">
                                    {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d M Y') }}
                                </td>
                                <td class="p-4">{{ $kondisi }}</td>
                                <td class="p-4 text-orange-600 font-semibold">
                                    {{ $prakiraan['temperature_2m_max'][$index] ?? '-' }}°C
                                </td>
                                <td class="p-4 text-sky-700 font-semibold">
                                    {{ $prakiraan['temperature_2m_min'][$index] ?? '-' }}°C
                                </td>
                                <td class="p-4">
                                    {{ $prakiraan['precipitation_probability_max'][$index] ?? '-' }}%
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    @else
        <div class="bg-white rounded-2xl p-10 text-center shadow-sm">
            <i class="fa-solid fa-cloud-exclamation text-5xl text-slate-300 mb-4"></i>
            <h3 class="font-bold text-lg">Data Cuaca Belum Tersedia</h3>
            <p class="text-slate-500 text-sm mt-2">
                {{ $pesanError ?? 'Layanan cuaca belum memberikan data.' }}
            </p>
            <a href="{{ route('cuaca.index') }}"
               class="inline-block bg-[#111827] text-white px-5 py-3 rounded-xl mt-5">
                <i class="fa-solid fa-rotate mr-2"></i>Coba Lagi
            </a>
        </div>
    @endif

    <div class="mt-6 text-xs text-slate-400">
        Sumber data: Open-Meteo.
        Prakiraan cuaca dapat berubah dan bukan kepastian terjadinya keterlambatan pengiriman.
    </div>

    <footer class="text-center text-xs text-slate-400 mt-8">
        © 2026 CargoTrace — Global Shipment Visibility & Tracking Platform
    </footer>

</main>
</body>
</html>

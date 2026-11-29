<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengecualian Pengiriman | CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/cargotrace-theme.css') }}?v={{ filemtime(public_path('css/cargotrace-theme.css')) }}">
</head>

<body class="bg-[#F3F6FC] min-h-screen text-slate-800">
@include('partials.app-sidebar', ['active' => 'pengecualian'])


<header class="bg-[#111827] text-white px-6 py-5 shadow-lg">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="bg-[#0EA5E9] w-11 h-11 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-truck-fast text-xl"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold">CargoTrace</h1>
                <p class="text-xs text-blue-200">Manajemen Pengiriman</p>
            </div>
        </div>

        <a href="{{ route('dashboard') }}" class="text-sm text-slate-300 hover:text-white">
            <i class="fa-solid fa-arrow-left mr-2"></i>Dashboard
        </a>
    </div>
</header>

<main class="max-w-7xl mx-auto p-5 md:p-8">

    <div class="flex flex-wrap justify-between items-center gap-4 mb-7">
        <div>
            <p class="text-sm text-sky-700 font-semibold uppercase tracking-wider">
                Shipment Monitoring
            </p>
            <h2 class="text-2xl font-bold mt-1">Pengecualian Pengiriman</h2>
            <p class="text-sm text-slate-500 mt-1">
                Pantau dan kelola kendala yang terjadi selama proses pengiriman.
            </p>
        </div>

        @if(in_array(auth()->user()->role, ['ADMIN','OPERATOR'], true))
            <a href="{{ route('pengecualian.create') }}"
               class="bg-[#111827] hover:bg-[#0284C7] text-white px-5 py-3 rounded-xl text-sm font-semibold">
                <i class="fa-solid fa-plus mr-2"></i>Tambah Pengecualian
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-5">
            <i class="fa-solid fa-circle-check mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-5">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- FILTER -->
    <div class="bg-white border border-slate-200 rounded-2xl p-5 mb-6 shadow-sm">
        <form action="{{ route('pengecualian.index') }}" method="GET"
              class="grid grid-cols-1 md:grid-cols-4 gap-3">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nomor pengiriman..."
                   class="border border-slate-300 rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-blue-500">

            <select name="status"
                    class="border border-slate-300 rounded-xl px-4 py-3 text-sm">
                <option value="">Semua Status</option>
                <option value="OPEN" @selected(request('status') === 'OPEN')>Open</option>
                <option value="INVESTIGATING" @selected(request('status') === 'INVESTIGATING')>Investigating</option>
                <option value="RESOLVED" @selected(request('status') === 'RESOLVED')>Resolved</option>
            </select>

            <select name="severity"
                    class="border border-slate-300 rounded-xl px-4 py-3 text-sm">
                <option value="">Semua Tingkat Keparahan</option>
                <option value="LOW" @selected(request('severity') === 'LOW')>Low</option>
                <option value="MEDIUM" @selected(request('severity') === 'MEDIUM')>Medium</option>
                <option value="HIGH" @selected(request('severity') === 'HIGH')>High</option>
            </select>

            <button type="submit"
                    class="bg-[#111827] hover:bg-slate-800 text-white rounded-xl px-4 py-3 text-sm font-semibold">
                <i class="fa-solid fa-filter mr-2"></i>Filter Data
            </button>
        </form>
    </div>

    <!-- TABLE -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-100">
            <h3 class="font-bold text-slate-800">Daftar Pengecualian</h3>
            <p class="text-sm text-slate-400 mt-1">
                Seluruh catatan kendala pengiriman CargoTrace.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="p-4">No.</th>
                        <th class="p-4">No. Pengiriman</th>
                        <th class="p-4">Jenis Kendala</th>
                        <th class="p-4">Keparahan</th>
                        <th class="p-4">Tanggal Terdeteksi</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($daftarPengecualian as $exception)

                        @php
                            $severityColors = [
                                'LOW' => 'bg-green-100 text-green-700',
                                'MEDIUM' => 'bg-orange-100 text-orange-700',
                                'HIGH' => 'bg-red-100 text-red-700',
                            ];

                            $statusColors = [
                                'OPEN' => 'bg-red-100 text-red-700',
                                'INVESTIGATING' => 'bg-amber-100 text-amber-700',
                                'RESOLVED' => 'bg-green-100 text-green-700',
                            ];
                        @endphp

                        <tr class="border-t hover:bg-slate-50">

                            <td class="p-4">
                                {{ $daftarPengecualian->firstItem() + $loop->index }}
                            </td>

                            <td class="p-4 font-semibold text-slate-900">
                                {{ $exception->shipment?->shipment_number ?? '-' }}
                            </td>

                            <td class="p-4">
                                {{ str_replace('_', ' ', $exception->exception_type) }}
                            </td>

                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $severityColors[$exception->severity] ?? 'bg-[#F3F6FC] text-slate-700' }}">
                                    {{ $exception->severity }}
                                </span>
                            </td>

                            <td class="p-4">
                                {{ $exception->detected_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$exception->status] ?? 'bg-[#F3F6FC] text-slate-700' }}">
                                    {{ $exception->status }}
                                </span>
                            </td>

                            <td class="p-4">
                                <div class="flex items-center gap-3">

                                    @if(in_array(auth()->user()->role, ['ADMIN','OPERATOR'], true))
                                        <a href="{{ route('pengecualian.edit', $exception->id) }}" class="text-sky-700 hover:text-slate-900" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('pengecualian.destroy', $exception->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="p-12 text-center text-slate-400">
                                <i class="fa-solid fa-shield-halved text-4xl mb-3"></i>
                                <p class="font-semibold">Belum Ada Pengecualian</p>
                                <p class="text-xs mt-1">
                                    Data pengecualian akan muncul setelah ditambahkan.
                                </p>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="p-5 border-t border-slate-100">
            {{ $daftarPengecualian->links() }}
        </div>

    </div>

    <footer class="text-center text-xs text-slate-400 mt-8">
        © 2026 CargoTrace — Global Shipment Visibility & Tracking Platform
    </footer>

</main>

</body>
</html>

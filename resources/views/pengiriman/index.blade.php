<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengiriman | CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/cargotrace-theme.css') }}?v={{ filemtime(public_path('css/cargotrace-theme.css')) }}">
</head>

<body class="bg-[#F3F6FC] min-h-screen">
@include('partials.app-sidebar', ['active' => 'pengiriman'])


<div class="max-w-7xl mx-auto p-6 md:p-10">

    <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">Data Pengiriman</h1>
            <p class="text-slate-500 mt-2">Kelola seluruh data pengiriman CargoTrace.</p>
        </div>

        @if(in_array(auth()->user()->role, ['ADMIN','OPERATOR'], true))
            <a href="{{ route('pengiriman.create') }}"
               class="bg-[#111827] hover:bg-[#0284C7] text-white px-5 py-3 rounded-xl">
                <i class="fa-solid fa-plus mr-2"></i> Tambah Pengiriman
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-xl mb-5">
            <i class="fa-solid fa-circle-check mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-800 p-4 rounded-xl mb-5">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white rounded-2xl p-5 shadow-sm mb-6">
        <form method="GET" action="{{ route('pengiriman.index') }}" class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor pengiriman / jenis kargo..." class="min-w-0 rounded-xl border px-4 py-3">
            <select name="status" class="rounded-xl border px-4 py-3">
                <option value="">Semua Status</option>
                @foreach(['CREATED','BOOKED','PICKED_UP','IN_TRANSIT','DELIVERED'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <select name="carrier_id" class="rounded-xl border px-4 py-3">
                <option value="">Semua Carrier</option>
                @foreach($carriers as $carrier)
                    <option value="{{ $carrier->id }}" @selected((string)request('carrier_id') === (string)$carrier->id)>{{ $carrier->name }}</option>
                @endforeach
            </select>
            <select name="origin_id" class="rounded-xl border px-4 py-3">
                <option value="">Semua Asal</option>
                @foreach($locations as $location)
                    <option value="{{ $location->id }}" @selected((string)request('origin_id') === (string)$location->id)>{{ $location->name }}</option>
                @endforeach
            </select>
            <select name="destination_id" class="rounded-xl border px-4 py-3">
                <option value="">Semua Tujuan</option>
                @foreach($locations as $location)
                    <option value="{{ $location->id }}" @selected((string)request('destination_id') === (string)$location->id)>{{ $location->name }}</option>
                @endforeach
            </select>
            <input type="date" name="date_from" value="{{ request('date_from') }}" aria-label="Expected arrival from" class="rounded-xl border px-4 py-3">
            <input type="date" name="date_to" value="{{ request('date_to') }}" aria-label="Expected arrival to" class="rounded-xl border px-4 py-3">
            <select name="delay_status" class="rounded-xl border px-4 py-3">
                <option value="">Semua Kondisi ETA</option>
                <option value="delayed" @selected(request('delay_status') === 'delayed')>Delayed</option>
                <option value="on_time" @selected(request('delay_status') === 'on_time')>On time</option>
            </select>
            <select name="sort" class="rounded-xl border px-4 py-3">
                <option value="created_at" @selected(request('sort', 'created_at') === 'created_at')>Urutkan: Terbaru</option>
                <option value="shipment_number" @selected(request('sort') === 'shipment_number')>Nomor Shipment</option>
                <option value="expected_arrival" @selected(request('sort') === 'expected_arrival')>Expected Arrival</option>
                <option value="status" @selected(request('sort') === 'status')>Status</option>
            </select>
            <select name="direction" class="rounded-xl border px-4 py-3">
                <option value="desc" @selected(request('direction', 'desc') === 'desc')>Descending</option>
                <option value="asc" @selected(request('direction') === 'asc')>Ascending</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-slate-800 px-5 py-3 text-white">Cari / Filter</button>
                <a href="{{ route('pengiriman.index') }}" class="rounded-xl border px-4 py-3 text-slate-600">Reset</a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="p-4">No. Pengiriman</th>
                        <th class="p-4">Pelanggan</th>
                        <th class="p-4">Kurir</th>
                        <th class="p-4">Asal</th>
                        <th class="p-4">Tujuan</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Harga Pengiriman</th>
                        <th class="p-4">ETA</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($shipments as $shipment)

                        <tr class="border-t hover:bg-slate-50">

                            <td class="p-4 font-semibold text-slate-900">
                                {{ $shipment->shipment_number }}
                            </td>

                            <td class="p-4">
                                {{ $shipment->customer?->name ?? '-' }}
                            </td>

                            <td class="p-4">
                                {{ $shipment->carrier?->name ?? '-' }}
                            </td>

                            <td class="p-4">
                                {{ $shipment->origin?->name ?? '-' }}
                            </td>

                            <td class="p-4">
                                {{ $shipment->destination?->name ?? '-' }}
                            </td>

                            <td class="p-4">
                                <span class="bg-sky-100 text-sky-800 px-3 py-1 rounded-full text-xs">
                                    {{ $shipment->status }}
                                </span>
                            </td>

                            <td class="p-4 whitespace-nowrap font-semibold text-slate-800">
                                @money($shipment->shipping_price, $shipment->currency_code ?? 'IDR')
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                {{ $shipment->estimated_arrival?->format('d/m/Y H:i') ?? '-' }}
                                @if($shipment->estimated_arrival && $shipment->expected_arrival && $shipment->estimated_arrival->gt($shipment->expected_arrival))
                                    <span class="mt-1 block text-xs font-semibold text-amber-700">Delayed</span>
                                @endif
                            </td>

                            <td class="p-4 whitespace-nowrap">

                                <!-- DETAIL -->
                                <a href="{{ route('pengiriman.show', $shipment) }}"
                                   class="text-sky-700 hover:text-slate-900 mr-3"
                                   title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                @if(in_array(auth()->user()->role, ['ADMIN','OPERATOR'], true))
                                    <a href="{{ route('pengiriman.edit', $shipment) }}"
                                       class="text-orange-500 hover:text-orange-700 mr-3"
                                       title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                @endif

                                @if(auth()->user()->role === 'ADMIN')
                                    <form action="{{ route('pengiriman.destroy', $shipment) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                @endif

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="p-10 text-center text-slate-400">
                                <i class="fa-solid fa-box-open text-4xl mb-3"></i>
                                <p>Belum ada data pengiriman.</p>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>

        </div>

        <div class="p-5">
            {{ $shipments->links() }}
        </div>
    </div>

    <div class="mt-6">
        <a href="{{ route('dashboard') }}" class="text-slate-900 hover:underline">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Dashboard
        </a>
    </div>

</div>

</body>
</html>

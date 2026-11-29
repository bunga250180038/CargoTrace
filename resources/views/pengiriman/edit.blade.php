<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengiriman | CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/cargotrace-theme.css') }}?v={{ filemtime(public_path('css/cargotrace-theme.css')) }}">
</head>

<body class="bg-[#F3F6FC] min-h-screen">
@include('partials.app-sidebar', ['active' => 'pengiriman'])


<div class="max-w-5xl mx-auto p-6 md:p-10">

    <div class="mb-8">
        <a href="{{ route('pengiriman.index') }}" class="text-slate-900 hover:underline">
            ← Kembali ke Data Pengiriman
        </a>

        <h1 class="text-3xl font-bold text-slate-800 mt-5">
            Edit Pengiriman
        </h1>

        <p class="text-slate-500 mt-2">
            Perbarui informasi pengiriman CargoTrace.
        </p>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6">
            <p class="font-semibold mb-2">Periksa kembali data berikut:</p>
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pengiriman.update', $pengiriman) }}"
          method="POST"
          class="bg-white rounded-2xl shadow-sm p-6 md:p-8">

        @csrf
        @method('PUT')

        <h2 class="font-bold text-lg text-slate-800 mb-5">
            Informasi Pengiriman
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <label class="block text-sm font-semibold mb-2">Nomor Pengiriman</label>
                <input type="text" name="shipment_number"
                    value="{{ old('shipment_number', $pengiriman->shipment_number) }}"
                    required class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Pelanggan</label>
                <select name="customer_id" required class="w-full border rounded-xl p-3">
                    <option value="">Pilih Pelanggan</option>
                    @foreach(\App\Models\User::orderBy('name')->get() as $customer)
                        <option value="{{ $customer->id }}"
                            @selected(old('customer_id', $pengiriman->customer_id) == $customer->id)>
                            {{ $customer->name }} ({{ $customer->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Kurir / Perusahaan Pengiriman</label>
                <select name="carrier_id" required class="w-full border rounded-xl p-3">
                    <option value="">Pilih Kurir</option>
                    @foreach($carriers as $carrier)
                        <option value="{{ $carrier->id }}"
                            @selected(old('carrier_id', $pengiriman->carrier_id) == $carrier->id)>
                            {{ $carrier->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Jenis Kargo</label>
                <input type="text" name="cargo_type"
                    value="{{ old('cargo_type', $pengiriman->cargo_type) }}"
                    required class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Lokasi Asal</label>
                <select name="origin_id" required class="w-full border rounded-xl p-3">
                    <option value="">Pilih Lokasi Asal</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->id }}"
                            @selected(old('origin_id', $pengiriman->origin_id) == $location->id)>
                            {{ $location->name }} - {{ $location->city }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Lokasi Tujuan</label>
                <select name="destination_id" required class="w-full border rounded-xl p-3">
                    <option value="">Pilih Lokasi Tujuan</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->id }}"
                            @selected(old('destination_id', $pengiriman->destination_id) == $location->id)>
                            {{ $location->name }} - {{ $location->city }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Berat Kargo (kg)</label>
                <input type="number" step="0.01" min="0" name="weight"
                    value="{{ old('weight', $pengiriman->weight) }}"
                    class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Volume Kargo (m³)</label>
                <input type="number" step="0.01" min="0" name="volume"
                    value="{{ old('volume', $pengiriman->volume) }}"
                    class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Harga Pengiriman</label>
                <input type="number" step="0.01" min="0" name="shipping_price"
                       value="{{ old('shipping_price', $pengiriman->shipping_price) }}"
                       placeholder="Masukkan biaya pengiriman" required
                       class="w-full border rounded-xl p-3">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-2">Mata Uang</label>
                <select name="currency_code" required class="w-full border rounded-xl p-3">
                    @foreach(['IDR','USD','EUR','SGD','MYR','JPY','GBP','AUD'] as $currency)
                        <option value="{{ $currency }}" @selected(old('currency_code', $pengiriman->currency_code) === $currency)>{{ $currency }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-2">Estimasi Keberangkatan</label>
                <input type="datetime-local" name="expected_departure"
                    value="{{ old('expected_departure', $pengiriman->expected_departure ? \Illuminate\Support\Carbon::parse($pengiriman->expected_departure)->format('Y-m-d\TH:i') : '') }}"
                    class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Estimasi Kedatangan</label>
                <input type="datetime-local" name="expected_arrival"
                    value="{{ old('expected_arrival', $pengiriman->expected_arrival ? \Illuminate\Support\Carbon::parse($pengiriman->expected_arrival)->format('Y-m-d\TH:i') : '') }}"
                    class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Estimated Arrival (ETA)</label>
                <input type="datetime-local" name="estimated_arrival"
                    value="{{ old('estimated_arrival', $pengiriman->estimated_arrival ? \Illuminate\Support\Carbon::parse($pengiriman->estimated_arrival)->format('Y-m-d\TH:i') : '') }}"
                    class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Status Saat Ini</label>
                <input type="text" value="{{ $pengiriman->status }}" readonly
                    class="w-full border rounded-xl p-3 bg-[#F3F6FC] text-slate-600">
                <p class="text-xs text-slate-500 mt-1">Status hanya dapat berubah melalui menu Tracking.</p>
            </div>

        </div>

        <div class="flex justify-end gap-3 mt-8">
            <a href="{{ route('pengiriman.index') }}"
               class="px-5 py-3 rounded-xl border text-slate-600">
                Batal
            </a>

            <button type="submit"
                class="px-6 py-3 rounded-xl bg-[#111827] hover:bg-[#0284C7] text-white">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>

</body>
</html>

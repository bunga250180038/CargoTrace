<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengiriman | CargoTrace</title>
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
        <h1 class="text-3xl font-bold text-slate-800 mt-5">Tambah Pengiriman</h1>
        <p class="text-slate-500 mt-2">Masukkan informasi pengiriman kargo baru.</p>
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

    <form action="{{ route('pengiriman.store') }}" method="POST"
          class="bg-white rounded-2xl shadow-sm p-6 md:p-8">

        @csrf

        <h2 class="font-bold text-lg text-slate-800 mb-5">Informasi Pengiriman</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <label class="block text-sm font-semibold mb-2">Nomor Pengiriman</label>
                <input type="text" name="shipment_number"
                       value="{{ old('shipment_number') }}"
                       placeholder="Contoh: CT-2026-001"
                       required
                       class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Pelanggan</label>
                <select name="customer_id" required class="w-full border rounded-xl p-3">
                    <option value="">Pilih Pelanggan</option>
                    @foreach(\App\Models\User::orderBy('name')->get() as $customer)
                        <option value="{{ $customer->id }}"
                            @selected(old('customer_id') == $customer->id)>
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
                            @selected(old('carrier_id') == $carrier->id)>
                            {{ $carrier->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Jenis Kargo</label>
                <input type="text" name="cargo_type"
                       value="{{ old('cargo_type') }}"
                       placeholder="Contoh: Elektronik"
                       required
                       class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Lokasi Asal</label>
                <select name="origin_id" required class="w-full border rounded-xl p-3">
                    <option value="">Pilih Lokasi Asal</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->id }}"
                            @selected(old('origin_id') == $location->id)>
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
                            @selected(old('destination_id') == $location->id)>
                            {{ $location->name }} - {{ $location->city }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Berat Kargo (kg)</label>
                <input type="number" step="0.01" min="0" name="weight"
                       value="{{ old('weight') }}"
                       placeholder="Contoh: 150"
                       class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Volume Kargo (m³)</label>
                <input type="number" step="0.01" min="0" name="volume"
                       value="{{ old('volume') }}"
                       placeholder="Contoh: 2.5"
                       class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Harga Pengiriman</label>
                <input type="number" step="0.01" min="0" name="shipping_price"
                       value="{{ old('shipping_price', 0) }}"
                       placeholder="Masukkan biaya pengiriman" required
                       class="w-full border rounded-xl p-3">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-2">Mata Uang</label>
                <select name="currency_code" required class="w-full border rounded-xl p-3">
                    @foreach(['IDR','USD','EUR','SGD','MYR','JPY','GBP','AUD'] as $currency)
                        <option value="{{ $currency }}" @selected(old('currency_code', app(\App\Services\CurrencyService::class)->selectedCurrency()) === $currency)>{{ $currency }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-2">Estimasi Keberangkatan</label>
                <input type="datetime-local" name="expected_departure"
                       value="{{ old('expected_departure') }}"
                       class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Estimasi Kedatangan</label>
                <input type="datetime-local" name="expected_arrival"
                       value="{{ old('expected_arrival') }}"
                       class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Estimated Arrival (ETA)</label>
                <input type="datetime-local" name="estimated_arrival"
                       value="{{ old('estimated_arrival') }}"
                       class="w-full border rounded-xl p-3">
                <p class="text-xs text-slate-500 mt-1">ETA dapat diperbarui setelah informasi perjalanan tersedia.</p>
            </div>

            <div class="md:col-span-2 rounded-xl bg-sky-50 p-4 text-sm text-slate-900">
                Status awal shipment otomatis <strong>CREATED</strong>. Perubahan status berikutnya harus dilakukan melalui menu Tracking agar urutan status tervalidasi.
            </div>

        </div>

        <div class="flex justify-end gap-3 mt-8">
            <a href="{{ route('pengiriman.index') }}"
               class="px-5 py-3 rounded-xl border text-slate-600">
                Batal
            </a>

            <button type="submit"
                    class="px-6 py-3 rounded-xl bg-[#111827] hover:bg-[#0284C7] text-white">
                Simpan Pengiriman
            </button>
        </div>

    </form>
</div>

</body>
</html>

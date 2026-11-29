<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Saya | CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/cargotrace-theme.css') }}?v={{ filemtime(public_path('css/cargotrace-theme.css')) }}">
</head>
<body class="min-h-screen bg-[#F3F6FC] text-slate-800">
@include('partials.app-sidebar', ['active' => 'notifikasi'])

<main class="mx-auto max-w-4xl p-5 md:p-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('dashboard') }}" class="text-sm text-sky-800 hover:underline">← Dashboard</a>
            <h1 class="mt-3 text-3xl font-bold">Notifikasi Saya</h1>
            <p class="mt-1 text-sm text-slate-500">Pembaruan shipment dan exception yang terkait dengan akunmu.</p>
        </div>
        @if($unreadCount > 0)
            <form action="{{ route('notifikasi.read-all') }}" method="POST">
                @csrf
                <button class="rounded-xl bg-[#111827] px-4 py-3 text-sm font-semibold text-white">Tandai semua dibaca ({{ $unreadCount }})</button>
            </form>
        @endif
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl bg-emerald-50 p-4 text-emerald-800">{{ session('success') }}</div>
    @endif

    <section class="space-y-3">
        @forelse($notifications as $notification)
            <article class="rounded-2xl border bg-white p-5 shadow-sm {{ $notification->read_at ? 'opacity-75' : 'border-l-4 border-l-blue-600' }}">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-bold">{{ $notification->title }}</h2>
                            <span class="rounded-full bg-[#F3F6FC] px-2 py-1 text-xs">{{ $notification->type }}</span>
                            @if(!$notification->read_at)<span class="rounded-full bg-sky-100 px-2 py-1 text-xs font-semibold text-sky-800">Belum dibaca</span>@endif
                        </div>
                        <p class="mt-2 text-sm text-slate-600">{{ $notification->message }}</p>
                        <p class="mt-2 text-xs text-slate-400">{{ $notification->created_at?->format('d M Y H:i') }} @if($notification->shipment) · Shipment {{ $notification->shipment->shipment_number }} @endif</p>
                    </div>
                    @if(!$notification->read_at)
                        <form action="{{ route('notifikasi.read', $notification) }}" method="POST">
                            @csrf
                            <button class="rounded-lg border px-3 py-2 text-xs font-semibold text-sky-800">Tandai dibaca</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="rounded-2xl bg-white p-10 text-center text-slate-500">Belum ada notifikasi untuk akun ini.</div>
        @endforelse
    </section>

    <div class="mt-5">{{ $notifications->links() }}</div>
</main>
</body>
</html>

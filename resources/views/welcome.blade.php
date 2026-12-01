<!DOCTYPE html>
<html lang="id" class="overflow-y-scroll">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'FishAuction') }} - Lelang Ikan Hias</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-800 overflow-x-hidden">
    <div class="min-h-screen flex flex-col overflow-x-hidden">
        @auth
            @include('layouts.navigation')
        @else
            <nav class="bg-white border-b border-gray-200 sticky top-0 z-20">
                <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center h-16 gap-4">
                        <div class="shrink-0 flex items-center">
                            <a href="{{ route('home') }}" class="inline-flex items-center">
                                <x-application-logo />
                            </a>
                        </div>
                        <div class="flex items-center gap-2 text-sm shrink-0">
                            <a href="{{ route('login') }}" class="px-3 py-2 rounded-lg text-gray-700 hover:text-indigo-600 hover:bg-gray-100 font-medium whitespace-nowrap">Login</a>
                            <a href="{{ route('register') }}" class="px-3.5 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 font-medium whitespace-nowrap">Register</a>
                        </div>
                    </div>
                </div>
            </nav>
        @endauth

        <header class="bg-gradient-to-r from-indigo-600 to-cyan-500 text-white">
            <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
                <h1 class="text-2xl sm:text-3xl font-bold leading-tight">Lelang Ikan Hias Terbaik</h1>
                <p class="mt-2 text-sm sm:text-base text-indigo-100 max-w-xl">Pasang penawaran terbaikmu untuk ikan hias pilihan. Lihat lelang yang sedang berlangsung dan yang akan datang.</p>
            </div>
        </header>

        <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6">
                <h2 class="text-xl sm:text-2xl font-semibold text-gray-900">Katalog Lelang</h2>
            </div>

            @if ($auctions->isEmpty())
                <div class="bg-white rounded-xl border border-gray-200 p-10 text-center text-gray-500 shadow-sm">Belum ada lelang yang tersedia saat ini.</div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($auctions as $a)
                        @php $aktif = $a->status === 'aktif'; @endphp
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition overflow-hidden flex flex-col">
                            <div class="relative h-48 w-full bg-gray-100 shrink-0">
                                @if ($a->fish->foto)
                                    <img src="{{ asset('storage/'.$a->fish->foto) }}" alt="{{ $a->fish->nama }}" class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 flex items-center justify-center text-5xl">🐠</div>
                                @endif
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-semibold shadow-sm whitespace-nowrap {{ $aktif ? 'bg-emerald-600 text-white' : 'bg-amber-400 text-gray-900' }}">
                                    {{ $aktif ? 'Aktif' : 'Terjadwal' }}
                                </span>
                            </div>
                            <div class="p-5 flex flex-col flex-1">
                                <h3 class="font-semibold text-lg text-gray-900 leading-snug">{{ $a->fish->nama }}</h3>
                                <p class="text-sm text-gray-500 mt-0.5">{{ $a->fish->jenis_ikan }} &middot; {{ $a->fish->ukuran }}</p>

                                <div class="mt-4 pt-3 border-t border-gray-100">
                                    <div class="text-xs font-medium uppercase tracking-wide text-gray-500">{{ (float) $a->harga_tertinggi > 0 ? 'Harga Tertinggi' : 'Harga Awal' }}</div>
                                    <div class="mt-0.5 text-xl font-bold text-indigo-600 whitespace-nowrap">Rp {{ number_format($a->harga_sekarang, 0, ',', '.') }}</div>
                                </div>

                                <div class="mt-3 text-sm text-gray-600 bg-gray-50 rounded-lg px-3 py-2">
                                    @if ($aktif)
                                        <span class="text-gray-500">⏳ Berakhir dalam</span>
                                        <span class="font-semibold text-gray-900 whitespace-nowrap js-countdown" data-target="{{ $a->waktu_selesai->toIso8601String() }}">{{ $a->waktu_selesai->diffForHumans(null, true) }}</span>
                                    @else
                                        <span class="text-gray-500">📅 Mulai</span>
                                        <span class="font-semibold text-gray-900 whitespace-nowrap">{{ $a->waktu_mulai->translatedFormat('d M Y, H:i') }}</span>
                                    @endif
                                </div>

                                <div class="mt-auto pt-4">
                                    <a href="{{ route('lelang.show', $a) }}" class="block text-center w-full px-4 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 transition">Lihat Detail Lelang</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </main>

        <footer class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm text-gray-400 py-8">&copy; {{ date('Y') }} FishAuction</footer>
    </div>

    <script>
        document.querySelectorAll('.js-countdown').forEach(function (el) {
            var target = new Date(el.dataset.target).getTime();
            function tick() {
                var s = Math.floor((target - Date.now()) / 1000);
                if (s <= 0) { el.textContent = 'segera berakhir'; return; }
                var d = Math.floor(s / 86400), h = Math.floor(s % 86400 / 3600), m = Math.floor(s % 3600 / 60);
                el.textContent = (d ? d + 'h ' : '') + String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
            }
            tick(); setInterval(tick, 1000);
        });
    </script>
</body>
</html>

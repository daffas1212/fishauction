<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'FishAuction') }} - Lelang Ikan Hias</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-800">
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600">🐟 FishAuction</a>
            <div class="flex items-center gap-2 sm:gap-3 text-sm">
                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}" class="px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Dashboard</a>
                    @if (auth()->user()->role === 'user')
                        <a href="{{ route('lelang.riwayat') }}" class="px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Riwayat</a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Login</a>
                    <a href="{{ route('register') }}" class="px-3 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <header class="bg-gradient-to-r from-indigo-600 to-cyan-500 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
            <h1 class="text-3xl sm:text-4xl font-bold">Lelang Ikan Hias Terbaik</h1>
            <p class="mt-3 text-indigo-100 max-w-xl">Pasang penawaran terbaikmu untuk ikan hias pilihan. Lihat lelang yang sedang berlangsung dan yang akan datang.</p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h2 class="text-2xl font-semibold mb-6">Katalog Lelang</h2>

        @if ($auctions->isEmpty())
            <div class="bg-white rounded-lg p-10 text-center text-gray-500 shadow-sm">Belum ada lelang yang tersedia saat ini.</div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach ($auctions as $a)
                    @php $aktif = $a->status === 'aktif'; @endphp
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                        <div class="relative h-48 bg-gray-100">
                            @if ($a->fish->foto)
                                <img src="{{ asset('storage/'.$a->fish->foto) }}" alt="{{ $a->fish->nama }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-5xl">🐠</div>
                            @endif
                            <span class="absolute top-3 left-3 px-2 py-1 rounded-full text-xs font-semibold {{ $aktif ? 'bg-emerald-500 text-white' : 'bg-amber-400 text-gray-900' }}">
                                {{ $aktif ? 'Aktif' : 'Terjadwal' }}
                            </span>
                        </div>
                        <div class="p-4 flex flex-col flex-1">
                            <h3 class="font-semibold text-lg">{{ $a->fish->nama }}</h3>
                            <p class="text-sm text-gray-500">{{ $a->fish->jenis_ikan }} &middot; {{ $a->fish->ukuran }}</p>

                            <div class="mt-3">
                                <div class="text-xs text-gray-500">{{ (float) $a->harga_tertinggi > 0 ? 'Harga Tertinggi' : 'Harga Awal' }}</div>
                                <div class="text-xl font-bold text-indigo-600">Rp {{ number_format($a->harga_sekarang, 0, ',', '.') }}</div>
                            </div>

                            <div class="mt-3 text-sm text-gray-600">
                                @if ($aktif)
                                    ⏳ Berakhir dalam
                                    <span class="font-medium js-countdown" data-target="{{ $a->waktu_selesai->toIso8601String() }}">{{ $a->waktu_selesai->diffForHumans(null, true) }}</span>
                                @else
                                    📅 Mulai {{ $a->waktu_mulai->translatedFormat('d M Y, H:i') }}
                                @endif
                            </div>

                            <div class="mt-auto pt-4">
                                <a href="{{ route('lelang.show', $a) }}" class="block text-center w-full px-4 py-2 rounded-md bg-indigo-600 text-white text-sm hover:bg-indigo-700">Lihat Detail Lelang</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    <footer class="text-center text-sm text-gray-400 py-8">&copy; {{ date('Y') }} FishAuction</footer>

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

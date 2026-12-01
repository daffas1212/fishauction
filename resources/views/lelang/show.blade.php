<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $auction->fish->nama }} - {{ config('app.name', 'FishAuction') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-800 min-h-screen flex flex-col">
    @auth
        @include('layouts.navigation')
    @else
        <nav class="bg-white border-b border-gray-100 sticky top-0 z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="{{ route('home') }}"><x-application-logo /></a>
                <div class="flex items-center gap-2 sm:gap-3 text-sm">
                    <a href="{{ route('login') }}" class="px-3 py-2 rounded-md text-gray-700 hover:text-indigo-600 hover:bg-gray-100">Login</a>
                    <a href="{{ route('register') }}" class="px-3 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700">Register</a>
                </div>
            </div>
        </nav>
    @endauth

    @php
        $fish = $auction->fish;
        $isActive = $auction->status === 'aktif';
        $badge = match ($auction->status) {
            'aktif' => 'bg-emerald-100 text-emerald-700',
            'terjadwal' => 'bg-amber-100 text-amber-700',
            'selesai' => 'bg-gray-200 text-gray-700',
            default => 'bg-red-100 text-red-700',
        };
        $rp = fn ($v) => 'Rp '.number_format($v, 0, ',', '.');
    @endphp

    <main class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1">
        <a href="{{ route('home') }}" class="text-sm text-gray-500 hover:underline">&larr; Kembali ke katalog</a>

        @if (session('success'))
            <div class="mt-4 p-3 rounded-md bg-emerald-50 text-emerald-700 text-sm">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mt-4 p-3 rounded-md bg-red-50 text-red-700 text-sm">{{ session('error') }}</div>
        @endif

        <div class="mt-4 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                @if ($fish->foto)
                    <img src="{{ asset('storage/'.$fish->foto) }}" alt="{{ $fish->nama }}" class="w-full h-80 object-cover">
                @else
                    <div class="w-full h-80 bg-gray-100 flex items-center justify-center text-7xl">🐠</div>
                @endif
                <div class="p-6">
                    <h1 class="text-2xl font-bold">{{ $fish->nama }}</h1>
                    <p class="text-gray-500">{{ $fish->jenis_ikan }} &middot; {{ $fish->ukuran }}</p>
                    @if ($fish->deskripsi)
                        <p class="mt-4 text-gray-700 whitespace-pre-line">{{ $fish->deskripsi }}</p>
                    @endif
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badge }}">{{ ucfirst($auction->status) }}</span>
                        @if (in_array($auction->status, ['aktif', 'terjadwal']))
                            <span class="text-sm text-gray-600">
                                {{ $isActive ? 'Berakhir dalam' : 'Mulai dalam' }}
                                <span id="countdown" class="font-semibold text-gray-900"
                                      data-target="{{ ($isActive ? $auction->waktu_selesai : $auction->waktu_mulai)->toIso8601String() }}"></span>
                            </span>
                        @endif
                    </div>

                    <div class="mt-5">
                        <div class="text-xs text-gray-500">{{ $auction->bids->isNotEmpty() ? 'Harga Tertinggi Saat Ini' : 'Harga Awal' }}</div>
                        <div class="text-3xl font-bold text-indigo-600">{{ $rp($auction->harga_sekarang) }}</div>
                    </div>

                    <dl class="mt-5 grid grid-cols-2 gap-4 text-sm">
                        <div><dt class="text-gray-500">Harga Awal</dt><dd class="font-medium">{{ $rp($auction->harga_awal) }}</dd></div>
                        <div><dt class="text-gray-500">Kelipatan Bid</dt><dd class="font-medium">{{ $rp($auction->kelipatan_bid) }}</dd></div>
                        <div class="col-span-2"><dt class="text-gray-500">Minimal Bid Berikutnya</dt><dd class="font-semibold text-indigo-600">{{ $rp($minimalBid) }}</dd></div>
                        <div><dt class="text-gray-500">Waktu Mulai</dt><dd class="font-medium">{{ $auction->waktu_mulai->translatedFormat('d M Y, H:i') }}</dd></div>
                        <div><dt class="text-gray-500">Waktu Selesai</dt><dd class="font-medium">{{ $auction->waktu_selesai->translatedFormat('d M Y, H:i') }}</dd></div>
                    </dl>
                </div>

                @if ($isActive)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        @guest
                            <p class="text-sm text-gray-600 mb-3">Masuk terlebih dahulu untuk ikut menawar.</p>
                            <a href="{{ route('login') }}" class="block text-center px-4 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700">Login untuk Menawar</a>
                        @endguest
                        @auth
                            @if (auth()->user()->role === 'user')
                                <form method="POST" action="{{ route('bids.store', $auction) }}" class="space-y-3">
                                    @csrf
                                    <label for="nominal" class="block text-sm font-medium">Nominal Penawaran (Rp)</label>
                                    <input id="nominal" name="nominal" type="number" min="{{ $minimalBid }}" step="1"
                                           value="{{ old('nominal', $minimalBid) }}" required
                                           class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <p class="text-xs text-gray-500">Minimal penawaran: {{ $rp($minimalBid) }}</p>
                                    <x-input-error :messages="$errors->get('nominal')" />
                                    <button class="w-full px-4 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700">Pasang Penawaran</button>
                                </form>
                            @endif
                        @endauth
                    </div>
                @elseif ($auction->status === 'selesai' && auth()->check() && auth()->id() === $auction->pemenang_id && $auction->transaction)
                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6">
                        <div class="font-semibold text-emerald-900">Selamat! Anda memenangkan lelang ini.</div>
                        <p class="text-sm text-emerald-700 mt-1">Silakan lanjutkan ke halaman transaksi untuk melakukan pembayaran sebelum batas waktu.</p>
                        <a href="{{ route('transaksi.show', $auction->transaction) }}"
                           class="inline-block mt-3 px-4 py-2 rounded-md bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700">
                            Lihat &amp; Bayar Transaksi &rarr;
                        </a>
                    </div>
                @endif

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h2 class="font-semibold mb-3">Riwayat Penawaran ({{ $auction->bids->count() }})</h2>
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-600 border-b">
                            <tr><th class="py-2 pr-4">Penawar</th><th class="py-2 pr-4">Nominal</th><th class="py-2">Waktu</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($auction->bids as $bid)
                                <tr>
                                    <td class="py-2 pr-4">{{ $bid->user->name }}</td>
                                    <td class="py-2 pr-4 font-medium">{{ $rp($bid->nominal) }}</td>
                                    <td class="py-2 text-gray-500">{{ $bid->created_at->format('d/m H:i:s') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-4 text-center text-gray-500">Belum ada penawaran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center text-sm text-gray-400 py-8">&copy; {{ date('Y') }} FishAuction</footer>

    <script>
        const el = document.getElementById('countdown');
        if (el) {
            const target = new Date(el.dataset.target).getTime();
            const tick = () => {
                const s = Math.floor((target - Date.now()) / 1000);
                if (s <= 0) { location.reload(); return; }
                const d = Math.floor(s / 86400), h = Math.floor(s % 86400 / 3600), m = Math.floor(s % 3600 / 60);
                el.textContent = (d ? d + 'h ' : '') + String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
            };
            tick();
            setInterval(tick, 1000);
        }
    </script>
</body>
</html>

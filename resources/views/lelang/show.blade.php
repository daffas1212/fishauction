<!DOCTYPE html>
<html lang="id" class="overflow-y-scroll">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $auction->fish->nama }} - {{ config('app.name', 'FishAuction') }}</title>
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

        <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            <a href="{{ route('home') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-indigo-600 hover:underline">&larr; Kembali ke katalog</a>

            @if (session('success'))
                <div class="mt-4 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mt-4 p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">{{ session('error') }}</div>
            @endif

            <div class="mt-4 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-7 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        @if ($fish->foto)
                            <img src="{{ asset('storage/'.$fish->foto) }}" alt="{{ $fish->nama }}" class="w-full h-64 sm:h-80 lg:h-96 object-cover">
                        @else
                            <div class="w-full h-64 sm:h-80 lg:h-96 bg-gray-100 flex items-center justify-center text-7xl">🐠</div>
                        @endif
                        <div class="p-5 sm:p-6">
                            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">{{ $fish->nama }}</h1>
                            <p class="text-sm text-gray-500 mt-1">{{ $fish->jenis_ikan }} &middot; {{ $fish->ukuran }}</p>
                            @if ($fish->deskripsi)
                                <div class="mt-4 pt-4 border-t border-gray-100 text-sm sm:text-base text-gray-700 whitespace-pre-line">{{ $fish->deskripsi }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $badge }}">{{ ucfirst($auction->status) }}</span>
                            @if (in_array($auction->status, ['aktif', 'terjadwal']))
                                <span class="text-sm text-gray-600">
                                    {{ $isActive ? 'Berakhir dalam' : 'Mulai dalam' }}
                                    <span id="countdown" class="font-semibold text-gray-900 whitespace-nowrap"
                                          data-target="{{ ($isActive ? $auction->waktu_selesai : $auction->waktu_mulai)->toIso8601String() }}"></span>
                                </span>
                            @endif
                        </div>

                        <div class="mt-5">
                            <div class="text-xs font-medium uppercase tracking-wide text-gray-500">{{ $auction->bids->isNotEmpty() ? 'Harga Tertinggi Saat Ini' : 'Harga Awal' }}</div>
                            <div class="mt-1 text-2xl sm:text-3xl font-bold text-indigo-600 whitespace-nowrap">{{ $rp($auction->harga_sekarang) }}</div>
                        </div>

                        <dl class="mt-5 pt-4 border-t border-gray-100 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="text-gray-500">Harga Awal</dt>
                                <dd class="font-medium text-gray-900 whitespace-nowrap">{{ $rp($auction->harga_awal) }}</dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">Kelipatan Bid</dt>
                                <dd class="font-medium text-gray-900 whitespace-nowrap">{{ $rp($auction->kelipatan_bid) }}</dd>
                            </div>
                            <div class="sm:col-span-2 bg-indigo-50 rounded-lg p-3">
                                <dt class="text-xs text-indigo-700">Minimal Bid Berikutnya</dt>
                                <dd class="font-bold text-indigo-700 text-base whitespace-nowrap">{{ $rp($minimalBid) }}</dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">Waktu Mulai</dt>
                                <dd class="font-medium text-gray-900 whitespace-nowrap">{{ $auction->waktu_mulai->translatedFormat('d M Y, H:i') }}</dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">Waktu Selesai</dt>
                                <dd class="font-medium text-gray-900 whitespace-nowrap">{{ $auction->waktu_selesai->translatedFormat('d M Y, H:i') }}</dd>
                            </div>
                        </dl>
                    </div>

                    @if ($isActive)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
                            @guest
                                <p class="text-sm text-gray-600 mb-3">Masuk terlebih dahulu untuk ikut menawar.</p>
                                <a href="{{ route('login') }}" class="block text-center w-full px-4 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">Login untuk Menawar</a>
                            @endguest
                            @auth
                                @if (auth()->user()->role === 'user')
                                    <form method="POST" action="{{ route('bids.store', $auction) }}" class="space-y-3">
                                        @csrf
                                        <label for="nominal" class="block text-sm font-medium text-gray-700">Nominal Penawaran (Rp)</label>
                                        <input id="nominal" name="nominal" type="number" min="{{ $minimalBid }}" step="1"
                                               value="{{ old('nominal', $minimalBid) }}" required
                                               class="block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <p class="text-xs text-gray-500">Minimal penawaran: <span class="font-medium text-gray-700 whitespace-nowrap">{{ $rp($minimalBid) }}</span></p>
                                        <x-input-error :messages="$errors->get('nominal')" />
                                        <button type="submit" class="w-full px-4 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">Pasang Penawaran</button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    @elseif ($auction->status === 'selesai' && auth()->check() && auth()->id() === $auction->pemenang_id && $auction->transaction)
                        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-5 sm:p-6">
                            <div class="font-semibold text-emerald-900">Selamat! Anda memenangkan lelang ini.</div>
                            <p class="text-sm text-emerald-700 mt-1">Silakan lanjutkan ke halaman transaksi untuk melakukan pembayaran sebelum batas waktu.</p>
                            <a href="{{ route('transaksi.show', $auction->transaction) }}"
                               class="inline-block w-full sm:w-auto text-center mt-4 px-4 py-2.5 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
                                Lihat &amp; Bayar Transaksi &rarr;
                            </a>
                        </div>
                    @endif

                    <div class="space-y-2">
                        <h2 class="font-semibold text-gray-900 px-1">Riwayat Penawaran ({{ $auction->bids->count() }})</h2>
                        <div class="w-full overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
                            <table class="w-full text-left border-collapse text-sm">
                                <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                                    <tr>
                                        <th class="px-4 py-3 font-medium">Penawar</th>
                                        <th class="px-4 py-3 font-medium whitespace-nowrap">Nominal</th>
                                        <th class="px-4 py-3 font-medium whitespace-nowrap">Waktu</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse ($auction->bids as $bid)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-gray-900">{{ $bid->user->name }}</td>
                                            <td class="px-4 py-3 font-semibold text-gray-900 whitespace-nowrap">{{ $rp($bid->nominal) }}</td>
                                            <td class="px-4 py-3 text-gray-500 whitespace-nowrap">{{ $bid->created_at->format('d/m H:i:s') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="px-4 py-6 text-center text-gray-500">Belum ada penawaran.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm text-gray-400 py-8">&copy; {{ date('Y') }} FishAuction</footer>
    </div>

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

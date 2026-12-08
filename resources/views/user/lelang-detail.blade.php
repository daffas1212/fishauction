@extends('layouts.app')

@section('title', $auction->fish->nama . ' - ' . config('app.name', 'FishAuction'))

@section('content')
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

    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">&larr; Kembali ke katalog</a>

        @if (session('success'))
            <div class="mt-4 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mt-4 p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">{{ session('error') }}</div>
        @endif

        <div class="mt-4 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-7 min-w-0 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    @if ($fish->foto)
                        <img src="{{ asset('storage/'.$fish->foto) }}" alt="{{ $fish->nama }}" class="w-full h-64 sm:h-80 lg:h-96 object-cover">
                    @else
                        <div class="w-full h-64 sm:h-80 lg:h-96 bg-gray-100 flex items-center justify-center text-xs font-medium uppercase tracking-widest text-[#174A7C]">Tanpa Foto</div>
                    @endif
                    <div class="p-5 sm:p-6">
                        <h1 class="text-xl sm:text-2xl font-bold text-[#174A7C]">{{ $fish->nama }}</h1>
                        <p class="text-sm text-[#174A7C] mt-1">{{ $fish->jenis_ikan }} &middot; {{ $fish->ukuran }}</p>
                        @if ($fish->deskripsi)
                            <div class="mt-4 pt-4 border-t border-gray-100 text-sm sm:text-base text-[#174A7C] whitespace-pre-line">{{ $fish->deskripsi }}</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 min-w-0 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $badge }}">{{ ucfirst($auction->status) }}</span>
                        @if (in_array($auction->status, ['aktif', 'terjadwal']))
                            <span class="text-sm text-[#174A7C]">
                                {{ $isActive ? 'Berakhir dalam' : 'Mulai dalam' }}
                                <span id="countdown" class="font-semibold text-[#174A7C] whitespace-nowrap"
                                      data-target="{{ ($isActive ? $auction->waktu_selesai : $auction->waktu_mulai)->toIso8601String() }}"></span>
                            </span>
                        @endif
                    </div>

                    <div class="mt-5">
                        <div class="text-xs font-medium uppercase tracking-wide text-[#174A7C]">{{ $auction->bids->isNotEmpty() ? 'Harga Tertinggi Saat Ini' : 'Harga Awal' }}</div>
                        <div class="mt-1 text-2xl sm:text-3xl font-bold text-[#174A7C] whitespace-nowrap">{{ $rp($auction->harga_sekarang) }}</div>
                    </div>

                    <dl class="mt-5 pt-4 border-t border-gray-100 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-[#174A7C]">Harga Awal</dt>
                            <dd class="font-medium text-[#174A7C] whitespace-nowrap">{{ $rp($auction->harga_awal) }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#174A7C]">Kelipatan Bid</dt>
                            <dd class="font-medium text-[#174A7C] whitespace-nowrap">{{ $rp($auction->kelipatan_bid) }}</dd>
                        </div>
                        <div class="sm:col-span-2 bg-[#E6F0FA] rounded-lg p-3">
                            <dt class="text-xs text-[#174A7C]">Minimal Bid Berikutnya</dt>
                            <dd class="font-bold text-[#174A7C] text-base whitespace-nowrap">{{ $rp($minimalBid) }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#174A7C]">Waktu Mulai</dt>
                            <dd class="font-medium text-[#174A7C] whitespace-nowrap">{{ $auction->waktu_mulai->translatedFormat('d M Y, H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#174A7C]">Waktu Selesai</dt>
                            <dd class="font-medium text-[#174A7C] whitespace-nowrap">{{ $auction->waktu_selesai->translatedFormat('d M Y, H:i') }}</dd>
                        </div>
                    </dl>
                </div>

                @if ($isActive)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
                        @guest
                            <p class="text-sm text-[#174A7C] mb-3">Masuk terlebih dahulu untuk ikut menawar.</p>
                            <a href="{{ route('login') }}" class="block text-center w-full px-4 py-2.5 rounded-lg bg-[#2FD3A0] text-[#174A7C] text-sm font-semibold hover:bg-[#25b88a] transition">Login untuk Menawar</a>
                        @endguest
                        @auth
                            @if (auth()->user()->role === 'user')
                                <form method="POST" action="{{ route('bids.store', $auction) }}" class="space-y-3">
                                    @csrf
                                    <label for="nominal" class="block text-sm font-medium text-[#174A7C]">Nominal Penawaran (Rp)</label>
                                    <input id="nominal" name="nominal" type="number" min="{{ $minimalBid }}" step="1"
                                           value="{{ old('nominal', $minimalBid) }}" required
                                           class="block w-full border-gray-300 text-[#174A7C] rounded-lg shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <p class="text-xs text-[#174A7C]">Minimal penawaran: <span class="font-medium text-[#174A7C] whitespace-nowrap">{{ $rp($minimalBid) }}</span></p>
                                    @if ($errors->has('nominal'))
                                        <ul class="text-sm text-red-600 space-y-1">
                                            @foreach ($errors->get('nominal') as $message)
                                                <li>{{ $message }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                    <button type="submit" class="w-full px-4 py-2.5 rounded-lg bg-[#2FD3A0] text-[#174A7C] text-sm font-semibold hover:bg-[#25b88a] transition">Pasang Penawaran</button>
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
                    <h2 class="font-semibold text-[#174A7C] px-1">Riwayat Penawaran ({{ $auction->bids->count() }})</h2>
                    <div class="w-full overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead class="bg-gray-50 text-[#174A7C] border-b border-gray-200">
                                <tr>
                                    <th class="px-4 py-3 font-medium">Penawar</th>
                                    <th class="px-4 py-3 font-medium whitespace-nowrap">Nominal</th>
                                    <th class="px-4 py-3 font-medium whitespace-nowrap">Waktu</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-[#174A7C]">
                                @forelse ($auction->bids as $bid)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 text-[#174A7C]">{{ $bid->user->name }}</td>
                                        <td class="px-4 py-3 font-semibold text-[#174A7C] whitespace-nowrap">{{ $rp($bid->nominal) }}</td>
                                        <td class="px-4 py-3 text-[#174A7C] whitespace-nowrap">{{ $bid->created_at->format('d/m H:i:s') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-4 py-6 text-center text-[#174A7C]">Belum ada penawaran.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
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
@endpush

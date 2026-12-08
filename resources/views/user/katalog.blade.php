@extends('layouts.app')

@section('title', config('app.name', 'FishAuction') . ' - Lelang Ikan Hias')

@section('content')
    <section class="bg-[#E6F0FA] text-[#174A7C] border-b border-[#174A7C]/15">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight leading-tight text-[#174A7C]">Lelang Ikan Hias Terbaik</h1>
            <p class="mt-2 text-sm sm:text-base text-[#174A7C] max-w-xl">Pasang penawaran terbaikmu untuk ikan hias pilihan. Lihat lelang yang sedang berlangsung dan yang akan datang.</p>
        </div>
    </section>

    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        <div id="katalog" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6">
            <h2 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#174A7C]">Katalog Lelang</h2>
        </div>

        @if ($auctions->isEmpty())
            <div class="bg-white rounded-xl border border-gray-200 p-10 text-center text-[#174A7C] shadow-sm">Belum ada lelang yang tersedia saat ini.</div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($auctions as $a)
                    @php $aktif = $a->status === 'aktif'; @endphp
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition overflow-hidden flex flex-col min-w-0">
                        <div class="relative h-48 w-full bg-gray-100 shrink-0">
                            @if ($a->fish->foto)
                                <img src="{{ asset('storage/'.$a->fish->foto) }}" alt="{{ $a->fish->nama }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 flex items-center justify-center text-xs font-medium uppercase tracking-widest text-[#174A7C]">Tanpa Foto</div>
                            @endif
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-semibold shadow-sm whitespace-nowrap {{ $aktif ? 'bg-emerald-600 text-white' : 'bg-amber-400 text-gray-900' }}">
                                {{ $aktif ? 'Aktif' : 'Terjadwal' }}
                            </span>
                        </div>
                        <div class="p-5 flex flex-col flex-1">
                            <h3 class="font-semibold text-lg text-[#174A7C] leading-snug">{{ $a->fish->nama }}</h3>
                            <p class="text-sm text-[#174A7C] mt-0.5">{{ $a->fish->jenis_ikan }} &middot; {{ $a->fish->ukuran }}</p>

                            <div class="mt-4 pt-3 border-t border-gray-100">
                                <div class="text-xs font-medium uppercase tracking-wide text-[#174A7C]">{{ (float) $a->harga_tertinggi > 0 ? 'Harga Tertinggi' : 'Harga Awal' }}</div>
                                <div class="mt-0.5 text-xl font-bold text-[#174A7C] whitespace-nowrap">Rp {{ number_format($a->harga_sekarang, 0, ',', '.') }}</div>
                            </div>

                            <div class="mt-3 text-sm text-[#174A7C] bg-gray-50 rounded-lg px-3 py-2">
                                @if ($aktif)
                                    <span class="text-[#174A7C]">Berakhir dalam</span>
                                    <span class="font-semibold text-[#174A7C] whitespace-nowrap js-countdown" data-target="{{ $a->waktu_selesai->toIso8601String() }}">{{ $a->waktu_selesai->diffForHumans(null, true) }}</span>
                                @else
                                    <span class="text-[#174A7C]">Mulai</span>
                                    <span class="font-semibold text-[#174A7C] whitespace-nowrap">{{ $a->waktu_mulai->translatedFormat('d M Y, H:i') }}</span>
                                @endif
                            </div>

                            <div class="mt-auto pt-4">
                                <a href="{{ route('lelang.show', $a) }}" class="block text-center w-full px-4 py-2.5 rounded-lg bg-[#0B2545] text-white text-sm font-medium hover:bg-[#133863] transition">Lihat Detail Lelang</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <section id="aturan-lelang" class="scroll-mt-24 mt-14 pt-12 border-t border-gray-200">
            <div class="max-w-3xl">
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[#174A7C]">Aturan Lelang</h2>
            </div>

            <ol class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-5">
                <li class="bg-white rounded-xl border border-gray-200 p-6 flex flex-col justify-between min-w-0">
                    <div class="text-xs font-semibold tracking-[0.2em] uppercase text-[#174A7C]">01</div>
                    <p class="mt-4 text-sm sm:text-[15px] leading-relaxed text-[#174A7C]">
                        Pembeli wajib masuk ke akun dan melengkapi nomor telepon serta alamat di profil sebelum memasang penawaran.
                    </p>
                </li>
                <li class="bg-white rounded-xl border border-gray-200 p-6 flex flex-col justify-between min-w-0">
                    <div class="text-xs font-semibold tracking-[0.2em] uppercase text-[#174A7C]">02</div>
                    <p class="mt-4 text-sm sm:text-[15px] leading-relaxed text-[#174A7C]">
                        Penawaran pertama minimal sebesar harga awal, penawaran berikutnya wajib naik minimal sesuai kelipatan bid, dan pembeli tidak dapat menawar selama masih menjadi penawar tertinggi.
                    </p>
                </li>
                <li class="bg-white rounded-xl border border-gray-200 p-6 flex flex-col justify-between min-w-0">
                    <div class="text-xs font-semibold tracking-[0.2em] uppercase text-[#174A7C]">03</div>
                    <p class="mt-4 text-sm sm:text-[15px] leading-relaxed text-[#174A7C]">
                        Lelang ditutup otomatis saat waktu habis, lalu pemenang melakukan transfer manual dan mengunggah bukti pembayaran sebelum tenggat.
                    </p>
                </li>
            </ol>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.js-countdown').forEach(function (el) {
            var target = new Date(el.dataset.target).getTime();
            function tick() {
                var s = Math.floor((target - Date.now()) / 1000);
                if (s <= 0) { el.textContent = 'segera berakhir'; return; }
                var d = Math.floor(s / 86400), h = Math.floor(s % 86400 / 3600), m = Math.floor(s % 3600 / 60);
                el.textContent = (d ? d + 'h ' : '') + String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
            }
            tick();
            setInterval(tick, 1000);
        });
    </script>
@endpush

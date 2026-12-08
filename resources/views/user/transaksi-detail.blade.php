@extends('layouts.app')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="font-semibold text-xl text-[#174A7C] leading-tight">Detail Transaksi #TRX-{{ $transaction->id }}</h2>
        <a href="{{ route('transaksi.index') }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">&larr; Kembali ke Transaksi Saya</a>
    </div>
@endsection

@section('content')
    @php
        $fish = $transaction->auction->fish;
        $latestPayment = $transaction->payments->first();
        $rp = fn ($v) => 'Rp '.number_format($v, 0, ',', '.');
        $isExpired = $transaction->status === 'melewati_tenggat'
            || ($transaction->status === 'menunggu_bayar' && $transaction->batas_waktu_bayar->lte(now()));
    @endphp

    <div class="py-6 sm:py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="mb-4 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">{{ session('error') }}</div>
            @endif

            <div class="bg-white shadow-sm rounded-xl p-5 sm:p-6 border border-gray-200">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <div class="text-xs uppercase tracking-wider text-[#174A7C]">Status Transaksi</div>
                        <div class="mt-1.5 flex flex-wrap items-center gap-2.5">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $transaction->status_badge_class }}">
                                {{ $transaction->status_label }}
                            </span>
                            @if ($transaction->status === 'menunggu_bayar' && ! $isExpired)
                                <span class="text-sm text-[#174A7C]">
                                    Sisa waktu bayar:
                                    <span id="payment-countdown" class="font-semibold text-amber-700 whitespace-nowrap"
                                          data-target="{{ $transaction->batas_waktu_bayar->toIso8601String() }}"></span>
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="sm:text-right">
                        <div class="text-xs text-[#174A7C]">Nominal Menang Lelang</div>
                        <div class="text-2xl font-bold text-[#174A7C] whitespace-nowrap">{{ $rp($transaction->total) }}</div>
                    </div>
                </div>

                @if ($transaction->status === 'menunggu_bayar' && $latestPayment && $latestPayment->status === 'ditolak')
                    <div class="mt-4 p-4 rounded-lg bg-red-50 border border-red-200 text-sm text-red-800">
                        <div class="font-semibold">Bukti pembayaran sebelumnya ditolak oleh Admin.</div>
                        @if ($latestPayment->alasan_tolak)
                            <p class="mt-1">Alasan: <span class="font-medium">{{ $latestPayment->alasan_tolak }}</span></p>
                        @endif
                        <p class="mt-1 text-xs text-red-700">Silakan unggah ulang bukti transfer yang valid sebelum batas waktu bayar.</p>
                    </div>
                @endif

                @if ($transaction->status === 'melewati_tenggat')
                    <div class="mt-4 p-4 rounded-lg bg-orange-50 border border-orange-200 text-sm text-orange-800">
                        <div class="font-semibold">Batas waktu pembayaran telah terlewati.</div>
                        <p class="mt-1">Transaksi ini ditandai kedaluwarsa karena bukti pembayaran tidak diunggah sebelum tenggat ({{ $transaction->batas_waktu_bayar->format('d/m/Y H:i') }}). Admin dapat membatalkan transaksi ini dan melelang ulang ikan.</p>
                    </div>
                @endif

                @if ($transaction->status === 'batal')
                    <div class="mt-4 p-4 rounded-lg bg-red-50 border border-red-200 text-sm text-red-800">
                        Transaksi ini telah dibatalkan oleh admin.
                    </div>
                @endif

                @if ($transaction->status === 'menunggu_verifikasi')
                    <div class="mt-4 p-4 rounded-lg bg-blue-50 border border-blue-200 text-sm text-blue-800">
                        Bukti pembayaran Anda sedang diperiksa oleh admin. Harap tunggu konfirmasi verifikasi.
                    </div>
                @endif

                @if ($transaction->status === 'diproses')
                    <div class="mt-4 p-4 rounded-lg bg-indigo-50 border border-indigo-200 text-sm text-indigo-800">
                        Pembayaran Anda telah diverifikasi (Lunas). Penjual sedang menyiapkan pengiriman pesanan Anda.
                    </div>
                @endif

                @if ($transaction->status === 'dikirim')
                    <div class="mt-4 p-4 rounded-lg bg-purple-50 border border-purple-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="text-sm text-purple-900">
                            <div class="font-semibold">Pesanan Anda sedang dikirim!</div>
                            <div class="mt-1">
                                Nomor Resi: <span class="font-mono font-semibold break-all">{{ $transaction->nomor_resi }}</span>
                            </div>
                            <p class="text-xs text-purple-700 mt-1">Klik tombol di samping apabila ikan sudah Anda terima dengan baik.</p>
                        </div>
                        <form method="POST" action="{{ route('transaksi.terima', $transaction) }}" class="w-full sm:w-auto shrink-0"
                              onsubmit="return confirm('Konfirmasi bahwa pesanan ikan sudah Anda terima dengan baik?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 shadow-sm transition">
                                Pesanan Diterima
                            </button>
                        </form>
                    </div>
                @endif

                @if ($transaction->status === 'selesai')
                    <div class="mt-4 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-sm text-emerald-800">
                        <span class="font-semibold">Transaksi selesai.</span> Terima kasih telah berbelanja di FishAuction!
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="space-y-6 lg:col-span-4 min-w-0">
                    <div class="bg-white shadow-sm rounded-xl overflow-hidden border border-gray-200">
                        @if ($fish->foto)
                            <img src="{{ asset('storage/'.$fish->foto) }}" alt="{{ $fish->nama }}" class="w-full h-52 object-cover">
                        @else
                            <div class="w-full h-52 bg-gray-100 flex items-center justify-center text-xs font-medium uppercase tracking-widest text-[#174A7C]">Tanpa Foto</div>
                        @endif
                        <div class="p-5">
                            <div class="text-xs text-[#174A7C]">Lelang #{{ $transaction->auction->id }}</div>
                            <h3 class="text-lg font-bold text-[#174A7C]">{{ $fish->nama }}</h3>
                            <p class="text-sm text-[#174A7C]">{{ $fish->jenis_ikan }} &middot; {{ $fish->ukuran }}</p>
                            @if ($fish->deskripsi)
                                <p class="mt-3 text-sm text-[#174A7C] whitespace-pre-line">{{ $fish->deskripsi }}</p>
                            @endif
                            <a href="{{ route('lelang.show', $transaction->auction) }}" class="mt-3 inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">
                                Lihat Halaman Lelang &rarr;
                            </a>
                        </div>
                    </div>

                    <div class="bg-white shadow-sm rounded-xl p-5 border border-gray-200 text-sm space-y-3">
                        <h4 class="font-semibold text-[#174A7C]">Informasi Transaksi</h4>
                        <dl class="space-y-2.5">
                            <div>
                                <dt class="text-[#174A7C]">Batas Waktu Bayar</dt>
                                <dd class="font-medium text-[#174A7C] whitespace-nowrap">{{ $transaction->batas_waktu_bayar->translatedFormat('d M Y, H:i') }}</dd>
                            </div>
                            <div>
                                <dt class="text-[#174A7C]">Alamat Pengiriman</dt>
                                <dd class="font-medium text-[#174A7C] whitespace-pre-line">{{ $transaction->alamat_pengiriman ?: (auth()->user()->alamat ?: '-') }}</dd>
                            </div>
                            @if ($transaction->nomor_resi)
                                <div>
                                    <dt class="text-[#174A7C]">Nomor Resi</dt>
                                    <dd class="font-mono font-semibold text-[#174A7C] break-all">{{ $transaction->nomor_resi }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </div>

                <div class="space-y-6 lg:col-span-8 min-w-0">
                    <div class="bg-white shadow-sm rounded-xl p-5 sm:p-6 border border-gray-200">
                        <h3 class="font-semibold text-[#174A7C] mb-3">Rekening Transfer Manual</h3>
                        <p class="text-sm text-[#174A7C] mb-4">
                            Silakan transfer manual sebesar <span class="font-semibold text-[#174A7C] whitespace-nowrap">{{ $rp($transaction->total) }}</span> ke salah satu rekening toko di bawah ini, lalu unggah bukti transfer Anda:
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach ($rekening as $rek)
                                <div class="p-4 rounded-lg border border-gray-200 bg-gray-50">
                                    <div class="text-xs font-semibold uppercase tracking-wide text-[#174A7C]">{{ $rek['bank'] }}</div>
                                    <div class="mt-1 font-mono text-base font-bold text-[#174A7C] select-all break-all">{{ $rek['nomor'] }}</div>
                                    <div class="text-xs text-[#174A7C] mt-0.5">a.n. {{ $rek['atas_nama'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @if ($transaction->status === 'menunggu_bayar' && ! $isExpired)
                        <div class="bg-white shadow-sm rounded-xl p-5 sm:p-6 border border-gray-200">
                            <h3 class="font-semibold text-[#174A7C] mb-4">Unggah Bukti Transfer</h3>
                            <form method="POST" action="{{ route('transaksi.bayar', $transaction) }}" enctype="multipart/form-data" class="space-y-4">
                                @csrf

                                <div>
                                    <label for="metode_pembayaran" class="block font-medium text-sm text-[#174A7C]">Rekening Tujuan Transfer</label>
                                    <select id="metode_pembayaran" name="metode_pembayaran" required
                                            class="mt-1 block w-full border-gray-300 text-[#174A7C] rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                        <option value="">-- Pilih Rekening Transfer --</option>
                                        @foreach ($rekening as $rek)
                                            @php $opt = 'Transfer ' . $rek['bank']; @endphp
                                            <option value="{{ $opt }}" @selected(old('metode_pembayaran') === $opt)>
                                                {{ $opt }} ({{ $rek['nomor'] }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('metode_pembayaran'))
                                        <ul class="mt-1 text-sm text-red-600 space-y-1">
                                            @foreach ($errors->get('metode_pembayaran') as $message)
                                                <li>{{ $message }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>

                                <div>
                                    <label for="alamat_pengiriman" class="block font-medium text-sm text-[#174A7C]">Alamat Pengiriman</label>
                                    <textarea id="alamat_pengiriman" name="alamat_pengiriman" rows="3" required
                                              class="mt-1 block w-full border-gray-300 text-[#174A7C] rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                              placeholder="Masukkan alamat lengkap penerima ikan">{{ old('alamat_pengiriman', $transaction->alamat_pengiriman ?: auth()->user()->alamat) }}</textarea>
                                    @if ($errors->has('alamat_pengiriman'))
                                        <ul class="mt-1 text-sm text-red-600 space-y-1">
                                            @foreach ($errors->get('alamat_pengiriman') as $message)
                                                <li>{{ $message }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>

                                <div>
                                    <label for="bukti_bayar" class="block font-medium text-sm text-[#174A7C]">Bukti Transfer (JPG, PNG, WEBP, maks. 2MB)</label>
                                    <input id="bukti_bayar" name="bukti_bayar" type="file" accept=".jpg,.jpeg,.png,.webp" required
                                           class="mt-1 block w-full text-sm text-[#174A7C] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
                                    @if ($errors->has('bukti_bayar'))
                                        <ul class="mt-1 text-sm text-red-600 space-y-1">
                                            @foreach ($errors->get('bukti_bayar') as $message)
                                                <li>{{ $message }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>

                                <div class="pt-2">
                                    <button type="submit"
                                            class="w-full sm:w-auto px-6 py-2.5 rounded-lg bg-[#2FD3A0] text-[#174A7C] text-sm font-semibold hover:bg-[#25b88a] shadow-sm transition">
                                        Kirim Bukti Pembayaran
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif

                    <div class="bg-white shadow-sm rounded-xl p-5 sm:p-6 border border-gray-200">
                        <h3 class="font-semibold text-[#174A7C] mb-4">Riwayat Pembayaran</h3>
                        @php
                            $uploadedPayments = $transaction->payments->filter(fn ($p) => ! empty($p->bukti_bayar));
                        @endphp

                        @forelse ($uploadedPayments as $pay)
                            <div class="p-4 rounded-lg border border-gray-200 mb-3 last:mb-0 flex flex-col sm:flex-row gap-4">
                                <a href="{{ route('pembayaran.bukti', $pay) }}" target="_blank" class="shrink-0">
                                    <img src="{{ route('pembayaran.bukti', $pay) }}" alt="Bukti pembayaran"
                                         class="w-full sm:w-28 h-40 sm:h-28 object-cover rounded-lg border border-gray-200 hover:opacity-90 transition">
                                </a>
                                <div class="flex-1 min-w-0 text-sm space-y-1">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="font-semibold text-[#174A7C]">{{ $pay->metode_nama ?: 'Transfer Manual' }}</span>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap {{ $pay->status_badge_class }}">
                                            {{ $pay->status_label }}
                                        </span>
                                    </div>
                                    @if ($pay->dibayar_pada)
                                        <div class="text-xs text-[#174A7C] whitespace-nowrap">Diunggah pada {{ $pay->dibayar_pada->format('d/m/Y H:i') }}</div>
                                    @endif
                                    @if ($pay->alasan_tolak)
                                        <div class="mt-2 p-2.5 rounded-lg bg-red-50 text-xs text-red-700">
                                            <span class="font-semibold">Alasan Penolakan:</span> {{ $pay->alasan_tolak }}
                                        </div>
                                    @endif
                                    <div class="pt-2">
                                        <a href="{{ route('pembayaran.bukti', $pay) }}" target="_blank" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">
                                            Buka gambar ukuran penuh &rarr;
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-[#174A7C]">Belum ada bukti pembayaran yang diunggah.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@if ($transaction->status === 'menunggu_bayar' && ! $isExpired)
    @push('scripts')
        <script>
            const el = document.getElementById('payment-countdown');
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
@endif

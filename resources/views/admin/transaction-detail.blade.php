@extends('layouts.app')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="font-semibold text-xl text-[#174A7C] leading-tight">Kelola Transaksi #TRX-{{ $transaction->id }}</h2>
        <a href="{{ route('admin.transactions.index') }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">&larr; Kembali ke Daftar Transaksi</a>
    </div>
@endsection

@section('content')
    @php
        $fish = $transaction->auction->fish;
        $buyer = $transaction->user;
        $pendingPayment = $transaction->payments->first(fn ($p) => $p->status === 'pending' && ! empty($p->bukti_bayar));
        $rp = fn ($v) => 'Rp '.number_format($v, 0, ',', '.');
    @endphp

    <div class="py-6 sm:py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="mb-4 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">{{ session('error') }}</div>
            @endif

            <div class="bg-white shadow-sm rounded-xl p-5 sm:p-6 border border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="text-xs uppercase tracking-wider text-[#174A7C]">Status Transaksi</div>
                    <div class="mt-1.5 flex flex-wrap items-center gap-2.5">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $transaction->status_badge_class }}">
                            {{ $transaction->status_label }}
                        </span>
                        <span class="text-xs text-[#174A7C] whitespace-nowrap">Lelang #{{ $transaction->auction->id }}</span>
                    </div>
                </div>
                <div class="sm:text-right">
                    <div class="text-xs text-[#174A7C]">Total Pembayaran</div>
                    <div class="text-2xl font-bold text-[#174A7C] whitespace-nowrap">{{ $rp($transaction->total) }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="space-y-6 lg:col-span-4 min-w-0">
                    <div class="bg-white shadow-sm rounded-xl p-5 border border-gray-200 text-sm space-y-3">
                        <h3 class="font-semibold text-[#174A7C]">Informasi Pemenang</h3>
                        <dl class="space-y-2.5">
                            <div><dt class="text-[#174A7C]">Nama</dt><dd class="font-medium text-[#174A7C]">{{ $buyer->name }}</dd></div>
                            <div><dt class="text-[#174A7C]">Email</dt><dd class="font-medium text-[#174A7C] break-all">{{ $buyer->email }}</dd></div>
                            <div><dt class="text-[#174A7C]">No. Telepon</dt><dd class="font-medium text-[#174A7C] whitespace-nowrap">{{ $buyer->no_telepon ?: '-' }}</dd></div>
                            <div>
                                <dt class="text-[#174A7C]">Alamat Pengiriman</dt>
                                <dd class="font-medium text-[#174A7C] whitespace-pre-line">{{ $transaction->alamat_pengiriman ?: ($buyer->alamat ?: '-') }}</dd>
                            </div>
                            <div>
                                <dt class="text-[#174A7C]">Batas Waktu Bayar</dt>
                                <dd class="font-medium text-[#174A7C] whitespace-nowrap">{{ $transaction->batas_waktu_bayar->format('d/m/Y H:i') }}</dd>
                            </div>
                            @if ($transaction->nomor_resi)
                                <div>
                                    <dt class="text-[#174A7C]">Nomor Resi</dt>
                                    <dd class="font-mono font-semibold text-[#174A7C] break-all">{{ $transaction->nomor_resi }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <div class="bg-white shadow-sm rounded-xl overflow-hidden border border-gray-200">
                        @if ($fish->foto)
                            <img src="{{ asset('storage/'.$fish->foto) }}" alt="{{ $fish->nama }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-xs font-medium uppercase tracking-widest text-[#174A7C]">Tanpa Foto</div>
                        @endif
                        <div class="p-5 text-sm">
                            <div class="font-semibold text-base text-[#174A7C]">{{ $fish->nama }}</div>
                            <div class="text-[#174A7C]">{{ $fish->jenis_ikan }} &middot; {{ $fish->ukuran }}</div>
                            <div class="mt-2">
                                <span class="text-xs text-[#174A7C]">Status Ikan:</span>
                                <span class="text-xs font-semibold uppercase text-gray-700">{{ $fish->status }}</span>
                            </div>
                            <a href="{{ route('admin.auctions.show', $transaction->auction) }}" class="mt-3 inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">
                                Lihat Detail Lelang &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <div class="space-y-6 lg:col-span-8 min-w-0">
                    @if ($transaction->status === 'menunggu_verifikasi' && $pendingPayment)
                        <div class="bg-white shadow-sm rounded-xl p-5 sm:p-6 border border-blue-200 space-y-5">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                <h3 class="font-semibold text-[#174A7C]">Verifikasi Bukti Pembayaran</h3>
                                <span class="text-xs text-[#174A7C] whitespace-nowrap">
                                    Diunggah {{ $pendingPayment->dibayar_pada?->format('d/m/Y H:i') }}
                                </span>
                            </div>

                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                <div class="text-xs text-[#174A7C] mb-2">
                                    Metode: <span class="font-semibold text-[#174A7C]">{{ $pendingPayment->metode_nama ?: 'Transfer Manual' }}</span>
                                </div>
                                <a href="{{ route('pembayaran.bukti', $pendingPayment) }}" target="_blank" class="block">
                                    <img src="{{ route('pembayaran.bukti', $pendingPayment) }}" alt="Bukti transfer"
                                         class="w-full max-h-96 mx-auto rounded-lg border border-gray-200 object-contain">
                                </a>
                                <div class="text-center mt-3">
                                    <a href="{{ route('pembayaran.bukti', $pendingPayment) }}" target="_blank" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">
                                        Buka bukti transfer di tab baru &rarr;
                                    </a>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                                <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 flex flex-col justify-between gap-4">
                                    <div>
                                        <div class="font-semibold text-emerald-900 text-sm">Terima Pembayaran</div>
                                        <p class="text-xs text-emerald-700 mt-1">Status pembayaran menjadi valid (lunas) dan transaksi masuk tahap diproses untuk pengiriman.</p>
                                    </div>
                                    <form method="POST" action="{{ route('admin.transactions.verify', $transaction) }}"
                                          onsubmit="return confirm('Verifikasi pembayaran ini sebagai Lunas / Valid?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="w-full px-4 py-2.5 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
                                            Terima Pembayaran (Lunas)
                                        </button>
                                    </form>
                                </div>

                                <div class="p-4 rounded-lg bg-red-50 border border-red-200">
                                    <div class="font-semibold text-red-900 text-sm">Tolak Pembayaran</div>
                                    <form method="POST" action="{{ route('admin.transactions.reject', $transaction) }}" class="mt-2 space-y-2.5">
                                        @csrf
                                        @method('PATCH')
                                        <textarea name="alasan" rows="2" required maxlength="150"
                                                  placeholder="Tuliskan alasan penolakan (mis. nominal tidak sesuai / bukti buram)..."
                                                  class="block w-full border-red-200 text-[#174A7C] rounded-lg shadow-sm text-xs focus:border-red-500 focus:ring-red-500">{{ old('alasan') }}</textarea>
                                        @if ($errors->has('alasan'))
                                            <ul class="text-sm text-red-600 space-y-1">
                                                @foreach ($errors->get('alasan') as $message)
                                                    <li>{{ $message }}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                        <button type="submit" class="w-full px-4 py-2.5 rounded-lg bg-red-600 text-white text-sm font-semibold hover:bg-red-700 transition">
                                            Tolak &amp; Minta Unggah Ulang
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (in_array($transaction->status, ['diproses', 'dikirim'], true))
                        <div class="bg-white shadow-sm rounded-xl p-5 sm:p-6 border border-indigo-200">
                            <h3 class="font-semibold text-[#174A7C] mb-1">
                                {{ $transaction->status === 'diproses' ? 'Input Informasi Pengiriman' : 'Perbarui Informasi Pengiriman' }}
                            </h3>
                            <p class="text-xs text-[#174A7C] mb-4">
                                {{ $transaction->status === 'diproses' ? 'Pembayaran telah lunas. Masukkan nomor resi pengiriman untuk mengubah status pesanan menjadi dikirim.' : 'Pesanan saat ini berstatus dikirim. Anda dapat memperbarui nomor resi jika diperlukan.' }}
                            </p>

                            <form method="POST" action="{{ route('admin.transactions.ship', $transaction) }}" class="space-y-4">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label for="nomor_resi" class="block font-medium text-sm text-[#174A7C]">Nomor Resi</label>
                                    <input id="nomor_resi" name="nomor_resi" type="text" required maxlength="255"
                                           value="{{ old('nomor_resi', $transaction->nomor_resi) }}"
                                           placeholder="Masukkan nomor resi pengiriman"
                                           class="mt-1 block w-full border-gray-300 text-[#174A7C] rounded-lg shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @if ($errors->has('nomor_resi'))
                                        <ul class="mt-1 text-sm text-red-600 space-y-1">
                                            @foreach ($errors->get('nomor_resi') as $message)
                                                <li>{{ $message }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>

                                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-[#2FD3A0] text-[#174A7C] text-sm font-semibold hover:bg-[#25b88a] transition">
                                    {{ $transaction->status === 'diproses' ? 'Kirim Pesanan & Simpan Resi' : 'Simpan Perubahan Resi' }}
                                </button>
                            </form>
                        </div>
                    @endif

                    @if ($transaction->status === 'melewati_tenggat')
                        <div class="bg-white shadow-sm rounded-xl p-5 sm:p-6 border border-orange-200 space-y-3">
                            <h3 class="font-semibold text-orange-900">Transaksi Melewati Tenggat Pembayaran</h3>
                            <p class="text-sm text-[#174A7C]">
                                Pemenang tidak mengunggah bukti pembayaran sebelum batas waktu ({{ $transaction->batas_waktu_bayar->format('d/m/Y H:i') }}).
                                Sesuai aturan FishAuction, transaksi dapat dibatalkan secara manual dan status ikan dikembalikan menjadi <strong>tersedia</strong> untuk dilelang ulang (tidak dialihkan ke penawar kedua).
                            </p>
                            <form method="POST" action="{{ route('admin.transactions.cancel', $transaction) }}"
                                  onsubmit="return confirm('Batalkan transaksi ini dan kembalikan status ikan ke tersedia?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-red-600 text-white text-sm font-semibold hover:bg-red-700 transition">
                                    Batalkan Transaksi &amp; Kembalikan Ikan ke Tersedia
                                </button>
                            </form>
                        </div>
                    @endif

                    <div class="bg-white shadow-sm rounded-xl p-5 sm:p-6 border border-gray-200">
                        <h3 class="font-semibold text-[#174A7C] mb-4">Riwayat Bukti Pembayaran</h3>
                        @php
                            $uploadedPayments = $transaction->payments->filter(fn ($p) => ! empty($p->bukti_bayar));
                        @endphp

                        @forelse ($uploadedPayments as $pay)
                            <div class="p-4 rounded-lg border border-gray-200 mb-3 last:mb-0 flex flex-col sm:flex-row gap-4">
                                <a href="{{ route('pembayaran.bukti', $pay) }}" target="_blank" class="shrink-0">
                                    <img src="{{ route('pembayaran.bukti', $pay) }}" alt="Bukti pembayaran"
                                         class="w-full sm:w-28 h-40 sm:h-28 object-cover rounded-lg border border-gray-200 hover:opacity-90">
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
                                            <span class="font-semibold">Alasan Ditolak:</span> {{ $pay->alasan_tolak }}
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
                            <p class="text-sm text-[#174A7C]">Pemenang belum mengunggah bukti pembayaran.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

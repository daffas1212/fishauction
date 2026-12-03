<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Transaksi #TRX-{{ $transaction->id }}</h2>
            <a href="{{ route('admin.transactions.index') }}" class="text-sm text-gray-600 hover:text-indigo-600 hover:underline">&larr; Kembali ke Daftar Transaksi</a>
        </div>
    </x-slot>

    @php
        $fish = $transaction->auction->fish;
        $buyer = $transaction->user;
        $pendingPayment = $transaction->payments->first(fn ($p) => $p->status === 'pending' && ! empty($p->bukti_bayar));
        $rp = fn ($v) => 'Rp '.number_format($v, 0, ',', '.');
    @endphp

    <div class="py-6 sm:py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @include('admin.partials.flash')

            <div class="bg-white shadow-sm rounded-xl p-5 sm:p-6 border border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="text-xs uppercase tracking-wider text-gray-500">Status Transaksi</div>
                    <div class="mt-1.5 flex flex-wrap items-center gap-2.5">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $transaction->status_badge_class }}">
                            {{ $transaction->status_label }}
                        </span>
                        <span class="text-xs text-gray-500 whitespace-nowrap">Lelang #{{ $transaction->auction->id }}</span>
                    </div>
                </div>
                <div class="sm:text-right">
                    <div class="text-xs text-gray-500">Total Pembayaran</div>
                    <div class="text-2xl font-bold text-indigo-600 whitespace-nowrap">{{ $rp($transaction->total) }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="space-y-6 lg:col-span-4">
                    <div class="bg-white shadow-sm rounded-xl p-5 border border-gray-200 text-sm space-y-3">
                        <h3 class="font-semibold text-gray-900">Informasi Pemenang</h3>
                        <dl class="space-y-2.5">
                            <div><dt class="text-gray-500">Nama</dt><dd class="font-medium text-gray-900">{{ $buyer->name }}</dd></div>
                            <div><dt class="text-gray-500">Email</dt><dd class="font-medium text-gray-900 break-all">{{ $buyer->email }}</dd></div>
                            <div><dt class="text-gray-500">No. Telepon</dt><dd class="font-medium text-gray-900 whitespace-nowrap">{{ $buyer->no_telepon ?: '-' }}</dd></div>
                            <div>
                                <dt class="text-gray-500">Alamat Pengiriman</dt>
                                <dd class="font-medium text-gray-900 whitespace-pre-line">{{ $transaction->alamat_pengiriman ?: ($buyer->alamat ?: '-') }}</dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">Batas Waktu Bayar</dt>
                                <dd class="font-medium text-gray-900 whitespace-nowrap">{{ $transaction->batas_waktu_bayar->format('d/m/Y H:i') }}</dd>
                            </div>
                            @if ($transaction->nomor_resi)
                                <div>
                                    <dt class="text-gray-500">Nomor Resi</dt>
                                    <dd class="font-mono font-semibold text-gray-900 break-all">{{ $transaction->nomor_resi }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <div class="bg-white shadow-sm rounded-xl overflow-hidden border border-gray-200">
                        @if ($fish->foto)
                            <img src="{{ asset('storage/'.$fish->foto) }}" alt="{{ $fish->nama }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-xs font-medium uppercase tracking-widest text-gray-400">Tanpa Foto</div>
                        @endif
                        <div class="p-5 text-sm">
                            <div class="font-semibold text-base text-gray-900">{{ $fish->nama }}</div>
                            <div class="text-gray-500">{{ $fish->jenis_ikan }} &middot; {{ $fish->ukuran }}</div>
                            <div class="mt-2">
                                <span class="text-xs text-gray-500">Status Ikan:</span>
                                <span class="text-xs font-semibold uppercase text-gray-700">{{ $fish->status }}</span>
                            </div>
                            <a href="{{ route('admin.auctions.show', $transaction->auction) }}" class="inline-block mt-3 text-xs font-medium text-indigo-600 hover:underline">
                                Lihat Detail Lelang &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <div class="space-y-6 lg:col-span-8">
                    @if ($transaction->status === 'menunggu_verifikasi' && $pendingPayment)
                        <div class="bg-white shadow-sm rounded-xl p-5 sm:p-6 border border-blue-200 space-y-5">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                <h3 class="font-semibold text-gray-900">Verifikasi Bukti Pembayaran</h3>
                                <span class="text-xs text-gray-500 whitespace-nowrap">
                                    Diunggah {{ $pendingPayment->dibayar_pada?->format('d/m/Y H:i') }}
                                </span>
                            </div>

                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                <div class="text-xs text-gray-500 mb-2">
                                    Metode: <span class="font-semibold text-gray-800">{{ $pendingPayment->metode_nama ?: 'Transfer Manual' }}</span>
                                </div>
                                <a href="{{ route('pembayaran.bukti', $pendingPayment) }}" target="_blank" class="block">
                                    <img src="{{ route('pembayaran.bukti', $pendingPayment) }}" alt="Bukti transfer"
                                         class="w-full max-h-96 mx-auto rounded-lg border border-gray-200 object-contain">
                                </a>
                                <div class="text-center mt-2">
                                    <a href="{{ route('pembayaran.bukti', $pendingPayment) }}" target="_blank" class="text-xs font-medium text-indigo-600 hover:underline">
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
                                                  class="block w-full border-red-200 rounded-lg shadow-sm text-xs focus:border-red-500 focus:ring-red-500">{{ old('alasan') }}</textarea>
                                        <x-input-error :messages="$errors->get('alasan')" />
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
                            <h3 class="font-semibold text-gray-900 mb-1">
                                {{ $transaction->status === 'diproses' ? 'Input Informasi Pengiriman' : 'Perbarui Informasi Pengiriman' }}
                            </h3>
                            <p class="text-xs text-gray-500 mb-4">
                                {{ $transaction->status === 'diproses' ? 'Pembayaran telah lunas. Masukkan nomor resi pengiriman untuk mengubah status pesanan menjadi dikirim.' : 'Pesanan saat ini berstatus dikirim. Anda dapat memperbarui nomor resi jika diperlukan.' }}
                            </p>

                            <form method="POST" action="{{ route('admin.transactions.ship', $transaction) }}" class="space-y-4">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <x-input-label for="nomor_resi" value="Nomor Resi" />
                                    <input id="nomor_resi" name="nomor_resi" type="text" required maxlength="255"
                                           value="{{ old('nomor_resi', $transaction->nomor_resi) }}"
                                           placeholder="Masukkan nomor resi pengiriman"
                                           class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <x-input-error :messages="$errors->get('nomor_resi')" class="mt-1" />
                                </div>

                                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
                                    {{ $transaction->status === 'diproses' ? 'Kirim Pesanan & Simpan Resi' : 'Simpan Perubahan Resi' }}
                                </button>
                            </form>
                        </div>
                    @endif

                    @if ($transaction->status === 'melewati_tenggat')
                        <div class="bg-white shadow-sm rounded-xl p-5 sm:p-6 border border-orange-200 space-y-3">
                            <h3 class="font-semibold text-orange-900">Transaksi Melewati Tenggat Pembayaran</h3>
                            <p class="text-sm text-gray-600">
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
                        <h3 class="font-semibold text-gray-900 mb-4">Riwayat Bukti Pembayaran</h3>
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
                                        <span class="font-semibold text-gray-900">{{ $pay->metode_nama ?: 'Transfer Manual' }}</span>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap {{ $pay->status_badge_class }}">
                                            {{ $pay->status_label }}
                                        </span>
                                    </div>
                                    @if ($pay->dibayar_pada)
                                        <div class="text-xs text-gray-500 whitespace-nowrap">Diunggah pada {{ $pay->dibayar_pada->format('d/m/Y H:i') }}</div>
                                    @endif
                                    @if ($pay->alasan_tolak)
                                        <div class="mt-2 p-2.5 rounded-lg bg-red-50 text-xs text-red-700">
                                            <span class="font-semibold">Alasan Ditolak:</span> {{ $pay->alasan_tolak }}
                                        </div>
                                    @endif
                                    <div class="pt-1">
                                        <a href="{{ route('pembayaran.bukti', $pay) }}" target="_blank" class="text-xs font-medium text-indigo-600 hover:underline">
                                            Buka gambar ukuran penuh &rarr;
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Pemenang belum mengunggah bukti pembayaran.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

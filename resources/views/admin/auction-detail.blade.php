@extends('layouts.app')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="font-semibold text-xl text-[#174A7C] leading-tight">Pantau Lelang #{{ $auction->id }}</h2>
        <a href="{{ route('admin.auctions.index') }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">&larr; Kembali ke Kelola Lelang</a>
    </div>
@endsection

@section('content')
    @php
        $badgeClass = match ($auction->status) {
            'aktif' => 'bg-emerald-100 text-emerald-700',
            'terjadwal' => 'bg-amber-100 text-amber-700',
            'selesai' => 'bg-gray-200 text-gray-700',
            default => 'bg-red-100 text-red-700',
        };
    @endphp

    <div class="py-6 sm:py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden lg:col-span-4 min-w-0">
                @if ($auction->fish->foto)
                    <img src="{{ asset('storage/'.$auction->fish->foto) }}" class="w-full h-56 object-cover" alt="{{ $auction->fish->nama }}">
                @else
                    <div class="w-full h-56 bg-gray-100 flex items-center justify-center text-xs font-medium uppercase tracking-widest text-[#174A7C]">Tanpa Foto</div>
                @endif
                <div class="p-5">
                    <h3 class="font-semibold text-lg text-[#174A7C]">{{ $auction->fish->nama }}</h3>
                    <p class="text-sm text-[#174A7C]">{{ $auction->fish->jenis_ikan }} &middot; {{ $auction->fish->ukuran }}</p>
                    @if ($auction->fish->deskripsi)
                        <p class="text-sm text-[#174A7C] mt-3 whitespace-pre-line">{{ $auction->fish->deskripsi }}</p>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-8 min-w-0 space-y-6">
                <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-5 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <span class="text-sm text-[#174A7C]">Status Lelang</span>
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ $badgeClass }}">{{ ucfirst($auction->status) }}</span>
                    </div>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-[#174A7C]">Harga Awal</dt>
                            <dd class="font-medium text-[#174A7C] whitespace-nowrap">Rp {{ number_format($auction->harga_awal, 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#174A7C]">Harga Tertinggi</dt>
                            <dd class="font-bold text-emerald-600 whitespace-nowrap">{{ (float) $auction->harga_tertinggi > 0 ? 'Rp '.number_format($auction->harga_tertinggi, 0, ',', '.') : 'Belum ada bid' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#174A7C]">Kelipatan Bid</dt>
                            <dd class="font-medium text-[#174A7C] whitespace-nowrap">Rp {{ number_format($auction->kelipatan_bid, 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#174A7C]">Batas Bayar</dt>
                            <dd class="font-medium text-[#174A7C] whitespace-nowrap">{{ $auction->batas_bayar_jam }} jam</dd>
                        </div>
                        <div>
                            <dt class="text-[#174A7C]">Mulai</dt>
                            <dd class="font-medium text-[#174A7C] whitespace-nowrap">{{ $auction->waktu_mulai->format('d/m/Y H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#174A7C]">Selesai</dt>
                            <dd class="font-medium text-[#174A7C] whitespace-nowrap">{{ $auction->waktu_selesai->format('d/m/Y H:i') }}</dd>
                        </div>
                        @if ($auction->pemenang)
                            <div class="sm:col-span-2 pt-3 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div>
                                    <dt class="text-[#174A7C]">Pemenang</dt>
                                    <dd class="font-semibold text-[#174A7C]">{{ $auction->pemenang->name }}</dd>
                                </div>
                                @if ($auction->transaction)
                                    <a href="{{ route('admin.transactions.show', $auction->transaction) }}" class="w-full sm:w-auto text-center text-xs px-3.5 py-2 rounded-lg bg-[#2FD3A0] text-[#174A7C] font-semibold hover:bg-[#25b88a] whitespace-nowrap transition">
                                        Kelola Transaksi #TRX-{{ $auction->transaction->id }} &rarr;
                                    </a>
                                @endif
                            </div>
                        @endif
                    </dl>
                </div>

                <div class="space-y-2">
                    <h4 class="font-semibold text-[#174A7C] px-1">Riwayat Penawaran ({{ $auction->bids->count() }})</h4>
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
                                        <td class="px-4 py-3 font-semibold text-[#174A7C] whitespace-nowrap">Rp {{ number_format($bid->nominal, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-[#174A7C] whitespace-nowrap">{{ $bid->created_at->format('d/m/Y H:i:s') }}</td>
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

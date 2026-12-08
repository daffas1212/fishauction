@extends('layouts.app')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="font-semibold text-xl text-[#174A7C] leading-tight">Riwayat Lelang</h2>
    </div>
@endsection

@section('content')
    <div class="py-6 sm:py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <div class="w-full overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-gray-50 text-[#174A7C] border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 font-medium">Ikan</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Bid Saya</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Harga Tertinggi</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Selesai</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Posisi</th>
                            <th class="px-4 py-3 font-medium text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-[#174A7C]">
                        @forelse ($auctions as $a)
                            @php
                                $cls = match ($a->posisi) {
                                    'Menang Lelang' => 'bg-emerald-100 text-emerald-700',
                                    'Memimpin' => 'bg-blue-100 text-blue-700',
                                    'Dibatalkan' => 'bg-gray-200 text-gray-700',
                                    default => 'bg-red-100 text-red-700',
                                };
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-[#174A7C]">{{ $a->fish->nama }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">Rp {{ number_format($a->bid_saya, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">Rp {{ number_format($a->harga_tertinggi, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-[#174A7C] whitespace-nowrap">{{ $a->waktu_selesai->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ $cls }}">{{ $a->posisi }}</span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        @if ($a->posisi === 'Menang Lelang' && $a->transaction)
                                            <a href="{{ route('transaksi.show', $a->transaction) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">Transaksi</a>
                                        @endif
                                        <a href="{{ route('lelang.show', $a) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">Detail</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-[#174A7C]">Kamu belum mengikuti lelang apa pun.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>{{ $auctions->links() }}</div>
        </div>
    </div>
@endsection

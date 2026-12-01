<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Lelang</h2></x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Ikan</th>
                            <th class="px-4 py-3">Bid Saya</th>
                            <th class="px-4 py-3">Harga Tertinggi</th>
                            <th class="px-4 py-3">Selesai</th>
                            <th class="px-4 py-3">Posisi</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($auctions as $a)
                            @php
                                $cls = match ($a->posisi) {
                                    'Menang Lelang' => 'bg-emerald-100 text-emerald-700',
                                    'Memimpin' => 'bg-blue-100 text-blue-700',
                                    'Dibatalkan' => 'bg-gray-200 text-gray-700',
                                    default => 'bg-red-100 text-red-700',
                                };
                            @endphp
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $a->fish->nama }}</td>
                                <td class="px-4 py-3">Rp {{ number_format($a->bid_saya, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">Rp {{ number_format($a->harga_tertinggi, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ $a->waktu_selesai->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3"><span class="px-2 py-1 rounded-full text-xs {{ $cls }}">{{ $a->posisi }}</span></td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-3">
                                    @if ($a->posisi === 'Menang Lelang' && $a->transaction)
                                        <a href="{{ route('transaksi.show', $a->transaction) }}" class="text-emerald-600 font-medium hover:underline">Transaksi</a>
                                    @endif
                                    <a href="{{ route('lelang.show', $a) }}" class="text-indigo-600 hover:underline">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Kamu belum mengikuti lelang apa pun.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $auctions->links() }}</div>
        </div>
    </div>
</x-app-layout>

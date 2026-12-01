<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pantau Lelang #{{ $auction->id }}</h2>
            <a href="{{ route('admin.auctions.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 lg:col-span-1">
                @if ($auction->fish->foto)
                    <img src="{{ asset('storage/'.$auction->fish->foto) }}" class="w-full h-48 object-cover rounded mb-4" alt="{{ $auction->fish->nama }}">
                @endif
                <h3 class="font-semibold text-lg">{{ $auction->fish->nama }}</h3>
                <p class="text-sm text-gray-500">{{ $auction->fish->jenis_ikan }} &middot; {{ $auction->fish->ukuran }}</p>
                @if ($auction->fish->deskripsi)
                    <p class="text-sm text-gray-700 mt-3">{{ $auction->fish->deskripsi }}</p>
                @endif
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-sm text-gray-500">Status Lelang</span>
                        @include('admin.auctions._badge', ['status' => $auction->status])
                    </div>
                    <dl class="grid grid-cols-2 gap-4 text-sm">
                        <div><dt class="text-gray-500">Harga Awal</dt><dd class="font-medium">Rp {{ number_format($auction->harga_awal, 0, ',', '.') }}</dd></div>
                        <div><dt class="text-gray-500">Harga Tertinggi</dt><dd class="font-bold text-emerald-600">{{ (float) $auction->harga_tertinggi > 0 ? 'Rp '.number_format($auction->harga_tertinggi, 0, ',', '.') : 'Belum ada bid' }}</dd></div>
                        <div><dt class="text-gray-500">Kelipatan Bid</dt><dd class="font-medium">Rp {{ number_format($auction->kelipatan_bid, 0, ',', '.') }}</dd></div>
                        <div><dt class="text-gray-500">Batas Bayar</dt><dd class="font-medium">{{ $auction->batas_bayar_jam }} jam</dd></div>
                        <div><dt class="text-gray-500">Mulai</dt><dd class="font-medium">{{ $auction->waktu_mulai->format('d/m/Y H:i') }}</dd></div>
                        <div><dt class="text-gray-500">Selesai</dt><dd class="font-medium">{{ $auction->waktu_selesai->format('d/m/Y H:i') }}</dd></div>
                        @if ($auction->pemenang)
                            <div class="col-span-2 flex items-center justify-between">
                                <div><dt class="text-gray-500">Pemenang</dt><dd class="font-medium">{{ $auction->pemenang->name }}</dd></div>
                                @if ($auction->transaction)
                                    <a href="{{ route('admin.transactions.show', $auction->transaction) }}" class="text-xs px-3 py-1.5 rounded-md bg-indigo-50 text-indigo-700 font-medium hover:bg-indigo-100">
                                        Kelola Transaksi #TRX-{{ $auction->transaction->id }} &rarr;
                                    </a>
                                @endif
                            </div>
                        @endif
                    </dl>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h4 class="font-semibold mb-3">Riwayat Penawaran ({{ $auction->bids->count() }})</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="text-left text-gray-600 border-b">
                                <tr><th class="py-2 pr-4">Penawar</th><th class="py-2 pr-4">Nominal</th><th class="py-2">Waktu</th></tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($auction->bids as $bid)
                                    <tr>
                                        <td class="py-2 pr-4">{{ $bid->user->name }}</td>
                                        <td class="py-2 pr-4 font-medium">Rp {{ number_format($bid->nominal, 0, ',', '.') }}</td>
                                        <td class="py-2">{{ $bid->created_at->format('d/m/Y H:i:s') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="py-4 text-center text-gray-500">Belum ada penawaran.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

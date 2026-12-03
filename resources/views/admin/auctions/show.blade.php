<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pantau Lelang #{{ $auction->id }}</h2>
            <a href="{{ route('admin.auctions.index') }}" class="text-sm text-gray-600 hover:text-indigo-600 hover:underline">&larr; Kembali ke Kelola Lelang</a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden lg:col-span-4">
                @if ($auction->fish->foto)
                    <img src="{{ asset('storage/'.$auction->fish->foto) }}" class="w-full h-56 object-cover" alt="{{ $auction->fish->nama }}">
                @else
                    <div class="w-full h-56 bg-gray-100 flex items-center justify-center text-xs font-medium uppercase tracking-widest text-gray-400">Tanpa Foto</div>
                @endif
                <div class="p-5">
                    <h3 class="font-semibold text-lg text-gray-900">{{ $auction->fish->nama }}</h3>
                    <p class="text-sm text-gray-500">{{ $auction->fish->jenis_ikan }} &middot; {{ $auction->fish->ukuran }}</p>
                    @if ($auction->fish->deskripsi)
                        <p class="text-sm text-gray-700 mt-3 whitespace-pre-line">{{ $auction->fish->deskripsi }}</p>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-5 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <span class="text-sm text-gray-500">Status Lelang</span>
                        @include('admin.auctions._badge', ['status' => $auction->status])
                    </div>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-gray-500">Harga Awal</dt>
                            <dd class="font-medium text-gray-900 whitespace-nowrap">Rp {{ number_format($auction->harga_awal, 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Harga Tertinggi</dt>
                            <dd class="font-bold text-emerald-600 whitespace-nowrap">{{ (float) $auction->harga_tertinggi > 0 ? 'Rp '.number_format($auction->harga_tertinggi, 0, ',', '.') : 'Belum ada bid' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Kelipatan Bid</dt>
                            <dd class="font-medium text-gray-900 whitespace-nowrap">Rp {{ number_format($auction->kelipatan_bid, 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Batas Bayar</dt>
                            <dd class="font-medium text-gray-900 whitespace-nowrap">{{ $auction->batas_bayar_jam }} jam</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Mulai</dt>
                            <dd class="font-medium text-gray-900 whitespace-nowrap">{{ $auction->waktu_mulai->format('d/m/Y H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Selesai</dt>
                            <dd class="font-medium text-gray-900 whitespace-nowrap">{{ $auction->waktu_selesai->format('d/m/Y H:i') }}</dd>
                        </div>
                        @if ($auction->pemenang)
                            <div class="sm:col-span-2 pt-3 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div>
                                    <dt class="text-gray-500">Pemenang</dt>
                                    <dd class="font-semibold text-gray-900">{{ $auction->pemenang->name }}</dd>
                                </div>
                                @if ($auction->transaction)
                                    <a href="{{ route('admin.transactions.show', $auction->transaction) }}" class="w-full sm:w-auto text-center text-xs px-3.5 py-2 rounded-lg bg-indigo-50 text-indigo-700 font-semibold hover:bg-indigo-100 whitespace-nowrap">
                                        Kelola Transaksi #TRX-{{ $auction->transaction->id }} &rarr;
                                    </a>
                                @endif
                            </div>
                        @endif
                    </dl>
                </div>

                <div class="space-y-2">
                    <h4 class="font-semibold text-gray-900 px-1">Riwayat Penawaran ({{ $auction->bids->count() }})</h4>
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
                                        <td class="px-4 py-3 font-semibold text-gray-900 whitespace-nowrap">Rp {{ number_format($bid->nominal, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-gray-500 whitespace-nowrap">{{ $bid->created_at->format('d/m/Y H:i:s') }}</td>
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
    </div>
</x-app-layout>

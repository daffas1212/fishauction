<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Transaksi Saya</h2>
            <a href="{{ route('lelang.riwayat') }}" class="text-sm font-medium text-indigo-600 hover:underline">Riwayat Lelang &rarr;</a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            @include('admin.partials.flash')

            <div class="flex flex-wrap gap-2 text-sm">
                @foreach ([
                    null => 'Semua',
                    'menunggu_bayar' => 'Menunggu Bayar',
                    'menunggu_verifikasi' => 'Menunggu Verifikasi',
                    'diproses' => 'Lunas / Diproses',
                    'dikirim' => 'Dikirim',
                    'selesai' => 'Selesai',
                    'melewati_tenggat' => 'Melewati Tenggat',
                    'batal' => 'Dibatalkan',
                ] as $key => $label)
                    <a href="{{ route('transaksi.index', $key ? ['status' => $key] : []) }}"
                       class="px-3 py-1.5 rounded-full border text-xs sm:text-sm font-medium whitespace-nowrap transition {{ $status === $key ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="w-full overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Kode</th>
                            <th class="px-4 py-3 font-medium">Ikan</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Total Menang</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Batas Bayar</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Status</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Nomor Resi</th>
                            <th class="px-4 py-3 font-medium text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($transactions as $t)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-mono text-xs text-gray-500 whitespace-nowrap">#TRX-{{ $t->id }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">{{ $t->auction->fish->nama }}</div>
                                    <div class="text-xs text-gray-500">{{ $t->auction->fish->jenis_ikan }} &middot; {{ $t->auction->fish->ukuran }}</div>
                                </td>
                                <td class="px-4 py-3 font-semibold text-gray-900 whitespace-nowrap">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $t->batas_waktu_bayar->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ $t->status_badge_class }}">
                                        {{ $t->status_label }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-mono text-xs text-gray-600 whitespace-nowrap">{{ $t->nomor_resi ?: '-' }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        @if ($t->status === 'menunggu_bayar')
                                            <a href="{{ route('transaksi.show', $t) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-md bg-indigo-600 text-white text-xs font-medium hover:bg-indigo-700">
                                                Bayar Sekarang
                                            </a>
                                        @elseif ($t->status === 'dikirim')
                                            <a href="{{ route('transaksi.show', $t) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-md bg-emerald-600 text-white text-xs font-medium hover:bg-emerald-700">
                                                Konfirmasi Terima
                                            </a>
                                        @else
                                            <a href="{{ route('transaksi.show', $t) }}" class="text-indigo-600 hover:underline font-medium">
                                                Detail
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                    Belum ada transaksi lelang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $transactions->links() }}</div>
        </div>
    </div>
</x-app-layout>

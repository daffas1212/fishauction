<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Transaksi Saya</h2>
            <a href="{{ route('lelang.riwayat') }}" class="text-sm text-indigo-600 hover:underline">Riwayat Lelang</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('admin.partials.flash')

            <div class="flex flex-wrap gap-2 px-4 sm:px-0 text-sm">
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
                       class="px-3 py-1.5 rounded-full border transition {{ $status === $key ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Ikan</th>
                            <th class="px-4 py-3">Total Menang</th>
                            <th class="px-4 py-3">Batas Bayar</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Kurir / Resi</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($transactions as $t)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs text-gray-500">#TRX-{{ $t->id }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">{{ $t->auction->fish->nama }}</div>
                                    <div class="text-xs text-gray-500">{{ $t->auction->fish->jenis_ikan }} &middot; {{ $t->auction->fish->ukuran }}</div>
                                </td>
                                <td class="px-4 py-3 font-semibold text-gray-900">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $t->batas_waktu_bayar->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $t->status_badge_class }}">
                                        {{ $t->status_label }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $t->nomor_resi ?: '-' }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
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

            <div class="px-4 sm:px-0">{{ $transactions->links() }}</div>
        </div>
    </div>
</x-app-layout>

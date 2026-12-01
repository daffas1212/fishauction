<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Transaksi & Pembayaran</h2>
            <a href="{{ route('admin.laporan.index') }}" class="text-sm text-indigo-600 hover:underline">Lihat Laporan &rarr;</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('admin.partials.flash')

            {{-- Ringkasan Cepat --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 px-4 sm:px-0">
                <a href="{{ route('admin.transactions.index', ['status' => 'menunggu_verifikasi']) }}"
                   class="bg-white rounded-lg shadow-sm p-4 border border-gray-100 hover:border-blue-300 transition">
                    <div class="text-xs text-gray-500">Perlu Verifikasi</div>
                    <div class="mt-1 text-2xl font-bold text-blue-600">{{ $counts['menunggu_verifikasi'] }}</div>
                </a>
                <a href="{{ route('admin.transactions.index', ['status' => 'diproses']) }}"
                   class="bg-white rounded-lg shadow-sm p-4 border border-gray-100 hover:border-indigo-300 transition">
                    <div class="text-xs text-gray-500">Lunas / Siap Kirim</div>
                    <div class="mt-1 text-2xl font-bold text-indigo-600">{{ $counts['diproses'] }}</div>
                </a>
                <a href="{{ route('admin.transactions.index', ['status' => 'dikirim']) }}"
                   class="bg-white rounded-lg shadow-sm p-4 border border-gray-100 hover:border-purple-300 transition">
                    <div class="text-xs text-gray-500">Sedang Dikirim</div>
                    <div class="mt-1 text-2xl font-bold text-purple-600">{{ $counts['dikirim'] }}</div>
                </a>
                <a href="{{ route('admin.transactions.index', ['status' => 'melewati_tenggat']) }}"
                   class="bg-white rounded-lg shadow-sm p-4 border border-gray-100 hover:border-orange-300 transition">
                    <div class="text-xs text-gray-500">Melewati Tenggat</div>
                    <div class="mt-1 text-2xl font-bold text-orange-600">{{ $counts['melewati_tenggat'] }}</div>
                </a>
            </div>

            {{-- Filter & Pencarian --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-4 border border-gray-100">
                <form method="GET" action="{{ route('admin.transactions.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <select name="status" class="border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua Status</option>
                        @foreach ([
                            'menunggu_bayar' => 'Menunggu Pembayaran',
                            'menunggu_verifikasi' => 'Menunggu Verifikasi',
                            'diproses' => 'Lunas / Diproses',
                            'dikirim' => 'Dikirim',
                            'selesai' => 'Selesai',
                            'melewati_tenggat' => 'Melewati Tenggat',
                            'batal' => 'Dibatalkan',
                        ] as $key => $label)
                            <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari pemenang, ikan, atau resi..."
                           class="flex-1 border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700">Filter</button>
                        @if ($status || $search)
                            <a href="{{ route('admin.transactions.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-md hover:bg-gray-200">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Tabel Transaksi --}}
            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Pemenang</th>
                            <th class="px-4 py-3">Ikan</th>
                            <th class="px-4 py-3">Nominal</th>
                            <th class="px-4 py-3">Bukti Transfer</th>
                            <th class="px-4 py-3">Batas Bayar</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($transactions as $t)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs text-gray-500">#TRX-{{ $t->id }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">{{ $t->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $t->user->no_telepon ?: $t->user->email }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">{{ $t->auction->fish->nama }}</div>
                                    <div class="text-xs text-gray-500">{{ $t->auction->fish->jenis_ikan }}</div>
                                </td>
                                <td class="px-4 py-3 font-semibold">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    @if ($t->latestPayment && $t->latestPayment->bukti_bayar)
                                        <a href="{{ route('pembayaran.bukti', $t->latestPayment) }}" target="_blank" class="inline-flex items-center gap-2 group">
                                            <img src="{{ route('pembayaran.bukti', $t->latestPayment) }}" alt="Bukti"
                                                 class="w-10 h-10 object-cover rounded border border-gray-200 group-hover:opacity-80">
                                            <span class="text-xs text-indigo-600 group-hover:underline">Lihat</span>
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">Belum diunggah</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $t->batas_waktu_bayar->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $t->status_badge_class }}">
                                        {{ $t->status_label }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.transactions.show', $t) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-medium {{ $t->status === 'menunggu_verifikasi' ? 'bg-blue-600 text-white hover:bg-blue-700' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                        {{ $t->status === 'menunggu_verifikasi' ? 'Verifikasi' : 'Kelola' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-gray-500">Belum ada transaksi ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 sm:px-0">{{ $transactions->links() }}</div>
        </div>
    </div>
</x-app-layout>

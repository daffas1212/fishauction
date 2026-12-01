<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Lelang & Transaksi</h2>
            <a href="{{ route('admin.transactions.index') }}" class="text-sm font-medium text-indigo-600 hover:underline">Kelola Transaksi &rarr;</a>
        </div>
    </x-slot>

    @php
        $rp = fn ($v) => 'Rp '.number_format($v, 0, ',', '.');
    @endphp

    <div class="py-6 sm:py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm rounded-xl p-5 border border-gray-200">
                <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex flex-col sm:flex-row sm:items-end gap-3">
                    <div class="w-full sm:w-auto sm:min-w-[180px]">
                        <x-input-label for="tanggal_mulai" value="Tanggal Mulai" />
                        <input id="tanggal_mulai" name="tanggal_mulai" type="date" value="{{ old('tanggal_mulai', $tanggalMulai) }}"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <x-input-error :messages="$errors->get('tanggal_mulai')" class="mt-1" />
                    </div>
                    <div class="w-full sm:w-auto sm:min-w-[180px]">
                        <x-input-label for="tanggal_selesai" value="Tanggal Selesai" />
                        <input id="tanggal_selesai" name="tanggal_selesai" type="date" value="{{ old('tanggal_selesai', $tanggalSelesai) }}"
                               class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <x-input-error :messages="$errors->get('tanggal_selesai')" class="mt-1" />
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                        <button type="submit" class="w-full sm:w-auto px-4 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                            Terapkan Filter
                        </button>
                        @if ($tanggalMulai || $tanggalSelesai)
                            <a href="{{ route('admin.laporan.index') }}" class="w-full sm:w-auto text-center px-4 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($tanggalMulai || $tanggalSelesai)
                <div class="text-sm text-gray-600">
                    Menampilkan periode:
                    <span class="font-semibold text-gray-900 whitespace-nowrap">
                        {{ $tanggalMulai ? \Illuminate\Support\Carbon::parse($tanggalMulai)->format('d/m/Y') : 'Awal' }}
                        &ndash;
                        {{ $tanggalSelesai ? \Illuminate\Support\Carbon::parse($tanggalSelesai)->format('d/m/Y') : 'Sekarang' }}
                    </span>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200">
                    <div class="text-xs uppercase tracking-wider text-gray-500">Total Pendapatan Lelang</div>
                    <div class="mt-2 text-2xl font-bold text-emerald-600 whitespace-nowrap">{{ $rp($totalPendapatan) }}</div>
                    <div class="text-xs text-gray-400 mt-1">Dari transaksi berstatus selesai</div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200">
                    <div class="text-xs uppercase tracking-wider text-gray-500">Transaksi Selesai</div>
                    <div class="mt-2 text-2xl font-bold text-indigo-600">{{ $jumlahTransaksiSelesai }}</div>
                    <div class="text-xs text-gray-400 mt-1">Pesanan diterima pembeli</div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200">
                    <div class="text-xs uppercase tracking-wider text-gray-500">Rata-Rata Transaksi</div>
                    <div class="mt-2 text-2xl font-bold text-gray-800 whitespace-nowrap">{{ $rp($rataRataTransaksi) }}</div>
                    <div class="text-xs text-gray-400 mt-1">Per transaksi selesai</div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200">
                    <div class="text-xs uppercase tracking-wider text-gray-500">Pembayaran Valid</div>
                    <div class="mt-2 text-2xl font-bold text-blue-600">{{ $rekapPembayaran['valid'] }}</div>
                    <div class="text-xs text-gray-400 mt-1">Bukti transfer diverifikasi</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200 text-sm">
                    <h3 class="font-semibold text-gray-900 mb-3">Rekap Data Lelang</h3>
                    <dl class="space-y-2">
                        <div class="flex justify-between gap-2"><dt class="text-gray-500">Total Sesi Lelang</dt><dd class="font-semibold">{{ $rekapLelang['total'] }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-gray-500">Terjadwal</dt><dd class="font-medium text-amber-600">{{ $rekapLelang['terjadwal'] }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-gray-500">Aktif</dt><dd class="font-medium text-blue-600">{{ $rekapLelang['aktif'] }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-gray-500">Selesai</dt><dd class="font-medium text-emerald-600">{{ $rekapLelang['selesai'] }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-gray-500">Batal</dt><dd class="font-medium text-red-600">{{ $rekapLelang['batal'] }}</dd></div>
                    </dl>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200 text-sm">
                    <h3 class="font-semibold text-gray-900 mb-3">Rekap Pembayaran</h3>
                    <dl class="space-y-2">
                        <div class="flex justify-between gap-2"><dt class="text-gray-500">Valid (Lunas)</dt><dd class="font-semibold text-emerald-600">{{ $rekapPembayaran['valid'] }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-gray-500">Pending</dt><dd class="font-medium text-amber-600">{{ $rekapPembayaran['pending'] }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-gray-500">Ditolak</dt><dd class="font-medium text-red-600">{{ $rekapPembayaran['ditolak'] }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-gray-500">Kedaluwarsa (Expired)</dt><dd class="font-medium text-gray-600">{{ $rekapPembayaran['expired'] }}</dd></div>
                    </dl>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200 text-sm">
                    <h3 class="font-semibold text-gray-900 mb-3">Rekap Status Transaksi</h3>
                    <dl class="space-y-2">
                        <div class="flex justify-between gap-2"><dt class="text-gray-500">Menunggu Bayar / Verifikasi</dt><dd class="font-medium">{{ $rekapTransaksi['menunggu_bayar'] + $rekapTransaksi['menunggu_verifikasi'] }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-gray-500">Diproses / Dikirim</dt><dd class="font-medium text-indigo-600">{{ $rekapTransaksi['diproses'] + $rekapTransaksi['dikirim'] }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-gray-500">Selesai</dt><dd class="font-semibold text-emerald-600">{{ $rekapTransaksi['selesai'] }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-gray-500">Melewati Tenggat / Batal</dt><dd class="font-medium text-red-600">{{ $rekapTransaksi['melewati_tenggat'] + $rekapTransaksi['batal'] }}</dd></div>
                    </dl>
                </div>
            </div>

            <div class="space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 px-1">
                    <h3 class="font-semibold text-gray-900">Daftar Transaksi Selesai</h3>
                    <span class="text-xs text-gray-500 whitespace-nowrap">{{ $jumlahTransaksiSelesai }} transaksi</span>
                </div>

                <div class="w-full overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                            <tr>
                                <th class="px-4 py-3 font-medium whitespace-nowrap">Kode</th>
                                <th class="px-4 py-3 font-medium whitespace-nowrap">Tanggal Selesai</th>
                                <th class="px-4 py-3 font-medium">Ikan</th>
                                <th class="px-4 py-3 font-medium">Pemenang</th>
                                <th class="px-4 py-3 font-medium whitespace-nowrap">Metode Bayar</th>
                                <th class="px-4 py-3 font-medium whitespace-nowrap">Nomor Resi</th>
                                <th class="px-4 py-3 font-medium text-right whitespace-nowrap">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($transactions as $t)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 font-mono text-xs text-gray-500 whitespace-nowrap">
                                        <a href="{{ route('admin.transactions.show', $t) }}" class="text-indigo-600 hover:underline">#TRX-{{ $t->id }}</a>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $t->updated_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-900">{{ $t->auction->fish->nama }}</div>
                                        <div class="text-xs text-gray-500">{{ $t->auction->fish->jenis_ikan }} &middot; {{ $t->auction->fish->ukuran }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-900">{{ $t->user->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $t->user->email }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $t->validPayment?->metode_nama ?: '-' }}</td>
                                    <td class="px-4 py-3 font-mono text-xs text-gray-600 whitespace-nowrap">{{ $t->nomor_resi ?: '-' }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-gray-900 whitespace-nowrap">{{ $rp($t->total) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                        Belum ada transaksi selesai pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($jumlahTransaksiSelesai > 0)
                            <tfoot class="bg-gray-50 border-t-2 border-gray-200 font-semibold">
                                <tr>
                                    <td colspan="6" class="px-4 py-3 text-right text-gray-700 whitespace-nowrap">Total Pendapatan Lelang (Periode Terpilih)</td>
                                    <td class="px-4 py-3 text-right text-emerald-700 text-base whitespace-nowrap">{{ $rp($totalPendapatan) }}</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>

            <div>{{ $transactions->links() }}</div>
        </div>
    </div>
</x-app-layout>

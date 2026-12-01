<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Lelang & Transaksi</h2>
            <button type="button" onclick="window.print()"
                    class="print:hidden px-4 py-2 bg-gray-800 text-white text-sm rounded-md hover:bg-gray-700">
                Cetak Laporan
            </button>
        </div>
    </x-slot>

    @php
        $rp = fn ($v) => 'Rp '.number_format($v, 0, ',', '.');
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Filter Tanggal --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-5 border border-gray-100 print:hidden">
                <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex flex-col sm:flex-row sm:items-end gap-4">
                    <div>
                        <x-input-label for="tanggal_mulai" value="Tanggal Mulai" />
                        <input id="tanggal_mulai" name="tanggal_mulai" type="date" value="{{ old('tanggal_mulai', $tanggalMulai) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <x-input-error :messages="$errors->get('tanggal_mulai')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="tanggal_selesai" value="Tanggal Selesai" />
                        <input id="tanggal_selesai" name="tanggal_selesai" type="date" value="{{ old('tanggal_selesai', $tanggalSelesai) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <x-input-error :messages="$errors->get('tanggal_selesai')" class="mt-1" />
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                            Terapkan Filter
                        </button>
                        @if ($tanggalMulai || $tanggalSelesai)
                            <a href="{{ route('admin.laporan.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-200">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($tanggalMulai || $tanggalSelesai)
                <div class="px-4 sm:px-0 text-sm text-gray-600">
                    Menampilkan periode:
                    <span class="font-semibold text-gray-900">
                        {{ $tanggalMulai ? \Illuminate\Support\Carbon::parse($tanggalMulai)->format('d/m/Y') : 'Awal' }}
                        &ndash;
                        {{ $tanggalSelesai ? \Illuminate\Support\Carbon::parse($tanggalSelesai)->format('d/m/Y') : 'Sekarang' }}
                    </span>
                </div>
            @endif

            {{-- Ringkasan Pendapatan --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 px-4 sm:px-0">
                <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-100">
                    <div class="text-xs uppercase tracking-wider text-gray-500">Total Pendapatan Lelang</div>
                    <div class="mt-2 text-2xl font-bold text-emerald-600">{{ $rp($totalPendapatan) }}</div>
                    <div class="text-xs text-gray-400 mt-1">Dari transaksi berstatus selesai</div>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-100">
                    <div class="text-xs uppercase tracking-wider text-gray-500">Transaksi Selesai</div>
                    <div class="mt-2 text-2xl font-bold text-indigo-600">{{ $jumlahTransaksiSelesai }}</div>
                    <div class="text-xs text-gray-400 mt-1">Pesanan diterima pembeli</div>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-100">
                    <div class="text-xs uppercase tracking-wider text-gray-500">Rata-Rata Transaksi</div>
                    <div class="mt-2 text-2xl font-bold text-gray-800">{{ $rp($rataRataTransaksi) }}</div>
                    <div class="text-xs text-gray-400 mt-1">Per transaksi selesai</div>
                </div>
                <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-100">
                    <div class="text-xs uppercase tracking-wider text-gray-500">Pembayaran Valid</div>
                    <div class="mt-2 text-2xl font-bold text-blue-600">{{ $rekapPembayaran['valid'] }}</div>
                    <div class="text-xs text-gray-400 mt-1">Bukti transfer diverifikasi</div>
                </div>
            </div>

            {{-- Rekap Lelang, Pembayaran, & Status Transaksi --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 px-4 sm:px-0">
                <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-100 text-sm">
                    <h3 class="font-semibold text-gray-900 mb-3">Rekap Data Lelang</h3>
                    <dl class="space-y-2">
                        <div class="flex justify-between"><dt class="text-gray-500">Total Sesi Lelang</dt><dd class="font-semibold">{{ $rekapLelang['total'] }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Terjadwal</dt><dd class="font-medium text-amber-600">{{ $rekapLelang['terjadwal'] }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Aktif</dt><dd class="font-medium text-blue-600">{{ $rekapLelang['aktif'] }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Selesai</dt><dd class="font-medium text-emerald-600">{{ $rekapLelang['selesai'] }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Batal</dt><dd class="font-medium text-red-600">{{ $rekapLelang['batal'] }}</dd></div>
                    </dl>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-100 text-sm">
                    <h3 class="font-semibold text-gray-900 mb-3">Rekap Pembayaran</h3>
                    <dl class="space-y-2">
                        <div class="flex justify-between"><dt class="text-gray-500">Valid (Lunas)</dt><dd class="font-semibold text-emerald-600">{{ $rekapPembayaran['valid'] }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Pending</dt><dd class="font-medium text-amber-600">{{ $rekapPembayaran['pending'] }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Ditolak</dt><dd class="font-medium text-red-600">{{ $rekapPembayaran['ditolak'] }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Kedaluwarsa (Expired)</dt><dd class="font-medium text-gray-600">{{ $rekapPembayaran['expired'] }}</dd></div>
                    </dl>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-100 text-sm">
                    <h3 class="font-semibold text-gray-900 mb-3">Rekap Status Transaksi</h3>
                    <dl class="space-y-2">
                        <div class="flex justify-between"><dt class="text-gray-500">Menunggu Bayar / Verifikasi</dt><dd class="font-medium">{{ $rekapTransaksi['menunggu_bayar'] + $rekapTransaksi['menunggu_verifikasi'] }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Diproses / Dikirim</dt><dd class="font-medium text-indigo-600">{{ $rekapTransaksi['diproses'] + $rekapTransaksi['dikirim'] }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Selesai</dt><dd class="font-semibold text-emerald-600">{{ $rekapTransaksi['selesai'] }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Melewati Tenggat / Batal</dt><dd class="font-medium text-red-600">{{ $rekapTransaksi['melewati_tenggat'] + $rekapTransaksi['batal'] }}</dd></div>
                    </dl>
                </div>
            </div>

            {{-- Tabel Transaksi Selesai --}}
            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto border border-gray-100">
                <div class="px-4 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-900">Daftar Transaksi Selesai</h3>
                    <span class="text-xs text-gray-500">{{ $jumlahTransaksiSelesai }} transaksi</span>
                </div>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Tanggal Selesai</th>
                            <th class="px-4 py-3">Ikan</th>
                            <th class="px-4 py-3">Pemenang</th>
                            <th class="px-4 py-3">Metode Bayar</th>
                            <th class="px-4 py-3">Kurir / Resi</th>
                            <th class="px-4 py-3 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($transactions as $t)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs text-gray-500">
                                    <a href="{{ route('admin.transactions.show', $t) }}" class="text-indigo-600 hover:underline">#TRX-{{ $t->id }}</a>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $t->updated_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">{{ $t->auction->fish->nama }}</div>
                                    <div class="text-xs text-gray-500">{{ $t->auction->fish->jenis_ikan }} &middot; {{ $t->auction->fish->ukuran }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">{{ $t->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $t->user->email }}</div>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $t->validPayment?->metode_nama ?: '-' }}</td>
                                <td class="px-4 py-3 font-mono text-xs text-gray-600">{{ $t->nomor_resi ?: '-' }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-gray-900">{{ $rp($t->total) }}</td>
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
                                <td colspan="6" class="px-4 py-3 text-right text-gray-700">Total Pendapatan Lelang (Periode Terpilih)</td>
                                <td class="px-4 py-3 text-right text-emerald-700 text-base">{{ $rp($totalPendapatan) }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

            <div class="px-4 sm:px-0 print:hidden">{{ $transactions->links() }}</div>
        </div>
    </div>
</x-app-layout>

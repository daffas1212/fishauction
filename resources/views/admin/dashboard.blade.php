<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Admin</h2>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ([
                    ['Ikan Tersedia', $stats['ikan_tersedia'], 'text-emerald-600'],
                    ['Lelang Aktif', $stats['lelang_aktif'], 'text-blue-600'],
                    ['Lelang Terjadwal', $stats['lelang_terjadwal'], 'text-amber-600'],
                    ['Lelang Selesai', $stats['lelang_selesai'], 'text-gray-700'],
                ] as [$label, $value, $color])
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
                        <div class="text-sm text-gray-500">{{ $label }}</div>
                        <div class="mt-2 text-3xl font-bold {{ $color }}">{{ $value }}</div>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('admin.fish.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6 hover:border-indigo-300 hover:shadow-md transition">
                    <div class="text-lg font-semibold text-gray-800">Kelola Ikan</div>
                    <p class="text-sm text-gray-500 mt-1">Tambah, ubah, dan hapus data ikan hias.</p>
                </a>
                <a href="{{ route('admin.auctions.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6 hover:border-indigo-300 hover:shadow-md transition">
                    <div class="text-lg font-semibold text-gray-800">Kelola Lelang</div>
                    <p class="text-sm text-gray-500 mt-1">Buat sesi lelang dan pantau penawaran.</p>
                </a>
                <a href="{{ route('admin.transactions.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6 hover:border-indigo-300 hover:shadow-md transition">
                    <div class="text-lg font-semibold text-gray-800">Kelola Transaksi</div>
                    <p class="text-sm text-gray-500 mt-1">Verifikasi bukti bayar, kirim resi, dan kelola tenggat.</p>
                </a>
                <a href="{{ route('admin.laporan.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6 hover:border-indigo-300 hover:shadow-md transition">
                    <div class="text-lg font-semibold text-gray-800">Laporan Lelang</div>
                    <p class="text-sm text-gray-500 mt-1">Rekap transaksi selesai dan total pendapatan lelang.</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>

@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-[#174A7C] leading-tight">Dashboard Admin</h2>
@endsection

@section('content')
    <div class="py-6 sm:py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ([
                    ['Ikan Tersedia', $stats['ikan_tersedia'], 'text-emerald-600'],
                    ['Lelang Aktif', $stats['lelang_aktif'], 'text-[#174A7C]'],
                    ['Lelang Terjadwal', $stats['lelang_terjadwal'], 'text-amber-600'],
                    ['Lelang Selesai', $stats['lelang_selesai'], 'text-[#174A7C]'],
                ] as [$label, $value, $color])
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6 min-w-0">
                        <div class="text-sm text-[#174A7C]">{{ $label }}</div>
                        <div class="mt-2 text-3xl font-bold {{ $color }}">{{ $value }}</div>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('admin.fish.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6 hover:border-indigo-300 hover:shadow-md transition min-w-0">
                    <div class="text-lg font-semibold text-[#174A7C]">Kelola Ikan</div>
                    <p class="text-sm text-[#174A7C] mt-1">Tambah, ubah, dan hapus data ikan hias.</p>
                </a>
                <a href="{{ route('admin.auctions.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6 hover:border-indigo-300 hover:shadow-md transition min-w-0">
                    <div class="text-lg font-semibold text-[#174A7C]">Kelola Lelang</div>
                    <p class="text-sm text-[#174A7C] mt-1">Buat sesi lelang dan pantau penawaran.</p>
                </a>
                <a href="{{ route('admin.transactions.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6 hover:border-indigo-300 hover:shadow-md transition min-w-0">
                    <div class="text-lg font-semibold text-[#174A7C]">Kelola Transaksi</div>
                    <p class="text-sm text-[#174A7C] mt-1">Verifikasi bukti bayar, kirim resi, dan kelola tenggat.</p>
                </a>
                <a href="{{ route('admin.laporan.index') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6 hover:border-indigo-300 hover:shadow-md transition min-w-0">
                    <div class="text-lg font-semibold text-[#174A7C]">Laporan Lelang</div>
                    <p class="text-sm text-[#174A7C] mt-1">Rekap transaksi selesai dan total pendapatan lelang.</p>
                </a>
            </div>
        </div>
    </div>
@endsection

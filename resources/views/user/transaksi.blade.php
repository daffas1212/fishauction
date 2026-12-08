@extends('layouts.app')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="font-semibold text-xl text-[#174A7C] leading-tight">Transaksi Saya</h2>
    </div>
@endsection

@section('content')
    <div class="py-6 sm:py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            @if (session('success'))
                <div class="mb-4 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">{{ session('error') }}</div>
            @endif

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
                       class="px-3 py-1.5 rounded-full border text-xs sm:text-sm font-semibold whitespace-nowrap transition {{ $status === $key ? 'bg-[#2FD3A0] text-[#174A7C] border-transparent' : 'bg-white text-[#174A7C] border-gray-200 hover:bg-gray-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="w-full overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-gray-50 text-[#174A7C] border-b border-gray-200">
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
                    <tbody class="divide-y divide-gray-100 text-[#174A7C]">
                        @forelse ($transactions as $t)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-mono text-xs text-[#174A7C] whitespace-nowrap">#TRX-{{ $t->id }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-[#174A7C]">{{ $t->auction->fish->nama }}</div>
                                    <div class="text-xs text-[#174A7C]">{{ $t->auction->fish->jenis_ikan }} &middot; {{ $t->auction->fish->ukuran }}</div>
                                </td>
                                <td class="px-4 py-3 font-semibold text-[#174A7C] whitespace-nowrap">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-[#174A7C] whitespace-nowrap">{{ $t->batas_waktu_bayar->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ $t->status_badge_class }}">
                                        {{ $t->status_label }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-mono text-xs text-[#174A7C] whitespace-nowrap">{{ $t->nomor_resi ?: '-' }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        @if ($t->status === 'menunggu_bayar')
                                            <a href="{{ route('transaksi.show', $t) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-md bg-[#2FD3A0] text-[#174A7C] text-xs font-semibold hover:bg-[#25b88a] transition">
                                                Bayar Sekarang
                                            </a>
                                        @elseif ($t->status === 'dikirim')
                                            <a href="{{ route('transaksi.show', $t) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-md bg-emerald-600 text-white text-xs font-medium hover:bg-emerald-700">
                                                Konfirmasi Terima
                                            </a>
                                        @else
                                            <a href="{{ route('transaksi.show', $t) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">
                                                Detail
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-[#174A7C]">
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
@endsection

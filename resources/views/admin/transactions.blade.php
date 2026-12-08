@extends('layouts.app')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="font-semibold text-xl text-[#174A7C] leading-tight">Manajemen Transaksi &amp; Pembayaran</h2>
    </div>
@endsection

@section('content')
    <div class="py-6 sm:py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="mb-4 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">{{ session('error') }}</div>
            @endif

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                <a href="{{ route('admin.transactions.index', ['status' => 'menunggu_verifikasi']) }}"
                   class="bg-white rounded-xl shadow-sm p-4 border border-gray-200 hover:border-blue-300 transition min-w-0">
                    <div class="text-xs text-[#174A7C]">Perlu Verifikasi</div>
                    <div class="mt-1 text-2xl font-bold text-[#174A7C]">{{ $counts['menunggu_verifikasi'] }}</div>
                </a>
                <a href="{{ route('admin.transactions.index', ['status' => 'diproses']) }}"
                   class="bg-white rounded-xl shadow-sm p-4 border border-gray-200 hover:border-indigo-300 transition min-w-0">
                    <div class="text-xs text-[#174A7C]">Lunas / Siap Kirim</div>
                    <div class="mt-1 text-2xl font-bold text-[#174A7C]">{{ $counts['diproses'] }}</div>
                </a>
                <a href="{{ route('admin.transactions.index', ['status' => 'dikirim']) }}"
                   class="bg-white rounded-xl shadow-sm p-4 border border-gray-200 hover:border-purple-300 transition min-w-0">
                    <div class="text-xs text-[#174A7C]">Sedang Dikirim</div>
                    <div class="mt-1 text-2xl font-bold text-[#174A7C]">{{ $counts['dikirim'] }}</div>
                </a>
                <a href="{{ route('admin.transactions.index', ['status' => 'melewati_tenggat']) }}"
                   class="bg-white rounded-xl shadow-sm p-4 border border-gray-200 hover:border-orange-300 transition min-w-0">
                    <div class="text-xs text-[#174A7C]">Melewati Tenggat</div>
                    <div class="mt-1 text-2xl font-bold text-orange-600">{{ $counts['melewati_tenggat'] }}</div>
                </a>
            </div>

            <div class="bg-white shadow-sm rounded-xl p-4 sm:p-5 border border-gray-200">
                <form method="GET" action="{{ route('admin.transactions.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <select name="status" class="w-full sm:w-56 border-gray-300 text-[#174A7C] rounded-lg shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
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
                           class="w-full sm:flex-1 border-gray-300 text-[#174A7C] rounded-lg shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <div class="flex flex-col sm:flex-row gap-2 shrink-0">
                        <button type="submit" class="w-full sm:w-auto px-4 py-2.5 bg-[#2FD3A0] text-[#174A7C] text-sm font-semibold rounded-lg hover:bg-[#25b88a] transition">Filter</button>
                        @if ($status || $search)
                            <a href="{{ route('admin.transactions.index') }}" class="w-full sm:w-auto text-center px-4 py-2.5 bg-gray-100 text-[#174A7C] text-sm font-medium rounded-lg hover:bg-gray-200 transition">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="w-full overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-gray-50 text-[#174A7C] border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Kode</th>
                            <th class="px-4 py-3 font-medium">Pemenang</th>
                            <th class="px-4 py-3 font-medium">Ikan</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Nominal</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Bukti Transfer</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Batas Bayar</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Status</th>
                            <th class="px-4 py-3 font-medium text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-[#174A7C]">
                        @forelse ($transactions as $t)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-mono text-xs text-[#174A7C] whitespace-nowrap">#TRX-{{ $t->id }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-[#174A7C]">{{ $t->user->name }}</div>
                                    <div class="text-xs text-[#174A7C]">{{ $t->user->no_telepon ?: $t->user->email }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-[#174A7C]">{{ $t->auction->fish->nama }}</div>
                                    <div class="text-xs text-[#174A7C]">{{ $t->auction->fish->jenis_ikan }}</div>
                                </td>
                                <td class="px-4 py-3 font-semibold text-[#174A7C] whitespace-nowrap">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($t->latestPayment && $t->latestPayment->bukti_bayar)
                                        <a href="{{ route('pembayaran.bukti', $t->latestPayment) }}" target="_blank" class="inline-flex items-center gap-2 group no-underline">
                                            <img src="{{ route('pembayaran.bukti', $t->latestPayment) }}" alt="Bukti"
                                                 class="w-10 h-10 object-cover rounded border border-gray-200 group-hover:opacity-80 shrink-0">
                                            <span class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">Lihat</span>
                                        </a>
                                    @else
                                        <span class="text-xs text-[#174A7C]">Belum diunggah</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-[#174A7C] whitespace-nowrap">{{ $t->batas_waktu_bayar->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ $t->status_badge_class }}">
                                        {{ $t->status_label }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.transactions.show', $t) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold whitespace-nowrap transition {{ $t->status === 'menunggu_verifikasi' ? 'bg-[#2FD3A0] text-[#174A7C] hover:bg-[#25b88a]' : 'bg-gray-100 text-[#174A7C] hover:bg-gray-200' }}">
                                        {{ $t->status === 'menunggu_verifikasi' ? 'Verifikasi' : 'Kelola' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-[#174A7C]">Belum ada transaksi ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $transactions->links() }}</div>
        </div>
    </div>
@endsection

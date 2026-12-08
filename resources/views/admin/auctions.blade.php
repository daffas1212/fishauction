@extends('layouts.app')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="font-semibold text-xl text-[#174A7C] leading-tight">Kelola Lelang</h2>
        <button
            type="button"
            x-data
            @click="$dispatch('open-auction-create')"
            class="w-full sm:w-auto text-center px-4 py-2.5 bg-[#2FD3A0] text-[#174A7C] text-sm font-semibold rounded-lg hover:bg-[#25b88a] transition"
        >
            + Buat Lelang
        </button>
    </div>
@endsection

@section('content')
    <div
        x-data="{ createOpen: @js((bool) $openCreateModal) }"
        @open-auction-create.window="createOpen = true"
        @keydown.escape.window="createOpen = false"
        class="py-6 sm:py-8"
    >
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="mb-4 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">{{ session('error') }}</div>
            @endif

            <div class="w-full overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-gray-50 text-[#174A7C] border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 font-medium">Ikan</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Harga Awal</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Harga Tertinggi</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Mulai</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Selesai</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Status</th>
                            <th class="px-4 py-3 font-medium text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-[#174A7C]">
                        @forelse ($auctions as $a)
                            @php
                                $badgeClass = match ($a->status) {
                                    'aktif' => 'bg-emerald-100 text-emerald-700',
                                    'terjadwal' => 'bg-amber-100 text-amber-700',
                                    'selesai' => 'bg-gray-200 text-gray-700',
                                    default => 'bg-red-100 text-red-700',
                                };
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-[#174A7C]">{{ $a->fish->nama }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">Rp {{ number_format($a->harga_awal, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 font-medium whitespace-nowrap">{{ (float) $a->harga_tertinggi > 0 ? 'Rp '.number_format($a->harga_tertinggi, 0, ',', '.') : '-' }}</td>
                                <td class="px-4 py-3 text-[#174A7C] whitespace-nowrap">{{ $a->waktu_mulai->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 text-[#174A7C] whitespace-nowrap">{{ $a->waktu_selesai->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ $badgeClass }}">{{ ucfirst($a->status) }}</span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.auctions.show', $a) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">Pantau</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-[#174A7C]">Belum ada lelang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $auctions->links() }}</div>
        </div>

        <div
            x-show="createOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            role="dialog"
            aria-modal="true"
            aria-labelledby="create-auction-title"
        >
            <div @click="createOpen = false" class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

            <div class="relative z-10 w-full max-w-2xl bg-white rounded-xl border border-gray-200 shadow-xl p-5 sm:p-6 my-8 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h3 id="create-auction-title" class="text-lg font-semibold text-[#174A7C]">Buat Lelang Baru</h3>
                    <button type="button" @click="createOpen = false" class="text-[#174A7C] hover:text-gray-600 text-xl leading-none">&times;</button>
                </div>

                @if ($fishes->isEmpty())
                    <div class="text-[#174A7C] text-sm py-2 flex flex-wrap items-center gap-2">
                        <span>Tidak ada ikan berstatus tersedia.</span>
                        <a href="{{ route('admin.fish.index', ['modal' => 'create']) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">Tambah ikan</a>
                        <span>terlebih dahulu.</span>
                    </div>
                @else
                    <form method="POST" action="{{ route('admin.auctions.store') }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="_modal" value="create">

                        <div>
                            <label for="fish_id" class="block font-medium text-sm text-[#174A7C]">Ikan</label>
                            <select id="fish_id" name="fish_id" required class="mt-1 block w-full border-gray-300 text-[#174A7C] rounded-lg shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">-- Pilih ikan --</option>
                                @foreach ($fishes as $f)
                                    <option value="{{ $f->id }}" @selected(old('fish_id') == $f->id)>{{ $f->nama }} ({{ $f->jenis_ikan }}, {{ $f->ukuran }})</option>
                                @endforeach
                            </select>
                            @if ($errors->has('fish_id'))
                                <ul class="mt-1 text-sm text-red-600 space-y-1">
                                    @foreach ($errors->get('fish_id') as $message)
                                        <li>{{ $message }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="harga_awal" class="block font-medium text-sm text-[#174A7C]">Harga Awal (Rp)</label>
                                <input id="harga_awal" name="harga_awal" type="number" min="0" step="1" value="{{ old('harga_awal') }}" required class="mt-1 block w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                @if ($errors->has('harga_awal'))
                                    <ul class="mt-1 text-sm text-red-600 space-y-1">
                                        @foreach ($errors->get('harga_awal') as $message)
                                            <li>{{ $message }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>

                            <div>
                                <label for="kelipatan_bid" class="block font-medium text-sm text-[#174A7C]">Kelipatan Bid (Rp)</label>
                                <input id="kelipatan_bid" name="kelipatan_bid" type="number" min="1" step="1" value="{{ old('kelipatan_bid') }}" required class="mt-1 block w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                @if ($errors->has('kelipatan_bid'))
                                    <ul class="mt-1 text-sm text-red-600 space-y-1">
                                        @foreach ($errors->get('kelipatan_bid') as $message)
                                            <li>{{ $message }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>

                            <div>
                                <label for="waktu_mulai" class="block font-medium text-sm text-[#174A7C]">Waktu Mulai</label>
                                <input id="waktu_mulai" name="waktu_mulai" type="datetime-local" value="{{ old('waktu_mulai') }}" required class="mt-1 block w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                @if ($errors->has('waktu_mulai'))
                                    <ul class="mt-1 text-sm text-red-600 space-y-1">
                                        @foreach ($errors->get('waktu_mulai') as $message)
                                            <li>{{ $message }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>

                            <div>
                                <label for="waktu_selesai" class="block font-medium text-sm text-[#174A7C]">Waktu Selesai</label>
                                <input id="waktu_selesai" name="waktu_selesai" type="datetime-local" value="{{ old('waktu_selesai') }}" required class="mt-1 block w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                @if ($errors->has('waktu_selesai'))
                                    <ul class="mt-1 text-sm text-red-600 space-y-1">
                                        @foreach ($errors->get('waktu_selesai') as $message)
                                            <li>{{ $message }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>

                        <div>
                            <label for="batas_bayar_jam" class="block font-medium text-sm text-[#174A7C]">Batas Bayar (jam)</label>
                            <input id="batas_bayar_jam" name="batas_bayar_jam" type="number" min="1" max="720" value="{{ old('batas_bayar_jam', 24) }}" required class="mt-1 block w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            @if ($errors->has('batas_bayar_jam'))
                                <ul class="mt-1 text-sm text-red-600 space-y-1">
                                    @foreach ($errors->get('batas_bayar_jam') as $message)
                                        <li>{{ $message }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 pt-2">
                            <button type="submit" class="inline-flex items-center justify-center w-full sm:w-auto px-4 py-2.5 bg-[#2FD3A0] border border-transparent rounded-md font-semibold text-xs text-[#174A7C] uppercase tracking-widest hover:bg-[#25b88a] focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Simpan Lelang
                            </button>
                            <button type="button" @click="createOpen = false" class="w-full sm:w-auto text-center px-4 py-2.5 text-sm font-medium text-[#174A7C] hover:bg-gray-100 rounded-lg transition">
                                Batal
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection

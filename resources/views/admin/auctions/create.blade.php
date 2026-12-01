<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Lelang Baru</h2>
            <a href="{{ route('admin.auctions.index') }}" class="text-sm text-gray-600 hover:text-indigo-600 hover:underline">&larr; Kembali ke Kelola Lelang</a>
        </div>
    </x-slot>
    <div class="py-6 sm:py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($fishes->isEmpty())
                <div class="w-full max-w-2xl bg-white shadow-sm rounded-xl border border-gray-200 p-6 text-gray-600 text-sm">
                    Tidak ada ikan berstatus tersedia.
                    <a href="{{ route('admin.fish.create') }}" class="text-indigo-600 font-medium hover:underline">Tambah ikan</a> terlebih dahulu.
                </div>
            @else
                <form method="POST" action="{{ route('admin.auctions.store') }}" class="w-full max-w-2xl bg-white shadow-sm rounded-xl border border-gray-200 p-5 sm:p-6 space-y-4">
                    @csrf
                    <div>
                        <x-input-label for="fish_id" value="Ikan" />
                        <select id="fish_id" name="fish_id" required class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Pilih ikan --</option>
                            @foreach ($fishes as $f)
                                <option value="{{ $f->id }}" @selected(old('fish_id') == $f->id)>{{ $f->nama }} ({{ $f->jenis_ikan }}, {{ $f->ukuran }})</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('fish_id')" class="mt-1" />
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="harga_awal" value="Harga Awal (Rp)" />
                            <x-text-input id="harga_awal" name="harga_awal" type="number" min="0" step="1" class="mt-1 block w-full" :value="old('harga_awal')" required />
                            <x-input-error :messages="$errors->get('harga_awal')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="kelipatan_bid" value="Kelipatan Bid (Rp)" />
                            <x-text-input id="kelipatan_bid" name="kelipatan_bid" type="number" min="1" step="1" class="mt-1 block w-full" :value="old('kelipatan_bid')" required />
                            <x-input-error :messages="$errors->get('kelipatan_bid')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="waktu_mulai" value="Waktu Mulai" />
                            <x-text-input id="waktu_mulai" name="waktu_mulai" type="datetime-local" class="mt-1 block w-full" :value="old('waktu_mulai')" required />
                            <x-input-error :messages="$errors->get('waktu_mulai')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="waktu_selesai" value="Waktu Selesai" />
                            <x-text-input id="waktu_selesai" name="waktu_selesai" type="datetime-local" class="mt-1 block w-full" :value="old('waktu_selesai')" required />
                            <x-input-error :messages="$errors->get('waktu_selesai')" class="mt-1" />
                        </div>
                    </div>
                    <div>
                        <x-input-label for="batas_bayar_jam" value="Batas Bayar (jam)" />
                        <x-text-input id="batas_bayar_jam" name="batas_bayar_jam" type="number" min="1" max="720" class="mt-1 block w-full" :value="old('batas_bayar_jam', 24)" required />
                        <x-input-error :messages="$errors->get('batas_bayar_jam')" class="mt-1" />
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 pt-2">
                        <x-primary-button class="w-full sm:w-auto justify-center py-2.5">Simpan Lelang</x-primary-button>
                        <a href="{{ route('admin.auctions.index') }}" class="w-full sm:w-auto text-center px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900 rounded-lg hover:bg-gray-100 transition">Batal</a>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>

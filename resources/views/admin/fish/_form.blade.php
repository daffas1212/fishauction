@php $isEdit = isset($fish); $locked = $isEdit && in_array($fish->status, ['dilelang', 'terjual']); @endphp

@if ($locked)
    <div class="mb-4 p-3.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-sm">
        Ikan berstatus <strong>{{ $fish->status }}</strong>: data inti dikunci, hanya deskripsi yang dapat diubah.
    </div>
@endif

<div class="space-y-4">
    <div>
        <x-input-label for="jenis_ikan" value="Jenis Ikan" />
        <x-text-input id="jenis_ikan" name="jenis_ikan" class="mt-1 block w-full" :value="old('jenis_ikan', $fish->jenis_ikan ?? '')" :disabled="$locked" required />
        <x-input-error :messages="$errors->get('jenis_ikan')" class="mt-1" />
    </div>
    <div>
        <x-input-label for="nama" value="Nama" />
        <x-text-input id="nama" name="nama" class="mt-1 block w-full" :value="old('nama', $fish->nama ?? '')" :disabled="$locked" required />
        <x-input-error :messages="$errors->get('nama')" class="mt-1" />
    </div>
    <div>
        <x-input-label for="ukuran" value="Ukuran (mis. 10 cm)" />
        <x-text-input id="ukuran" name="ukuran" class="mt-1 block w-full" :value="old('ukuran', $fish->ukuran ?? '')" :disabled="$locked" required />
        <x-input-error :messages="$errors->get('ukuran')" class="mt-1" />
    </div>
    <div>
        <x-input-label for="deskripsi" value="Deskripsi" />
        <textarea id="deskripsi" name="deskripsi" rows="4" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('deskripsi', $fish->deskripsi ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('deskripsi')" class="mt-1" />
    </div>
    <div>
        <x-input-label for="foto" value="Foto (jpg/png/webp, maks 2MB)" />
        @if ($isEdit && $fish->foto)
            <img src="{{ asset('storage/'.$fish->foto) }}" class="h-32 w-full sm:w-44 rounded-lg border border-gray-200 mt-2 mb-2 object-cover" alt="">
            @unless ($locked)
                <label class="inline-flex items-center text-sm text-gray-600 mb-2">
                    <input type="checkbox" name="hapus_foto" value="1" class="rounded border-gray-300 me-2"> Hapus foto
                </label>
            @endunless
        @endif
        <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp" @disabled($locked) class="mt-1 block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        <x-input-error :messages="$errors->get('foto')" class="mt-1" />
    </div>
    <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 pt-2">
        <x-primary-button class="w-full sm:w-auto justify-center py-2.5">Simpan</x-primary-button>
        <a href="{{ route('admin.fish.index') }}" class="w-full sm:w-auto text-center px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900 rounded-lg hover:bg-gray-100 transition">Batal</a>
    </div>
</div>

@extends('layouts.app')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="font-semibold text-xl text-[#174A7C] leading-tight">Kelola Ikan</h2>
        <button
            type="button"
            x-data
            @click="$dispatch('open-fish-create')"
            class="w-full sm:w-auto text-center px-4 py-2.5 bg-[#2FD3A0] text-[#174A7C] text-sm font-semibold rounded-lg hover:bg-[#25b88a] transition"
        >
            + Tambah Ikan
        </button>
    </div>
@endsection

@section('content')
    @php
        $isEditError = old('_modal') === 'edit';
        $isCreateError = old('_modal') === 'create';
        $initialEditData = $editFish ? [
            'id' => $editFish->id,
            'jenis_ikan' => $isEditError ? old('jenis_ikan', $editFish->jenis_ikan) : $editFish->jenis_ikan,
            'nama' => $isEditError ? old('nama', $editFish->nama) : $editFish->nama,
            'ukuran' => $isEditError ? old('ukuran', $editFish->ukuran) : $editFish->ukuran,
            'deskripsi' => $isEditError ? old('deskripsi', $editFish->deskripsi ?? '') : ($editFish->deskripsi ?? ''),
            'foto_url' => $editFish->foto ? asset('storage/'.$editFish->foto) : null,
            'status' => $editFish->status,
            'locked' => in_array($editFish->status, ['dilelang', 'terjual'], true),
            'action' => route('admin.fish.update', $editFish),
        ] : [
            'id' => '',
            'jenis_ikan' => '',
            'nama' => '',
            'ukuran' => '',
            'deskripsi' => '',
            'foto_url' => null,
            'status' => 'tersedia',
            'locked' => false,
            'action' => '',
        ];
    @endphp

    <div
        x-data="{
            createOpen: @js((bool) $openCreateModal),
            editOpen: @js((bool) $editFish),
            editData: @js($initialEditData),
            openEdit(item) {
                this.editData = item;
                this.editOpen = true;
            },
        }"
        @open-fish-create.window="createOpen = true"
        @keydown.escape.window="createOpen = false; editOpen = false"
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
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Foto</th>
                            <th class="px-4 py-3 font-medium">Nama</th>
                            <th class="px-4 py-3 font-medium">Jenis</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Ukuran</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Status</th>
                            <th class="px-4 py-3 font-medium text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-[#174A7C]">
                        @forelse ($fish as $item)
                            @php
                                $itemPayload = [
                                    'id' => $item->id,
                                    'jenis_ikan' => $item->jenis_ikan,
                                    'nama' => $item->nama,
                                    'ukuran' => $item->ukuran,
                                    'deskripsi' => $item->deskripsi ?? '',
                                    'foto_url' => $item->foto ? asset('storage/'.$item->foto) : null,
                                    'status' => $item->status,
                                    'locked' => in_array($item->status, ['dilelang', 'terjual'], true),
                                    'action' => route('admin.fish.update', $item),
                                ];
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($item->foto)
                                        <img src="{{ asset('storage/'.$item->foto) }}" class="h-12 w-12 object-cover rounded-lg border border-gray-200" alt="{{ $item->nama }}">
                                    @else
                                        <div class="h-12 w-12 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center text-[10px] font-medium uppercase text-[#174A7C]">N/A</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium text-[#174A7C]">{{ $item->nama }}</td>
                                <td class="px-4 py-3 text-[#174A7C]">{{ $item->jenis_ikan }}</td>
                                <td class="px-4 py-3 text-[#174A7C] whitespace-nowrap">{{ $item->ukuran }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ $item->status === 'tersedia' ? 'bg-emerald-100 text-emerald-700' : ($item->status === 'dilelang' ? 'bg-blue-100 text-blue-700' : 'bg-gray-200 text-gray-700') }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <button
                                            type="button"
                                            @click="openEdit(@js($itemPayload))"
                                            class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer"
                                        >
                                            Edit
                                        </button>
                                        @if ($item->status === 'tersedia')
                                            <form method="POST" action="{{ route('admin.fish.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus ikan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">Hapus</button>
                                            </form>
                                        @else
                                            <span class="text-xs font-medium text-gray-400">Terkunci</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-[#174A7C]">Belum ada data ikan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $fish->links() }}</div>
        </div>

        <div
            x-show="createOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            role="dialog"
            aria-modal="true"
            aria-labelledby="create-fish-title"
        >
            <div @click="createOpen = false" class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

            <div class="relative z-10 w-full max-w-2xl bg-white rounded-xl border border-gray-200 shadow-xl p-5 sm:p-6 my-8 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h3 id="create-fish-title" class="text-lg font-semibold text-[#174A7C]">Tambah Ikan</h3>
                    <button type="button" @click="createOpen = false" class="text-[#174A7C] hover:text-gray-600 text-xl leading-none">&times;</button>
                </div>

                <form method="POST" action="{{ route('admin.fish.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_modal" value="create">

                    <div>
                        <label for="create_jenis_ikan" class="block font-medium text-sm text-[#174A7C]">Jenis Ikan</label>
                        <input id="create_jenis_ikan" name="jenis_ikan" type="text" value="{{ $isCreateError ? old('jenis_ikan') : '' }}" required class="mt-1 block w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        @if ($isCreateError && $errors->has('jenis_ikan'))
                            <ul class="mt-1 text-sm text-red-600 space-y-1">
                                @foreach ($errors->get('jenis_ikan') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div>
                        <label for="create_nama" class="block font-medium text-sm text-[#174A7C]">Nama</label>
                        <input id="create_nama" name="nama" type="text" value="{{ $isCreateError ? old('nama') : '' }}" required class="mt-1 block w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        @if ($isCreateError && $errors->has('nama'))
                            <ul class="mt-1 text-sm text-red-600 space-y-1">
                                @foreach ($errors->get('nama') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div>
                        <label for="create_ukuran" class="block font-medium text-sm text-[#174A7C]">Ukuran (mis. 10 cm)</label>
                        <input id="create_ukuran" name="ukuran" type="text" value="{{ $isCreateError ? old('ukuran') : '' }}" required class="mt-1 block w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        @if ($isCreateError && $errors->has('ukuran'))
                            <ul class="mt-1 text-sm text-red-600 space-y-1">
                                @foreach ($errors->get('ukuran') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div>
                        <label for="create_deskripsi" class="block font-medium text-sm text-[#174A7C]">Deskripsi</label>
                        <textarea id="create_deskripsi" name="deskripsi" rows="4" class="mt-1 block w-full border-gray-300 text-[#174A7C] rounded-lg shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ $isCreateError ? old('deskripsi') : '' }}</textarea>
                        @if ($isCreateError && $errors->has('deskripsi'))
                            <ul class="mt-1 text-sm text-red-600 space-y-1">
                                @foreach ($errors->get('deskripsi') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div>
                        <label for="create_foto" class="block font-medium text-sm text-[#174A7C]">Foto (jpg/png/webp, maks 2MB)</label>
                        <input id="create_foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp" class="mt-1 block w-full text-sm text-[#174A7C] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        @if ($isCreateError && $errors->has('foto'))
                            <ul class="mt-1 text-sm text-red-600 space-y-1">
                                @foreach ($errors->get('foto') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 pt-2">
                        <button type="submit" class="inline-flex items-center justify-center w-full sm:w-auto px-4 py-2.5 bg-[#2FD3A0] border border-transparent rounded-md font-semibold text-xs text-[#174A7C] uppercase tracking-widest hover:bg-[#25b88a] focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Simpan
                        </button>
                        <button type="button" @click="createOpen = false" class="w-full sm:w-auto text-center px-4 py-2.5 text-sm font-medium text-[#174A7C] hover:bg-gray-100 rounded-lg transition">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div
            x-show="editOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
            role="dialog"
            aria-modal="true"
            aria-labelledby="edit-fish-title"
        >
            <div @click="editOpen = false" class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

            <div class="relative z-10 w-full max-w-2xl bg-white rounded-xl border border-gray-200 shadow-xl p-5 sm:p-6 my-8 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h3 id="edit-fish-title" class="text-lg font-semibold text-[#174A7C]">Edit Ikan</h3>
                    <button type="button" @click="editOpen = false" class="text-[#174A7C] hover:text-gray-600 text-xl leading-none">&times;</button>
                </div>

                <template x-if="editData.locked">
                    <div class="mb-4 p-3.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-sm">
                        Ikan berstatus <strong x-text="editData.status"></strong>: data inti dikunci, hanya deskripsi yang dapat diubah.
                    </div>
                </template>

                <form method="POST" :action="editData.action" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_modal" value="edit">
                    <input type="hidden" name="_fish_id" :value="editData.id">

                    <div>
                        <label for="edit_jenis_ikan" class="block font-medium text-sm text-[#174A7C]">Jenis Ikan</label>
                        <input id="edit_jenis_ikan" name="jenis_ikan" type="text" x-model="editData.jenis_ikan" :disabled="editData.locked" required class="mt-1 block w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm disabled:bg-gray-100 disabled:text-gray-500">
                        @if ($isEditError && $errors->has('jenis_ikan'))
                            <ul class="mt-1 text-sm text-red-600 space-y-1">
                                @foreach ($errors->get('jenis_ikan') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div>
                        <label for="edit_nama" class="block font-medium text-sm text-[#174A7C]">Nama</label>
                        <input id="edit_nama" name="nama" type="text" x-model="editData.nama" :disabled="editData.locked" required class="mt-1 block w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm disabled:bg-gray-100 disabled:text-gray-500">
                        @if ($isEditError && $errors->has('nama'))
                            <ul class="mt-1 text-sm text-red-600 space-y-1">
                                @foreach ($errors->get('nama') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div>
                        <label for="edit_ukuran" class="block font-medium text-sm text-[#174A7C]">Ukuran (mis. 10 cm)</label>
                        <input id="edit_ukuran" name="ukuran" type="text" x-model="editData.ukuran" :disabled="editData.locked" required class="mt-1 block w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm disabled:bg-gray-100 disabled:text-gray-500">
                        @if ($isEditError && $errors->has('ukuran'))
                            <ul class="mt-1 text-sm text-red-600 space-y-1">
                                @foreach ($errors->get('ukuran') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div>
                        <label for="edit_deskripsi" class="block font-medium text-sm text-[#174A7C]">Deskripsi</label>
                        <textarea id="edit_deskripsi" name="deskripsi" rows="4" x-model="editData.deskripsi" class="mt-1 block w-full border-gray-300 text-[#174A7C] rounded-lg shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                        @if ($isEditError && $errors->has('deskripsi'))
                            <ul class="mt-1 text-sm text-red-600 space-y-1">
                                @foreach ($errors->get('deskripsi') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div>
                        <label for="edit_foto" class="block font-medium text-sm text-[#174A7C]">Foto (jpg/png/webp, maks 2MB)</label>
                        <template x-if="editData.foto_url">
                            <div>
                                <img :src="editData.foto_url" class="h-32 w-full sm:w-44 rounded-lg border border-gray-200 mt-2 mb-2 object-cover" alt="">
                                <template x-if="!editData.locked">
                                    <label class="inline-flex items-center text-sm text-[#174A7C] mb-2">
                                        <input type="checkbox" name="hapus_foto" value="1" class="rounded border-gray-300 me-2"> Hapus foto
                                    </label>
                                </template>
                            </div>
                        </template>
                        <input id="edit_foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp" :disabled="editData.locked" class="mt-1 block w-full text-sm text-[#174A7C] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        @if ($isEditError && $errors->has('foto'))
                            <ul class="mt-1 text-sm text-red-600 space-y-1">
                                @foreach ($errors->get('foto') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 pt-2">
                        <button type="submit" class="inline-flex items-center justify-center w-full sm:w-auto px-4 py-2.5 bg-[#2FD3A0] border border-transparent rounded-md font-semibold text-xs text-[#174A7C] uppercase tracking-widest hover:bg-[#25b88a] focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Simpan
                        </button>
                        <button type="button" @click="editOpen = false" class="w-full sm:w-auto text-center px-4 py-2.5 text-sm font-medium text-[#174A7C] hover:bg-gray-100 rounded-lg transition">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Ikan</h2>
            <a href="{{ route('admin.fish.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700">+ Tambah Ikan</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.flash')

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Foto</th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Ukuran</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($fish as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    @if ($item->foto)
                                        <img src="{{ asset('storage/'.$item->foto) }}" class="h-12 w-12 object-cover rounded" alt="{{ $item->nama }}">
                                    @else
                                        <div class="h-12 w-12 bg-gray-100 rounded"></div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium">{{ $item->nama }}</td>
                                <td class="px-4 py-3">{{ $item->jenis_ikan }}</td>
                                <td class="px-4 py-3">{{ $item->ukuran }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs
                                        {{ $item->status === 'tersedia' ? 'bg-emerald-100 text-emerald-700' : ($item->status === 'dilelang' ? 'bg-blue-100 text-blue-700' : 'bg-gray-200 text-gray-700') }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.fish.edit', $item) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    @if ($item->status === 'tersedia')
                                        <form method="POST" action="{{ route('admin.fish.destroy', $item) }}" class="inline"
                                              onsubmit="return confirm('Hapus ikan ini?')">
                                            @csrf @method('DELETE')
                                            <button class="ms-3 text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    @else
                                        <span class="ms-3 text-gray-400" title="Terkunci">🔒</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada data ikan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $fish->links() }}</div>
        </div>
    </div>
</x-app-layout>

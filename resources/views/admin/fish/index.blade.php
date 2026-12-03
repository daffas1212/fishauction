<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Ikan</h2>
            <a href="{{ route('admin.fish.create') }}" class="w-full sm:w-auto text-center px-4 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">+ Tambah Ikan</a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            @include('admin.partials.flash')

            <div class="w-full overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Foto</th>
                            <th class="px-4 py-3 font-medium">Nama</th>
                            <th class="px-4 py-3 font-medium">Jenis</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Ukuran</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Status</th>
                            <th class="px-4 py-3 font-medium text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($fish as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($item->foto)
                                        <img src="{{ asset('storage/'.$item->foto) }}" class="h-12 w-12 object-cover rounded-lg border border-gray-200" alt="{{ $item->nama }}">
                                    @else
                                        <div class="h-12 w-12 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center text-[10px] font-medium uppercase text-gray-400">N/A</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $item->nama }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $item->jenis_ikan }}</td>
                                <td class="px-4 py-3 text-gray-700 whitespace-nowrap">{{ $item->ukuran }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium whitespace-nowrap
                                        {{ $item->status === 'tersedia' ? 'bg-emerald-100 text-emerald-700' : ($item->status === 'dilelang' ? 'bg-blue-100 text-blue-700' : 'bg-gray-200 text-gray-700') }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-3">
                                        <a href="{{ route('admin.fish.edit', $item) }}" class="text-indigo-600 font-medium hover:underline">Edit</a>
                                        @if ($item->status === 'tersedia')
                                            <form method="POST" action="{{ route('admin.fish.destroy', $item) }}" class="inline"
                                                  onsubmit="return confirm('Hapus ikan ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-600 font-medium hover:underline">Hapus</button>
                                            </form>
                                        @else
                                            <span class="text-xs font-medium text-gray-400">Terkunci</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada data ikan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $fish->links() }}</div>
        </div>
    </div>
</x-app-layout>

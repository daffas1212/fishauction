<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Lelang</h2>
            <a href="{{ route('admin.auctions.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700">+ Buat Lelang</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.flash')

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Ikan</th>
                            <th class="px-4 py-3">Harga Awal</th>
                            <th class="px-4 py-3">Harga Tertinggi</th>
                            <th class="px-4 py-3">Mulai</th>
                            <th class="px-4 py-3">Selesai</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($auctions as $a)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $a->fish->nama }}</td>
                                <td class="px-4 py-3">Rp {{ number_format($a->harga_awal, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ (float) $a->harga_tertinggi > 0 ? 'Rp '.number_format($a->harga_tertinggi, 0, ',', '.') : '-' }}</td>
                                <td class="px-4 py-3">{{ $a->waktu_mulai->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3">{{ $a->waktu_selesai->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3">@include('admin.auctions._badge', ['status' => $a->status])</td>
                                <td class="px-4 py-3 text-right"><a href="{{ route('admin.auctions.show', $a) }}" class="text-indigo-600 hover:underline">Pantau</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada lelang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $auctions->links() }}</div>
        </div>
    </div>
</x-app-layout>

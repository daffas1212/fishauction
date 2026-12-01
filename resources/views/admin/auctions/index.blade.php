<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Lelang</h2>
            <a href="{{ route('admin.auctions.create') }}" class="w-full sm:w-auto text-center px-4 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">+ Buat Lelang</a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            @include('admin.partials.flash')

            <div class="w-full overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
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
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($auctions as $a)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $a->fish->nama }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">Rp {{ number_format($a->harga_awal, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 font-medium whitespace-nowrap">{{ (float) $a->harga_tertinggi > 0 ? 'Rp '.number_format($a->harga_tertinggi, 0, ',', '.') : '-' }}</td>
                                <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $a->waktu_mulai->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $a->waktu_selesai->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">@include('admin.auctions._badge', ['status' => $a->status])</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.auctions.show', $a) }}" class="text-indigo-600 font-medium hover:underline">Pantau</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada lelang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $auctions->links() }}</div>
        </div>
    </div>
</x-app-layout>

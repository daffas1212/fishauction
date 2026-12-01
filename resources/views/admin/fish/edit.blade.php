<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Ikan</h2>
            <a href="{{ route('admin.fish.index') }}" class="text-sm text-gray-600 hover:text-indigo-600 hover:underline">&larr; Kembali ke Kelola Ikan</a>
        </div>
    </x-slot>
    <div class="py-6 sm:py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.fish.update', $fish) }}" enctype="multipart/form-data" class="w-full max-w-2xl bg-white shadow-sm rounded-xl border border-gray-200 p-5 sm:p-6">
                @csrf @method('PUT')
                @include('admin.fish._form')
            </form>
        </div>
    </div>
</x-app-layout>

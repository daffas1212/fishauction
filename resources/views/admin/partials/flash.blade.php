@if (session('success'))
    <div class="mb-4 p-3 rounded-md bg-emerald-50 text-emerald-700 text-sm mx-4 sm:mx-0">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="mb-4 p-3 rounded-md bg-red-50 text-red-700 text-sm mx-4 sm:mx-0">{{ session('error') }}</div>
@endif

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="overflow-y-scroll">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'FishAuction') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans bg-gray-50 text-gray-800 antialiased overflow-x-clip">
        <div class="min-h-screen flex flex-col overflow-x-clip">
            {{-- Header Pill Navbar (berisi tautan Masuk & Daftar untuk guest) --}}
            @include('layouts.navigation')

            <main class="relative z-10 pointer-events-auto flex-1 w-full flex flex-col items-center justify-center py-8 px-4 sm:px-6 lg:px-8">
                <div class="relative z-10 pointer-events-auto w-full max-w-md px-5 py-6 sm:px-6 sm:py-8 bg-white shadow-sm rounded-xl border border-gray-200">
                    {{ $slot }}
                </div>
            </main>

            <footer class="text-center text-sm text-gray-400 pt-4 pb-8">&copy; {{ date('Y') }} FishAuction</footer>
        </div>
    </body>
</html>

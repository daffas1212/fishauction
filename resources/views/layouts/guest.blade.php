<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="overflow-y-scroll">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'FishAuction') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans bg-gray-50 text-gray-800 antialiased overflow-x-hidden">
        <div class="min-h-screen flex flex-col justify-center items-center py-8 px-4 sm:px-6 lg:px-8 overflow-x-hidden">
            <div class="text-center mb-2">
                <a href="{{ route('home') }}" class="inline-flex items-center">
                    <x-application-logo class="text-2xl" />
                </a>
            </div>

            <div class="w-full max-w-md mt-4 px-5 py-6 sm:px-6 sm:py-8 bg-white shadow-sm overflow-hidden rounded-xl border border-gray-200">
                {{ $slot }}
            </div>

            <footer class="text-center text-sm text-gray-400 pt-8 pb-4">&copy; {{ date('Y') }} FishAuction</footer>
        </div>
    </body>
</html>

@extends('layouts.app')

@section('title', 'Daftar — ' . config('app.name', 'FishAuction'))

@section('content')
    <div class="min-h-screen w-full bg-[#E6F0FA] flex flex-col items-center justify-center py-8 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md px-5 py-6 sm:px-6 sm:py-8 bg-white shadow-sm rounded-xl border border-gray-200">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-[#174A7C] hover:underline mb-4">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali ke Beranda
            </a>
            <div class="mb-6">
                <div class="inline-flex items-center gap-2 text-[#174A7C] text-lg font-bold tracking-tight mb-4 cursor-default select-none">
                    <svg class="w-6 h-5 shrink-0" viewBox="0 0 28 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M26.5 10C23.5 5 18 2.5 12.2 3.2C8.8 3.6 5.8 5.4 3.8 7.6L1 4.8V15.2L3.8 12.4C5.8 14.6 8.8 16.4 12.2 16.8C18 17.5 23.5 15 26.5 10ZM20.5 7.35C19.7544 7.35 19.15 7.95442 19.15 8.7C19.15 9.44558 19.7544 10.05 20.5 10.05C21.2456 10.05 21.85 9.44558 21.85 8.7C21.85 7.95442 21.2456 7.35 20.5 7.35Z" fill="currentColor"/>
                    </svg>
                    <span>FishAuction</span>
                </div>
                <h2 class="text-2xl font-bold text-[#174A7C]">Daftar Akun</h2>
                <p class="text-sm text-[#174A7C] mt-1">Buat akun untuk mulai ikut lelang ikan hias</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div>
                    <label for="name" class="block font-medium text-sm text-[#174A7C]">Nama Lengkap</label>
                    <input id="name" class="block mt-1 w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Masukkan nama lengkap" />
                    @if ($errors->has('name'))
                        <ul class="mt-2 text-sm text-red-600 space-y-1">
                            @foreach ($errors->get('name') as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="mt-4">
                    <label for="username" class="block font-medium text-sm text-[#174A7C]">Username</label>
                    <input id="username" class="block mt-1 w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="text" name="username" value="{{ old('username') }}" required autocomplete="username" placeholder="Pilih username unik" />
                    @if ($errors->has('username'))
                        <ul class="mt-2 text-sm text-red-600 space-y-1">
                            @foreach ($errors->get('username') as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="mt-4">
                    <label for="email" class="block font-medium text-sm text-[#174A7C]">Email</label>
                    <input id="email" class="block mt-1 w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="contoh@email.com" />
                    @if ($errors->has('email'))
                        <ul class="mt-2 text-sm text-red-600 space-y-1">
                            @foreach ($errors->get('email') as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="mt-4">
                    <label for="password" class="block font-medium text-sm text-[#174A7C]">Password</label>
                    <input id="password" class="block mt-1 w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
                    @if ($errors->has('password'))
                        <ul class="mt-2 text-sm text-red-600 space-y-1">
                            @foreach ($errors->get('password') as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="mt-4">
                    <label for="password_confirmation" class="block font-medium text-sm text-[#174A7C]">Konfirmasi Password</label>
                    <input id="password_confirmation" class="block mt-1 w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password" />
                    @if ($errors->has('password_confirmation'))
                        <ul class="mt-2 text-sm text-red-600 space-y-1">
                            @foreach ($errors->get('password_confirmation') as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="mt-6">
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-semibold text-[#174A7C] bg-[#2FD3A0] hover:bg-[#25b88a] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200">
                        Daftar
                    </button>
                </div>
            </form>

            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-200"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white text-[#174A7C]">atau</span>
                </div>
            </div>

            <a href="{{ route('auth.google') }}" class="w-full inline-flex justify-center items-center gap-3 py-3 px-4 border-2 border-gray-200 rounded-xl shadow-sm text-sm font-semibold text-[#174A7C] bg-white hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200 transition-all duration-200">
                <svg class="w-5 h-5" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                Daftar dengan Google
            </a>

            <p class="text-center text-sm text-[#174A7C] mt-6 flex flex-wrap items-center justify-center gap-2">
                <span>Sudah punya akun?</span>
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">
                    Masuk
                </a>
            </p>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Masuk — ' . config('app.name', 'FishAuction'))

@section('content')
    <div class="min-h-[100dvh] w-full overflow-x-hidden bg-[#E6F0FA] flex items-center justify-center p-0 md:p-6">
        <div class="w-full max-w-5xl bg-white md:rounded-3xl md:border md:border-slate-200/90 md:shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12 min-h-[100dvh] md:min-h-[580px]">
            <section aria-label="FishAuction Visual" class="order-first md:order-last md:col-span-5 min-w-0 bg-[#0B2545] flex items-center justify-center min-h-[260px] sm:min-h-[290px] md:min-h-full px-6 md:px-9 select-none">
                <h2 class="text-3xl font-bold tracking-tight text-white leading-tight text-center cursor-default">
                    Selamat datang di<br>FishAuction
                </h2>
            </section>

            <section class="order-last md:order-first md:col-span-7 min-w-0 bg-white relative z-10 rounded-t-3xl md:rounded-none -mt-6 md:mt-0 px-6 py-8 sm:px-12 md:py-12 flex flex-col justify-center">
                <div class="w-full max-w-md mx-auto">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-[#174A7C] hover:underline mb-4">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                        Kembali ke Beranda
                    </a>
                    @if (session('status'))
                        <div class="mb-4 font-medium text-sm text-green-600">
                            {{ session('status') }}
                        </div>
                    @endif

                    <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#174A7C] text-center mb-6 sm:mb-8">
                        Masuk ke Akun
                    </h1>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div>
                            <label for="login" class="block text-sm font-medium text-[#174A7C] mb-1.5">
                                Email atau Username
                            </label>
                            <input
                                id="login"
                                type="text"
                                name="login"
                                value="{{ old('login') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="Masukkan email atau username"
                                class="w-full bg-slate-100 border border-slate-200/70 focus:bg-white focus:border-[#0B2545] focus:ring-0 focus:outline-none rounded-xl px-4 py-3 text-sm text-[#174A7C] placeholder-slate-400 transition-colors"
                            />
                            @if ($errors->has('login'))
                                <ul class="mt-2 text-sm text-red-600 space-y-1">
                                    @foreach ($errors->get('login') as $message)
                                        <li>{{ $message }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="mt-4" x-data="{ showPassword: false }">
                            <div class="mb-1.5">
                                <label for="password" class="block text-sm font-medium text-[#174A7C]">
                                    Password
                                </label>
                            </div>
                            <div class="relative">
                                <input
                                    id="password"
                                    type="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password"
                                    class="w-full bg-slate-100 border border-slate-200/70 focus:bg-white focus:border-[#0B2545] focus:ring-0 focus:outline-none rounded-xl pl-4 pr-11 py-3 text-sm text-[#174A7C] placeholder-slate-400 transition-colors"
                                />
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none transition-colors cursor-pointer"
                                >
                                    <svg x-show="!showPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                            @if ($errors->has('password'))
                                <ul class="mt-2 text-sm text-red-600 space-y-1">
                                    @foreach ($errors->get('password') as $message)
                                        <li>{{ $message }}</li>
                                    @endforeach
                                </ul>
                            @endif
                            @if (Route::has('password.request'))
                                <div class="flex justify-end mt-3">
                                    <a href="{{ route('password.request') }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">
                                        Lupa password?
                                    </a>
                                </div>
                            @endif
                        </div>

                        <div class="flex items-center mt-4">
                            <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    name="remember"
                                    class="h-4 w-4 rounded border-slate-300 text-[#0B2545] focus:ring-[#0B2545]/20 focus:ring-offset-0 cursor-pointer"
                                />
                                <span class="ms-2.5 text-sm text-[#174A7C]">Ingat saya</span>
                            </label>
                        </div>

                        <div class="mt-6">
                            <button
                                type="submit"
                                class="w-full bg-[#0B2545] hover:bg-[#133863] text-white font-semibold text-sm py-3.5 rounded-xl transition-colors cursor-pointer"
                            >
                                Masuk
                            </button>
                        </div>
                    </form>

                    <div class="relative my-6">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-slate-200"></div>
                        </div>
                        <div class="relative flex justify-center text-xs uppercase tracking-wider">
                            <span class="px-3 bg-white text-[#174A7C]">atau</span>
                        </div>
                    </div>

                    <a
                        href="{{ route('auth.google') }}"
                        class="w-full inline-flex justify-center items-center gap-3 py-3 px-4 border border-slate-200 rounded-xl text-sm font-medium text-[#174A7C] bg-white hover:bg-slate-50 hover:border-slate-300 transition-colors"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        Masuk dengan Google
                    </a>

                    <p class="text-center text-sm text-[#174A7C] mt-6 flex flex-wrap items-center justify-center gap-2">
                        <span>Belum punya akun?</span>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">
                            Daftar sekarang
                        </a>
                    </p>
                </div>
            </section>
        </div>
    </div>
@endsection

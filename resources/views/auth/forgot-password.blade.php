@extends('layouts.app')

@section('title', 'Lupa Password — ' . config('app.name', 'FishAuction'))

@section('content')
    <div class="min-h-screen w-full bg-[#E6F0FA] flex flex-col items-center justify-center py-8 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md px-5 py-6 sm:px-6 sm:py-8 bg-white shadow-sm rounded-xl border border-gray-200">
            <div class="mb-4 text-sm text-[#174A7C]">
                {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
            </div>

            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div>
                    <label for="email" class="block font-medium text-sm text-[#174A7C]">{{ __('Email') }}</label>
                    <input id="email" class="block mt-1 w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="email" name="email" value="{{ old('email') }}" required autofocus />
                    @if ($errors->has('email'))
                        <ul class="mt-2 text-sm text-red-600 space-y-1">
                            @foreach ($errors->get('email') as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 mt-4">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm no-underline shadow-sm transition cursor-pointer">
                        &larr; Kembali ke Masuk
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-[#2FD3A0] border border-transparent rounded-md font-semibold text-xs text-[#174A7C] uppercase tracking-widest hover:bg-[#25b88a] focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        {{ __('Email Password Reset Link') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

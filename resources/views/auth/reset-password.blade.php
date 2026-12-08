@extends('layouts.app')

@section('title', 'Reset Password — ' . config('app.name', 'FishAuction'))

@section('content')
    <div class="min-h-screen w-full bg-[#E6F0FA] flex flex-col items-center justify-center py-8 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md px-5 py-6 sm:px-6 sm:py-8 bg-white shadow-sm rounded-xl border border-gray-200">
            <form method="POST" action="{{ route('password.store') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <label for="email" class="block font-medium text-sm text-[#174A7C]">{{ __('Email') }}</label>
                    <input id="email" class="block mt-1 w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" />
                    @if ($errors->has('email'))
                        <ul class="mt-2 text-sm text-red-600 space-y-1">
                            @foreach ($errors->get('email') as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="mt-4">
                    <label for="password" class="block font-medium text-sm text-[#174A7C]">{{ __('Password') }}</label>
                    <input id="password" class="block mt-1 w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="password" name="password" required autocomplete="new-password" />
                    @if ($errors->has('password'))
                        <ul class="mt-2 text-sm text-red-600 space-y-1">
                            @foreach ($errors->get('password') as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="mt-4">
                    <label for="password_confirmation" class="block font-medium text-sm text-[#174A7C]">{{ __('Confirm Password') }}</label>
                    <input id="password_confirmation" class="block mt-1 w-full border-gray-300 text-[#174A7C] focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="password" name="password_confirmation" required autocomplete="new-password" />
                    @if ($errors->has('password_confirmation'))
                        <ul class="mt-2 text-sm text-red-600 space-y-1">
                            @foreach ($errors->get('password_confirmation') as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="flex items-center justify-end mt-4">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-[#2FD3A0] border border-transparent rounded-md font-semibold text-xs text-[#174A7C] uppercase tracking-widest hover:bg-[#25b88a] focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        {{ __('Reset Password') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

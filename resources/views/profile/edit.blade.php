<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('error'))
                <div class="p-4 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="p-5 sm:p-8 bg-white shadow-sm rounded-xl border border-gray-200">
                <div class="w-full max-w-xl">
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">Kontak &amp; Alamat Pengiriman</h2>
                        <p class="mt-1 text-sm text-gray-600">Wajib dilengkapi sebelum memasang penawaran.</p>
                    </header>

                    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
                        @csrf
                        @method('patch')

                        <div>
                            <x-input-label for="no_telepon" value="Nomor HP/WhatsApp" />
                            <x-text-input id="no_telepon" name="no_telepon" type="tel" class="mt-1 block w-full" :value="old('no_telepon', $user->no_telepon)" placeholder="08123456789" autocomplete="tel" />
                            <x-input-error class="mt-2" :messages="$errors->get('no_telepon')" />
                        </div>

                        <div>
                            <x-input-label for="alamat" value="Alamat Pengiriman" />
                            <textarea id="alamat" name="alamat" rows="4" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">{{ old('alamat', $user->alamat) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('alamat')" />
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <x-primary-button class="w-full sm:w-auto justify-center">{{ __('Save') }}</x-primary-button>

                            @if (session('status') === 'profile-updated')
                                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600">{{ __('Saved.') }}</p>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <div class="p-5 sm:p-8 bg-white shadow-sm rounded-xl border border-gray-200">
                <div class="w-full max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-5 sm:p-8 bg-white shadow-sm rounded-xl border border-gray-200">
                <div class="w-full max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-5 sm:p-8 bg-white shadow-sm rounded-xl border border-gray-200">
                <div class="w-full max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

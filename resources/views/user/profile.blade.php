@extends('layouts.app')

@section('content')
    <div
        x-data="{
            editOpen: {{ $errors->has('name') ? 'true' : 'false' }},
            confirmOpen: false,
            draftName: @js(old('name', $user->name)),
            openEdit() {
                this.draftName = @js(old('name', $user->name));
                this.confirmOpen = false;
                this.editOpen = true;
            },
            closeAll() {
                this.confirmOpen = false;
                this.editOpen = false;
            },
            requestConfirm() {
                this.confirmOpen = true;
            },
            submitName() {
                this.$refs.nameUpdateForm.submit();
            }
        }"
        @keydown.escape.window="confirmOpen ? (confirmOpen = false) : (editOpen = false)"
        class="py-8 sm:py-10"
    >
        <div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('error'))
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('status') === 'name-updated')
                <div
                    x-data="{ show: true }"
                    x-show="show"
                    x-init="setTimeout(() => show = false, 3500)"
                    x-transition
                    class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium"
                >
                    Nama profil berhasil diperbarui.
                </div>
            @endif

            <section class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                <div class="h-32 sm:h-36 w-full bg-[#0B2545]"></div>

                <div class="px-6 pb-6 bg-white">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                        <div class="flex items-end gap-4 min-w-0">
                            <div class="w-24 h-24 rounded-full border-4 border-white bg-slate-200 -mt-12 shrink-0 flex items-center justify-center">
                                <svg class="w-12 h-12 text-slate-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                                </svg>
                            </div>

                            <div class="min-w-0 pb-1">
                                <h1 class="text-xl font-bold text-[#174A7C] truncate">{{ $user->name }}</h1>
                                <p class="text-sm text-[#174A7C] truncate">{{ $user->email }}</p>
                            </div>
                        </div>

                        <div class="shrink-0">
                            <button
                                type="button"
                                @click="openEdit()"
                                class="w-full sm:w-auto px-4 py-2 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#174A7C] hover:bg-slate-50 hover:border-slate-400 transition-colors"
                            >
                                Edit Profil
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <div class="w-full max-w-xl">
                    <h2 class="text-lg font-bold text-[#174A7C]">Atur Lokasi</h2>
                    <p class="mt-1 text-sm text-[#174A7C]">Lengkapi nomor telepon dan alamat pengiriman sebelum memasang penawaran.</p>

                    <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
                        @csrf
                        @method('patch')
                        <input type="hidden" name="section" value="location">

                        <div>
                            <label for="no_telepon" class="block text-sm font-medium text-[#174A7C]">Nomor Telepon</label>
                            <input
                                id="no_telepon"
                                name="no_telepon"
                                type="tel"
                                value="{{ old('no_telepon', $user->no_telepon) }}"
                                placeholder="08123456789"
                                autocomplete="tel"
                                class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm text-[#174A7C] shadow-sm focus:border-[#0B2545] focus:ring-[#0B2545]"
                            >
                            @if ($errors->has('no_telepon'))
                                <ul class="mt-2 text-sm text-red-600 space-y-1">
                                    @foreach ($errors->get('no_telepon') as $message)
                                        <li>{{ $message }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div>
                            <label for="alamat" class="block text-sm font-medium text-[#174A7C]">Alamat</label>
                            <textarea
                                id="alamat"
                                name="alamat"
                                rows="4"
                                placeholder="Masukkan alamat lengkap pengiriman"
                                class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm text-[#174A7C] shadow-sm focus:border-[#0B2545] focus:ring-[#0B2545]"
                            >{{ old('alamat', $user->alamat) }}</textarea>
                            @if ($errors->has('alamat'))
                                <ul class="mt-2 text-sm text-red-600 space-y-1">
                                    @foreach ($errors->get('alamat') as $message)
                                        <li>{{ $message }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-4">
                            <button
                                type="submit"
                                class="px-5 py-2.5 rounded-xl bg-[#0B2545] hover:bg-[#133863] text-white text-sm font-semibold transition-colors"
                            >
                                Simpan Lokasi
                            </button>

                            @if (in_array(session('status'), ['location-updated', 'profile-updated']))
                                <p
                                    x-data="{ show: true }"
                                    x-show="show"
                                    x-transition
                                    x-init="setTimeout(() => show = false, 2500)"
                                    class="text-sm font-medium text-emerald-700"
                                >
                                    Lokasi berhasil disimpan.
                                </p>
                            @endif
                        </div>
                    </form>
                </div>
            </section>

            <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <div class="w-full max-w-xl">
                    <h2 class="text-lg font-bold text-[#174A7C]">Ubah Password</h2>
                    <p class="mt-1 text-sm text-[#174A7C]">Perbarui password secara berkala untuk menjaga keamanan akun Anda.</p>

                    <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-5">
                        @csrf
                        @method('put')

                        <div>
                            <label for="update_password_current_password" class="block text-sm font-medium text-[#174A7C]">Password Saat Ini</label>
                            <input
                                id="update_password_current_password"
                                name="current_password"
                                type="password"
                                autocomplete="current-password"
                                class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm text-[#174A7C] shadow-sm focus:border-[#0B2545] focus:ring-[#0B2545]"
                            >
                            @if ($errors->updatePassword->has('current_password'))
                                <ul class="mt-2 text-sm text-red-600 space-y-1">
                                    @foreach ($errors->updatePassword->get('current_password') as $message)
                                        <li>{{ $message }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div>
                            <label for="update_password_password" class="block text-sm font-medium text-[#174A7C]">Password Baru</label>
                            <input
                                id="update_password_password"
                                name="password"
                                type="password"
                                autocomplete="new-password"
                                class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm text-[#174A7C] shadow-sm focus:border-[#0B2545] focus:ring-[#0B2545]"
                            >
                            @if ($errors->updatePassword->has('password'))
                                <ul class="mt-2 text-sm text-red-600 space-y-1">
                                    @foreach ($errors->updatePassword->get('password') as $message)
                                        <li>{{ $message }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div>
                            <label for="update_password_password_confirmation" class="block text-sm font-medium text-[#174A7C]">Konfirmasi Password Baru</label>
                            <input
                                id="update_password_password_confirmation"
                                name="password_confirmation"
                                type="password"
                                autocomplete="new-password"
                                class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm text-[#174A7C] shadow-sm focus:border-[#0B2545] focus:ring-[#0B2545]"
                            >
                            @if ($errors->updatePassword->has('password_confirmation'))
                                <ul class="mt-2 text-sm text-red-600 space-y-1">
                                    @foreach ($errors->updatePassword->get('password_confirmation') as $message)
                                        <li>{{ $message }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-4">
                            <button
                                type="submit"
                                class="px-5 py-2.5 rounded-xl bg-[#0B2545] hover:bg-[#133863] text-white text-sm font-semibold transition-colors"
                            >
                                Simpan Password
                            </button>

                            @if (session('status') === 'password-updated')
                                <p
                                    x-data="{ show: true }"
                                    x-show="show"
                                    x-transition
                                    x-init="setTimeout(() => show = false, 2500)"
                                    class="text-sm font-medium text-emerald-700"
                                >
                                    Password berhasil diperbarui.
                                </p>
                            @endif
                        </div>
                    </form>
                </div>
            </section>
        </div>

        <div
            x-show="editOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="edit-profile-title"
        >
            <div @click="closeAll()" class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

            <div class="relative z-10 w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-xl p-6">
                <h2 id="edit-profile-title" class="text-lg font-bold text-[#174A7C]">Edit Profil</h2>
                <p class="mt-1 text-sm text-[#174A7C]">Anda hanya dapat mengubah nama akun. Email tidak dapat diubah.</p>

                <form x-ref="nameUpdateForm" method="POST" action="{{ route('profile.update') }}" @submit.prevent="requestConfirm()" class="mt-5 space-y-4">
                    @csrf
                    @method('patch')
                    <input type="hidden" name="section" value="name">

                    <div>
                        <label for="edit_name" class="block text-sm font-medium text-[#174A7C]">Nama</label>
                        <input
                            id="edit_name"
                            name="name"
                            type="text"
                            x-model="draftName"
                            required
                            class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm text-[#174A7C] shadow-sm focus:border-[#0B2545] focus:ring-[#0B2545]"
                        >
                        @if ($errors->has('name'))
                            <ul class="mt-2 text-sm text-red-600 space-y-1">
                                @foreach ($errors->get('name') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div>
                        <label for="edit_email" class="block text-sm font-medium text-[#174A7C]">Email</label>
                        <input
                            id="edit_email"
                            type="email"
                            value="{{ $user->email }}"
                            readonly
                            disabled
                            class="mt-1.5 block w-full rounded-xl border-slate-200 bg-slate-100 text-sm text-slate-500 cursor-not-allowed"
                        >
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-2.5">
                        <button
                            type="button"
                            @click="closeAll()"
                            class="px-4 py-2 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#174A7C] hover:bg-slate-50 transition-colors"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-5 py-2 rounded-xl bg-[#0B2545] hover:bg-[#133863] text-white text-sm font-semibold transition-colors"
                        >
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div
            x-show="confirmOpen"
            x-cloak
            class="fixed inset-0 z-[60] flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="confirm-name-title"
        >
            <div @click="confirmOpen = false" class="fixed inset-0 bg-slate-900/60 transition-opacity"></div>

            <div class="relative z-10 w-full max-w-sm bg-white rounded-2xl border border-slate-200 shadow-xl p-6">
                <h3 id="confirm-name-title" class="text-base font-bold text-[#174A7C]">Konfirmasi Perubahan</h3>
                <p class="mt-2 text-sm text-[#174A7C]">Apakah Anda yakin ingin melanjutkan perubahan nama?</p>

                <div class="mt-6 flex items-center justify-end gap-2.5">
                    <button
                        type="button"
                        @click="confirmOpen = false"
                        class="px-4 py-2 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-[#174A7C] hover:bg-slate-50 transition-colors"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        @click="submitName()"
                        class="px-5 py-2 rounded-xl bg-[#0B2545] hover:bg-[#133863] text-white text-sm font-semibold transition-colors"
                    >
                        Lanjutkan
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@php
    $isAdmin = Auth::user()->role === 'admin';
    $dashUrl = $isAdmin ? route('admin.dashboard') : route('dashboard');
@endphp
<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 sticky top-0 z-20">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 gap-4">
            <div class="flex items-center min-w-0">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center">
                        <x-application-logo />
                    </a>
                </div>

                <div class="hidden md:flex md:items-center md:space-x-6 lg:space-x-8 md:ms-8 lg:ms-10 h-16">
                    @if ($isAdmin)
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="whitespace-nowrap">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.fish.index')" :active="request()->routeIs('admin.fish.*')" class="whitespace-nowrap">Kelola Ikan</x-nav-link>
                        <x-nav-link :href="route('admin.auctions.index')" :active="request()->routeIs('admin.auctions.*')" class="whitespace-nowrap">Kelola Lelang</x-nav-link>
                        <x-nav-link :href="route('admin.transactions.index')" :active="request()->routeIs('admin.transactions.*')" class="whitespace-nowrap">Transaksi</x-nav-link>
                        <x-nav-link :href="route('admin.laporan.index')" :active="request()->routeIs('admin.laporan.*')" class="whitespace-nowrap">Laporan</x-nav-link>
                    @else
                        <x-nav-link :href="route('home')" :active="request()->routeIs('home')" class="whitespace-nowrap">Katalog Lelang</x-nav-link>
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="whitespace-nowrap">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link :href="route('lelang.riwayat')" :active="request()->routeIs('lelang.riwayat')" class="whitespace-nowrap">Riwayat Lelang</x-nav-link>
                        <x-nav-link :href="route('transaksi.index')" :active="request()->routeIs('transaksi.*')" class="whitespace-nowrap">Transaksi Saya</x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden md:flex md:items-center md:ms-4 shrink-0">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-1.5 px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-lg text-gray-600 bg-white hover:text-indigo-600 hover:bg-gray-50 focus:outline-none transition ease-in-out duration-150">
                            <span class="max-w-[160px] truncate">{{ Auth::user()->name }}</span>

                            <svg class="fill-current h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @if ($isAdmin)
                            <x-dropdown-link :href="route('home')">
                                Lihat Beranda
                            </x-dropdown-link>
                        @endif

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="flex items-center md:hidden shrink-0">
                <button type="button" @click="open = ! open" aria-label="Toggle menu" class="inline-flex items-center justify-center p-2.5 rounded-lg text-gray-600 hover:text-indigo-600 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-indigo-600 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden border-t border-gray-200 bg-white">
        <div class="pt-2 pb-3 space-y-1">
            @if ($isAdmin)
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="py-2.5">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.fish.index')" :active="request()->routeIs('admin.fish.*')" class="py-2.5">
                    Kelola Ikan
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.auctions.index')" :active="request()->routeIs('admin.auctions.*')" class="py-2.5">
                    Kelola Lelang
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.transactions.index')" :active="request()->routeIs('admin.transactions.*')" class="py-2.5">
                    Transaksi
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.laporan.index')" :active="request()->routeIs('admin.laporan.*')" class="py-2.5">
                    Laporan
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')" class="py-2.5">
                    Lihat Beranda
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')" class="py-2.5">
                    Katalog Lelang
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="py-2.5">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('lelang.riwayat')" :active="request()->routeIs('lelang.riwayat')" class="py-2.5">
                    Riwayat Lelang
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('transaksi.index')" :active="request()->routeIs('transaksi.*')" class="py-2.5">
                    Transaksi Saya
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-3 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800 truncate">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500 truncate">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="py-2.5">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')" class="py-2.5"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

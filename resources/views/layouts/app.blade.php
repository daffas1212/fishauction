<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="overflow-y-scroll overflow-x-hidden m-0 p-0 w-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'FishAuction'))</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .bg-\[\#E6F0FA\] { background-color: #E6F0FA; }
            .text-\[\#174A7C\] { color: #174A7C; }
            .border-\[\#174A7C\]\/15 { border-color: rgb(23 74 124 / 0.15); }
            .bg-\[\#2FD3A0\] { background-color: #2FD3A0; }
            .hover\:bg-\[\#25b88a\]:hover { background-color: #25b88a; }
            .no-underline { text-decoration-line: none; }
            .nav-pill-item,
            .nav-pill-item:hover,
            .nav-pill-item.is-active {
                color: #174A7C;
            }
        </style>
        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-[#E6F0FA] text-[#174A7C] overflow-x-hidden m-0 p-0 w-full">
        <div class="min-h-screen w-full flex flex-col bg-[#E6F0FA] overflow-x-hidden">
            @if(!request()->routeIs('login', 'register', 'password.*'))
                @php
                    $authUser = Auth::user();
                    $isAuth = Auth::check() && $authUser !== null;
                    $isAdmin = $isAuth && $authUser->role === 'admin';
                    $roleKey = $isAdmin ? 'admin' : ($isAuth ? 'user' : 'guest');
                    $isHome = request()->routeIs('home');

                    if ($roleKey === 'admin') {
                        $navItems = [
                            [
                                'label' => 'Dashboard',
                                'href' => route('admin.dashboard'),
                                'active' => request()->routeIs('admin.dashboard'),
                                'anchor' => null,
                            ],
                            [
                                'label' => 'Kelola Ikan',
                                'href' => route('admin.fish.index'),
                                'active' => request()->routeIs('admin.fish.*'),
                                'anchor' => null,
                            ],
                            [
                                'label' => 'Kelola Lelang',
                                'href' => route('admin.auctions.index'),
                                'active' => request()->routeIs('admin.auctions.*', 'lelang.show'),
                                'anchor' => null,
                            ],
                            [
                                'label' => 'Transaksi',
                                'href' => route('admin.transactions.index'),
                                'active' => request()->routeIs('admin.transactions.*'),
                                'anchor' => null,
                            ],
                            [
                                'label' => 'Laporan',
                                'href' => route('admin.laporan.index'),
                                'active' => request()->routeIs('admin.laporan.*'),
                                'anchor' => null,
                            ],
                        ];
                    } elseif ($roleKey === 'user') {
                        $navItems = [
                            [
                                'label' => 'Katalog',
                                'href' => route('home'),
                                'active' => request()->routeIs('home', 'lelang.show'),
                                'anchor' => null,
                            ],
                            [
                                'label' => 'Riwayat Bid',
                                'href' => route('lelang.riwayat'),
                                'active' => request()->routeIs('lelang.riwayat'),
                                'anchor' => null,
                            ],
                            [
                                'label' => 'Transaksi',
                                'href' => route('transaksi.index'),
                                'active' => request()->routeIs('transaksi.*'),
                                'anchor' => null,
                            ],
                        ];
                    } else {
                        $navItems = [
                            [
                                'label' => 'Katalog',
                                'href' => $isHome ? '#katalog' : route('home'),
                                'active' => request()->routeIs('home', 'lelang.show'),
                                'anchor' => 'katalog',
                            ],
                            [
                                'label' => 'Aturan Lelang',
                                'href' => $isHome ? '#aturan-lelang' : route('home').'#aturan-lelang',
                                'active' => false,
                                'anchor' => 'aturan-lelang',
                            ],
                        ];
                    }

                    $initialActiveIndex = -1;
                    foreach ($navItems as $idx => $item) {
                        if ($item['active']) {
                            $initialActiveIndex = $idx;
                            break;
                        }
                    }
                @endphp

                <header class="w-full bg-[#0B2545] text-white border-b border-white/10">
                    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex flex-wrap items-center justify-between gap-2 sm:gap-3 pt-[4.25rem] pb-3.5 md:py-0 md:h-[4.5rem]">
                            <div class="shrink-0 pointer-events-none select-none cursor-default">
                                <span class="inline-flex items-center gap-2 text-white text-base sm:text-xl font-bold tracking-tight whitespace-nowrap pointer-events-none select-none cursor-default">
                                    <svg class="w-6 h-5 shrink-0" viewBox="0 0 28 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M26.5 10C23.5 5 18 2.5 12.2 3.2C8.8 3.6 5.8 5.4 3.8 7.6L1 4.8V15.2L3.8 12.4C5.8 14.6 8.8 16.4 12.2 16.8C18 17.5 23.5 15 26.5 10ZM20.5 7.35C19.7544 7.35 19.15 7.95442 19.15 8.7C19.15 9.44558 19.7544 10.05 20.5 10.05C21.2456 10.05 21.85 9.44558 21.85 8.7C21.85 7.95442 21.2456 7.35 20.5 7.35Z" fill="currentColor"/>
                                    </svg>
                                    <span>FishAuction</span>
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center justify-end gap-2 sm:gap-3 shrink-0">
                                @if ($roleKey === 'guest')
                                    <a
                                        href="{{ route('login') }}"
                                        class="inline-flex items-center justify-center px-4 py-1.5 rounded-full bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm transition cursor-pointer whitespace-nowrap shrink-0"
                                    >
                                        Masuk
                                    </a>
                                    <a
                                        href="{{ route('register') }}"
                                        class="inline-flex items-center justify-center px-4 py-1.5 rounded-full bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm transition cursor-pointer whitespace-nowrap shrink-0"
                                    >
                                        Daftar
                                    </a>
                                @elseif ($roleKey === 'user')
                                    <a
                                        href="{{ route('profile.edit') }}"
                                        aria-label="Profil"
                                        title="Profil"
                                        class="inline-flex items-center justify-center w-9 h-9 rounded-full text-white transition-colors shrink-0 {{ request()->routeIs('profile.*') ? 'bg-white/20 ring-1 ring-white/50' : 'hover:bg-white/15' }}"
                                    >
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}" class="inline shrink-0">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center px-4 py-1.5 rounded-full bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm transition cursor-pointer whitespace-nowrap"
                                        >
                                            Logout
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('logout') }}" class="inline shrink-0">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center px-4 py-1.5 rounded-full bg-[#2FD3A0] hover:bg-[#25b88a] text-[#174A7C] font-semibold text-sm transition cursor-pointer whitespace-nowrap"
                                        >
                                            Logout
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </header>

                <nav
                    aria-label="Navigasi Utama"
                    x-data="fishPillNav({ initialIndex: {{ $initialActiveIndex }}, role: '{{ $roleKey }}', isHome: {{ $isHome ? 'true' : 'false' }} })"
                    @load.window="updateIndicator(false)"
                    @visibilitychange.window="if (!document.hidden) updateIndicator(false)"
                    :class="pillFaded ? 'opacity-[0.65]' : 'opacity-100'"
                    class="fixed top-4 left-1/2 -translate-x-1/2 z-50 max-w-[calc(100vw-1.5rem)] transition-opacity duration-300"
                >
                    <div class="max-w-full overflow-x-auto no-scrollbar rounded-full shadow-md ring-1 ring-black/10">
                        <div
                            x-ref="pillTrack"
                            class="bg-white rounded-full p-1 sm:p-1.5 inline-flex items-center relative whitespace-nowrap"
                        >
                            <span
                                id="nav-pill-indicator"
                                x-ref="indicator"
                                aria-hidden="true"
                                class="absolute top-1 bottom-1 sm:top-1.5 sm:bottom-1.5 left-0 bg-[#E6F0FA] rounded-full pointer-events-none z-0"
                                :class="{ 'is-animated': animateIndicator }"
                                :style="indicatorStyle"
                            ></span>

                            @foreach ($navItems as $idx => $item)
                                <a
                                    href="{{ $item['href'] }}"
                                    data-tab-index="{{ $idx }}"
                                    @click="selectTab({{ $idx }}, $event, {{ $item['anchor'] ? '\''.$item['anchor'].'\'' : 'null' }})"
                                    :class="activeIndex === {{ $idx }} ? (indicatorVisible ? 'is-active font-semibold text-[#174A7C]' : 'bg-[#E6F0FA] text-[#174A7C] font-semibold rounded-full is-active') : ''"
                                    class="nav-pill-item text-[#174A7C] relative z-10 inline-flex items-center justify-center whitespace-nowrap shrink-0 px-3 sm:px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-colors duration-300 select-none"
                                >
                                    {{ $item['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </nav>
            @endif

            @hasSection('header')
                <header class="bg-[#E6F0FA] text-[#174A7C] border-b border-[#174A7C]/15">
                    <div class="w-full max-w-7xl mx-auto py-6 sm:py-8 px-4 sm:px-6 lg:px-8">
                        @yield('header')
                    </div>
                </header>
            @endif

            <main class="flex-1 w-full min-w-0">
                @yield('content')
            </main>

            @if(!request()->routeIs('login', 'register', 'password.*'))
                <footer class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm text-[#174A7C] py-8">
                    &copy; {{ date('Y') }} FishAuction
                </footer>
            @endif
        </div>
        @stack('scripts')
    </body>
</html>

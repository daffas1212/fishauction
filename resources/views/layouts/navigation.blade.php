@php
    $isAuth = Auth::check();
    $isAdmin = $isAuth && Auth::user()->role === 'admin';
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
                'active' => request()->routeIs('admin.auctions.*'),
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
        <div class="flex items-center justify-between gap-3 pt-[4.25rem] pb-3.5 md:py-0 md:h-[4.5rem]">
            <div class="shrink-0 pointer-events-none select-none cursor-default">
                <x-application-logo class="text-white text-base sm:text-xl" />
            </div>

            <div class="flex items-center justify-end gap-2 shrink-0">
                @if ($roleKey === 'guest')
                    <a
                        href="{{ route('login') }}"
                        class="px-3 py-1.5 rounded-full text-xs sm:text-sm font-medium text-white/90 hover:text-white transition-colors whitespace-nowrap shrink-0"
                    >
                        Masuk
                    </a>
                    <a
                        href="{{ route('register') }}"
                        class="px-3.5 sm:px-4 py-1.5 rounded-full bg-white text-[#0B2545] hover:bg-slate-100 text-xs sm:text-sm font-semibold transition-colors whitespace-nowrap shrink-0"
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
                            class="px-3 sm:px-3.5 py-1.5 rounded-full border border-white/25 text-xs sm:text-sm font-medium text-white hover:bg-white/10 transition-colors whitespace-nowrap"
                        >
                            Logout
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('logout') }}" class="inline shrink-0">
                        @csrf
                        <button
                            type="submit"
                            class="px-3 sm:px-3.5 py-1.5 rounded-full border border-white/25 text-xs sm:text-sm font-medium text-white hover:bg-white/10 transition-colors whitespace-nowrap"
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
                class="absolute top-1 bottom-1 sm:top-1.5 sm:bottom-1.5 left-0 bg-black rounded-full pointer-events-none z-0"
                :class="{ 'is-animated': animateIndicator }"
                :style="indicatorStyle"
            ></span>

            @foreach ($navItems as $idx => $item)
                <a
                    href="{{ $item['href'] }}"
                    data-tab-index="{{ $idx }}"
                    @click="selectTab({{ $idx }}, $event, {{ $item['anchor'] ? '\''.$item['anchor'].'\'' : 'null' }})"
                    :class="{ 'is-active': activeIndex === {{ $idx }} && indicatorVisible }"
                    class="nav-pill-item relative z-10 inline-flex items-center justify-center whitespace-nowrap shrink-0 px-3 sm:px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition-colors duration-300 select-none"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    </div>
</nav>

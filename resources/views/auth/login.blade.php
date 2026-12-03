<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Masuk — {{ config('app.name', 'FishAuction') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            [x-cloak] {
                display: none !important;
            }

            @keyframes waterRise {
                0% {
                    transform: translate3d(0, 38%, 0);
                    opacity: 0;
                }
                100% {
                    transform: translate3d(0, 0, 0);
                    opacity: 1;
                }
            }

            @keyframes waveDrift {
                0% {
                    transform: translate3d(0, 0, 0);
                }
                100% {
                    transform: translate3d(-50%, 0, 0);
                }
            }

            @keyframes waveDriftReverse {
                0% {
                    transform: translate3d(-50%, 0, 0);
                }
                100% {
                    transform: translate3d(0, 0, 0);
                }
            }

            @keyframes fishSwim {
                0%, 100% {
                    transform: translate3d(0, 0, 0) rotate(-6deg);
                }
                50% {
                    transform: translate3d(5px, -8px, 0) rotate(-4deg);
                }
            }

            @keyframes tailSway {
                0%, 100% {
                    transform: rotate(0deg) scaleX(1);
                }
                50% {
                    transform: rotate(3.8deg) scaleX(0.96);
                }
            }

            @keyframes finFlutter {
                0%, 100% {
                    transform: rotate(0deg);
                }
                50% {
                    transform: rotate(-5.5deg);
                }
            }

            @keyframes rippleGlide {
                0%, 100% {
                    transform: translate3d(0, 0, 0);
                    opacity: 0.28;
                }
                50% {
                    transform: translate3d(-14px, 2px, 0);
                    opacity: 0.5;
                }
            }

            @keyframes bubbleRise {
                0% {
                    transform: translate3d(0, 14px, 0) scale(0.85);
                    opacity: 0;
                }
                25% {
                    opacity: 0.45;
                }
                80% {
                    opacity: 0.35;
                }
                100% {
                    transform: translate3d(-5px, -38px, 0) scale(1.05);
                    opacity: 0;
                }
            }

            .fa-water-rise {
                animation: waterRise 1.3s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            }

            .fa-wave-back {
                animation: waveDrift 18s linear infinite;
            }

            .fa-wave-front {
                animation: waveDriftReverse 13s linear infinite;
            }

            .fa-fish-swim {
                animation: fishSwim 6.5s ease-in-out infinite;
                will-change: transform;
            }

            .fa-tail-sway {
                transform-box: fill-box;
                transform-origin: 96% 50%;
                animation: tailSway 3.4s ease-in-out infinite;
            }

            .fa-fin-flutter {
                transform-box: fill-box;
                transform-origin: 85% 15%;
                animation: finFlutter 3.4s ease-in-out infinite;
            }

            .fa-ripple-1 {
                animation: rippleGlide 7.5s ease-in-out infinite;
            }

            .fa-ripple-2 {
                animation: rippleGlide 9.5s ease-in-out -3s infinite;
            }

            .fa-bubble-1 {
                animation: bubbleRise 6.2s ease-in-out infinite;
            }

            .fa-bubble-2 {
                animation: bubbleRise 7.8s ease-in-out -2.4s infinite;
            }

            .fa-bubble-3 {
                animation: bubbleRise 5.4s ease-in-out -4.1s infinite;
            }

            @media (prefers-reduced-motion: reduce) {
                .fa-water-rise,
                .fa-wave-back,
                .fa-wave-front,
                .fa-fish-swim,
                .fa-tail-sway,
                .fa-fin-flutter,
                .fa-ripple-1,
                .fa-ripple-2,
                .fa-bubble-1,
                .fa-bubble-2,
                .fa-bubble-3 {
                    animation: none !important;
                }
            }
        </style>
    </head>
    <body class="font-sans text-slate-900 antialiased bg-[#F4F6F8]">
        <div class="min-h-[100dvh] w-full overflow-x-hidden bg-[#F4F6F8] flex items-center justify-center p-0 md:p-6">
            <main class="w-full max-w-5xl bg-white md:rounded-3xl md:border md:border-slate-200/90 md:shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12 min-h-[100dvh] md:min-h-[580px]">

                <!-- Panel Visual Biru Solid + Animasi Air & Ikan Realis (Atas di HP, Kanan di Laptop) -->
                <section aria-label="FishAuction Visual" class="order-first md:order-last md:col-span-5 relative overflow-hidden bg-[#0B2545] flex flex-col justify-between min-h-[260px] sm:min-h-[290px] md:min-h-full select-none">

                    <!-- Tipografi Identitas (di atas area air/ikan) -->
                    <div class="relative z-20 px-6 pt-7 pb-4 md:px-9 md:pt-10">
                        <a href="{{ route('home') }}" class="inline-block group focus:outline-none">
                            <span class="block text-xl sm:text-2xl font-bold tracking-tight text-white">
                                FishAuction
                            </span>
                            <span class="block text-[11px] sm:text-xs font-medium tracking-[0.2em] uppercase text-white/75 mt-1">
                                Curated Aquatic Auction
                            </span>
                        </a>
                        <div class="w-8 h-[2px] bg-white/25 mt-4 rounded-full"></div>
                    </div>

                    <!-- Lapisan Air & Ikan Realis Menyatu (pointer-events-none) -->
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-[76%] md:h-[74%] fa-water-rise overflow-hidden" aria-hidden="true">

                        <!-- Layer Gelombang 1 (Belakang - Solid #133863) -->
                        <div class="absolute inset-x-0 top-0 bottom-0 overflow-hidden">
                            <div class="fa-wave-back flex w-[200%] h-full">
                                <svg class="w-1/2 h-full block shrink-0" viewBox="0 0 720 420" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill="#133863" d="M0,56 C120,24 240,86 360,56 C480,24 600,86 720,56 L720,420 L0,420 Z" />
                                </svg>
                                <svg class="w-1/2 h-full block shrink-0" viewBox="0 0 720 420" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill="#133863" d="M0,56 C120,24 240,86 360,56 C480,24 600,86 720,56 L720,420 L0,420 Z" />
                                </svg>
                            </div>
                        </div>

                        <!-- Riak Arus Halus & Gelembung Mikro di Dalam Kedalaman Air -->
                        <svg class="absolute inset-0 w-full h-full z-[4]" viewBox="0 0 420 340" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                            <g class="fa-ripple-1" fill="none" stroke="#3A71AC" stroke-width="1" stroke-linecap="round">
                                <path d="M40 128 Q105 120 168 128" opacity="0.35" />
                                <path d="M235 98 Q295 92 355 98" opacity="0.28" />
                            </g>
                            <g class="fa-ripple-2" fill="none" stroke="#4D85BF" stroke-width="1" stroke-linecap="round">
                                <path d="M85 245 Q155 237 225 245" opacity="0.26" />
                                <path d="M250 220 Q315 213 385 220" opacity="0.24" />
                            </g>
                            <circle class="fa-bubble-1" cx="332" cy="148" r="2.2" fill="#8AB8E6" opacity="0.35" />
                            <circle class="fa-bubble-2" cx="344" cy="170" r="1.4" fill="#A9CCF0" opacity="0.3" />
                            <circle class="fa-bubble-3" cx="318" cy="162" r="1.1" fill="#8AB8E6" opacity="0.3" />
                        </svg>

                        <!-- Representasi Realis Digital: Ikan Hias Kohaku Koi Berenang di Dalam Air -->
                        <div class="absolute inset-x-0 bottom-6 sm:bottom-7 md:bottom-12 z-[6] flex items-center justify-center px-4 md:px-5">
                            <svg class="w-full max-w-[270px] sm:max-w-[300px] md:max-w-[350px] h-auto fa-fish-swim overflow-visible" viewBox="0 0 420 220" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <!-- Siluet Anatomi Tubuh Koi -->
                                    <clipPath id="koiBodyClip">
                                        <path d="M358,107 C344,91 322,78 292,70 C258,61 215,64 176,77 C146,87 123,98 106,104 L106,122 C125,127 151,136 184,141 C226,147 272,144 309,134 C333,128 349,121 356,115 C359,112 360,109 358,107 Z" />
                                    </clipPath>

                                    <!-- Gradasi Tubuh Shiroji (Putih Mutiara ke Bayangan Air Biru di Perut) -->
                                    <linearGradient id="koiShiroji" x1="220" y1="62" x2="220" y2="148" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#FBF8F2" />
                                        <stop offset="38%" stop-color="#F1EFEA" />
                                        <stop offset="68%" stop-color="#C8D6E6" />
                                        <stop offset="88%" stop-color="#6B8FB5" />
                                        <stop offset="100%" stop-color="#28507D" />
                                    </linearGradient>

                                    <!-- Gradasi Corak Beni (Vermilion-Coral Terkurasi) -->
                                    <linearGradient id="koiBeniPrimary" x1="250" y1="62" x2="250" y2="132" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#F2764E" />
                                        <stop offset="32%" stop-color="#DF4D2B" />
                                        <stop offset="78%" stop-color="#B73219" />
                                        <stop offset="100%" stop-color="#6D2735" />
                                    </linearGradient>

                                    <linearGradient id="koiBeniSecondary" x1="160" y1="74" x2="160" y2="128" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#EB6A44" />
                                        <stop offset="45%" stop-color="#D44324" />
                                        <stop offset="100%" stop-color="#752C3B" />
                                    </linearGradient>

                                    <!-- Gradasi Sirip Ekor Translusen Menyatu dengan Air -->
                                    <linearGradient id="koiTailGrad" x1="110" y1="112" x2="28" y2="112" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#EAE8E3" stop-opacity="0.94" />
                                        <stop offset="38%" stop-color="#D7E0EC" stop-opacity="0.82" />
                                        <stop offset="76%" stop-color="#6F95BF" stop-opacity="0.54" />
                                        <stop offset="100%" stop-color="#224E80" stop-opacity="0.22" />
                                    </linearGradient>

                                    <!-- Gradasi Sirip Punggung (Dorsal) -->
                                    <linearGradient id="koiDorsalGrad" x1="215" y1="74" x2="205" y2="32" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#E8E4DC" stop-opacity="0.92" />
                                        <stop offset="50%" stop-color="#C8D7E8" stop-opacity="0.72" />
                                        <stop offset="100%" stop-color="#4A77A8" stop-opacity="0.3" />
                                    </linearGradient>

                                    <!-- Gradasi Sirip Dada (Pectoral) -->
                                    <linearGradient id="koiPectoralGrad" x1="296" y1="124" x2="236" y2="174" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#F5F3EE" stop-opacity="0.95" />
                                        <stop offset="48%" stop-color="#DCE5F0" stop-opacity="0.82" />
                                        <stop offset="82%" stop-color="#7DA2C9" stop-opacity="0.5" />
                                        <stop offset="100%" stop-color="#2A588B" stop-opacity="0.22" />
                                    </linearGradient>

                                    <!-- Sirip Belakang (Lebih Gelap / Teredam Air) -->
                                    <linearGradient id="koiBackFinGrad" x1="275" y1="130" x2="242" y2="168" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#7F9EC0" stop-opacity="0.65" />
                                        <stop offset="100%" stop-color="#1E4674" stop-opacity="0.25" />
                                    </linearGradient>

                                    <!-- Kilau Permukaan Air di Punggung Ikan -->
                                    <linearGradient id="koiDorsalSheen" x1="240" y1="64" x2="240" y2="96" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.42" />
                                        <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0" />
                                    </linearGradient>

                                    <!-- Bayangan Kedalaman Bawah Perut -->
                                    <linearGradient id="koiWaterDepthTint" x1="220" y1="108" x2="220" y2="146" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#0E2E54" stop-opacity="0" />
                                        <stop offset="65%" stop-color="#0E2E54" stop-opacity="0.24" />
                                        <stop offset="100%" stop-color="#0B2545" stop-opacity="0.58" />
                                    </linearGradient>

                                    <!-- Pola Sisik Halus -->
                                    <pattern id="koiScales" x="0" y="0" width="16" height="14" patternUnits="userSpaceOnUse">
                                        <path d="M0,7 C4,2 10,2 14,7 C10,12 4,12 0,7" fill="none" stroke="#183A61" stroke-width="0.65" opacity="0.16" />
                                        <path d="M8,0 C12,-5 18,-5 22,0 C18,5 12,5 8,0" fill="none" stroke="#183A61" stroke-width="0.65" opacity="0.14" />
                                        <path d="M8,14 C12,9 18,9 22,14" fill="none" stroke="#FFFFFF" stroke-width="0.5" opacity="0.14" />
                                    </pattern>
                                </defs>

                                <!-- Bayangan Lembut di Dalam Air di Bawah Ikan -->
                                <ellipse cx="222" cy="178" rx="116" ry="12" fill="#081C36" opacity="0.34" />

                                <!-- Sirip Pectoral Sisi Jauh (Belakang Tubuh) -->
                                <path d="M294,132 C282,148 266,162 250,164 C246,164 247,156 254,148 C263,139 276,133 294,132 Z" fill="url(#koiBackFinGrad)" />

                                <!-- Sirip Perut (Pelvic) -->
                                <path d="M225,138 C210,151 196,162 184,163 C179,163 181,154 189,147 C198,140 210,136 225,138 Z" fill="url(#koiPectoralGrad)" opacity="0.82" />
                                <g stroke="#FFFFFF" stroke-width="0.55" opacity="0.28" stroke-linecap="round">
                                    <path d="M219,140 Q204,151 189,159" />
                                    <path d="M213,140 Q199,149 185,155" />
                                </g>

                                <!-- Sirip Anal -->
                                <path d="M155,133 C143,143 132,150 123,149 C120,148 123,140 130,135 C137,130 146,129 155,133 Z" fill="url(#koiBackFinGrad)" opacity="0.9" />

                                <!-- Sirip Punggung (Dorsal) -->
                                <path d="M254,67 C244,48 228,36 212,37 C194,39 178,51 163,68 C178,74 218,74 254,67 Z" fill="url(#koiDorsalGrad)" />
                                <g stroke="#E9F2FC" stroke-width="0.65" opacity="0.34" stroke-linecap="round">
                                    <path d="M244,67 Q234,50 222,40" />
                                    <path d="M233,67 Q222,50 210,39" />
                                    <path d="M221,68 Q210,52 198,42" />
                                    <path d="M209,69 Q198,55 186,47" />
                                    <path d="M197,71 Q186,59 175,54" />
                                    <path d="M185,73 Q176,64 168,62" />
                                </g>

                                <!-- Sirip Ekor (Caudal Veil Tail dengan Animasi Halus) -->
                                <g class="fa-tail-sway">
                                    <path d="M110,104 C90,92 66,68 41,58 C32,54 27,60 32,70 C40,86 55,99 66,112 C54,125 40,141 33,157 C29,166 34,172 44,167 C68,155 91,134 110,122 Z" fill="url(#koiTailGrad)" />
                                    <!-- Aksen Merah Lembut di Pangkal Ekor -->
                                    <path d="M108,106 C94,102 82,95 72,89 C82,101 84,119 73,134 C84,127 95,123 108,120 Z" fill="#D84A29" opacity="0.22" />
                                    <!-- Jari-Jari Sirip Ekor Realis -->
                                    <g stroke="#F0F6FC" stroke-width="0.65" opacity="0.36" stroke-linecap="round">
                                        <path d="M106,106 Q75,85 40,63" />
                                        <path d="M105,108 Q76,92 43,74" />
                                        <path d="M104,110 Q78,99 50,88" />
                                        <path d="M104,112 Q81,106 59,102" />
                                        <path d="M104,114 Q81,115 62,115" />
                                        <path d="M104,116 Q79,124 53,131" />
                                        <path d="M105,118 Q76,133 44,147" />
                                        <path d="M106,120 Q75,141 42,160" />
                                    </g>
                                </g>

                                <!-- Tubuh Utama Koi (Clipped Anatomi + Corak Sandan Kohaku + Sisik + Shading Air) -->
                                <g clip-path="url(#koiBodyClip)">
                                    <!-- Dasar Putih Mutiara Shiroji -->
                                    <rect x="102" y="60" width="262" height="92" fill="url(#koiShiroji)" />

                                    <!-- Corak Beni 1: Kepala & Bahu (Tancho-Shoulder Saddle) -->
                                    <path d="M350,86 C336,74 316,66 294,66 C272,66 254,75 247,91 C242,102 248,114 262,115 C279,116 293,107 308,108 C323,109 336,115 349,106 C356,101 356,92 350,86 Z" fill="url(#koiBeniPrimary)" />

                                    <!-- Corak Beni 2: Pelana Tengah Punggung -->
                                    <path d="M236,64 C214,62 192,68 176,78 C166,85 162,99 170,111 C179,124 198,124 214,116 C228,109 238,97 241,82 C243,73 241,66 236,64 Z" fill="url(#koiBeniPrimary)" />

                                    <!-- Corak Beni 3: Aksen Ekor (Odome) -->
                                    <path d="M156,82 C143,86 131,94 126,105 C122,114 128,122 138,121 C148,120 157,111 161,100 C164,92 162,84 156,82 Z" fill="url(#koiBeniSecondary)" />

                                    <!-- Tekstur Sisik Halus di Sepanjang Tubuh (Kecuali Kepala) -->
                                    <rect x="108" y="64" width="194" height="82" fill="url(#koiScales)" />

                                    <!-- Garis Lateral Anatomi Halus -->
                                    <path d="M298,106 C252,112 196,112 114,113" stroke="#183A61" stroke-width="0.9" opacity="0.16" stroke-linecap="round" />

                                    <!-- Tutup Insang (Operculum) -->
                                    <path d="M306,82 C297,94 295,112 303,128" stroke="#1D4168" stroke-width="1.35" opacity="0.28" stroke-linecap="round" />
                                    <path d="M308,84 C300,96 298,112 305,126" stroke="#FFFFFF" stroke-width="0.8" opacity="0.32" stroke-linecap="round" />
                                    <path d="M316,89 C310,99 309,111 314,122" stroke="#1D4168" stroke-width="0.85" opacity="0.18" stroke-linecap="round" />

                                    <!-- Kilau Cahaya Permukaan Air di Punggung -->
                                    <path d="M342,96 C306,70 238,65 162,84 C142,89 124,96 112,102 C140,95 178,86 226,84 C272,82 314,88 342,96 Z" fill="url(#koiDorsalSheen)" />

                                    <!-- Tint Biru Kedalaman Air di Perut Bawah agar Menyatu dengan Latar -->
                                    <rect x="102" y="106" width="262" height="44" fill="url(#koiWaterDepthTint)" />
                                </g>

                                <!-- Outline Kontur Sangat Tipis untuk Definisi Editorial -->
                                <path d="M358,107 C344,91 322,78 292,70 C258,61 215,64 176,77 C146,87 123,98 106,104 L106,122 C125,127 151,136 184,141 C226,147 272,144 309,134 C333,128 349,121 356,115 C359,112 360,109 358,107 Z" stroke="#1A4575" stroke-width="0.8" opacity="0.35" />

                                <!-- Detail Kepala: Mata Realis, Lubang Hidung, Mulut & Kumis Koi (Barbels) -->
                                <g>
                                    <!-- Rongga Mata -->
                                    <circle cx="332" cy="103" r="6.4" fill="#183658" opacity="0.32" />
                                    <!-- Iris Emas-Perak -->
                                    <circle cx="332.5" cy="102.5" r="5.3" fill="#DDD0B4" />
                                    <circle cx="332.5" cy="102.5" r="4.5" fill="#B59F76" />
                                    <!-- Pupil -->
                                    <circle cx="333" cy="102.4" r="3.1" fill="#091524" />
                                    <!-- Catchlight Kaca -->
                                    <circle cx="331.4" cy="100.8" r="1.45" fill="#FFFFFF" />
                                    <circle cx="334.6" cy="103.8" r="0.6" fill="#C9E2FA" opacity="0.8" />

                                    <!-- Lubang Hidung -->
                                    <ellipse cx="346.5" cy="101.5" rx="1.6" ry="1" transform="rotate(-12 346.5 101.5)" fill="#5E2925" opacity="0.55" />

                                    <!-- Garis Mulut -->
                                    <path d="M357,112 C352,115 346,116 341,115" stroke="#1E3D60" stroke-width="1.1" stroke-linecap="round" opacity="0.5" />

                                    <!-- Kumis Halus (Barbels) -->
                                    <path d="M349,115 C345,121 339,124 333,125" stroke="#D7DFE9" stroke-width="1.05" stroke-linecap="round" opacity="0.72" />
                                    <path d="M344,116 C341,120 337,122 332,122" stroke="#9AB5D2" stroke-width="0.8" stroke-linecap="round" opacity="0.55" />
                                </g>

                                <!-- Sirip Dada Depan (Pectoral Fin - Foreground dengan Animasi Halus) -->
                                <g class="fa-fin-flutter">
                                    <!-- Bayangan Sirip pada Tubuh -->
                                    <path d="M294,129 C280,141 264,151 248,154 C258,142 272,132 294,129 Z" fill="#0D294B" opacity="0.22" />
                                    <!-- Bentuk Sirip -->
                                    <path d="M297,125 C282,135 256,154 239,171 C234,176 239,181 247,178 C267,170 288,153 298,136 C301,131 301,126 297,125 Z" fill="url(#koiPectoralGrad)" />
                                    <!-- Jari-Jari Sirip Dada -->
                                    <g stroke="#FFFFFF" stroke-width="0.65" opacity="0.44" stroke-linecap="round">
                                        <path d="M296,127 Q271,146 242,172" />
                                        <path d="M296,129 Q274,149 247,174" />
                                        <path d="M296,131 Q277,152 254,173" />
                                        <path d="M296,133 Q281,153 263,169" />
                                        <path d="M295,136 Q285,152 272,163" />
                                    </g>
                                </g>
                            </svg>
                        </div>

                        <!-- Layer Gelombang 2 (Depan Ikan - Solid #1B497D dengan opacity-50 agar Ikan Menyatu dalam Air) -->
                        <div class="absolute inset-x-0 top-[26%] bottom-0 z-[10] overflow-hidden opacity-50">
                            <div class="fa-wave-front flex w-[200%] h-full">
                                <svg class="w-1/2 h-full block shrink-0" viewBox="0 0 720 320" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill="#1B497D" d="M0,44 C120,76 240,14 360,44 C480,76 600,14 720,44 L720,320 L0,320 Z" />
                                </svg>
                                <svg class="w-1/2 h-full block shrink-0" viewBox="0 0 720 320" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill="#1B497D" d="M0,44 C120,76 240,14 360,44 C480,76 600,14 720,44 L720,320 L0,320 Z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Kolom Form Login (Bawah di HP, Kiri di Laptop) -->
                <section class="order-last md:order-first md:col-span-7 bg-white relative z-10 rounded-t-3xl md:rounded-none -mt-6 md:mt-0 px-6 py-8 sm:px-12 md:py-12 flex flex-col justify-center">
                    <div class="w-full max-w-md mx-auto">
                        <!-- Session Status -->
                        <x-auth-session-status class="mb-4" :status="session('status')" />

                        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 text-center mb-6 sm:mb-8">
                            Masuk ke Akun
                        </h1>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <!-- Email or Username -->
                            <div>
                                <label for="login" class="block text-sm font-medium text-slate-700 mb-1.5">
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
                                    class="w-full bg-slate-100 border border-slate-200/70 focus:bg-white focus:border-[#0B2545] focus:ring-0 focus:outline-none rounded-xl px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition-colors"
                                />
                                <x-input-error :messages="$errors->get('login')" class="mt-2" />
                            </div>

                            <!-- Password -->
                            <div class="mt-4" x-data="{ showPassword: false }">
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="password" class="block text-sm font-medium text-slate-700">
                                        Password
                                    </label>
                                    @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}" class="text-xs font-medium text-[#0B2545] hover:underline">
                                            Lupa password?
                                        </a>
                                    @endif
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
                                        class="w-full bg-slate-100 border border-slate-200/70 focus:bg-white focus:border-[#0B2545] focus:ring-0 focus:outline-none rounded-xl pl-4 pr-11 py-3 text-sm text-slate-900 placeholder-slate-400 transition-colors"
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
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <!-- Remember Me -->
                            <div class="flex items-center mt-4">
                                <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                                    <input
                                        id="remember_me"
                                        type="checkbox"
                                        name="remember"
                                        class="h-4 w-4 rounded border-slate-300 text-[#0B2545] focus:ring-[#0B2545]/20 focus:ring-offset-0 cursor-pointer"
                                    />
                                    <span class="ms-2.5 text-sm text-slate-600">Ingat saya</span>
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

                        <!-- Divider -->
                        <div class="relative my-6">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-slate-200"></div>
                            </div>
                            <div class="relative flex justify-center text-xs uppercase tracking-wider">
                                <span class="px-3 bg-white text-slate-400">atau</span>
                            </div>
                        </div>

                        <!-- Google Login Button -->
                        <a
                            href="{{ route('auth.google') }}"
                            class="w-full inline-flex justify-center items-center gap-3 py-3 px-4 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 hover:border-slate-300 transition-colors"
                        >
                            <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                            Masuk dengan Google
                        </a>

                        <p class="text-center text-sm text-slate-500 mt-6">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="font-semibold text-[#0B2545] hover:underline">
                                Daftar sekarang
                            </a>
                        </p>
                    </div>
                </section>

            </main>
        </div>
    </body>
</html>

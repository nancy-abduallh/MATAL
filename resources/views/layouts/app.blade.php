<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'مَطَلّ · المنصة السياحية الرائدة لاكتشاف جازان من أعاليها إلى سواحلها')</title>
    <meta name="description" content="@yield('meta_description', 'الدليل الذكي والمنصة السياحية الأولى لاكتشاف جازان من خلال المسارات والتجارب المحلية الأصيلة')">
    <meta name="theme-color" content="#164E63">

    <!-- Enables the scroll-reveal animations only when JavaScript is available -->
    <script>document.documentElement.classList.add('js');</script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Allura&family=Amiri:ital,wght@0,400;0,700;1,400;1,700&family=Dancing+Script:wght@400..700&family=Readex+Pro:wght@400;500;600;700;800;900&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/favicon-192x192.png">
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="shortcut icon" href="/favicon.ico">
    <link rel="apple-touch-icon" href="/favicon-192x192.png">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes mgToastIn { from { opacity: 0; transform: translateY(-18px) scale(.96); } to { opacity: 1; transform: none; } }
        .mg-toast { animation: mgToastIn .55s cubic-bezier(.16, 1, .3, 1) both; transition: opacity .5s ease, transform .5s ease; }
        .mg-toast.is-leaving { opacity: 0; transform: translateY(-14px) scale(.96); }
    </style>
    @stack('styles')
</head>
<body class="bg-[#F8FCFD] text-[#183746] antialiased selection:bg-[#06B6D4] selection:text-white flex flex-col min-h-screen">

@php
    // Single source of truth for the navigation (desktop + mobile drawer)
    $nav = [
        ['route' => 'home',                'match' => 'home',           'label' => 'الرئيسية',       'full' => 'الرئيسية',              'icon' => 'fa-house'],
        ['route' => 'routes.index',        'match' => 'routes.*',       'label' => 'المسارات',       'full' => 'المسارات السياحية',     'icon' => 'fa-route'],
        ['route' => 'destinations.index',  'match' => 'destinations.*', 'label' => 'الوجهات',        'full' => 'الوجهات والمعالم',      'icon' => 'fa-mountain-sun'],
        ['route' => 'map.index',           'match' => 'map.*',          'label' => 'الخريطة الذكية', 'full' => 'الخريطة الذكية',        'icon' => 'fa-map-location-dot'],
        ['route' => 'events.index',        'match' => 'events.*',       'label' => 'الفعاليات',      'full' => 'الفعاليات والمهرجانات', 'icon' => 'fa-calendar-days'],
        ['route' => 'about',               'match' => 'about',          'label' => 'من نحن',         'full' => 'من نحن',                'icon' => 'fa-circle-info'],
        ['route' => 'contact',             'match' => 'contact',        'label' => 'تواصل معنا',     'full' => 'تواصل معنا',            'icon' => 'fa-envelope', 'desktop' => false],
    ];
    $footRoutes = [
        ['mountains-viewpoints-route', 'مسار الجبال والمطلات'],
        ['saudi-coffee-route', 'مسار البن السعودي الخولاني'],
        ['heritage-and-culture-route', 'المسار التراثي والثقافي'],
        ['farasan-marine-route', 'المسار البحري وجزر فرسان'],
        ['wadi-lajab-adventure-route', 'مسار المغامرات · وادي لجب'],
        ['family-entertainment-route', 'المسار العائلي الترفيهي'],
    ];
    $footLinks = [
        [route('destinations.index'), 'دليل الوجهات والمعالم'],
        [route('map.index'), 'الخريطة السياحية التفاعلية'],
        [route('map.index') . '#aiPlanner', 'مخطط الرحلات الذكي (AI)'],
        [route('events.index'), 'الفعاليات والمهرجانات'],
        [route('about'), 'عن منصة مَطَلّ'],
        [route('contact'), 'تواصل معنا والشراكات'],
    ];
    $toasts = [];
    if (session('success')) { $toasts[] = ['msg' => session('success'), 'icon' => 'fa-circle-check', 'cls' => 'from-[#164E63] to-[#06B6D4]']; }
    if (session('info')) { $toasts[] = ['msg' => session('info'), 'icon' => 'fa-circle-info', 'cls' => 'from-[#0e3b4d] to-[#38BDF8]']; }
    if (session('error') || $errors->any()) { $toasts[] = ['msg' => session('error') ?? $errors->first(), 'icon' => 'fa-triangle-exclamation', 'cls' => 'from-rose-700 to-rose-500']; }
@endphp

    <!-- Scroll progress bar -->
    <div id="scrollProgressBar" class="fixed top-0 inset-x-0 h-1 z-50 origin-right pointer-events-none bg-gradient-to-r from-[#164E63] via-[#06B6D4] to-[#38BDF8] shadow-[0_0_12px_rgba(6,182,212,.7)]" style="transform: scaleX(0);"></div>

    @unless(View::hasSection('hide_navbar') || request()->routeIs('login*'))
    <!-- ================= HEADER ================= -->
    <header id="mainHeader" class="fixed top-0 inset-x-0 z-40 transition-all duration-300 nav-transparent">

        <!-- Announcement bar -->
        <div id="topAnnouncementBar" class="text-xs py-2 px-4 transition-all duration-300 hidden md:block">
            <div class="max-w-7xl mx-auto flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 font-bold px-2.5 py-0.5 rounded-full announcement-badge transition">
                        <span class="w-2 h-2 rounded-full bg-[#38BDF8] animate-ping"></span>
                        موسم جازان السياحي متاح الآن
                    </span>
                    <span class="announcement-divider opacity-40">|</span>
                    <span class="announcement-text font-medium truncate">اكتشف مزارع البن الخولاني، جزر فرسان الفيروزية، وشقوق وادي لجب الأسطورية</span>
                </div>
                <div class="flex items-center gap-4 shrink-0">
                    @if(app()->environment('local'))
                    <a href="{{ route('auth.demo', 'tourist') }}" class="announcement-link transition flex items-center gap-1 font-semibold">
                        <i class="fa-solid fa-bolt text-[#38BDF8]"></i> دخول تجريبي سريع
                    </a>
                    <span class="announcement-divider opacity-40">·</span>
                    @endif
                    <span class="announcement-brand font-bold">www.matal.sa</span>
                </div>
            </div>
        </div>

        <!-- Main bar -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">

                <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                    <img src="/images/matal_logo_white_text.png" alt="مَطَلّ MATAL" class="nav-logo-white h-12 sm:h-14 w-auto transform transition duration-300 group-hover:scale-105">
                    <img src="/images/matal_official_logo.png" alt="مَطَلّ MATAL" class="nav-logo-dark h-12 sm:h-14 w-auto transform transition duration-300 group-hover:scale-105">
                </a>

                <!-- Desktop links -->
                <nav class="hidden lg:flex items-center gap-6 xl:gap-7 text-sm font-semibold">
                    @foreach($nav as $item)
                        @continue(($item['desktop'] ?? true) === false)
                        <a href="{{ route($item['route']) }}" class="transition pb-1 nav-link-item {{ request()->routeIs($item['match']) ? 'nav-link-active font-bold' : '' }}">{{ $item['label'] }}</a>
                        @if($item['route'] === 'map.index')
                            <a href="{{ route('map.index') }}#aiPlanner" class="transition nav-ai-btn flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs sm:text-sm font-bold">
                                <i class="fa-solid fa-wand-magic-sparkles text-[#38BDF8]"></i>
                                <span>مخطط الرحلات (AI)</span>
                            </a>
                        @endif
                    @endforeach
                </nav>

                <!-- Actions -->
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    @auth
                        <!-- User Profile Dropdown (Mobile & Desktop) -->
                        <div class="relative group" id="navUserMenuContainer">
                            <button type="button" id="navUserMenuBtn" class="nav-pill-btn flex items-center gap-2 px-2.5 sm:px-3 py-1.5 rounded-full text-xs sm:text-sm border transition cursor-pointer select-none active:scale-95 shadow-sm" aria-expanded="false" aria-haspopup="true">
                                <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-gradient-to-tr from-[#0891B2] via-[#06B6D4] to-[#38BDF8] text-white font-black flex items-center justify-center text-xs shadow-md shadow-cyan-500/35 border border-white/40">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                                <span class="max-w-[75px] sm:max-w-[110px] truncate font-bold text-xs sm:text-sm">{{ Auth::user()->name }}</span>
                                <i class="fa-solid fa-chevron-down text-[10px] sm:text-xs opacity-75 transition-transform duration-200" id="navUserMenuChevron"></i>
                            </button>
                            
                            <div id="navUserDropdown" class="nav-dropdown-menu absolute left-0 mt-2 w-56 sm:w-64 bg-white rounded-2xl shadow-2xl shadow-[#164E63]/25 border border-[#06B6D4]/25 py-2 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-200 text-[#183746] text-xs sm:text-sm z-50 overflow-hidden text-right">
                                <!-- User Header -->
                                <div class="px-4 py-2.5 bg-gradient-to-br from-[#E0F2FE]/70 via-[#F0F9FF] to-white border-b border-[#06B6D4]/15 mb-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-black text-xs text-[#164E63] truncate">{{ Auth::user()->name }}</span>
                                        @if(Auth::user()->role === 'admin')
                                            <span class="text-[9px] font-black px-2 py-0.5 rounded-full bg-cyan-500/15 text-cyan-700 border border-cyan-500/25">إدارة</span>
                                        @else
                                            <span class="text-[9px] font-bold px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-700">سائح</span>
                                        @endif
                                    </div>
                                    <span class="text-[10px] text-[#164E63]/70 truncate block mt-0.5" dir="ltr" style="text-align: right;">{{ Auth::user()->email }}</span>
                                </div>

                                <!-- Links -->
                                <a href="{{ route('account.index') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-[#E0F2FE] text-xs font-bold text-[#164E63] transition">
                                    <i class="fa-solid fa-user text-[#06B6D4] text-xs"></i>
                                    <span>حسابي والحجوزات</span>
                                </a>
                                @if(Auth::user()->role === 'admin')
                                    <a href="{{ route('admin.index') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-[#E0F2FE] text-xs font-black text-[#0891B2] transition">
                                        <i class="fa-solid fa-chart-line text-[#0891B2] text-xs"></i>
                                        <span>لوحة تحكم الإدارة (Power BI)</span>
                                    </a>
                                @endif
                                <a href="{{ route('booking.create') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-[#E0F2FE] text-xs font-semibold text-[#164E63] transition">
                                    <i class="fa-solid fa-ticket text-[#06B6D4] text-xs"></i>
                                    <span>حجز رحلة جديدة</span>
                                </a>
                                <a href="{{ route('about') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-[#E0F2FE] text-xs font-semibold text-[#164E63] transition">
                                    <i class="fa-solid fa-circle-info text-[#06B6D4] text-xs"></i>
                                    <span>من نحن</span>
                                </a>
                                <a href="{{ route('contact') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-[#E0F2FE] text-xs font-semibold text-[#164E63] transition">
                                    <i class="fa-solid fa-envelope text-[#06B6D4] text-xs"></i>
                                    <span>تواصل معنا</span>
                                </a>

                                <form action="{{ route('logout') }}" method="POST" class="border-t border-[#06B6D4]/15 mt-1 pt-1">
                                    @csrf
                                    <button type="submit" class="w-full text-right flex items-center gap-2.5 px-4 py-2 text-rose-600 hover:bg-rose-50 text-xs font-black transition cursor-pointer">
                                        <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                                        <span>تسجيل الخروج</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <!-- Guest Login Icon Button -->
                        <a href="{{ route('login') }}" class="nav-pill-btn flex items-center gap-2 px-3 py-1.5 rounded-full text-xs sm:text-sm border transition cursor-pointer select-none active:scale-95 shrink-0 group shadow-sm" aria-label="تسجيل الدخول" title="تسجيل الدخول">
                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-gradient-to-tr from-[#0891B2] via-[#06B6D4] to-[#38BDF8] text-white flex items-center justify-center text-xs shadow-md shadow-cyan-500/35 border border-white/40 group-hover:scale-105 transition">
                                <i class="fa-solid fa-arrow-right-to-bracket"></i>
                            </span>
                            <span class="font-bold text-xs sm:hidden text-inherit">دخول</span>
                            <span class="font-bold text-sm hidden sm:inline text-inherit">تسجيل الدخول</span>
                        </a>
                    @endauth

                    <!-- Universal CTA: Start Trip (ابدأ رحلتك) -->
                    <a href="{{ route('booking.create') }}" class="mg-btn !py-1.5 !px-3 sm:!py-2 sm:!px-5 !text-xs sm:!text-sm shrink-0 flex items-center gap-1.5 shadow-md shadow-cyan-500/25 active:scale-95">
                        <span>ابدأ رحلتك</span>
                        <i class="fa-solid fa-arrow-left text-[10px] sm:text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
    </header>
    @endunless

    <!-- ================= TOASTS ================= -->
    @if(count($toasts))
        <div id="mgToasts" class="fixed top-24 inset-x-4 z-[60] flex flex-col items-center gap-3 pointer-events-none">
            @foreach($toasts as $t)
                <div class="mg-toast pointer-events-auto flex items-center gap-3 px-5 py-3.5 rounded-2xl text-white text-sm font-bold shadow-2xl bg-gradient-to-r {{ $t['cls'] }} border border-white/20">
                    <i class="fa-solid {{ $t['icon'] }} text-base"></i>
                    <span>{{ $t['msg'] }}</span>
                    <button type="button" data-close-toast class="mr-2 opacity-70 hover:opacity-100 transition" aria-label="إغلاق"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endforeach
        </div>
    @endif

    <!-- ================= PAGE CONTENT ================= -->
    <main class="flex-grow pb-20 lg:pb-0">
        @yield('content')
    </main>

    @unless(View::hasSection('hide_navbar') || request()->routeIs('login*'))
    <!-- ================= FOOTER (Scenic Island Panorama) ================= -->
    <footer class="doc-scenic-section relative text-[var(--color-mist)] border-t border-[var(--doc-border-dark)]">
        <img src="/images/farasan_paradise_hd.jpg" alt="" aria-hidden="true" loading="lazy" decoding="async" class="doc-scenic-bg opacity-55">
        <div class="doc-scenic-scrim-soft"></div>

        <div class="doc-container px-4 md:px-6 lg:px-8 pt-20 lg:pt-28 pb-[calc(6.5rem+env(safe-area-inset-bottom,0px))] lg:pb-12">

            <!-- Centered Panoramic Finale CTA (matches mockup) -->
            <div class="doc-reveal text-center max-w-2xl mx-auto mb-16 lg:mb-20">
                <h3 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading text-[var(--color-mist)] leading-tight">
                    جاهز لاكتشاف جازان<br>من أعاليها إلى سواحلها؟
                </h3>
                <p class="mt-4 text-base sm:text-lg text-[var(--doc-ink-light-muted)] leading-relaxed">
                    خطّط رحلتك في ثوانٍ مع مخطط الرحلات الذكي، أو احجز مسارك المفضل الآن.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3.5">
                    <a href="{{ route('booking.create') }}" class="doc-btn-gold w-full sm:w-auto">
                        <span>ابدأ رحلتك الآن</span>
                        <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('map.index') }}#aiPlanner" class="doc-btn-secondary w-full sm:w-auto !border-white/30 !text-[var(--color-mist)]">
                        <i class="fa-solid fa-wand-magic-sparkles text-xs" aria-hidden="true"></i>
                        <span>مخطط الرحلات (AI)</span>
                    </a>
                </div>
            </div>

            <div class="pt-12 border-t border-white/15 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12 mb-12" data-stagger="0.08">
                <!-- Brand -->
                <div class="space-y-4 doc-reveal pb-6 md:pb-0 border-b border-white/10 md:border-b-0">
                    <img src="/images/matal_logo_white_text.png" alt="مَطَلّ MATAL" loading="lazy" class="h-16 sm:h-20 w-auto">
                    <p class="text-[var(--doc-ink-light-muted)] text-base leading-[1.7]">منصة رقمية لاكتشاف جازان من أعاليها إلى سواحلها. نجمع المسارات السياحية والتجارب الثقافية الأصيلة في تجربة فريدة تلهمك في كل خطوة.</p>
                    <div class="pt-2 flex items-center gap-3 text-[var(--color-mist)] text-lg">
                        @foreach([['https://twitter.com/matal_jazan','fa-x-twitter','X / Twitter'],['https://instagram.com/matal_jazan','fa-instagram','Instagram'],['https://tiktok.com/@matal_jazan','fa-tiktok','TikTok'],['https://youtube.com/@matal_jazan','fa-youtube','YouTube']] as $s)
                            <a href="{{ $s[0] }}" target="_blank" rel="noopener" aria-label="{{ $s[2] }}" class="w-11 h-11 rounded-full bg-white/8 border border-white/15 hover:bg-[var(--color-aqua)] hover:text-[var(--color-night)] flex items-center justify-center transition-colors duration-300">
                                <i class="fa-brands {{ $s[1] }}" aria-hidden="true"></i>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Routes (Collapsible on mobile) -->
                <div class="doc-reveal border-b border-white/10 pb-4 md:border-b-0 md:pb-0 footer-acc">
                    <button type="button" class="w-full min-h-[44px] flex items-center justify-between py-2 md:py-0 text-right cursor-pointer md:cursor-default footer-acc-btn group" aria-expanded="false">
                        <h3 class="text-lg font-bold text-[var(--color-aqua)] md:mb-5 flex items-center gap-2 font-heading">
                            <i class="fa-solid fa-route" aria-hidden="true"></i>
                            <span>المسارات السياحية</span>
                        </h3>
                        <span class="w-9 h-9 rounded-full bg-white/8 border border-white/15 flex items-center justify-center text-xs text-[var(--color-aqua)] md:hidden transition-transform duration-300 footer-acc-icon">
                            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </span>
                    </button>
                    <div class="footer-acc-body hidden md:block pt-3 md:pt-0">
                        <ul class="space-y-3 text-base text-[var(--doc-ink-light-muted)]">
                            @foreach($footRoutes as $r)
                                <li><a href="{{ route('routes.show', $r[0]) }}" class="min-h-[44px] md:min-h-0 flex items-center gap-2 hover:text-[var(--color-aqua)] transition-colors"><i class="fa-solid fa-chevron-left text-[10px] text-[var(--color-gold)]" aria-hidden="true"></i><span>{{ $r[1] }}</span></a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Explore (Collapsible on mobile) -->
                <div class="doc-reveal border-b border-white/10 pb-4 md:border-b-0 md:pb-0 footer-acc">
                    <button type="button" class="w-full min-h-[44px] flex items-center justify-between py-2 md:py-0 text-right cursor-pointer md:cursor-default footer-acc-btn group" aria-expanded="false">
                        <h3 class="text-lg font-bold text-[var(--color-aqua)] md:mb-5 flex items-center gap-2 font-heading">
                            <i class="fa-solid fa-compass" aria-hidden="true"></i>
                            <span>استكشف جازان</span>
                        </h3>
                        <span class="w-9 h-9 rounded-full bg-white/8 border border-white/15 flex items-center justify-center text-xs text-[var(--color-aqua)] md:hidden transition-transform duration-300 footer-acc-icon">
                            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </span>
                    </button>
                    <div class="footer-acc-body hidden md:block pt-3 md:pt-0">
                        <ul class="space-y-3 text-base text-[var(--doc-ink-light-muted)]">
                            @foreach($footLinks as $l)
                                <li><a href="{{ $l[0] }}" class="min-h-[44px] md:min-h-0 flex items-center gap-2 hover:text-[var(--color-aqua)] transition-colors"><i class="fa-solid fa-chevron-left text-[10px] text-[var(--color-gold)]" aria-hidden="true"></i><span>{{ $l[1] }}</span></a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- App (Collapsible on mobile) -->
                <div class="doc-reveal border-b border-white/10 pb-4 md:border-b-0 md:pb-0 footer-acc">
                    <button type="button" class="w-full min-h-[44px] flex items-center justify-between py-2 md:py-0 text-right cursor-pointer md:cursor-default footer-acc-btn group" aria-expanded="false">
                        <h3 class="text-lg font-bold text-[var(--color-aqua)] md:mb-5 flex items-center gap-2 font-heading">
                            <i class="fa-solid fa-mobile-screen" aria-hidden="true"></i>
                            <span>تطبيق الجوال</span>
                        </h3>
                        <span class="w-9 h-9 rounded-full bg-white/8 border border-white/15 flex items-center justify-center text-xs text-[var(--color-aqua)] md:hidden transition-transform duration-300 footer-acc-icon">
                            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </span>
                    </button>
                    <div class="footer-acc-body hidden md:block pt-3 md:pt-0">
                        <p class="text-[var(--doc-ink-light-muted)] text-base leading-[1.7] mb-4">حمّل تطبيق مَطَلّ واستمتع بالإرشاد الصوتي ثلاثي الأبعاد والواقع المعزز في كل مسار.</p>
                        <div class="flex flex-col gap-3">
                            <a href="#" class="min-h-[52px] flex items-center gap-3 px-4 py-3 rounded-[24px] bg-white/8 hover:bg-white/14 border border-white/15 transition-colors">
                                <i class="fa-brands fa-apple text-2xl text-[var(--color-mist)]" aria-hidden="true"></i>
                                <div class="text-right"><div class="text-xs text-[var(--doc-ink-light-muted)]">تحميل من</div><div class="text-sm font-bold text-[var(--color-mist)]">App Store</div></div>
                            </a>
                            <a href="#" class="min-h-[52px] flex items-center gap-3 px-4 py-3 rounded-[24px] bg-white/8 hover:bg-white/14 border border-white/15 transition-colors">
                                <i class="fa-brands fa-google-play text-xl text-[var(--color-mist)]" aria-hidden="true"></i>
                                <div class="text-right"><div class="text-xs text-[var(--doc-ink-light-muted)]">متاح على</div><div class="text-sm font-bold text-[var(--color-mist)]">Google Play</div></div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-white/12 flex flex-col sm:flex-row items-center justify-between text-sm text-[var(--doc-ink-light-muted)] gap-4">
                <p>جميع الحقوق محفوظة © {{ date('Y') }} لمنصة <span class="text-[var(--color-aqua)] font-bold">مَطَلّ (MATAL)</span> · المملكة العربية السعودية</p>
                <div class="flex items-center gap-6">
                    <span class="hidden md:inline">اكتشف جازان بطريقتك... كل رحلة استثنائية مع مَطَلّ</span>
                    <a href="{{ route('about') }}" class="min-h-[44px] inline-flex items-center hover:text-[var(--color-aqua)] transition-colors">الشروط والأحكام</a>
                    <a href="{{ route('about') }}" class="min-h-[44px] inline-flex items-center hover:text-[var(--color-aqua)] transition-colors">سياسة الخصوصية</a>
                </div>
            </div>
        </div>
    </footer>
    @endunless

    <!-- Back to top -->
    <button type="button" id="backToTopBtn" class="fixed bottom-20 left-4 sm:bottom-24 sm:left-6 lg:bottom-6 lg:left-6 z-40 w-12 h-12 rounded-2xl bg-gradient-to-br from-[#164E63] to-[#0e3b4d] text-[#38BDF8] border border-[#38BDF8]/40 shadow-xl shadow-[#072430]/40 flex items-center justify-center text-base opacity-0 translate-y-6 pointer-events-none transition-all duration-300 hover:scale-110 hover:border-[#38BDF8] hover:text-white cursor-pointer" aria-label="العودة لأعلى الصفحة">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    @unless(View::hasSection('hide_navbar') || request()->routeIs('login*') || request()->routeIs('admin*'))
    <!-- ================= NATIVE MOBILE BOTTOM APP BAR (DOCK) ================= -->
    <nav id="mobileBottomNav" class="fixed bottom-0 inset-x-0 z-40 lg:hidden bg-white/95 backdrop-blur-xl border-t border-[#06B6D4]/25 shadow-[0_-8px_25px_rgba(7,36,48,0.08)] pb-[max(0.25rem,env(safe-area-inset-bottom))] transition-all duration-300">
        <div class="grid grid-cols-5 h-16 items-center px-1 max-w-md mx-auto relative">

            <!-- Tab 1: Home -->
            <a href="{{ route('home') }}" class="flex flex-col items-center justify-center gap-1 py-1 text-center transition-all duration-200 active:scale-90 {{ request()->routeIs('home') ? 'text-[#0891B2] font-black' : 'text-[#183746]/65 hover:text-[#0891B2]' }}">
                <span class="relative flex items-center justify-center w-6 h-6">
                    <i class="fa-solid fa-house text-lg"></i>
                    @if(request()->routeIs('home'))
                        <span class="absolute -bottom-1 w-1.5 h-1.5 rounded-full bg-[#06B6D4]"></span>
                    @endif
                </span>
                <span class="text-[10px] tracking-tight">الرئيسية</span>
            </a>

            <!-- Tab 2: Routes -->
            <a href="{{ route('routes.index') }}" class="flex flex-col items-center justify-center gap-1 py-1 text-center transition-all duration-200 active:scale-90 {{ request()->routeIs('routes.*') ? 'text-[#0891B2] font-black' : 'text-[#183746]/65 hover:text-[#0891B2]' }}">
                <span class="relative flex items-center justify-center w-6 h-6">
                    <i class="fa-solid fa-route text-lg"></i>
                    @if(request()->routeIs('routes.*'))
                        <span class="absolute -bottom-1 w-1.5 h-1.5 rounded-full bg-[#06B6D4]"></span>
                    @endif
                </span>
                <span class="text-[10px] tracking-tight">المسارات</span>
            </a>

            <!-- Tab 3: Center Elevated Action (Smart Map & AI Planner) -->
            <div class="flex flex-col items-center justify-center relative -top-3">
                <a href="{{ route('map.index') }}" class="ai-fab-btn relative group flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-tr from-[#164E63] via-[#0891B2] to-[#06B6D4] text-white shadow-xl shadow-cyan-500/50 border-[3px] border-white transition-all duration-300 active:scale-90 ring-2 ring-[#06B6D4]/35" title="الخريطة الذكية ومخطط الرحلات">
                    <i class="fa-solid fa-wand-magic-sparkles text-lg animate-pulse"></i>
                </a>
                <span class="text-[9px] font-black text-[#164E63] mt-0.5">الخريطة والـ AI</span>
            </div>

            <!-- Tab 4: Destinations -->
            <a href="{{ route('destinations.index') }}" class="flex flex-col items-center justify-center gap-1 py-1 text-center transition-all duration-200 active:scale-90 {{ request()->routeIs('destinations.*') ? 'text-[#0891B2] font-black' : 'text-[#183746]/65 hover:text-[#0891B2]' }}">
                <span class="relative flex items-center justify-center w-6 h-6">
                    <i class="fa-solid fa-mountain-sun text-lg"></i>
                    @if(request()->routeIs('destinations.*'))
                        <span class="absolute -bottom-1 w-1.5 h-1.5 rounded-full bg-[#06B6D4]"></span>
                    @endif
                </span>
                <span class="text-[10px] tracking-tight">الوجهات</span>
            </a>

            <!-- Tab 5: Events (الفعاليات) -->
            <a href="{{ route('events.index') }}" class="flex flex-col items-center justify-center gap-1 py-1 text-center transition-all duration-200 active:scale-90 {{ request()->routeIs('events.*') ? 'text-[#0891B2] font-black' : 'text-[#183746]/65 hover:text-[#0891B2]' }}">
                <span class="relative flex items-center justify-center w-6 h-6">
                    <i class="fa-solid fa-calendar-days text-lg"></i>
                    @if(request()->routeIs('events.*'))
                        <span class="absolute -bottom-1 w-1.5 h-1.5 rounded-full bg-[#06B6D4]"></span>
                    @endif
                </span>
                <span class="text-[10px] tracking-tight">الفعاليات</span>
            </a>

        </div>
    </nav>
    @endunless

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Navbar scroll, dropdowns, toasts -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mainHeader = document.getElementById('mainHeader');
            function handleNavbarScroll() {
                if (!mainHeader) return;
                const scrolled = window.scrollY > 25;
                mainHeader.classList.toggle('nav-scrolled', scrolled);
                mainHeader.classList.toggle('nav-transparent', !scrolled);
            }
            window.addEventListener('scroll', handleNavbarScroll, { passive: true });
            handleNavbarScroll();

            // Mobile & Desktop Dropdowns toggle handling
            function setupDropdown(btnId, dropdownId, chevronId, containerId) {
                const btn = document.getElementById(btnId);
                const dropdown = document.getElementById(dropdownId);
                const chevron = chevronId ? document.getElementById(chevronId) : null;

                if (!btn || !dropdown) return;

                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isOpen = dropdown.classList.contains('is-open');
                    
                    // Close all other dropdowns first
                    document.querySelectorAll('.nav-dropdown-menu.is-open').forEach(d => {
                        if (d !== dropdown) {
                            d.classList.remove('is-open', '!opacity-100', '!visible', '!translate-y-0');
                        }
                    });

                    if (isOpen) {
                        dropdown.classList.remove('is-open', '!opacity-100', '!visible', '!translate-y-0');
                        btn.setAttribute('aria-expanded', 'false');
                        if (chevron) chevron.classList.remove('rotate-180');
                    } else {
                        dropdown.classList.add('is-open', '!opacity-100', '!visible', '!translate-y-0');
                        btn.setAttribute('aria-expanded', 'true');
                        if (chevron) chevron.classList.add('rotate-180');
                    }
                });
            }

            setupDropdown('navUserMenuBtn', 'navUserDropdown', 'navUserMenuChevron', 'navUserMenuContainer');

            // Close dropdowns on click outside or escape key
            document.addEventListener('click', (e) => {
                if (!e.target.closest('#navUserMenuContainer')) {
                    document.querySelectorAll('.nav-dropdown-menu.is-open').forEach(d => {
                        d.classList.remove('is-open', '!opacity-100', '!visible', '!translate-y-0');
                    });
                    const ch = document.getElementById('navUserMenuChevron');
                    if (ch) ch.classList.remove('rotate-180');
                    const userBtn = document.getElementById('navUserMenuBtn');
                    if (userBtn) userBtn.setAttribute('aria-expanded', 'false');
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    document.querySelectorAll('.nav-dropdown-menu.is-open').forEach(d => {
                        d.classList.remove('is-open', '!opacity-100', '!visible', '!translate-y-0');
                    });
                    const ch = document.getElementById('navUserMenuChevron');
                    if (ch) ch.classList.remove('rotate-180');
                }
            });

            // Toasts: auto-dismiss + manual close
            const dismiss = el => { el.classList.add('is-leaving'); setTimeout(() => el.remove(), 500); };
            document.querySelectorAll('.mg-toast').forEach((t, i) => {
                setTimeout(() => dismiss(t), 6500 + i * 600);
                const c = t.querySelector('[data-close-toast]');
                if (c) c.addEventListener('click', () => dismiss(t));
            });

            // Mobile Footer Collapsible Accordion (< 768px)
            document.querySelectorAll('.footer-acc-btn').forEach(fBtn => {
                fBtn.addEventListener('click', () => {
                    if (window.innerWidth >= 768) return; // Desktop is always open
                    const parent = fBtn.closest('.footer-acc');
                    const body = parent.querySelector('.footer-acc-body');
                    const icon = parent.querySelector('.footer-acc-icon');
                    const isOpening = body.classList.contains('hidden');

                    body.classList.toggle('hidden', !isOpening);
                    if (icon) icon.classList.toggle('rotate-180', isOpening);
                    fBtn.setAttribute('aria-expanded', isOpening ? 'true' : 'false');
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>

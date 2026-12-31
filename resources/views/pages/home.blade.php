@extends('layouts.app')

@section('title', 'مَطَلّ · المنصة السياحية الرائدة لاكتشاف جازان من أعاليها إلى سواحلها')

@section('content')

<!-- ========================================== -->
<!-- 1. HERO SECTION WITH IMAGE SLIDER & 3D CARDS -->
<!-- ========================================== -->
<section class="relative min-h-[90vh] lg:min-h-screen flex flex-col justify-between overflow-hidden text-white bg-[#0e3b4d]">
    
    <!-- Background Image Slider with Authentic Jazan Coastal & Mountain Visuals -->
    <div id="heroSlider" class="absolute inset-0 z-0">
        <!-- Slide 1: Coastal Beach & Turquoise Water -->
        <div class="hero-slide absolute inset-0 transition-all duration-1000 ease-in-out opacity-100 scale-100 bg-cover bg-center" style="background-image: url('/images/coastal_beach.jpg');">
            <div class="absolute inset-0 bg-gradient-to-r from-[#164E63]/95 via-[#0e3b4d]/85 to-[#06B6D4]/30"></div>
            <div class="absolute inset-0 bg-sky-950/20 backdrop-brightness-95"></div>
        </div>
        <!-- Slide 2: Farasan Islands Turquoise Sea -->
        <div class="hero-slide absolute inset-0 transition-all duration-1000 ease-in-out opacity-0 pointer-events-none scale-105 bg-cover bg-center" style="background-image: url('/images/farasan_islands.jpg');">
            <div class="absolute inset-0 bg-gradient-to-r from-[#164E63]/95 via-[#0e3b4d]/85 to-[#06B6D4]/30"></div>
            <div class="absolute inset-0 bg-sky-950/20 backdrop-brightness-95"></div>
        </div>
        <!-- Slide 3: Mountain Terraces & Cloud Viewpoints -->
        <div class="hero-slide absolute inset-0 transition-all duration-1000 ease-in-out opacity-0 pointer-events-none scale-105 bg-cover bg-center" style="background-image: url('/images/al_dharb_viewpoint.jpg');">
            <div class="absolute inset-0 bg-gradient-to-r from-[#164E63]/95 via-[#0e3b4d]/85 to-[#06B6D4]/30"></div>
            <div class="absolute inset-0 bg-sky-950/20 backdrop-brightness-95"></div>
        </div>
        <!-- Slide 4: Wadi Lajab Canyon & Waterways -->
        <div class="hero-slide absolute inset-0 transition-all duration-1000 ease-in-out opacity-0 pointer-events-none scale-105 bg-cover bg-center" style="background-image: url('/images/wadi_lajab.jpg');">
            <div class="absolute inset-0 bg-gradient-to-r from-[#164E63]/95 via-[#0e3b4d]/85 to-[#06B6D4]/30"></div>
            <div class="absolute inset-0 bg-sky-950/20 backdrop-brightness-95"></div>
        </div>
    </div>

    <!-- Decorative Soft Aqua Radial Highlights -->
    <div class="absolute -top-24 right-5 sm:right-10 w-72 sm:w-96 h-72 sm:h-96 bg-[#38BDF8]/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-10 left-5 sm:left-10 w-64 sm:w-80 h-64 sm:h-80 bg-[#06B6D4]/25 rounded-full blur-3xl pointer-events-none"></div>

    <!-- Hero Content Container (with Top Padding for Transparent Floating Navbar) -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 sm:pt-36 lg:pt-40 pb-12 sm:pb-20 w-full flex-grow flex items-center">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center w-full">
            
            <!-- Right Column: Slogan, Search & Actions -->
            <div class="lg:col-span-7 space-y-4 sm:space-y-6 text-right">
                
                <!-- Region Badge in Soft Aqua & White -->
                <div class="inline-flex items-center gap-2 px-3 sm:px-4 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-xs sm:text-sm font-semibold text-sky-100 shadow-sm animate-pulse-turquoise">
                    <span class="w-2 h-2 rounded-full bg-[#38BDF8] animate-ping"></span>
                    <span>جازان · درة الساحل وجنان الجبال</span>
                </div>

                <!-- Main Slogan with Responsive Fluid Typography -->
                <h1 class="fluid-hero-title font-black text-white tracking-tight font-heading">
                    اكتشف جازان <br>
                    من <span class="text-[#38BDF8] relative inline-block">
                        أعاليها
                        <svg class="absolute -bottom-1.5 sm:-bottom-2 right-0 w-full text-[#38BDF8]/60 h-2.5 sm:h-3" viewBox="0 0 100 12" preserveAspectRatio="none">
                            <path d="M0,8 Q50,0 100,8" stroke="currentColor" stroke-width="4" fill="none" />
                        </svg>
                    </span> إلى سواحلها
                </h1>

                <!-- Subtitle from PDF -->
                <p class="text-sm sm:text-base lg:text-lg text-sky-100/90 max-w-2xl leading-relaxed font-normal">
                    منصة رقمية تجمع المسارات السياحية والتجارب المحلية الأصيلة في رحلة متكاملة: اكتشف الطبيعة.. عش التجربة.
                </p>

                <!-- Search Bar with Mobile-First Responsive Layout -->
                <form action="{{ route('destinations.index') }}" method="GET" class="relative max-w-xl pt-1 sm:pt-2">
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center bg-white/20 backdrop-blur-xl rounded-2xl p-1.5 sm:p-2 border border-white/35 shadow-2xl focus-within:border-[#38BDF8] focus-within:bg-white/25 gap-2 sm:gap-0 transition">
                        <div class="flex items-center flex-grow">
                            <div class="p-2.5 sm:p-3 text-sky-200">
                                <i class="fa-solid fa-magnifying-glass text-base sm:text-lg"></i>
                            </div>
                            <input type="text" name="q" placeholder="ابحث عن وجهة، شاطئ، مزرعة بن، أو مسار..." class="w-full bg-transparent text-white placeholder-sky-100/70 focus:outline-none text-xs sm:text-sm px-1 py-1">
                        </div>
                        <button type="submit" class="mg-btn w-full sm:w-auto !py-2.5 sm:!py-3 !px-5 sm:!px-7 !text-xs sm:!text-sm shrink-0 flex items-center justify-center gap-2 shadow-lg shadow-cyan-500/35">
                            <span>ابحث الآن</span>
                            <i class="fa-solid fa-arrow-left text-xs"></i>
                        </button>
                    </div>
                </form>

                <!-- Quick Search Tags -->
                <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 pt-1 text-xs text-sky-100/80">
                    <span class="text-sky-200/70 font-medium">الأكثر بحثاً:</span>
                    <a href="{{ route('routes.show', 'mountains-viewpoints-route') }}" class="px-2.5 py-1 rounded-full bg-white/10 hover:bg-[#06B6D4] hover:text-white transition border border-white/15">الجبال والمطلات</a>
                    <a href="{{ route('routes.show', 'saudi-coffee-route') }}" class="px-2.5 py-1 rounded-full bg-white/10 hover:bg-[#06B6D4] hover:text-white transition border border-white/15">البن الخولاني</a>
                    <a href="{{ route('destinations.show', 'wadi-lajab-canyon') }}" class="px-2.5 py-1 rounded-full bg-white/10 hover:bg-[#06B6D4] hover:text-white transition border border-white/15">وادي لجب</a>
                    <a href="{{ route('destinations.show', 'farasan-islands-beaches') }}" class="px-2.5 py-1 rounded-full bg-white/10 hover:bg-[#06B6D4] hover:text-white transition border border-white/15">جزر فرسان</a>
                </div>

                <!-- Slider Controls & Numbering -->
                <div class="pt-3 sm:pt-6 flex items-center gap-4 sm:gap-6">
                    <div class="text-xs sm:text-sm font-bold tracking-widest text-sky-200 font-mono">
                        <span id="currentSlideNumber" class="text-[#38BDF8] text-base sm:text-lg font-bold">01</span> / 04
                    </div>
                    <!-- Indicator Bars -->
                    <div class="flex items-center gap-2">
                        <button class="hero-indicator group py-2" data-slide="0" aria-label="Slide 1">
                            <div class="indicator-bar h-1.5 w-8 sm:w-10 bg-[#38BDF8] rounded-full transition-all duration-300"></div>
                        </button>
                        <button class="hero-indicator group py-2" data-slide="1" aria-label="Slide 2">
                            <div class="indicator-bar h-1.5 w-4 sm:w-6 bg-white/40 group-hover:bg-white/70 rounded-full transition-all duration-300"></div>
                        </button>
                        <button class="hero-indicator group py-2" data-slide="2" aria-label="Slide 3">
                            <div class="indicator-bar h-1.5 w-4 sm:w-6 bg-white/40 group-hover:bg-white/70 rounded-full transition-all duration-300"></div>
                        </button>
                        <button class="hero-indicator group py-2" data-slide="3" aria-label="Slide 4">
                            <div class="indicator-bar h-1.5 w-4 sm:w-6 bg-white/40 group-hover:bg-white/70 rounded-full transition-all duration-300"></div>
                        </button>
                    </div>
                </div>

                <!-- Mobile 3D Moving Showcase (Professional Living Motion Design) -->
                <div class="lg:hidden w-full pt-4 sm:pt-6">
                    <div class="flex items-center justify-between mb-3 text-xs text-sky-100 font-bold px-1">
                        <span class="inline-flex items-center gap-2 text-sky-200">
                            <span class="relative flex h-2.5 w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#38BDF8] opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-[#06B6D4]"></span>
                            </span>
                            <span>تجارب جازان الأيقونية</span>
                        </span>
                        <span class="text-[11px] text-[#38BDF8] font-bold flex items-center gap-1.5 bg-white/10 px-2.5 py-0.5 rounded-full border border-white/15">
                            <i class="fa-solid fa-wand-magic-sparkles text-[10px]"></i>
                            <span>تفاعل حي</span>
                        </span>
                    </div>

                    <!-- 3D Spatial Floating Stage -->
                    <div id="mobileHeroStage" class="relative w-full h-[290px] sm:h-[320px] my-2 select-none flex items-center justify-center overflow-visible">
                        
                        <!-- Card 0: الجبال والمطلات (Centerpiece) -->
                        <div class="mobile-moving-card mobile-card-pos-center" data-card-index="0" data-href="{{ route('routes.show', 'mountains-viewpoints-route') }}">
                            <div class="mobile-card-inner w-[190px] sm:w-[210px] h-[270px] sm:h-[295px] relative rounded-3xl overflow-hidden glass-ocean-overlay border transition-all duration-500">
                                <img src="/images/al_dharb_viewpoint.jpg" alt="الجبال والمطلات" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0e3b4d]/95 via-[#164E63]/35 to-black/20"></div>
                                <div class="mobile-card-sheen"></div>
                                
                                <div class="absolute top-3 right-3 z-10">
                                    <span class="px-2.5 py-0.5 bg-cyan-600/90 text-white text-[10px] font-bold rounded-lg backdrop-blur-md shadow-sm flex items-center gap-1">
                                        <i class="fa-solid fa-cloud text-[9px]"></i> فوق السحاب
                                    </span>
                                </div>

                                <div class="absolute bottom-3.5 inset-x-3.5 text-center z-10">
                                    <span class="inline-block px-2.5 py-0.5 bg-[#38BDF8] text-[#164E63] text-[10px] font-black rounded-full mb-1 shadow-sm">المسار الأيقوني</span>
                                    <h3 class="text-white font-black text-base sm:text-lg font-heading leading-snug">الجبال والمطلات</h3>
                                    <p class="text-sky-100/90 text-[10px] sm:text-[11px] mt-0.5">فيفا والداير والريث</p>
                                    <div class="text-amber-300 text-[11px] flex items-center justify-center gap-1 mt-1 font-bold">
                                        <i class="fa-solid fa-star text-amber-400 text-xs"></i>
                                        <span>4.88 (184 تقييم)</span>
                                    </div>
                                    <div class="mobile-card-cta mt-2 opacity-100 transition-opacity duration-300">
                                        <span class="text-[10px] font-black text-white bg-white/20 hover:bg-[#06B6D4] px-3 py-1 rounded-full border border-white/30 inline-flex items-center gap-1.5 backdrop-blur-sm shadow-sm">
                                            <span>استكشف المسار</span>
                                            <i class="fa-solid fa-arrow-left text-[9px]"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 1: وادي لجب -->
                        <div class="mobile-moving-card mobile-card-pos-right" data-card-index="1" data-href="{{ route('destinations.show', 'wadi-lajab-canyon') }}">
                            <div class="mobile-card-inner w-[190px] sm:w-[210px] h-[270px] sm:h-[295px] relative rounded-3xl overflow-hidden glass-ocean-overlay border transition-all duration-500">
                                <img src="/images/wadi_lajab.jpg" alt="وادي لجب" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0e3b4d]/95 via-[#164E63]/35 to-black/20"></div>
                                <div class="mobile-card-sheen"></div>

                                <div class="absolute top-3 right-3 z-10">
                                    <span class="px-2.5 py-0.5 bg-emerald-600/90 text-white text-[10px] font-bold rounded-lg backdrop-blur-md shadow-sm flex items-center gap-1">
                                        <i class="fa-solid fa-compass text-[9px]"></i> مغامرة فريدة
                                    </span>
                                </div>

                                <div class="absolute bottom-3.5 inset-x-3.5 text-center z-10">
                                    <span class="inline-block px-2.5 py-0.5 bg-[#06B6D4] text-white text-[10px] font-black rounded-full mb-1 shadow-sm">مسار المغامرات</span>
                                    <h3 class="text-white font-black text-base sm:text-lg font-heading leading-snug">وادي لجب</h3>
                                    <p class="text-sky-100/90 text-[10px] sm:text-[11px] mt-0.5">شقوق وشلالات مائية</p>
                                    <div class="text-amber-300 text-[11px] flex items-center justify-center gap-1 mt-1 font-bold">
                                        <i class="fa-solid fa-star text-amber-400 text-xs"></i>
                                        <span>4.90 (142 تقييم)</span>
                                    </div>
                                    <div class="mobile-card-cta mt-2 opacity-100 transition-opacity duration-300">
                                        <span class="text-[10px] font-black text-white bg-white/20 hover:bg-[#06B6D4] px-3 py-1 rounded-full border border-white/30 inline-flex items-center gap-1.5 backdrop-blur-sm shadow-sm">
                                            <span>استكشف الوجهة</span>
                                            <i class="fa-solid fa-arrow-left text-[9px]"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: جزر فرسان -->
                        <div class="mobile-moving-card mobile-card-pos-left" data-card-index="2" data-href="{{ route('destinations.show', 'farasan-islands-beaches') }}">
                            <div class="mobile-card-inner w-[190px] sm:w-[210px] h-[270px] sm:h-[295px] relative rounded-3xl overflow-hidden glass-ocean-overlay border transition-all duration-500">
                                <img src="/images/farasan_islands.jpg" alt="جزر فرسان" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0e3b4d]/95 via-[#164E63]/35 to-black/20"></div>
                                <div class="mobile-card-sheen"></div>

                                <div class="absolute top-3 right-3 z-10">
                                    <span class="px-2.5 py-0.5 bg-sky-600/90 text-white text-[10px] font-bold rounded-lg backdrop-blur-md shadow-sm flex items-center gap-1">
                                        <i class="fa-solid fa-water text-[9px]"></i> سحر الفيروز
                                    </span>
                                </div>

                                <div class="absolute bottom-3.5 inset-x-3.5 text-center z-10">
                                    <span class="inline-block px-2.5 py-0.5 bg-[#06B6D4] text-white text-[10px] font-black rounded-full mb-1 shadow-sm">البحر والجزر</span>
                                    <h3 class="text-white font-black text-base sm:text-lg font-heading leading-snug">جزر فرسان</h3>
                                    <p class="text-sky-100/90 text-[10px] sm:text-[11px] mt-0.5">شواطئ وشعب مرجانية</p>
                                    <div class="text-amber-300 text-[11px] flex items-center justify-center gap-1 mt-1 font-bold">
                                        <i class="fa-solid fa-star text-amber-400 text-xs"></i>
                                        <span>4.92 (198 تقييم)</span>
                                    </div>
                                    <div class="mobile-card-cta mt-2 opacity-100 transition-opacity duration-300">
                                        <span class="text-[10px] font-black text-white bg-white/20 hover:bg-[#06B6D4] px-3 py-1 rounded-full border border-white/30 inline-flex items-center gap-1.5 backdrop-blur-sm shadow-sm">
                                            <span>استكشف الوجهة</span>
                                            <i class="fa-solid fa-arrow-left text-[9px]"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Interactive Switcher Pills (Touch-Friendly Controls) -->
                    <div id="mobileHeroPills" class="flex items-center justify-center gap-1.5 sm:gap-2 pt-1 pb-1">
                        <button type="button" class="mobile-hero-pill is-active px-3 py-1.5 rounded-full text-[11px] font-bold transition-all duration-300 flex items-center gap-1.5" data-pill-index="0">
                            <i class="fa-solid fa-mountain text-xs"></i>
                            <span>الجبال والمطلات</span>
                        </button>
                        <button type="button" class="mobile-hero-pill px-3 py-1.5 rounded-full text-[11px] font-bold transition-all duration-300 flex items-center gap-1.5 text-sky-100/70 hover:text-white bg-white/10 border border-white/15" data-pill-index="1">
                            <i class="fa-solid fa-water text-xs"></i>
                            <span>وادي لجب</span>
                        </button>
                        <button type="button" class="mobile-hero-pill px-3 py-1.5 rounded-full text-[11px] font-bold transition-all duration-300 flex items-center gap-1.5 text-sky-100/70 hover:text-white bg-white/10 border border-white/15" data-pill-index="2">
                            <i class="fa-solid fa-umbrella-beach text-xs"></i>
                            <span>جزر فرسان</span>
                        </button>
                    </div>
                </div>

            </div>

            <!-- Left Column: 3D Floating Perspective Showcase Cards (Desktop Only) -->
            <div class="lg:col-span-5 hidden lg:block perspective-1500">
                <div class="relative w-full h-[480px] flex items-center justify-center">
                    
                    <!-- 3D Card 1: وادي لجب (Left Tilt) -->
                    <a href="{{ route('destinations.show', 'wadi-lajab-canyon') }}" class="hero-3d-card-left absolute -right-2 top-8 w-48 h-80 rounded-3xl overflow-hidden glass-ocean-overlay border border-white/30 group cursor-pointer" data-tilt>
                        <img src="/images/wadi_lajab.jpg" alt="وادي لجب" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#164E63]/95 via-transparent to-black/20"></div>
                        <div class="absolute bottom-4 inset-x-4 text-center">
                            <span class="inline-block px-3 py-0.5 bg-[#06B6D4] text-white text-xs font-bold rounded-full mb-1">مسار المغامرات</span>
                            <h3 class="text-white font-bold text-lg font-heading">وادي لجب</h3>
                            <div class="text-amber-300 text-xs flex items-center justify-center gap-1 mt-1 font-semibold">
                                <i class="fa-solid fa-star text-amber-400"></i>
                                <span>4.90</span>
                            </div>
                        </div>
                    </a>

                    <!-- 3D Card 2: الجبال والمطلات (Center Elevated) -->
                    <a href="{{ route('routes.show', 'mountains-viewpoints-route') }}" class="hero-3d-card-center absolute z-20 w-52 h-96 rounded-3xl overflow-hidden glass-ocean-overlay border border-white/40 group cursor-pointer shadow-2xl" data-tilt>
                        <img src="/images/al_dharb_viewpoint.jpg" alt="الجبال والمطلات" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#164E63]/95 via-transparent to-black/20"></div>
                        <div class="absolute top-4 right-4">
                            <span class="px-2.5 py-1 bg-cyan-600/90 text-white text-[11px] font-bold rounded-lg backdrop-blur-md shadow-xs">
                                <i class="fa-solid fa-cloud"></i> فوق السحاب
                            </span>
                        </div>
                        <div class="absolute bottom-5 inset-x-4 text-center">
                            <span class="inline-block px-3 py-0.5 bg-[#38BDF8] text-[#164E63] text-xs font-black rounded-full mb-1">المسار الأيقوني</span>
                            <h3 class="text-white font-black text-xl font-heading">الجبال والمطلات</h3>
                            <p class="text-sky-100/90 text-xs mt-1">فيفا والداير والريث</p>
                            <div class="text-amber-300 text-xs flex items-center justify-center gap-1 mt-1 font-bold">
                                <i class="fa-solid fa-star text-amber-400"></i>
                                <span>4.88 (184 تقييم)</span>
                            </div>
                        </div>
                    </a>

                    <!-- 3D Card 3: جزر فرسان (Right Tilt) -->
                    <a href="{{ route('destinations.show', 'farasan-islands-beaches') }}" class="hero-3d-card-right absolute -left-2 top-12 w-48 h-80 rounded-3xl overflow-hidden glass-ocean-overlay border border-white/30 group cursor-pointer" data-tilt>
                        <img src="/images/farasan_islands.jpg" alt="جزر فرسان" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#164E63]/95 via-transparent to-black/20"></div>
                        <div class="absolute bottom-4 inset-x-4 text-center">
                            <span class="inline-block px-3 py-0.5 bg-[#06B6D4] text-white text-xs font-bold rounded-full mb-1">البحر والجزر</span>
                            <h3 class="text-white font-bold text-lg font-heading">جزر فرسان</h3>
                            <div class="text-amber-300 text-xs flex items-center justify-center gap-1 mt-1 font-semibold">
                                <i class="fa-solid fa-star text-amber-400"></i>
                                <span>4.92</span>
                            </div>
                        </div>
                    </a>

                </div>
            </div>

        </div>
    </div>

    <!-- Multi-Layered Sweeping Coastal Wave Separator (Flows seamlessly into warm sand #F7F1E6) -->
    <div class="relative w-full overflow-hidden leading-none z-10 -mt-2 pointer-events-none select-none">
        <svg viewBox="0 0 1440 160" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="w-full h-16 sm:h-24 lg:h-32 block">
            <!-- Back Translucent Aqua Crest -->
            <path d="M0,58 C180,122 360,18 580,68 C820,122 1040,26 1260,72 C1340,88 1400,78 1440,66 L1440,160 L0,160 Z" fill="#4FC3D4" fill-opacity="0.22"></path>
            <!-- Mid Soft Mist Wave -->
            <path d="M0,84 C220,34 420,138 690,82 C940,30 1160,126 1440,78 L1440,160 L0,160 Z" fill="#EEF6F6" fill-opacity="0.38"></path>
            <!-- Subtle Gold Shoreline Glint -->
            <path d="M0,104 C260,148 520,56 800,106 C1060,152 1260,82 1440,104" stroke="#D9A757" stroke-opacity="0.4" stroke-width="2" fill="none"></path>
            <!-- Foreground Warm Sand Base (Seamless blend into #F7F1E6) -->
            <path d="M0,106 C260,150 520,58 800,108 C1060,154 1260,84 1440,106 L1440,160 L0,160 Z" fill="#F7F1E6"></path>
        </svg>
    </div>

</section>

{{-- ===================================================================
     1. STATS · floating 3D glass cards with live counters
     =================================================================== --}}
@php
    $statCards = [
        ['icon' => 'fa-location-dot', 'num' => '500',  'dec' => 0, 'suffix' => '+', 'text' => '500+', 'label' => 'موقع سياحي وطبيعي'],
        ['icon' => 'fa-route',        'num' => '50',   'dec' => 0, 'suffix' => '+', 'text' => '50+',  'label' => 'مسار سياحي متكامل'],
        ['icon' => 'fa-people-group', 'num' => '300',  'dec' => 0, 'suffix' => '+', 'text' => '300+', 'label' => 'مقدم خدمات ومرشد'],
        ['icon' => 'fa-star',         'num' => '4.88', 'dec' => 2, 'suffix' => '',  'text' => '4.88', 'label' => 'تقييم الزوار العام'],
    ];
@endphp
<section class="relative z-20 doc-surface-sand pt-0 pb-2 px-4 md:px-6 lg:px-8">
    <div class="max-w-[1280px] mx-auto -mt-10 sm:-mt-12">
        <div class="doc-stat-dock grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x lg:divide-x-reverse divide-white/10 overflow-hidden" data-stagger="0.08">
            @foreach($statCards as $s)
                <div class="doc-reveal flex items-center justify-center gap-3.5 px-4 sm:px-6 py-5 sm:py-6 text-right">
                    <span class="w-11 h-11 rounded-full bg-[var(--color-aqua)]/15 border border-[var(--color-aqua)]/35 text-[var(--color-aqua)] flex items-center justify-center text-base shrink-0">
                        <i class="fa-solid {{ $s['icon'] }}" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0">
                        <div class="font-mono font-bold text-xl sm:text-2xl text-[var(--color-mist)] leading-tight flex items-center gap-1">
                            <span data-counter="{{ $s['num'] }}" data-decimals="{{ $s['dec'] }}" data-suffix="{{ $s['suffix'] }}">{{ $s['text'] }}</span>@if($s['num'] === '4.88')<i class="fa-solid fa-star text-xs text-[var(--color-gold)]" aria-hidden="true"></i>@endif
                        </div>
                        <div class="text-xs sm:text-sm text-[var(--doc-ink-light-muted)] font-semibold truncate">{{ $s['label'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================================================================
     1. CATEGORIES · expanding documentary panels on warm sand (Islands active)
     =================================================================== --}}
@php
    $cats = [
        ['slug' => 'coastal-beaches',          'name' => 'الساحل',  'sub' => 'شواطئ ومياه صافية',     'title' => 'الساحل',            'text' => 'رمال ذهبية وبحر هادئ ونزهات بحرية ساحرة على مدار العام.',          'img' => '/images/coastal_beach_hd.jpg', 'icon' => 'fa-sun'],
        ['slug' => 'sea-and-islands',          'name' => 'الجزر',   'sub' => 'أرخبيل فرسان البكر',     'title' => 'الجزر',             'text' => 'أكثر من 80 جزيرة بكر بشعب مرجانية نادرة ومحميات غزلان طبيعية.',     'img' => '/images/farasan_paradise_hd.jpg', 'icon' => 'fa-anchor'],
        ['slug' => 'mountains-and-viewpoints', 'name' => 'الجبال',  'sub' => 'قمم ومطلات ضبابية',     'title' => 'الجبال والمطلات',   'text' => 'فيفا والداير وهروب.. قمم خضراء تلامس السحاب بأجواء معتدلة صيفاً.',  'img' => '/images/al_dharb_viewpoint.jpg', 'icon' => 'fa-mountain'],
        ['slug' => 'adventures-and-valleys',   'name' => 'الأودية', 'sub' => 'طبيعة ومجاري مائية',    'title' => 'الأودية والمغامرات', 'text' => 'وادي لجب وشلالات وادي بيش وشقوق صخرية أسطورية للمغامرين.',       'img' => '/images/wadi_lajab_hd.jpg', 'icon' => 'fa-compass'],
        ['slug' => 'coffee-and-farms',         'name' => 'البن',    'sub' => 'إرث البن الخولاني',     'title' => 'المدرجات والبن',    'text' => 'تذوق أندر أنواع القهوة السعودية في مزارع الأجداد التاريخية.',       'img' => '/images/coffee_terraces_hd.jpg', 'icon' => 'fa-mug-hot'],
        ['slug' => 'heritage-and-forts',       'name' => 'التراث',  'sub' => 'موروث أصيل وقرى حجرية', 'title' => 'التراث والقرى',     'text' => 'قلاع تاريخية وقرى معمارية فريدة تروي تاريخ أقدم حضارات الجزيرة.',   'img' => '/images/heritage_village_hd.jpg', 'icon' => 'fa-landmark'],
    ];
@endphp
<section id="categoriesSection" class="doc-section doc-surface-sand">
    <div class="doc-container">
        <div class="doc-reveal flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5 mb-10 sm:mb-14 text-right">
            <div class="max-w-xl">
                <span class="doc-badge mb-4"><span class="doc-badge-dot" aria-hidden="true"></span><span>تضاريس وطبيعة جازان الخلابة</span></span>
                <h2 class="doc-heading max-w-md">تنوّع استثنائي في مكان واحد</h2>
            </div>
            <p class="doc-subtitle ms-0 lg:max-w-md">الساحل والجزر والجبال والأودية والمدرجات الزراعية والتراث، وهو ما يجعل فكرة المسارات السياحية مناسبة لطبيعة المنطقة.</p>
        </div>

        {{-- Desktop: tall expanding image panels (index 1 "الجزر" active like mockup) --}}
        <div class="doc-cat-gallery hidden lg:flex doc-reveal" role="tablist" aria-label="تضاريس جازان">
            @foreach($cats as $i => $c)
                <a href="{{ route('destinations.index', ['category' => $c['slug']]) }}"
                   class="doc-cat-panel doc-media group {{ $i === 1 ? 'is-active' : '' }}"
                   data-cat-panel="{{ $i }}"
                   aria-label="{{ $c['title'] }}">
                    <img src="{{ $c['img'] }}" alt="{{ $c['title'] }}" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover">
                    <div class="doc-scrim"></div>

                    {{-- Subtle top icon medallion (centered when collapsed, top-right with 16px padding when expanded) --}}
                    <span class="doc-cat-icon absolute w-10 h-10 rounded-full bg-[var(--color-night)]/45 border border-white/30 text-[var(--color-mist)] flex items-center justify-center text-sm z-10 shadow-md transition-all duration-300" aria-hidden="true">
                        <i class="fa-solid {{ $c['icon'] }}"></i>
                    </span>

                    {{-- Collapsed state: readable vertical label + small number --}}
                    <div class="doc-cat-collapsed absolute inset-x-0 bottom-7 flex flex-col items-center gap-3 z-10 px-2">
                        <span class="[writing-mode:vertical-rl] rotate-180 text-[var(--color-mist)] font-bold text-xl leading-none">{{ $c['name'] }}</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--color-gold)]" aria-hidden="true"></span>
                        <span class="font-mono text-xs font-bold text-[var(--color-mist)]/80">0{{ $i + 1 }}</span>
                    </div>

                    {{-- Active expanded state: title, description, gold CTA --}}
                    <div class="doc-cat-expanded absolute inset-x-0 bottom-0 p-8 z-10 text-right">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[var(--color-night)]/75 border border-[var(--doc-border-dark)] text-sm font-bold text-[var(--color-aqua)] mb-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--color-gold)]" aria-hidden="true"></span>
                            <span>{{ $c['sub'] }}</span>
                        </span>
                        <h3 class="text-3xl font-bold text-[var(--color-mist)] font-heading leading-tight">{{ $c['title'] }}</h3>
                        <p class="mt-2.5 text-base text-[var(--doc-ink-light-muted)] leading-[1.7] max-w-md">{{ $c['text'] }}</p>
                        <span class="doc-btn-gold mt-5 !py-2.5 !px-6 !text-sm !min-h-[44px]">
                            <span>استكشف الوجهات</span>
                            <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Mobile & Tablet: swipeable snap cards --}}
        <div class="lg:hidden flex gap-4 overflow-x-auto snap-x snap-mandatory no-scrollbar pb-2 -mx-4 px-4">
            @foreach($cats as $c)
                <a href="{{ route('destinations.index', ['category' => $c['slug']]) }}"
                   class="doc-media snap-start shrink-0 w-[82vw] max-w-[300px] h-[390px] rounded-[24px] block relative shadow-[var(--doc-shadow-card)]">
                    <img src="{{ $c['img'] }}" alt="{{ $c['title'] }}" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover">
                    <div class="doc-scrim"></div>
                    <div class="absolute inset-x-0 bottom-0 p-6 z-10 text-right">
                        <span class="inline-flex items-center gap-2 text-sm font-bold text-[var(--color-aqua)] mb-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--color-gold)]" aria-hidden="true"></span>
                            <span>{{ $c['sub'] }}</span>
                        </span>
                        <h3 class="text-2xl font-bold text-[var(--color-mist)] font-heading leading-tight">{{ $c['title'] }}</h3>
                        <p class="mt-2 text-base text-[var(--doc-ink-light-muted)] leading-relaxed line-clamp-2">{{ $c['text'] }}</p>
                        <span class="doc-btn-gold mt-4 !py-2 !px-5 !text-sm !min-h-[44px]">
                            <span>استكشف الوجهات</span>
                            <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================================================================
     2. VALUE PROPS · dark misty-mountain backdrop + 01-05 journey line
     =================================================================== --}}
@php
    $values = [
        ['n' => '01', 'icon' => 'fa-calendar-check',     'title' => 'سهولة التخطيط',        'text' => 'جدول زمني متكامل وواضح يوفر وقت وجهد المسافر ويمنع التشتت بين المواقع.'],
        ['n' => '02', 'icon' => 'fa-bullseye',           'title' => 'دقة في الاختيار',      'text' => 'معلومات موثوقة ومحدثة لكل موقع ومسار، مع تفاصيل الأوقات والخدمات المتوفرة.'],
        ['n' => '03', 'icon' => 'fa-handshake-angle',    'title' => 'تجارب أصلية وتفاعلية', 'text' => 'مرشدون محليون، مزارع بن خولاني، ورحلات بحرية فريدة يقودها أهالي جازان.'],
        ['n' => '04', 'icon' => 'fa-location-crosshairs','title' => 'اكتشاف محطات جديدة',  'text' => 'تنبيهات ذكية للمواقع والخدمات القريبة على مسار رحلتك دون تفويت أي متعة.'],
        ['n' => '05', 'icon' => 'fa-shield-heart',       'title' => 'سياحة آمنة',           'text' => 'توجيهات وإرشادات وتنبيهات الطقس وتوافر التغطية ومعلومات السلامة أولاً بأول.'],
    ];
@endphp
<section id="valuesSection" class="doc-section doc-scenic-section">
    <img src="/images/mountain_viewpoints_hd.jpg" alt="" aria-hidden="true" loading="lazy" decoding="async" class="doc-scenic-bg opacity-35">
    <div class="doc-scenic-scrim"></div>

    <div class="doc-container">
        <div class="doc-reveal text-center max-w-3xl mx-auto mb-12 sm:mb-16">
            <span class="doc-badge mb-4"><span class="doc-badge-dot" aria-hidden="true"></span><span>منصة رقمية موحدة وشاملة</span></span>
            <h2 class="doc-heading !text-[var(--color-mist)]">مَطَلّ يجمع كل ما تحتاجه في رحلة واحدة</h2>
            <p class="doc-subtitle mx-auto mt-4 !text-[var(--doc-ink-light-muted)]">بدل أن تبحث في مصادر متفرقة، يقدم لك مَطَلّ حلولاً متكاملة لتخطيط وتجربة لا تُنسى في كافة أرجاء جازان.</p>
        </div>

        <div class="relative">
            {{-- Desktop horizontal connecting line --}}
            <div class="hidden lg:block absolute top-[26px] inset-x-[10%] h-[1.5px] pointer-events-none"
                 style="background: linear-gradient(270deg, transparent 0%, var(--color-aqua) 20%, var(--color-gold) 50%, var(--color-aqua) 80%, transparent 100%); opacity: 0.65;"
                 aria-hidden="true"></div>

            {{-- Mobile vertical timeline line --}}
            <div class="lg:hidden absolute top-6 bottom-6 right-[25px] w-[2px] pointer-events-none"
                 style="background: linear-gradient(180deg, var(--color-gold) 0%, var(--color-aqua) 100%); opacity: 0.45;"
                 aria-hidden="true"></div>

            <ol class="relative grid grid-cols-1 lg:grid-cols-5 gap-5 items-stretch" data-stagger="0.08">
                @foreach($values as $v)
                    <li class="doc-reveal group flex lg:flex-col items-start lg:items-center gap-4 lg:gap-0 text-right lg:text-center">
                        {{-- Circular Icon Node on the line --}}
                        <div class="relative z-10 w-[52px] h-[52px] rounded-full bg-[var(--color-night)] border border-[var(--color-aqua)]/55 text-[var(--color-aqua)] flex items-center justify-center text-base shrink-0 lg:mb-6 shadow-lg">
                            <i class="fa-solid {{ $v['icon'] }}" aria-hidden="true"></i>
                        </div>

                        {{-- Dark frosted card --}}
                        <div class="doc-card-glass w-full p-5 sm:p-6 grow flex flex-col">
                            <span class="font-mono text-sm font-bold text-[var(--color-gold)] mb-1.5">{{ $v['n'] }}</span>
                            <h3 class="text-lg sm:text-xl font-bold text-[var(--color-mist)] font-heading leading-snug mb-2">{{ $v['title'] }}</h3>
                            <p class="text-base text-[var(--doc-ink-light-muted)] leading-[1.7]">{{ $v['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

{{-- ===================================================================
     3. MERGED ROUTES · 2 top + 3 middle + 1 golden sunset panorama
     =================================================================== --}}
@php
    $routeModels = (isset($allRoutes) && $allRoutes->count() >= 6) ? $allRoutes->values() : collect();
    $fallbackRoutes = [
        ['slug' => 'mountains-viewpoints-route', 'img' => '/images/al_dharb_viewpoint.jpg',   'badge' => '01', 'category' => 'الجبال والمطلات', 'title' => 'مسار الجبال والمطلات',      'text' => 'استكشف قمم فيفا والداير والريث، وانغمس في أجواء الضباب والمدرجات الزراعية وإطلالات ساحرة فوق السحاب.',      'duration' => '3 أيام',   'stops' => 7, 'difficulty' => 'متوسط', 'rating' => '4.88'],
        ['slug' => 'saudi-coffee-route',         'img' => '/images/coffee_terraces_hd.jpg',   'badge' => '02', 'category' => 'البن السعودي',    'title' => 'مسار البن السعودي الخولاني', 'text' => 'مزارع البن في جبال الداير، حصاد الحبوب، وتجربة تحميص القهوة الأصلية.',                                      'duration' => 'يوم واحد', 'stops' => 6, 'difficulty' => 'سهل',   'rating' => '4.95'],
        ['slug' => 'wadi-lajab-adventure-route', 'img' => '/images/wadi_lajab_hd.jpg',        'badge' => '03', 'category' => 'المغامرات',       'title' => 'مسار المغامرات · وادي لجب',  'text' => 'عش تجربة السير والمشي المائي بين شقوق الصخور الشاهقة، الشلالات المتدفقة، والمياه العذبة في قلب الريث.',     'duration' => 'يوم واحد', 'stops' => 5, 'difficulty' => 'صعب',   'rating' => '4.92'],
        ['slug' => 'farasan-marine-route',       'img' => '/images/farasan_paradise_hd.jpg',  'badge' => '04', 'category' => 'البحري',          'title' => 'المسار البحري وجزر فرسان',   'text' => 'إبحار بالعبارات واليخوت، غوص بين الشعب المرجانية الفيروزية، وزيارة قرية القصار وغابات المانجروف الساحرة.',   'duration' => 'يومان',    'stops' => 6, 'difficulty' => 'سهل',   'rating' => '4.90'],
        ['slug' => 'heritage-and-culture-route', 'img' => '/images/heritage_village_hd.jpg',  'badge' => '05', 'category' => 'التراثي',         'title' => 'المسار التراثي والثقافي',    'text' => 'القرية التراثية، القلاع التاريخية، ومهرجانات الفنون الشعبية.',                                                'duration' => 'يوم واحد', 'stops' => 5, 'difficulty' => 'متوسط', 'rating' => '4.80'],
        ['slug' => 'family-entertainment-route', 'img' => '/images/footer_sunset_coast.jpg',  'badge' => '06', 'category' => 'العائلي',         'title' => 'المسار العائلي الترفيهي',    'text' => 'كورنيش جازان والواجهات البحرية وأنشطة تناسب جميع أفراد الأسرة.',                                             'duration' => null,       'stops' => null, 'difficulty' => null,  'rating' => null],
    ];

    $unifiedRoutes = $routeModels->isNotEmpty()
        ? $routeModels->take(6)->map(fn ($r) => [
            'slug'       => $r->slug,
            'img'        => $r->slug === 'family-entertainment-route' ? '/images/footer_sunset_coast.jpg' : ($r->image ?: '/images/al_dharb_viewpoint.jpg'),
            'badge'      => $r->badge,
            'category'   => $r->category,
            'title'      => $r->title,
            'text'       => $r->description,
            'duration'   => $r->duration_text,
            'stops'      => is_array($r->stops) && count($r->stops) ? count($r->stops) : null,
            'difficulty' => $r->difficulty,
            'rating'     => $r->rating ? number_format((float) $r->rating, 2) : null,
        ])->values()->all()
        : $fallbackRoutes;

    $featuredRoute = $unifiedRoutes[0];
    $secondRoute = $unifiedRoutes[1] ?? null;
    $middleRoutes = array_slice($unifiedRoutes, 2, 3);
    $sunsetRoute = $unifiedRoutes[5] ?? null;
@endphp
<section id="routesSection" class="doc-section doc-surface-dark border-t border-[var(--doc-border-dark)]/40">
    <div class="doc-container">
        <x-mg.section-head
            align="right"
            badge="تجارب متكاملة صممت لك"
            icon="fa-route"
            title="اكتشف المسارات الستة"
            subtitle="رحلات سياحية متسلسلة تأخذك في قلب الطبيعة وثقافة جازان الأصيلة — اختر مسارك وانطلق."
            :href="route('routes.index')"
            linkLabel="عرض جميع المسارات" />

        {{-- Top Row: Featured (7 cols) + Second (5 cols) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
            <a href="{{ route('routes.show', $featuredRoute['slug']) }}"
               class="doc-media doc-reveal lg:col-span-7 group rounded-[24px] min-h-[360px] lg:min-h-[420px] block relative border border-[var(--doc-border-dark)] shadow-[var(--doc-shadow-card-dark)]">
                <img src="{{ $featuredRoute['img'] }}" alt="{{ $featuredRoute['title'] }}" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover">
                <div class="doc-scrim"></div>
                <div class="absolute top-6 inset-x-6 flex items-center justify-between gap-2 z-10">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[var(--color-night)]/82 border border-[var(--doc-border-dark)] text-sm font-bold text-[var(--color-mist)]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--color-gold)]" aria-hidden="true"></span>
                        <span>{{ $featuredRoute['badge'] }}</span>
                    </span>
                    @if($featuredRoute['rating'])
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[var(--color-night)]/82 border border-[var(--doc-border-dark)] text-sm font-bold text-[var(--color-mist)]">
                            <i class="fa-solid fa-star text-xs text-[var(--color-gold)]" aria-hidden="true"></i>
                            <span>{{ $featuredRoute['rating'] }}</span>
                        </span>
                    @endif
                </div>
                <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8 z-10 text-right">
                    <h3 class="text-2xl sm:text-3xl font-bold text-[var(--color-mist)] font-heading leading-tight">{{ $featuredRoute['title'] }}</h3>
                    <p class="mt-2.5 text-base text-[var(--doc-ink-light-muted)] leading-[1.7] max-w-xl line-clamp-2">{{ $featuredRoute['text'] }}</p>
                    <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm font-bold text-[var(--color-mist)]">
                        @if($featuredRoute['duration'])<span class="inline-flex items-center gap-1.5"><i class="fa-regular fa-clock text-[var(--color-aqua)]" aria-hidden="true"></i>{{ $featuredRoute['duration'] }}</span>@endif
                        @if($featuredRoute['stops'])<span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-location-dot text-[var(--color-aqua)]" aria-hidden="true"></i>{{ $featuredRoute['stops'] }} محطات</span>@endif
                        @if($featuredRoute['difficulty'])<span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-signal text-[var(--color-aqua)]" aria-hidden="true"></i>{{ $featuredRoute['difficulty'] }}</span>@endif
                    </div>
                </div>
            </a>

            @if($secondRoute)
                <a href="{{ route('routes.show', $secondRoute['slug']) }}"
                   class="doc-media doc-reveal hidden lg:block lg:col-span-5 group rounded-[24px] min-h-[420px] relative border border-[var(--doc-border-dark)] shadow-[var(--doc-shadow-card-dark)]">
                    <img src="{{ $secondRoute['img'] }}" alt="{{ $secondRoute['title'] }}" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover">
                    <div class="doc-scrim"></div>
                    <div class="absolute top-6 inset-x-6 flex items-center justify-between gap-2 z-10">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[var(--color-night)]/82 border border-[var(--doc-border-dark)] text-sm font-bold text-[var(--color-mist)]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--color-gold)]" aria-hidden="true"></span>
                            <span>{{ $secondRoute['badge'] }}</span>
                        </span>
                        @if($secondRoute['rating'])
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[var(--color-night)]/82 border border-[var(--doc-border-dark)] text-sm font-bold text-[var(--color-mist)]">
                                <i class="fa-solid fa-star text-xs text-[var(--color-gold)]" aria-hidden="true"></i>
                                <span>{{ $secondRoute['rating'] }}</span>
                            </span>
                        @endif
                    </div>
                    <div class="absolute inset-x-0 bottom-0 p-7 z-10 text-right">
                        <h3 class="text-2xl font-bold text-[var(--color-mist)] font-heading leading-snug">{{ $secondRoute['title'] }}</h3>
                        <p class="mt-2 text-base text-[var(--doc-ink-light-muted)] leading-relaxed line-clamp-2">{{ $secondRoute['text'] }}</p>
                        <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-sm font-bold text-[var(--color-mist)]">
                            @if($secondRoute['duration'])<span class="inline-flex items-center gap-1.5"><i class="fa-regular fa-clock text-[var(--color-aqua)]" aria-hidden="true"></i>{{ $secondRoute['duration'] }}</span>@endif
                            @if($secondRoute['stops'])<span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-location-dot text-[var(--color-aqua)]" aria-hidden="true"></i>{{ $secondRoute['stops'] }} محطات</span>@endif
                        </div>
                    </div>
                </a>
            @endif
        </div>

        {{-- Middle Row: 3 equal scenic route cards (Desktop) --}}
        <div class="hidden lg:grid lg:grid-cols-3 gap-5 mt-5" data-stagger="0.08">
            @foreach($middleRoutes as $mr)
                <a href="{{ route('routes.show', $mr['slug']) }}"
                   class="doc-media doc-reveal group rounded-[24px] min-h-[300px] relative border border-[var(--doc-border-dark)] shadow-[var(--doc-shadow-card-dark)]">
                    <img src="{{ $mr['img'] }}" alt="{{ $mr['title'] }}" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover">
                    <div class="doc-scrim"></div>
                    <div class="absolute top-6 inset-x-6 flex items-center justify-between gap-2 z-10">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[var(--color-night)]/82 border border-[var(--doc-border-dark)] text-sm font-bold text-[var(--color-mist)]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--color-gold)]" aria-hidden="true"></span>
                            <span>{{ $mr['badge'] }}</span>
                        </span>
                        @if($mr['rating'])
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[var(--color-night)]/82 text-sm font-bold text-[var(--color-mist)]">
                                <i class="fa-solid fa-star text-xs text-[var(--color-gold)]" aria-hidden="true"></i>
                                <span>{{ $mr['rating'] }}</span>
                            </span>
                        @endif
                    </div>
                    <div class="absolute inset-x-0 bottom-0 p-6 z-10 text-right">
                        <h3 class="text-xl font-bold text-[var(--color-mist)] font-heading leading-snug">{{ $mr['title'] }}</h3>
                        <p class="mt-1.5 text-base text-[var(--doc-ink-light-muted)] leading-relaxed line-clamp-2">{{ $mr['text'] }}</p>
                        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm font-bold text-[var(--color-mist)]">
                            @if($mr['duration'])<span class="inline-flex items-center gap-1.5"><i class="fa-regular fa-clock text-[var(--color-aqua)]" aria-hidden="true"></i>{{ $mr['duration'] }}</span>@endif
                            @if($mr['stops'])<span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-location-dot text-[var(--color-aqua)]" aria-hidden="true"></i>{{ $mr['stops'] }} محطات</span>@endif
                            @if($mr['difficulty'])<span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-signal text-[var(--color-aqua)]" aria-hidden="true"></i>{{ $mr['difficulty'] }}</span>@endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Bottom Row: Panoramic Golden Sunset Banner for Route #6 (Desktop) --}}
        @if($sunsetRoute)
            <a href="{{ route('routes.show', $sunsetRoute['slug']) }}"
               class="doc-media doc-reveal hidden lg:block mt-5 group rounded-[24px] min-h-[280px] relative border border-[var(--doc-border-dark)] shadow-[var(--doc-shadow-card-dark)]">
                <img src="{{ $sunsetRoute['img'] }}" alt="{{ $sunsetRoute['title'] }}" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover object-center">
                <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(90deg, rgba(6,32,43,0.92) 0%, rgba(6,32,43,0.55) 55%, rgba(6,32,43,0.18) 100%);"></div>
                <div class="relative z-10 h-full min-h-[280px] p-8 sm:p-10 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
                    <div class="text-right max-w-2xl">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[var(--color-night)]/82 border border-[var(--doc-border-dark)] text-sm font-bold text-[var(--color-mist)] mb-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--color-gold)]" aria-hidden="true"></span>
                            <span>{{ $sunsetRoute['badge'] }} · {{ $sunsetRoute['category'] ?? 'للعائلة' }}</span>
                        </span>
                        <h3 class="text-3xl font-bold text-[var(--color-mist)] font-heading leading-tight">{{ $sunsetRoute['title'] }}</h3>
                        <p class="mt-2 text-base text-[var(--doc-ink-light-muted)] leading-[1.7]">{{ $sunsetRoute['text'] }}</p>
                    </div>
                    <span class="doc-btn-gold shrink-0">
                        <span>استكشف المسار</span>
                        <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>
                    </span>
                </div>
            </a>
        @endif

        {{-- Mobile / Tablet: swipeable snap cards for the other 5 routes --}}
        <div class="lg:hidden flex gap-4 overflow-x-auto snap-x snap-mandatory no-scrollbar mt-5 pb-2 -mx-4 px-4">
            @foreach(array_slice($unifiedRoutes, 1) as $br)
                <a href="{{ route('routes.show', $br['slug']) }}"
                   class="doc-media snap-start shrink-0 w-[84vw] max-w-[320px] h-[360px] rounded-[24px] block relative shadow-[var(--doc-shadow-card-dark)] border border-[var(--doc-border-dark)]">
                    <img src="{{ $br['img'] }}" alt="{{ $br['title'] }}" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover">
                    <div class="doc-scrim"></div>
                    <div class="absolute top-5 inset-x-5 flex items-center justify-between gap-2 z-10">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[var(--color-night)]/82 text-sm font-bold text-[var(--color-mist)]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--color-gold)]" aria-hidden="true"></span>
                            <span>{{ $br['badge'] }}</span>
                        </span>
                        @if($br['rating'])
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[var(--color-night)]/82 text-sm font-bold text-[var(--color-mist)]">
                                <i class="fa-solid fa-star text-xs text-[var(--color-gold)]" aria-hidden="true"></i>
                                <span>{{ $br['rating'] }}</span>
                            </span>
                        @endif
                    </div>
                    <div class="absolute inset-x-0 bottom-0 p-5 z-10 text-right">
                        <h3 class="text-xl font-bold text-[var(--color-mist)] font-heading leading-snug">{{ $br['title'] }}</h3>
                        <p class="mt-2 text-base text-[var(--doc-ink-light-muted)] leading-relaxed line-clamp-2">{{ $br['text'] }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================================================================
     4. 7-STOP JOURNEY · storyboard card ABOVE gold-highlighted timeline
     =================================================================== --}}
@php
    $stations = [
        ['step' => 1, 'title' => 'مدينة جازان',         'subtitle' => 'نقطة الانطلاق والتجهيز',        'desc' => 'نقطة الانطلاق والتجمع وتجهيز المركبات والتعريف بالمرشد السياحي ومسار الرحلة اليومية واستلام ضيافة الصباح.',           'icon' => 'fa-car',            'time' => '07:30 ص', 'elevation' => '40 م',    'tag' => 'تجهيز وانطلاق',   'image' => '/images/jazan_coastal_beach.jpg'],
        ['step' => 2, 'title' => 'صعود فيفا',           'subtitle' => 'عناق السحاب والمدرجات',         'desc' => 'عبور الطرق المعلقة الشاهقة والتمتع بظاهرة بحر الضباب ومشاهدة المدرجات الخضراء المصنفة كأعجوبة معمارية زراعية.',      'icon' => 'fa-mountain',       'time' => '09:00 ص', 'elevation' => '1,800 م', 'tag' => 'بانوراما وضباب',  'image' => '/images/al_dharb_viewpoint.jpg'],
        ['step' => 3, 'title' => 'مزرعة البن الخولاني', 'subtitle' => 'تجربة التراث الزراعي العريق',   'desc' => 'جولة حية بين شجيرات البن الخولاني المعمّرة، والتعرف على مراحل الجني والتجفيف، وتذوق فنجان القهوة السعودية الفاخرة.', 'icon' => 'fa-mug-hot',        'time' => '11:00 ص', 'elevation' => '1,650 م', 'tag' => 'تذوق وضيافة',     'image' => '/images/coffee_terraces_hd.jpg'],
        ['step' => 4, 'title' => 'الغداء الجازاني',     'subtitle' => 'مأدبة شعبية في قلب الطبيعة',    'desc' => 'جلسة تقليدية مع مأدبة غداء شعبية حافلة بخيرات المنطقة: سمك المغش، خبز الميفا الحار، والمرق الجبلي المنعش.',           'icon' => 'fa-utensils',       'time' => '01:30 م', 'elevation' => '1,500 م', 'tag' => 'مذاقات أصيلة',    'image' => '/images/detail_village.jpg'],
        ['step' => 5, 'title' => 'مطل الريث',           'subtitle' => 'وقفة تأمل واستراحة فوق القمم',  'desc' => 'وقفة تصوير بانورامية فوق السحاب وتأمل تشكيلات الجبال الشاهقة والتقاط صور تذكارية في أعلى شرفة بالمنطقة.',             'icon' => 'fa-camera',         'time' => '03:30 م', 'elevation' => '2,050 م', 'tag' => 'تصوير استثنائي',  'image' => '/images/jazan_alreeth_viewpoint.jpg'],
        ['step' => 6, 'title' => 'وادي لجب',            'subtitle' => 'مغامرة الشقوق والصخور المائية', 'desc' => 'مغامرة مشي واستكشاف خفيفة بين الشقوق الصخرية الشاهقة، وسماع خرير المياه العذبة والشلالات الجارية.',                   'icon' => 'fa-person-hiking',  'time' => '05:00 م', 'elevation' => '650 م',   'tag' => 'مغامرة واستكشاف', 'image' => '/images/wadi_lajab_hd.jpg'],
        ['step' => 7, 'title' => 'العودة للمدينة',      'subtitle' => 'ختام الرحلة واقتناء الهدايا',   'desc' => 'النزول التدريجي نحو جازان محملين بالذكريات والصور الجميلة واقتناء منتجات البن والعسل الطبيعي من المزارعين.',           'icon' => 'fa-flag-checkered', 'time' => '07:30 م', 'elevation' => '40 م',    'tag' => 'ذكريات وهدايا',   'image' => '/images/footer_sunset_coast.jpg'],
    ];
    $st0 = $stations[0];
@endphp
<section id="journey" class="doc-section doc-scenic-section border-t border-[var(--doc-border-dark)]/40">
    <img src="/images/heritage_village_hd.jpg" alt="" aria-hidden="true" loading="lazy" decoding="async" class="doc-scenic-bg opacity-15">
    <div class="doc-scenic-scrim"></div>

    <div class="doc-container">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-10">
            <x-mg.section-head
                class="!mb-0"
                align="right"
                badge="نموذج رحلة متكاملة · مسار القمم والمطلات"
                icon="fa-mountain"
                title="مسار جبال جازان: الرحلة في 7 محطات"
                subtitle="انقر على أي محطة لاستكشاف برنامجها، تفاصيل التوقف، والمذاق الأصيل المعدّ لك من الصباح حتى المساء." />

            <div class="doc-reveal shrink-0 flex items-center gap-4">
                <div class="font-mono font-bold text-3xl text-[var(--color-gold)] leading-none" id="stHeaderStep">01</div>
                <div class="text-sm text-[var(--doc-ink-light-muted)]">
                    <span class="block font-bold text-[var(--color-mist)]">من 07 محطات</span>
                    <div class="w-28 h-1.5 rounded-full bg-white/15 overflow-hidden mt-1.5">
                        <div id="stHeaderProgress" class="h-full rounded-full bg-[var(--color-gold)] transition-transform duration-500 origin-right" style="transform: scaleX(0.143);"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MAIN STORYBOARD CARD FIRST (matches mockup) --}}
        <div id="stCard" class="doc-card-glass doc-reveal overflow-hidden mb-8">
            <div class="grid lg:grid-cols-12 items-stretch">
                {{-- Editorial Dark Glass Panel (5 cols, RIGHT in RTL) --}}
                <div class="lg:col-span-5 p-6 sm:p-8 lg:p-10 flex flex-col justify-between text-right order-2 lg:order-1">
                    <div class="space-y-4">
                        <div class="inline-flex items-center gap-2 text-sm font-bold text-[var(--color-aqua)]">
                            <i id="stIcon" class="fa-solid {{ $st0['icon'] }}" aria-hidden="true"></i>
                            <span id="stBadge">المحطة 1 من 7 · مسار جبال جازان</span>
                        </div>
                        <div>
                            <h3 id="stTitle" class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[var(--color-mist)] font-heading leading-tight">{{ $st0['title'] }}</h3>
                            <p id="stSub" class="text-base font-bold text-[var(--color-aqua)] mt-1.5">{{ $st0['subtitle'] }}</p>
                        </div>
                        <p id="stDesc" class="text-base text-[var(--doc-ink-light-muted)] leading-[1.75]">{{ $st0['desc'] }}</p>

                        <dl class="grid grid-cols-3 gap-3 pt-2">
                            <div class="rounded-2xl bg-white/6 border border-white/12 p-3 text-center">
                                <dt class="text-xs text-[var(--doc-ink-light-muted)] mb-1">الوقت</dt>
                                <dd id="stStatTime" class="text-sm font-bold text-[var(--color-mist)] font-mono">{{ $st0['time'] }}</dd>
                            </div>
                            <div class="rounded-2xl bg-white/6 border border-white/12 p-3 text-center">
                                <dt class="text-xs text-[var(--doc-ink-light-muted)] mb-1">الارتفاع</dt>
                                <dd id="stElev" class="text-sm font-bold text-[var(--color-aqua)] font-mono">{{ $st0['elevation'] }}</dd>
                            </div>
                            <div class="rounded-2xl bg-white/6 border border-white/12 p-3 text-center">
                                <dt class="text-xs text-[var(--doc-ink-light-muted)] mb-1">النشاط</dt>
                                <dd id="stStatTag" class="text-sm font-bold text-[var(--color-mist)] truncate">{{ $st0['tag'] }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-8 pt-5 border-t border-white/12 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-1.5" id="stDots">
                            @foreach($stations as $i => $st)
                                <button type="button" data-station-dot="{{ $i }}" aria-label="الانتقال للمحطة {{ $st['step'] }}"
                                        class="st-dot h-2 rounded-full transition-all duration-300 cursor-pointer {{ $i === 0 ? 'w-7 bg-[var(--color-gold)]' : 'w-2 bg-white/30' }}"></button>
                            @endforeach
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" id="stPrev" class="w-11 h-11 rounded-full bg-white/10 border border-white/20 text-[var(--color-mist)] flex items-center justify-center cursor-pointer" aria-label="المحطة السابقة">
                                <i class="fa-solid fa-chevron-right text-sm" aria-hidden="true"></i>
                            </button>
                            <button type="button" id="stNext" class="doc-btn-gold !py-2.5 !px-5 !text-sm !min-h-[44px]" aria-label="المحطة التالية">
                                <span>التالية</span>
                                <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Large Scenic Crossfading Image (7 cols, LEFT in RTL) --}}
                <div class="relative lg:col-span-7 min-h-[280px] sm:min-h-[380px] lg:min-h-[480px] overflow-hidden bg-[var(--color-night)] order-1 lg:order-2">
                    @foreach($stations as $i => $st)
                        <img src="{{ $st['image'] }}"
                             alt="{{ $st['title'] }}"
                             data-station-img="{{ $i }}"
                             loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                             decoding="async"
                             class="absolute inset-0 w-full h-full object-cover transition-opacity duration-500 {{ $i === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}">
                    @endforeach
                    <div class="doc-scrim"></div>
                    <div class="absolute top-6 inset-x-6 flex items-center justify-between gap-2 z-10">
                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[var(--color-night)]/82 border border-[var(--doc-border-dark)] text-sm font-bold text-[var(--color-mist)]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--color-gold)]" aria-hidden="true"></span>
                            <span id="stTag">{{ $st0['tag'] }}</span>
                        </span>
                        <span id="stTime" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[var(--color-night)]/82 border border-[var(--doc-border-dark)] text-sm font-mono font-bold text-[var(--color-aqua)]">{{ $st0['time'] }}</span>
                    </div>
                    <div class="absolute bottom-5 end-6 z-10 font-mono text-6xl sm:text-7xl font-bold text-[var(--color-mist)]/85 leading-none" id="stNum">01</div>
                </div>
            </div>
        </div>

        {{-- 7-STOP TIMELINE RAIL BELOW CARD (gold active node, matches mockup) --}}
        <div class="relative doc-reveal">
            <div class="hidden lg:block absolute top-[22px] inset-x-[6%] h-[2px] bg-white/15 pointer-events-none" aria-hidden="true">
                <div id="stTrackProgress" class="h-full bg-[var(--color-gold)] transition-transform duration-500 origin-right" style="transform: scaleX(0);"></div>
            </div>

            <div id="stTimelineScroll" class="relative overflow-x-auto no-scrollbar snap-x snap-mandatory -mx-4 px-4 lg:mx-0 lg:px-0 pb-2 lg:pb-0">
                <div class="flex lg:grid lg:grid-cols-7 gap-3 w-max lg:w-full">
                    @foreach($stations as $i => $st)
                        <button type="button" data-station="{{ $i }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                                class="doc-stop-node snap-start shrink-0 min-w-[116px] lg:min-w-0 flex flex-col items-center gap-2.5 text-center cursor-pointer focus:outline-none {{ $i === 0 ? 'is-active is-passed' : '' }}">
                            <span class="doc-stop-circle relative z-10 w-11 h-11 rounded-full bg-[var(--color-night)] border-2 border-white/25 text-[var(--color-mist)] flex items-center justify-center text-sm transition-transform duration-300">
                                <i class="fa-solid {{ $st['icon'] }}" aria-hidden="true"></i>
                            </span>
                            <span class="doc-stop-label text-sm font-bold text-[var(--doc-ink-light-muted)] whitespace-nowrap lg:whitespace-normal leading-snug">{{ $st['title'] }}</span>
                            <span class="font-mono text-xs text-[var(--doc-ink-light-muted)]/70">{{ $st['time'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================
     5. SMART TOURISM MAP · warm sand + dark oceanic CartoDB map + thumbnails
     =================================================================== --}}
@php
    $mapFilters = [
        ['all', 'كل الوجهات', 12, 'fa-layer-group'],
        ['mountains-and-viewpoints', 'الجبال والمطلات', 3, 'fa-mountain'],
        ['sea-and-islands', 'الجزر والشواطئ', 3, 'fa-umbrella-beach'],
        ['adventures-and-valleys', 'الأودية والمغامرات', 3, 'fa-person-hiking'],
        ['coffee-and-farms', 'البن والمزارع', 2, 'fa-mug-hot'],
        ['heritage-and-forts', 'التراث والحصون', 1, 'fa-chess-rook'],
    ];
@endphp
<section id="smartMapSection" class="doc-section doc-surface-sand">
    <div class="doc-container">
        <x-mg.section-head
            align="right"
            badge="استكشاف جغرافي تفاعلي حي"
            icon="fa-map-location-dot"
            title="الخريطة السياحية الذكية"
            subtitle="استعرض شبكة الوجهات المتصلة وتعرّف على المعالم القريبة من مسارك في آنٍ واحد مع بيانات الارتفاع والتقييمات."
            :href="route('map.index')"
            linkLabel="فتح الخريطة الكاملة" />

        {{-- Filter Chips --}}
        <div class="doc-reveal flex items-center gap-2.5 overflow-x-auto no-scrollbar pb-2 mb-6 -mx-4 px-4 md:mx-0 md:px-0">
            @foreach($mapFilters as $i => $mf)
                <button type="button" data-map-filter="{{ $mf[0] }}"
                        class="map-filter-btn doc-filter-chip shrink-0 inline-flex items-center gap-2 cursor-pointer {{ $i === 0 ? 'is-active' : '' }}">
                    <i class="fa-solid {{ $mf[3] }} text-xs" aria-hidden="true"></i>
                    <span>{{ $mf[1] }}</span>
                    <span class="font-mono text-xs opacity-75">{{ $mf[2] }}</span>
                </button>
            @endforeach
        </div>

        {{-- Dark Framed Map + Thumbnail Side List / Mobile Bottom Sheet --}}
        <div class="doc-reveal rounded-[24px] overflow-hidden border border-[var(--doc-border-light)] shadow-[var(--doc-shadow-card-dark)] bg-[var(--color-night)]">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
                {{-- Map Canvas (DARK CartoDB tiles!) --}}
                <div class="lg:col-span-8 min-w-0 relative doc-dark-map bg-[var(--color-night)]">
                    <div id="homeInteractiveMap" class="isolate w-full h-[380px] sm:h-[460px] lg:h-[580px] z-0"></div>
                    <div class="pointer-events-none absolute top-5 inset-x-5 z-[400] flex items-center justify-between gap-2">
                        <span class="pointer-events-auto inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-[var(--color-night)]/88 text-[var(--color-mist)] text-sm font-bold border border-[var(--doc-border-dark)]">
                            <span class="w-2 h-2 rounded-full bg-[var(--color-gold)]" aria-hidden="true"></span>
                            <span id="mapLiveCount">جاري تحميل الوجهات...</span>
                        </span>
                        <button type="button" id="mapResetBtn" class="pointer-events-auto min-h-[44px] inline-flex items-center gap-2 px-4 rounded-full bg-white text-[var(--color-deep)] text-sm font-bold shadow-md cursor-pointer">
                            <i class="fa-solid fa-crosshairs text-[var(--color-teal)]" aria-hidden="true"></i>
                            <span class="hidden sm:inline">إعادة ضبط</span>
                        </button>
                    </div>
                </div>

                {{-- Desktop Synced Side List (with destination thumbnails!) / Mobile Bottom Sheet --}}
                <aside id="mapBottomSheet" class="doc-map-sheet lg:col-span-4 min-w-0 bg-[var(--color-night)] text-[var(--color-mist)] border-t lg:border-t-0 lg:border-r border-[var(--doc-border-dark)] flex flex-col">
                    <button type="button" id="mapSheetToggle"
                            class="lg:hidden w-full min-h-[52px] px-5 py-3 flex items-center justify-between gap-3 text-right cursor-pointer border-b border-white/10"
                            aria-expanded="true" aria-controls="mapSidebarList">
                        <span class="flex items-center gap-2.5">
                            <span class="w-8 h-1 rounded-full bg-white/30" aria-hidden="true"></span>
                            <span class="text-base font-bold text-[var(--color-mist)]">الوجهات المعروضة (<span id="mapSidebarCountMobile">12</span>)</span>
                        </span>
                        <i id="mapSheetChev" class="fa-solid fa-chevron-down text-xs text-[var(--color-aqua)] transition-transform duration-300" aria-hidden="true"></i>
                    </button>

                    <div class="hidden lg:flex items-center justify-between gap-3 p-5 border-b border-white/10">
                        <h3 class="text-lg font-bold font-heading text-[var(--color-mist)]">الوجهات المعروضة</h3>
                        <span id="mapSidebarCount" class="px-3 py-1 rounded-full bg-white/10 font-mono text-sm font-bold text-[var(--color-gold)]">12</span>
                    </div>

                    <div id="mapSidebarList" class="doc-map-sheet-body p-4 space-y-2.5 lg:max-h-[440px]">
                        <div class="text-base text-[var(--doc-ink-light-muted)] py-6 text-center">جاري جلب النقاط التفاعلية...</div>
                    </div>

                    <div class="p-4 pt-3 border-t border-white/10">
                        <a href="{{ route('map.index') }}" class="doc-btn-gold w-full !text-sm">
                            <span>فتح الخريطة الكاملة</span>
                            <i class="fa-solid fa-up-right-from-square text-xs" aria-hidden="true"></i>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================
     6. AI TRIP PLANNER · moody golden sunset sea backdrop + gold CTA
     =================================================================== --}}
<section id="aiSection" class="doc-section doc-scenic-section">
    <img src="/images/footer_sunset_coast.jpg" alt="" aria-hidden="true" loading="lazy" decoding="async" class="doc-scenic-bg opacity-45">
    <div class="doc-scenic-scrim-soft"></div>

    <div class="doc-container">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-5 text-right space-y-6 doc-reveal">
                <span class="doc-badge">
                    <span class="doc-badge-dot" aria-hidden="true"></span>
                    <i class="fa-solid fa-wand-magic-sparkles text-xs" aria-hidden="true"></i>
                    <span>مساعدك السياحي الذكي الذاتي</span>
                </span>
                <h2 class="doc-heading !text-[var(--color-mist)]">مخطط الرحلات (AI): صمّم جدول رحلتك في <span class="text-[var(--color-gold)]">ثوانٍ</span></h2>
                <p class="doc-subtitle ms-0 !text-[var(--doc-ink-light-muted)]">حدد عدد أيام إقامتك، اهتماماتك (عائلية، شبابية، استرخاء أو مغامرة)، وسيقوم الذكاء الاصطناعي بإنشاء مسار مخصص بدقة لأجمل محطات جازان مع حساب أوقات القيادة ومواعيد الشمس.</p>
                <div class="pt-2">
                    <a href="{{ route('map.index') }}#aiPlanner" class="doc-btn-gold w-full sm:w-auto">
                        <i class="fa-solid fa-wand-magic-sparkles text-sm" aria-hidden="true"></i>
                        <span>خطط لرحلتك بالذكاء الاصطناعي مجاناً</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7 doc-reveal">
                <div class="doc-card-glass overflow-hidden">
                    <div class="px-6 py-4 border-b border-white/12 flex items-center justify-between gap-3">
                        <span class="text-base font-bold text-[var(--color-mist)]">معاينة جدول رحلتك · يومان</span>
                        <span class="inline-flex items-center gap-2 text-sm font-bold text-[var(--color-gold)]">
                            <span class="w-2 h-2 rounded-full bg-[var(--color-gold)]" aria-hidden="true"></span>
                            <span>توليد ذكي</span>
                        </span>
                    </div>

                    <div class="p-6 space-y-4">
                        <div class="rounded-[20px] bg-white/8 border border-white/14 p-5">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                <span class="text-sm font-bold text-[var(--color-aqua)]">اليوم 1 · مسار القمم</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-[var(--color-gold)]/20 text-[var(--color-gold)] text-xs font-bold">100% مكتمل</span>
                            </div>
                            <h3 class="text-xl font-bold text-[var(--color-mist)] font-heading mb-2">صعود فيفا وإقامة النزل الريفي</h3>
                            <p class="text-base text-[var(--doc-ink-light-muted)]">08:00 صعود فيفا · 12:30 مأدبة الغداء · 04:00 مطل الريث</p>
                        </div>

                        <div class="rounded-[20px] bg-white/8 border border-white/14 p-5">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                <span class="text-sm font-bold text-[var(--color-aqua)]">اليوم 2 · جزر فرسان</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-[var(--color-aqua)]/20 text-[var(--color-aqua)] text-xs font-bold">تأكيد فوري</span>
                            </div>
                            <h3 class="text-xl font-bold text-[var(--color-mist)] font-heading mb-2">إبحار فرسان وسفاري الشعاب</h3>
                            <p class="text-base text-[var(--doc-ink-light-muted)]">07:00 انطلاق العبارة · 10:00 غوص الشواطئ · 05:00 غروب فرسان</p>
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t border-white/12 text-sm font-bold text-[var(--color-aqua)]">
                        توليد ذكي وموازنة دقيقة بين القيادة والاسترخاء
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================
     7A. AR & 360° · interactive 3D rotating cube showcase
     =================================================================== --}}
@php
    $cubeFaces = [
        ['key' => 'front',  'cls' => 'doc-cube-face-front',  'img' => '/images/wadi_lajab_hd.jpg',          'label' => 'وادي لجب',        'sub' => 'شقوق وشلالات مائية'],
        ['key' => 'right',  'cls' => 'doc-cube-face-right',  'img' => '/images/coastal_beach_hd.jpg',       'label' => 'شاطئ جازان',      'sub' => 'ساحل البحر الأحمر'],
        ['key' => 'back',   'cls' => 'doc-cube-face-back',   'img' => '/images/farasan_paradise_hd.jpg',    'label' => 'جزر فرسان',       'sub' => 'شعب مرجانية بكر'],
        ['key' => 'left',   'cls' => 'doc-cube-face-left',   'img' => '/images/coffee_terraces_hd.jpg',     'label' => 'البن الخولاني',   'sub' => 'مدرجات الداير وفيفا'],
        ['key' => 'top',    'cls' => 'doc-cube-face-top',    'img' => '/images/mountain_viewpoints_hd.jpg', 'label' => 'قمم ومطلات جازان','sub' => 'إطلالات فوق السحاب'],
        ['key' => 'bottom', 'cls' => 'doc-cube-face-bottom', 'img' => '/images/heritage_village_hd.jpg',    'label' => 'التراث والقرى',   'sub' => 'عمارة حجرية أصيلة'],
    ];
    $cubeQuickTabs = [
        ['ry' => 0,    'rx' => -12, 'label' => 'وادي لجب',      'dot' => 'bg-[var(--color-gold)]'],
        ['ry' => -90,  'rx' => -12, 'label' => 'شاطئ جازان',    'dot' => 'bg-[var(--color-aqua)]'],
        ['ry' => -180, 'rx' => -12, 'label' => 'جزر فرسان',     'dot' => 'bg-[var(--color-aqua)]'],
        ['ry' => -270, 'rx' => -12, 'label' => 'البن الخولاني', 'dot' => 'bg-[var(--color-gold)]'],
    ];
@endphp
<section id="arSection" class="doc-section doc-surface-sand overflow-x-clip">
    <div class="doc-container">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-10 items-center">
            {{-- Right Column (RTL first): Editorial Copy & Upgraded 3D Feature Rows (6 cols) --}}
            <div class="lg:col-span-6 text-right space-y-6 doc-reveal order-2 lg:order-1">
                <x-mg.section-head
                    class="!mb-0"
                    align="right"
                    badge="تقنيات المستقبل السياحي"
                    icon="fa-vr-cardboard"
                    title="الواقع المعزز (AR) والجولات الافتراضية 360°"
                    subtitle="عندما يصل السائح إلى قرية أو حصن أثري، يوجّه كاميرا الهاتف فتظهر مجسمات ومعلومات ثلاثية الأبعاد تحكي تاريخ الموقع وتفاصيل عمارته الأصيلة. كما يمكن للمسافر استكشاف الوجهات افتراضياً قبل بدء الرحلة." />

                <div class="space-y-3.5 pt-1" data-stagger="0.08">
                    @foreach([
                        ['fa-street-view', 'جولات افتراضية 360°', 'استكشف الوجهات والمعالم بزاوية بانورامية قبل الوصول'],
                        ['fa-cube',        'مجسمات تفاعلية',      'عرض ثلاثي الأبعاد لتفاصيل القلاع والقرى التاريخية'],
                        ['fa-headphones',  'إرشاد صوتي مكاني',    'حكايات ومعلومات صوتية تتزامن تلقائياً مع موقعك'],
                    ] as $t)
                        <div class="doc-card doc-reveal group p-4 sm:p-5 flex items-center justify-between gap-4 hover:-translate-y-1 transition-transform duration-300">
                            <div class="flex items-center gap-4 min-w-0">
                                <span class="doc-icon-jewel w-13 h-13 rounded-2xl flex items-center justify-center text-lg shrink-0">
                                    <i class="fa-solid {{ $t[0] }}" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0">
                                    <h3 class="text-lg font-bold text-[var(--color-deep)] font-heading leading-snug">{{ $t[1] }}</h3>
                                    <p class="text-sm sm:text-base text-[var(--doc-ink-muted)] mt-0.5 leading-relaxed">{{ $t[2] }}</p>
                                </div>
                            </div>
                            <span class="w-9 h-9 rounded-full bg-[var(--color-mist)] text-[var(--color-teal)] flex items-center justify-center text-xs shrink-0 transition-transform duration-300 group-hover:-translate-x-1">
                                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                            </span>
                        </div>
                    @endforeach
                </div>

                {{-- Interactive 3D Cube Face Switcher --}}
                <div class="flex flex-wrap items-center gap-2 pt-2">
                    @foreach($cubeQuickTabs as $qi => $qt)
                        <button type="button"
                                data-cube-rx="{{ $qt['rx'] }}"
                                data-cube-ry="{{ $qt['ry'] }}"
                                class="cube-face-btn doc-filter-chip !min-h-[44px] !px-4 !text-sm inline-flex items-center gap-2 cursor-pointer {{ $qi === 0 ? 'is-active' : '' }}">
                            <span class="w-2 h-2 rounded-full {{ $qt['dot'] }}" aria-hidden="true"></span>
                            <span>{{ $qt['label'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Left Column (RTL second): Interactive 3D Rotating 360° Cube (6 cols) --}}
            <div class="lg:col-span-6 doc-reveal order-1 lg:order-2 flex flex-col items-center">
                <div id="arCubeStage" class="doc-cube-stage" role="region" aria-label="مكعب ثلاثي الأبعاد تفاعلي بزاوية 360 درجة">
                    <div class="doc-cube-shadow" aria-hidden="true"></div>

                    <div id="arCube" class="doc-cube">
                        @foreach($cubeFaces as $face)
                            <div class="doc-cube-face {{ $face['cls'] }}">
                                <img src="{{ $face['img'] }}" alt="{{ $face['label'] }}" loading="lazy" decoding="async" draggable="false">
                                <div class="doc-scrim"></div>

                                <span class="absolute top-4 start-4 px-2.5 py-1 rounded-full bg-[var(--color-night)]/80 border border-white/20 text-[11px] font-bold text-[var(--color-mist)] inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--color-gold)]" aria-hidden="true"></span>
                                    <span>360°</span>
                                </span>

                                <div class="absolute bottom-4 inset-x-4 text-right">
                                    <span class="block text-base sm:text-lg font-bold text-[var(--color-mist)] font-heading leading-tight">{{ $face['label'] }}</span>
                                    <span class="block text-xs text-[var(--color-aqua)] font-semibold mt-0.5">{{ $face['sub'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Sleek Control Strip below Cube --}}
                <div class="mt-3 flex items-center gap-3 px-4 py-2 rounded-full bg-white/85 border border-[var(--doc-border-light)] shadow-[var(--doc-shadow-card)]">
                    <button type="button" id="arCubeToggleBtn"
                            class="w-9 h-9 rounded-full bg-[var(--color-deep)] text-[var(--color-aqua)] flex items-center justify-center text-xs cursor-pointer transition-transform active:scale-95"
                            aria-label="إيقاف أو تشغيل الدوران التلقائي">
                        <i id="arCubeToggleIcon" class="fa-solid fa-pause" aria-hidden="true"></i>
                    </button>
                    <span class="text-xs sm:text-sm font-bold text-[var(--color-deep)] inline-flex items-center gap-2">
                        <i class="fa-solid fa-arrows-rotate text-[var(--color-teal)]" aria-hidden="true"></i>
                        <span>اسحب لتدوير المكعب 360°</span>
                    </span>
                    <span id="arCubeAngle" class="font-mono text-xs font-bold text-[var(--color-teal)] bg-[var(--color-mist)] px-2.5 py-1 rounded-full min-w-[46px] text-center">0°</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================
     7B. FAQ · dark spotlight open card + scenic island companion card
     =================================================================== --}}
@php
    $faqs = [
        ['cat' => 'planning',  'icon' => 'fa-compass',              'tag' => 'الوجهات والمسارات',    'q' => 'أين يذهب السائح في جازان؟', 'a' => 'تتنوع الخيارات بين شواطئ وجزر فرسان الفيروزية، قمم ومطلات جبال فيفا والداير وهروب، أودية وشلالات وادي لجب، وقرى التراث كقرية العشة. توفر منصة «مَطَلّ» مسارات متسلسلة تجمع كل منطقة في خطة واحدة.'],
        ['cat' => 'planning',  'icon' => 'fa-location-dot',         'tag' => 'القرب الجغرافي',        'q' => 'ما أفضل الأماكن القريبة من بعضها؟', 'a' => 'تربط «مَطَلّ» المواقع المتجاورة جغرافياً تلقائياً؛ فمثلاً يربط "مسار الجبال والمطلات" قمم فيفا والداير ومطل الريث، بينما يربط "المسار الساحلي" كورنيش جازان بميناء رحلات فرسان وجزيرة أحبار.'],
        ['cat' => 'planning',  'icon' => 'fa-wand-magic-sparkles',  'tag' => 'الذكاء الاصطناعي',      'q' => 'كيف يرتب رحلته ووقته دون تشتت؟', 'a' => 'عبر ميزة "مخطط الرحلات بالذكاء الاصطناعي (AI)" في مَطَلّ؛ يكفي تحديد عدد الأيام وطبيعة المسافرين (عائلة، شباب، أصدقاء) ليتم توليد جدول زمني يومي كامل بالمحطات وأوقات القيادة.'],
        ['cat' => 'planning',  'icon' => 'fa-people-roof',          'tag' => 'العائلات والأطفال',      'q' => 'ما الأماكن والمسارات المناسبة للعائلات والأطفال؟', 'a' => '"المسار العائلي الترفيهي" والواجهات البحرية بكورنيش جازان الشمالي والجنوبي، إضافة للمنتجعات الريفية في فيفا المزودة بجلسات عائلية مريحة وخدمات متكاملة.'],
        ['cat' => 'adventure', 'icon' => 'fa-person-hiking',        'tag' => 'المغامرات والطقس',      'q' => 'هل زيارة وادي لجب آمنة للجميع؟', 'a' => 'وادي لجب مناسب لمحبي المغامرات، وتؤكد المنصة على أهمية مرافقة مرشد محلي مرخص ومتابعة تنبيهات الطقس وتجنب الدخول أثناء هطول الأمطار وجريان السيول.'],
        ['cat' => 'booking',   'icon' => 'fa-wallet',               'tag' => 'التكاليف والميزانية',    'q' => 'كم تكلفة الرحلة المتوقعة وكيف يحسب ميزانيته؟', 'a' => 'تتيح مَطَلّ حاسبة ميزانية تفاعلية فورية تحسب تكاليف الإقامة، النقل، رسوم الجولات البحرية، والأنشطة بحسب عدد الأفراد مع باقات اقتصادية وVIP.'],
        ['cat' => 'adventure', 'icon' => 'fa-sun',                  'tag' => 'أفضل أوقات الزيارة',    'q' => 'ما أفضل وقت لزيارة جازان؟', 'a' => 'تعد الفترة من نوفمبر إلى إبريل الأروع للمناطق الساحلية وجزر فرسان لأجوائها المعتدلة، بينما تظل المرتفعات الجبلية (فيفا والداير) وجهة صيفية باردة عليلة طوال العام.'],
        ['cat' => 'adventure', 'icon' => 'fa-car-side',             'tag' => 'المواصلات والتنقل',      'q' => 'كيف يتنقل السائح في المرتفعات والجبال؟', 'a' => 'يُفضل استخدام سيارات الدفع الرباعي في قمم فيفا والريث، وتوفر منصة مَطَلّ خدمة حجز سائقين محليين محترفين يعرفون تضاريس الطرق وأفضل المطلات السرية.'],
        ['cat' => 'booking',   'icon' => 'fa-mug-hot',              'tag' => 'البن الخولاني والتسوق', 'q' => 'أين يجد أجود أنواع البن الخولاني الأصيل؟', 'a' => 'مباشرة من مزارع الداير وفيفا المعتمدة الشريكة في المنصة، أو عبر مهرجان البن الدولي السنوي، وتتيح «مَطَلّ» شراء محاصيل موثقة ومطابقة لمعايير الهيئة.'],
        ['cat' => 'booking',   'icon' => 'fa-house-chimney-window', 'tag' => 'الفنادق والنزل',         'q' => 'هل توجد نزل ريفية وأكواخ معلقة للإقامة؟', 'a' => 'نعم، تضم جازان شبكة متنامية من النزل الريفية والأكواخ الخشبية ذات الإطلالات السحابية، بالإضافة إلى فنادق الواجهة البحرية المصنفة 5 نجوم في قلب المدينة.'],
        ['cat' => 'booking',   'icon' => 'fa-credit-card',          'tag' => 'الحجوزات والدفع',       'q' => 'كيف يحجز السائح رحلاته وتجاربه في مَطَلّ؟', 'a' => 'بخطوات يسيرة: اختر المسار أو الوجهة، حدد تاريخ الزيارة وعدد الأفراد، وأتمم الحجز الآمن عبر وسائل الدفع المعتمدة (مدى، فيزا، ماستركارد، Apple Pay) مع تأكيد فوري عبر الرسائل.'],
        ['cat' => 'partners',  'icon' => 'fa-handshake',            'tag' => 'الشراكات والانضمام',    'q' => 'كيف ينضم المرشدون والمزارعون لمنظومة مَطَلّ؟', 'a' => 'عبر بوابة "انضم كشريك"؛ يُسجل مقدم الخدمة (مرشد، صاحب نزل، صاحب مزرعة) بياناته وتراخيصه ليتم اعتماده وتدريبه وإدراج خدماته مباشرة أمام آلاف الزوار.'],
    ];
    $faqTabs = [
        ['all', 'الكل', count($faqs)],
        ['planning', 'التخطيط والوجهات', 4],
        ['adventure', 'الطقس والتنقل', 3],
        ['booking', 'الحجز والتكاليف', 4],
        ['partners', 'الشراكات', 1],
    ];
@endphp
<section id="faqSection" class="doc-section doc-surface-sand-pure">
    <div class="doc-container">
        <x-mg.section-head
            badge="إجابات وافية لتخطيط رحلتك في جازان"
            icon="fa-circle-question"
            title="أسئلة كل سائح... وإجابة واحدة"
            subtitle="رغم تنوع المقومات الطبيعية والتراثية في جازان، جمعنا لك إجابات دقيقة لأهم 12 تساؤلاً من خبراء منصة «مَطَلّ»:" />

        <div class="doc-reveal flex justify-center mb-8">
            <div class="w-full sm:w-auto flex items-center sm:justify-center overflow-x-auto no-scrollbar gap-2 pb-2 sm:pb-0">
                @foreach($faqTabs as $i => $ft)
                    <button type="button" data-faq-filter="{{ $ft[0] }}"
                            class="doc-filter-chip shrink-0 inline-flex items-center gap-2 cursor-pointer {{ $i === 0 ? 'is-active' : '' }}">
                        <span>{{ $ft[1] }}</span>
                        <span class="font-mono text-xs opacity-80">{{ $ft[2] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid lg:grid-cols-12 gap-6 items-start">
            {{-- Accordion Column (8 cols) --}}
            <div class="lg:col-span-8 flex flex-col gap-3.5" data-acc-single>
                @foreach($faqs as $idx => $f)
                    <div class="mg-acc doc-faq-item faq-item doc-reveal {{ $idx === 0 ? 'is-open' : '' }}" data-faq-cat="{{ $f['cat'] }}">
                        <button type="button" class="mg-acc-trigger w-full min-h-[68px] flex items-center justify-between gap-4 p-5 text-right cursor-pointer" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}">
                            <div class="flex items-center gap-4 min-w-0">
                                <span class="doc-faq-icon w-11 h-11 rounded-full flex items-center justify-center text-base shrink-0">
                                    <i class="fa-solid {{ $f['icon'] }}" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0">
                                    <span class="doc-faq-tag block text-sm font-bold mb-0.5">{{ $f['tag'] }}</span>
                                    <span class="doc-faq-q block text-base sm:text-lg font-bold font-heading leading-snug">{{ $f['q'] }}</span>
                                </div>
                            </div>
                            <span class="mg-acc-chev w-10 h-10 shrink-0 rounded-full bg-[var(--color-mist)] text-[var(--color-deep)] flex items-center justify-center">
                                <i class="fa-solid fa-chevron-down text-xs" aria-hidden="true"></i>
                            </span>
                        </button>
                        <div class="mg-acc-body">
                            <div>
                                <p class="doc-faq-a px-5 pb-5 pt-4 mx-5 border-t text-base leading-[1.75]">{{ $f['a'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Scenic Island Companion Card (4 cols, matches mockup #2!) --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-28 doc-reveal">
                <div class="doc-media rounded-[24px] h-[440px] lg:h-[520px] shadow-[var(--doc-shadow-card-dark)] relative">
                    <img src="/images/farasan_paradise_hd.jpg" alt="جزر فرسان" loading="lazy" decoding="async" class="w-full h-full object-cover">
                    <div class="doc-scrim"></div>
                    <div class="absolute inset-x-0 bottom-0 p-7 text-center z-10">
                        <span class="inline-flex items-center gap-1.5 text-sm font-bold text-[var(--color-gold)] mb-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--color-gold)]" aria-hidden="true"></span>
                            <span>جازان</span>
                        </span>
                        <h3 class="text-2xl font-bold text-[var(--color-mist)] font-heading leading-snug mb-5">اكتشف جازان<br>من أعاليها إلى سواحلها</h3>
                        <a href="{{ route('booking.create') }}" class="doc-btn-gold w-full">
                            <span>ابدأ رحلتك الآن</span>
                            <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

{{-- ===================================================================
     8. IMPACT · dark atmospheric band + 4 PHOTO-TOPPED dark cards
     =================================================================== --}}
@php
    $impact = [
        ['img' => '/images/al_dharb_viewpoint.jpg',   'icon' => 'fa-suitcase-rolling', 'title' => 'للسائح',         'foot' => 'استكشاف آمن وموثوق', 'items' => ['سهولة التخطيط وتوفير الوقت', 'معلومات دقيقة وموثوقة', 'اكتشاف مواقع مميزة وغير شائعة', 'حجز موثوق ومسارات واضحة']],
        ['img' => '/images/coffee_terraces_hd.jpg',   'icon' => 'fa-chart-line',       'title' => 'للمستثمر',       'foot' => 'تدفق عملاء مستمر',   'items' => ['وصول مباشر لشريحة سياح مهتمة', 'تسويق مستمر للمرافق والخدمات', 'إدارة الحجوزات بسلاسة واحترافية', 'إحصاءات تدعم توسع المشاريع']],
        ['img' => '/images/farasan_paradise_hd.jpg',  'icon' => 'fa-people-group',     'title' => 'للمجتمع المحلي', 'foot' => 'تمكين اقتصادي محلي', 'items' => ['فرص عمل للمرشدين والسائقين', 'دخل إضافي مستدام للأسر المنتجة', 'تسويق منتجات البن والعسل', 'إشراك أهالي القرى كشركاء تنمية']],
        ['img' => '/images/mountain_viewpoints_hd.jpg','icon' => 'fa-landmark-flag',   'title' => 'للمنطقة',        'foot' => 'تحقيق رؤية 2030',    'items' => ['زيادة التدفق والحركة السياحية', 'توزيع الزوار على جميع المحافظات', 'إطالة مدة إقامة السائح في جازان', 'إبراز جازان كوجهة طوال العام']],
    ];
    $govs = [
        ['fa-landmark', 'وزارة السياحة', 'شريك استراتيجي'],
        ['fa-bullhorn', 'هيئة السياحة السعودية', 'الترويج الوطني'],
        ['fa-crown', 'إمارة منطقة جازان', 'الرعاية الكريمة'],
        ['fa-city', 'أمانة منطقة جازان', 'تطوير المرافق'],
        ['fa-monument', 'هيئة التراث', 'حفظ المعالم'],
    ];
    $fieldPartners = [
        ['title' => 'أصحاب المزارع',      'desc' => 'مزارع البن والمانجو والفواكه', 'icon' => 'fa-seedling'],
        ['title' => 'أصحاب النزل الريفية', 'desc' => 'أكواخ وسكن فوق السحاب',       'icon' => 'fa-house-chimney-window'],
        ['title' => 'المرشدون السياحيون',  'desc' => 'كوادر محلية مرخصة وخبيرة',     'icon' => 'fa-user-tie'],
        ['title' => 'المطاعم والمقاهي',    'desc' => 'ضيافة جازانية ومذاقات القهوة', 'icon' => 'fa-mug-hot'],
        ['title' => 'الأسر المنتجة',       'desc' => 'عسل ونباتات عطرية وحرف',       'icon' => 'fa-basket-shopping'],
        ['title' => 'أصحاب القوارب',       'desc' => 'رحلات بحرية وغوص فرسان',       'icon' => 'fa-ship'],
        ['title' => 'الحرفيون',            'desc' => 'فخار ونسج وعمارة حجرية',       'icon' => 'fa-hammer'],
    ];
@endphp
<section id="impactSection" class="doc-section doc-scenic-section">
    <img src="/images/mountain_terraces.jpg" alt="" aria-hidden="true" loading="lazy" decoding="async" class="doc-scenic-bg opacity-20">
    <div class="doc-scenic-scrim"></div>

    <div class="doc-container">
        <div class="doc-reveal text-center max-w-3xl mx-auto mb-12 sm:mb-14">
            <span class="doc-badge mb-4"><span class="doc-badge-dot" aria-hidden="true"></span><span>منظومة الأثر والتنمية المستدامة</span></span>
            <h2 class="doc-heading !text-[var(--color-mist)]">الأثر المتوقع على سياحة جازان</h2>
            <p class="doc-subtitle mx-auto mt-4 !text-[var(--doc-ink-light-muted)]">قيمة مضافة وحراك تنموي متسلسل يربط رحلة السائح باقتصاد المستثمر وتمكين المجتمع المحلي.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 items-stretch" data-stagger="0.08">
            @foreach($impact as $im)
                <article class="doc-card-glass doc-reveal overflow-hidden flex flex-col">
                    {{-- Scenic Top Photo fading into dark card body --}}
                    <div class="relative h-44 overflow-hidden shrink-0">
                        <img src="{{ $im['img'] }}" alt="{{ $im['title'] }}" loading="lazy" decoding="async" class="w-full h-full object-cover">
                        <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(6,32,43,0.12) 0%, rgba(6,32,43,0.92) 100%);"></div>
                        <span class="absolute bottom-4 left-1/2 -translate-x-1/2 lg:left-auto lg:translate-x-0 lg:start-6 w-11 h-11 rounded-full bg-[var(--color-night)] border border-[var(--color-gold)]/60 text-[var(--color-gold)] flex items-center justify-center text-base shadow-lg">
                            <i class="fa-solid {{ $im['icon'] }}" aria-hidden="true"></i>
                        </span>
                    </div>

                    <div class="p-6 pt-4 flex flex-col grow text-right">
                        <h3 class="text-2xl font-bold text-[var(--color-mist)] font-heading mb-4">{{ $im['title'] }}</h3>
                        <ul class="space-y-2.5 text-base text-[var(--doc-ink-light-muted)] grow">
                            @foreach($im['items'] as $it)
                                <li class="flex items-start gap-2.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--color-gold)] mt-2.5 shrink-0" aria-hidden="true"></span>
                                    <span>{{ $it }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="mt-6 pt-4 border-t border-white/12 text-sm font-bold text-[var(--color-aqua)] flex items-center justify-between">
                            <span>{{ $im['foot'] }}</span>
                            <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================================================================
     9. PARTNERS + SCENIC PARTNER INVITATION BANNER (warm sand)
     =================================================================== --}}
<section id="partnersSection" class="doc-section doc-surface-sand">
    <div class="doc-container">
        <x-mg.section-head
            badge="الجهات الحكومية والمنظومة الاستراتيجية"
            icon="fa-building-columns"
            title="شركاؤنا" />

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 items-stretch mb-10" data-stagger="0.06">
            @foreach($govs as $g)
                <div class="doc-card doc-reveal p-5 text-center flex {{ $loop->last ? 'col-span-2 sm:col-span-1 flex-row sm:flex-col items-center justify-center gap-4 sm:gap-3 text-right sm:text-center' : 'flex-col items-center justify-center gap-3' }}">
                    <span class="w-12 h-12 rounded-full bg-[var(--color-deep)] text-[var(--color-aqua)] flex items-center justify-center text-lg shrink-0">
                        <i class="fa-solid {{ $g[0] }}" aria-hidden="true"></i>
                    </span>
                    <div>
                        <div class="font-bold text-[var(--color-deep)] text-base leading-snug">{{ $g[1] }}</div>
                        <div class="text-sm text-[var(--color-teal)] font-bold mt-1">{{ $g[2] }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mg-marquee mb-16" dir="rtl">
            <div class="mg-marquee-track py-2">
                @foreach([false, true] as $dup)
                    @foreach($fieldPartners as $fp)
                        <div class="doc-card flex items-center gap-4 min-w-[270px] px-5 py-4" @if($dup) aria-hidden="true" @endif>
                            <span class="w-11 h-11 rounded-full bg-[var(--color-mist)] text-[var(--color-teal)] flex items-center justify-center text-base shrink-0">
                                <i class="fa-solid {{ $fp['icon'] }}" aria-hidden="true"></i>
                            </span>
                            <div class="text-right min-w-0">
                                <h5 class="font-bold text-[var(--color-deep)] text-base truncate">{{ $fp['title'] }}</h5>
                                <p class="text-sm text-[var(--doc-ink-muted)] truncate">{{ $fp['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>

        {{-- Scenic Mountain Partner Invitation Banner (matches mockup!) --}}
        <div class="doc-scenic-section doc-reveal rounded-[24px] overflow-hidden border border-[var(--doc-border-dark)] shadow-[var(--doc-shadow-card-dark)]">
            <img src="/images/coffee_terraces_hd.jpg" alt="" aria-hidden="true" loading="lazy" decoding="async" class="doc-scenic-bg opacity-45">
            <div class="doc-scenic-scrim"></div>
            <div class="relative z-10 p-8 sm:p-12 flex flex-col lg:flex-row items-center justify-between gap-8 text-center lg:text-right">
                <div class="space-y-3 max-w-2xl">
                    <span class="doc-badge"><span class="doc-badge-dot" aria-hidden="true"></span><span>دعوة انضمام للشركاء</span></span>
                    <h3 class="text-2xl sm:text-3xl font-bold text-[var(--color-mist)] font-heading leading-snug">هل أنت صاحب مزرعة، نزل ريفي، أو مرشد سياحي في جازان؟</h3>
                    <p class="text-base text-[var(--doc-ink-light-muted)] leading-[1.7]">انضم إلى شبكة شركاء «مَطَلّ» المعتمدة، وسوّق خدماتك وتجاربك مباشرة لآلاف السياح والزوار بكل موثوقية واحترافية.</p>
                </div>
                <a href="{{ route('about') }}#contact" class="doc-btn-gold w-full sm:w-auto shrink-0">
                    <span>انضم كشريك الآن</span>
                    <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // ---------- 1. Expanding Category Panels ----------
        const catPanels = document.querySelectorAll('[data-cat-panel]');
        catPanels.forEach(panel => {
            const activate = () => {
                catPanels.forEach(p => p.classList.remove('is-active'));
                panel.classList.add('is-active');
            };
            panel.addEventListener('mouseenter', activate);
            panel.addEventListener('focus', activate);
        });

        // ---------- 2. 7-Stop Journey Storyboard ----------
        const stations = @json($stations);
        const btns = document.querySelectorAll('[data-station]');
        const imgs = document.querySelectorAll('[data-station-img]');
        const dots = document.querySelectorAll('[data-station-dot]');
        const card = document.getElementById('stCard');
        const $ = id => document.getElementById(id);
        let cur = 0;

        function setStation(i, scrollNode = false) {
            cur = (i + stations.length) % stations.length;
            const d = stations[cur];
            const ratio = stations.length > 1 ? cur / (stations.length - 1) : 1;
            const stepRatio = (cur + 1) / stations.length;

            btns.forEach((b, k) => {
                b.classList.toggle('is-active', k === cur);
                b.classList.toggle('is-passed', k <= cur);
                b.setAttribute('aria-pressed', k === cur ? 'true' : 'false');
            });
            imgs.forEach((img, k) => {
                img.classList.toggle('opacity-100', k === cur);
                img.classList.toggle('opacity-0', k !== cur);
                img.classList.toggle('pointer-events-none', k !== cur);
            });
            dots.forEach((x, k) => {
                x.className = 'st-dot h-2 rounded-full transition-all duration-300 cursor-pointer ' + (k === cur ? 'w-7 bg-[var(--color-gold)]' : 'w-2 bg-white/30');
            });

            if (scrollNode && btns[cur] && window.innerWidth < 1024) {
                btns[cur].scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
            }

            if ($('stTrackProgress')) $('stTrackProgress').style.transform = `scaleX(${ratio.toFixed(3)})`;
            if ($('stHeaderProgress')) $('stHeaderProgress').style.transform = `scaleX(${stepRatio.toFixed(3)})`;
            if ($('stHeaderStep')) $('stHeaderStep').textContent = '0' + d.step;
            if ($('stNum')) $('stNum').textContent = '0' + d.step;
            if ($('stTag')) $('stTag').textContent = d.tag;
            if ($('stTime')) $('stTime').textContent = d.time;
            if ($('stStatTime')) $('stStatTime').textContent = d.time;
            if ($('stStatTag')) $('stStatTag').textContent = d.tag;
            if ($('stBadge')) $('stBadge').textContent = 'المحطة ' + d.step + ' من ' + stations.length + ' · مسار جبال جازان';
            if ($('stIcon')) $('stIcon').className = 'fa-solid ' + d.icon;
            if ($('stElev')) $('stElev').textContent = d.elevation;
            if ($('stTitle')) $('stTitle').textContent = d.title;
            if ($('stSub')) $('stSub').textContent = d.subtitle;
            if ($('stDesc')) $('stDesc').textContent = d.desc;
        }

        btns.forEach((b, k) => b.addEventListener('click', () => setStation(k, true)));
        dots.forEach((x, k) => x.addEventListener('click', () => setStation(k, true)));
        if ($('stPrev')) $('stPrev').addEventListener('click', () => setStation(cur - 1, true));
        if ($('stNext')) $('stNext').addEventListener('click', () => setStation(cur + 1, true));

        if (card) {
            let startX = 0;
            card.addEventListener('touchstart', e => { startX = e.changedTouches[0].screenX; }, { passive: true });
            card.addEventListener('touchend', e => {
                const diff = e.changedTouches[0].screenX - startX;
                if (Math.abs(diff) > 48) {
                    setStation(diff > 0 ? cur - 1 : cur + 1, true);
                }
            }, { passive: true });
        }

        const journey = $('journey');
        let journeyVisible = false;
        if (journey && 'IntersectionObserver' in window) {
            new IntersectionObserver(es => { journeyVisible = es[0].isIntersecting; }, { threshold: 0.3 }).observe(journey);
        }
        document.addEventListener('keydown', e => {
            if (!journeyVisible) return;
            if (e.key === 'ArrowRight') setStation(cur - 1, true);
            if (e.key === 'ArrowLeft') setStation(cur + 1, true);
        });

        // ---------- 3. Smart Tourism Map (Dark Oceanic Tiles + Real Thumbnails + Mobile Sheet) ----------
        const sheet = $('mapBottomSheet');
        const sheetToggle = $('mapSheetToggle');
        const sheetChev = $('mapSheetChev');
        if (sheet && sheetToggle) {
            sheetToggle.addEventListener('click', () => {
                const collapsed = sheet.classList.toggle('is-collapsed');
                sheetToggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                if (sheetChev) sheetChev.classList.toggle('rotate-180', collapsed);
            });
        }

        const mapEl = $('homeInteractiveMap');
        if (mapEl && typeof L !== 'undefined') {
            const defaultCenter = [17.15, 42.85];
            const defaultZoom = 9;
            const map = L.map('homeInteractiveMap', { center: defaultCenter, zoom: defaultZoom, scrollWheelZoom: false, zoomControl: false });
            L.control.zoom({ position: 'bottomleft' }).addTo(map);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '© OpenStreetMap | منصة مَطَلّ'
            }).addTo(map);
            setTimeout(() => map.invalidateSize(), 200);
            window.addEventListener('resize', () => map.invalidateSize(), { passive: true });

            const layer = L.layerGroup().addTo(map);
            let points = [];
            const colors = {
                'mountains-and-viewpoints': '#4FC3D4',
                'sea-and-islands': '#4FC3D4',
                'adventures-and-valleys': '#D9A757',
                'coffee-and-farms': '#D9A757',
                'heritage-and-forts': '#D9A757'
            };

            const sidebarList = $('mapSidebarList');
            const liveCountEl = $('mapLiveCount');
            const sidebarCountEl = $('mapSidebarCount');
            const sidebarCountMobileEl = $('mapSidebarCountMobile');

            function escapeHtml(str) {
                const div = document.createElement('div');
                div.textContent = str ?? '';
                return div.innerHTML;
            }

            function render(filter = 'all') {
                layer.clearLayers();
                const filtered = points.filter(p => filter === 'all' || p.category_slug === filter);
                if (liveCountEl) liveCountEl.textContent = `${filtered.length} وجهة نشطة`;
                if (sidebarCountEl) sidebarCountEl.textContent = filtered.length;
                if (sidebarCountMobileEl) sidebarCountMobileEl.textContent = filtered.length;
                if (!sidebarList) return;
                sidebarList.innerHTML = '';

                if (!filtered.length) {
                    sidebarList.innerHTML = '<div class="text-base text-white/70 py-6 text-center">لا توجد وجهات في هذا التصنيف حالياً</div>';
                    return;
                }

                filtered.forEach(pt => {
                    const dotColor = colors[pt.category_slug] || '#4FC3D4';
                    const safeTitle = escapeHtml(pt.title);
                    const safeRegion = escapeHtml(pt.region);
                    const safeTagline = escapeHtml(pt.tagline || '');
                    const safeRating = escapeHtml(String(pt.rating ?? ''));
                    const safeUrl = escapeHtml(pt.url);
                    const safeImg = escapeHtml(pt.image || '/images/al_dharb_viewpoint.jpg');

                    const m = L.circleMarker([pt.lat, pt.lng], {
                        radius: 8, fillColor: dotColor, color: '#ffffff', weight: 2.5, opacity: 1, fillOpacity: 0.95
                    }).addTo(layer);
                    m.bindPopup(`
                        <div style="direction:rtl;text-align:right;font-family:'Tajawal','Amiri',serif;padding:2px;min-width:200px;max-width:220px;">
                            <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;">
                                <img src="${safeImg}" alt="${safeTitle}" style="width:46px;height:46px;border-radius:10px;object-fit:cover;flex-shrink:0;" />
                                <div style="min-width:0;">
                                    <h4 style="margin:0;color:#0A3A4A;font-weight:700;font-size:14px;line-height:1.3;">${safeTitle}</h4>
                                    <div style="color:#0F6E7E;font-size:11px;font-weight:700;">${safeRegion}${safeRating ? ' · ★ ' + safeRating : ''}</div>
                                </div>
                            </div>
                            <p style="color:#334155;font-size:11px;margin:0 0 6px;line-height:1.5;">${safeTagline}</p>
                            <a href="${safeUrl}" style="color:#0F6E7E;font-weight:700;font-size:11px;text-decoration:underline;">عرض التفاصيل والمسار ←</a>
                        </div>`);

                    const item = document.createElement('button');
                    item.type = 'button';
                    item.className = 'w-full min-h-[64px] rounded-2xl p-2.5 text-right bg-white/6 hover:bg-white/12 border border-white/10 transition-colors cursor-pointer flex items-center justify-between gap-3';
                    item.innerHTML = `
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="${safeImg}" alt="${safeTitle}" loading="lazy" class="w-12 h-12 rounded-xl object-cover shrink-0 border border-white/15" />
                            <div class="min-w-0">
                                <div class="font-bold text-[#EEF6F6] text-sm sm:text-base truncate">${safeTitle}</div>
                                <div class="text-xs sm:text-sm text-[#EEF6F6]/70 truncate">${safeRegion}</div>
                            </div>
                        </div>
                        ${safeRating ? `<span class="shrink-0 font-mono text-xs sm:text-sm font-bold text-[#EEF6F6]"><i class="fa-solid fa-star text-xs text-[#D9A757]"></i> ${safeRating}</span>` : ''}`;
                    item.addEventListener('click', () => {
                        map.flyTo([pt.lat, pt.lng], 11, { duration: 0.6 });
                        m.openPopup();
                        if (window.innerWidth < 1024 && sheet) {
                            sheet.classList.add('is-collapsed');
                            if (sheetToggle) sheetToggle.setAttribute('aria-expanded', 'false');
                            if (sheetChev) sheetChev.classList.add('rotate-180');
                            mapEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    });
                    sidebarList.appendChild(item);
                });
            }

            if ($('mapResetBtn')) {
                $('mapResetBtn').addEventListener('click', () => map.flyTo(defaultCenter, defaultZoom, { duration: 0.5 }));
            }

            fetch('{{ route("map.points") }}')
                .then(r => r.json())
                .then(res => { if (res.status === 'success' && res.data) { points = res.data; render('all'); } })
                .catch(() => { if (liveCountEl) liveCountEl.textContent = 'تعذر تحميل النقاط حالياً'; });

            const chips = document.querySelectorAll('.map-filter-btn');
            chips.forEach(chip => chip.addEventListener('click', () => {
                chips.forEach(c => c.classList.toggle('is-active', c === chip));
                render(chip.getAttribute('data-map-filter'));
                map.flyTo(defaultCenter, defaultZoom, { duration: 0.5 });
            }));
        }

        // ---------- 5. Interactive 3D 360° Rotating Cube ----------
        const cube = $('arCube');
        const cubeStage = $('arCubeStage');
        const cubeAngleEl = $('arCubeAngle');
        const cubeToggleBtn = $('arCubeToggleBtn');
        const cubeToggleIcon = $('arCubeToggleIcon');
        const cubeBtns = document.querySelectorAll('.cube-face-btn');
        if (cube && cubeStage) {
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let rotX = -13;
            let rotY = 18;
            let autoSpin = !prefersReduced;
            let dragging = false;
            let hovered = false;
            let lastX = 0;
            let lastY = 0;
            let snapTimer = null;

            function applyCubeTransform() {
                cube.style.transform = `rotateX(${rotX.toFixed(1)}deg) rotateY(${rotY.toFixed(1)}deg)`;
                if (cubeAngleEl) {
                    const deg = ((Math.round(rotY) % 360) + 360) % 360;
                    cubeAngleEl.textContent = `${deg}°`;
                }
            }

            function syncToggleIcon() {
                if (cubeToggleIcon) {
                    cubeToggleIcon.className = autoSpin ? 'fa-solid fa-pause' : 'fa-solid fa-play';
                }
            }

            function tick() {
                if (autoSpin && !dragging && !hovered) {
                    rotY += 0.35;
                    applyCubeTransform();
                }
                requestAnimationFrame(tick);
            }
            applyCubeTransform();
            syncToggleIcon();
            requestAnimationFrame(tick);

            // Pause on hover
            cubeStage.addEventListener('pointerenter', () => { hovered = true; });
            cubeStage.addEventListener('pointerleave', () => { hovered = false; });

            // Drag / Touch 360° rotation in ALL directions
            cubeStage.addEventListener('pointerdown', e => {
                dragging = true;
                lastX = e.clientX;
                lastY = e.clientY;
                cube.classList.remove('is-snapping');
                cubeStage.setPointerCapture(e.pointerId);
            });
            cubeStage.addEventListener('pointermove', e => {
                if (!dragging) return;
                const dx = e.clientX - lastX;
                const dy = e.clientY - lastY;
                rotY += dx * 0.55;
                rotX -= dy * 0.45;
                lastX = e.clientX;
                lastY = e.clientY;
                applyCubeTransform();
            });
            const endDrag = () => { dragging = false; };
            cubeStage.addEventListener('pointerup', endDrag);
            cubeStage.addEventListener('pointercancel', endDrag);

            // Play / Pause button
            if (cubeToggleBtn) {
                cubeToggleBtn.addEventListener('click', () => {
                    autoSpin = !autoSpin;
                    syncToggleIcon();
                });
            }

            // Quick face jump buttons
            cubeBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const targetRy = parseFloat(btn.getAttribute('data-cube-ry') || '0');
                    const targetRx = parseFloat(btn.getAttribute('data-cube-rx') || '-12');
                    autoSpin = false;
                    syncToggleIcon();
                    cube.classList.add('is-snapping');
                    rotY = targetRy;
                    rotX = targetRx;
                    applyCubeTransform();
                    cubeBtns.forEach(b => b.classList.toggle('is-active', b === btn));
                    clearTimeout(snapTimer);
                    snapTimer = setTimeout(() => cube.classList.remove('is-snapping'), 720);
                });
            });
        }

        // ---------- 4. FAQ Filter ----------
        const faqTabs = document.querySelectorAll('[data-faq-filter]');
        const faqItems = document.querySelectorAll('.faq-item');
        faqTabs.forEach(tab => tab.addEventListener('click', () => {
            const cat = tab.getAttribute('data-faq-filter');
            faqTabs.forEach(t => t.classList.toggle('is-active', t === tab));
            let opened = false;
            faqItems.forEach(item => {
                const match = cat === 'all' || item.getAttribute('data-faq-cat') === cat;
                item.style.display = match ? '' : 'none';
                if (match) {
                    item.classList.add('is-in');
                    const trig = item.querySelector('.mg-acc-trigger');
                    if (cat !== 'all') {
                        const openNow = !opened;
                        item.classList.toggle('is-open', openNow);
                        if (trig) trig.setAttribute('aria-expanded', openNow ? 'true' : 'false');
                        opened = true;
                    }
                }
            });
        }));
    });
</script>
@endpush

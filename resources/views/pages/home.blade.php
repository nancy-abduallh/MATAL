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

    <!-- Organic Smooth Wave Separator (Flows cleanly into #F8FCFD without cuts or disconnected areas) -->
    <div class="relative w-full overflow-hidden leading-none z-10 -mt-1 pointer-events-none">
        <svg viewBox="0 0 1440 96" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="w-full h-10 sm:h-14 lg:h-20 text-[#F8FCFD] fill-current block">
            <path d="M0,32 C240,75 480,95 720,64 C960,32 1200,45 1440,55 L1440,96 L0,96 Z"></path>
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
<section class="relative z-20 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 sm:-mt-14 mb-16 sm:mb-24">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6" data-stagger="0.1">
        @foreach($statCards as $s)
            <div class="mg-card mg-reveal mg-reveal-scale group p-5 sm:p-7 text-center bg-white/90 backdrop-blur-xl" data-tilt-max="9">
                <div class="mg-icon-tile mg-pop mx-auto mb-4"><i class="fa-solid {{ $s['icon'] }}"></i></div>
                <div class="mg-stat-num">
                    <span data-counter="{{ $s['num'] }}" data-decimals="{{ $s['dec'] }}" data-suffix="{{ $s['suffix'] }}">{{ $s['text'] }}</span>@if($s['num'] === '4.88')<span class="text-[.55em] mr-1">★</span>@endif
                </div>
                <div class="mt-2 text-xs sm:text-sm font-bold text-[#164E63]/80">{{ $s['label'] }}</div>
            </div>
        @endforeach
    </div>
</section>

{{-- ===================================================================
     2. CATEGORIES · expanding arch gallery (desktop) + snap carousel (mobile)
     =================================================================== --}}
@php
    $cats = [
        ['slug' => 'coastal-beaches',          'name' => 'الساحل',          'sub' => 'شواطئ ومياه صافية',        'title' => 'الساحل',            'text' => 'رمال ذهبية وبحر هادئ ونزهات بحرية ساحرة على مدار العام.',               'img' => '/images/coastal_beach.jpg'],
        ['slug' => 'sea-and-islands',          'name' => 'الجزر',           'sub' => 'أرخبيل فرسان البكر',        'title' => 'الجزر',             'text' => 'أكثر من 80 جزيرة بكر بشعب مرجانية نادرة ومحميات غزلان طبيعية.',          'img' => '/images/farasan_islands.jpg'],
        ['slug' => 'mountains-and-viewpoints', 'name' => 'الجبال',          'sub' => 'قمم ومطلات ضبابية',        'title' => 'الجبال والمطلات',   'text' => 'فيفا والداير وهروب.. قمم خضراء تلامس السحاب بأجواء معتدلة صيفاً.',       'img' => '/images/al_dharb_viewpoint.jpg'],
        ['slug' => 'adventures-and-valleys',   'name' => 'الأودية',         'sub' => 'طبيعة ومجاري مائية',       'title' => 'الأودية والمغامرات', 'text' => 'وادي لجب وشلالات وادي بيش وشقوق صخرية أسطورية للمغامرين.',            'img' => '/images/wadi_lajab.jpg'],
        ['slug' => 'coffee-and-farms',         'name' => 'البن',            'sub' => 'إرث البن الخولاني',        'title' => 'المدرجات والبن',    'text' => 'تذوق أندر أنواع القهوة السعودية في مزارع الأجداد التاريخية.',            'img' => '/images/coffee_terraces.jpg'],
        ['slug' => 'heritage-and-forts',       'name' => 'التراث',          'sub' => 'موروث أصيل وقرى حجرية',    'title' => 'التراث والقرى',     'text' => 'قلاع تاريخية وقرى معمارية فريدة تروي تاريخ أقدم حضارات الجزيرة.',        'img' => '/images/heritage_village.jpg'],
    ];
@endphp
<section class="mg-section mg-bg-white">
    <div class="mg-orb mg-orb-cyan w-96 h-96 -top-32 -right-24" data-speed="0.08"></div>
    <div class="mg-orb mg-orb-sky w-80 h-80 bottom-0 -left-20" data-speed="0.06"></div>
    <div class="mg-wrap">
        <x-mg.section-head eyebrow="تضاريس وطبيعة جازان الخلابة" icon="fa-mountain-sun" title="تنوّع استثنائي في مكان واحد"
            text="الساحل والجزر والجبال والأودية والمدرجات الزراعية والتراث، وهو ما يجعل فكرة المسارات السياحية مناسبة لطبيعة المنطقة." />

        {{-- Desktop: expanding arch panels --}}
        <div class="mg-gallery hidden lg:flex mg-reveal">
            @foreach($cats as $i => $c)
                <a href="{{ route('destinations.index', ['category' => $c['slug']]) }}" class="mg-panel group {{ $i === 0 ? 'is-active' : '' }}" aria-label="{{ $c['title'] }}">
                    <img src="{{ $c['img'] }}" alt="{{ $c['name'] }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover transition-transform duration-[1200ms] group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#072430]/95 via-[#164E63]/35 to-transparent"></div>
                    <div class="mg-collapsed absolute inset-x-0 bottom-8 flex justify-center">
                        <span class="[writing-mode:vertical-rl] rotate-180 text-white font-black text-xl tracking-wide drop-shadow">{{ $c['name'] }}</span>
                    </div>
                    <div class="mg-expanded absolute inset-x-0 bottom-0 p-7 text-right">
                        <span class="mg-badge mg-badge-cyan">{{ $c['sub'] }}</span>
                        <h3 class="mt-3 text-2xl font-black text-white">{{ $c['title'] }}</h3>
                        <p class="mt-2 text-sm text-sky-100/85 leading-relaxed max-w-sm">{{ $c['text'] }}</p>
                        <span class="mt-4 inline-flex items-center gap-2 text-[#38BDF8] font-bold text-sm">استكشف الوجهات <i class="fa-solid fa-arrow-left"></i></span>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Mobile: snap carousel --}}
        <div class="lg:hidden flex gap-4 overflow-x-auto snap-x snap-mandatory no-scrollbar pb-4 -mx-4 px-4">
            @foreach($cats as $c)
                <a href="{{ route('destinations.index', ['category' => $c['slug']]) }}" class="group relative snap-center shrink-0 w-64 h-80 rounded-t-[5rem] rounded-b-3xl overflow-hidden shadow-xl shadow-[#164E63]/25">
                    <img src="{{ $c['img'] }}" alt="{{ $c['name'] }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#072430]/95 via-[#164E63]/30 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-5 text-right">
                        <span class="mg-badge mg-badge-cyan">{{ $c['sub'] }}</span>
                        <h3 class="mt-2 text-xl font-black text-white">{{ $c['title'] }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================================================================
     3. VALUE PROPS · staggered 3D stepping-stone cards
     =================================================================== --}}
@php
    $values = [
        ['n' => '01', 'icon' => 'fa-calendar-check',    'title' => 'سهولة التخطيط',          'text' => 'جدول زمني متكامل وواضح يوفر وقت وجهد المسافر ويمنع التشتت بين المواقع.'],
        ['n' => '02', 'icon' => 'fa-bullseye',          'title' => 'دقة في الاختيار',        'text' => 'معلومات موثوقة ومحدثة لكل موقع ومسار، مع تفاصيل الأوقات والخدمات المتوفرة.'],
        ['n' => '03', 'icon' => 'fa-handshake-angle',   'title' => 'تجارب أصلية وتفاعلية',   'text' => 'مرشدون محليون، مزارع بن خولاني، ورحلات بحرية فريدة يقودها أهالي جازان.'],
        ['n' => '04', 'icon' => 'fa-location-crosshairs','title' => 'اكتشاف محطات جديدة',    'text' => 'تنبيهات ذكية للمواقع والخدمات القريبة على مسار رحلتك دون تفويت أي متعة.'],
        ['n' => '05', 'icon' => 'fa-shield-heart',      'title' => 'سياحة آمنة',             'text' => 'توجيهات وإرشادات وتنبيهات الطقس وتوافر التغطية ومعلومات السلامة أولاً بأول.'],
    ];
@endphp
<section class="mg-section mg-bg-light mg-grid-pattern">
    <div class="mg-orb mg-orb-cyan w-[28rem] h-[28rem] -top-40 left-1/3" data-speed="0.1"></div>
    <div class="mg-orb mg-orb-deep w-80 h-80 bottom-0 right-0" data-speed="0.07"></div>
    <div class="mg-wrap">
        <x-mg.section-head eyebrow="منصة رقمية موحدة وشاملة" icon="fa-layer-group" title="مَطَلّ يجمع كل ما تحتاجه في رحلة واحدة"
            text="بدل أن تبحث في مصادر متفرقة، يقدم لك مَطَلّ حلولاً متكاملة لتخطيط وتجربة لا تُنسى في كافة أرجاء جازان." />

        <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-5 items-start mg-perspective" data-stagger="0.12">
            @foreach($values as $v)
                <div class="mg-card mg-reveal group p-7 pt-9 lg:even:mt-12 overflow-hidden">
                    <span class="mg-outline-num absolute top-3 left-5 text-6xl">{{ $v['n'] }}</span>
                    <div class="mg-icon-tile mg-pop mb-5"><i class="fa-solid {{ $v['icon'] }}"></i></div>
                    <h3 class="text-lg font-black text-[#164E63] mb-2">{{ $v['title'] }}</h3>
                    <p class="text-sm leading-relaxed text-[#183746]/75">{{ $v['text'] }}</p>
                    <div class="absolute bottom-0 inset-x-0 h-1 bg-gradient-to-r from-[#164E63] via-[#06B6D4] to-[#38BDF8] scale-x-0 group-hover:scale-x-100 origin-right transition-transform duration-500"></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================================================================
     4. FEATURED ROUTES · cinematic glass cards
     =================================================================== --}}
@php
    $featured = [
        ['slug' => 'mountains-viewpoints-route', 'img' => '/images/al_dharb_viewpoint.jpg', 'badge' => 'المسار الأيقوني', 'meta' => '3 أيام · 4 محطات',   'rate' => '4.88', 'title' => 'مسار الجبال والمطلات',      'text' => 'استكشف قمم فيفا والداير والريث، وانغمس في أجواء الضباب والمدرجات الزراعية وإطلالات ساحرة فوق السحاب.',        'level' => 'صعوبة المسار: متوسط'],
        ['slug' => 'wadi-lajab-adventure-route', 'img' => '/images/wadi_lajab.jpg',          'badge' => 'مغامرة طبيعية', 'meta' => 'يوم واحد · 3 محطات', 'rate' => '4.90', 'title' => 'مسار المغامرات · وادي لجب',  'text' => 'عش تجربة السير والمشي المائي بين شقوق الصخور الشاهقة، الشلالات المتدفقة، والمياه العذبة في قلب الريث.',       'level' => 'صعوبة المسار: متوسط - متقدم'],
        ['slug' => 'farasan-marine-route',       'img' => '/images/farasan_islands.jpg',     'badge' => 'البحر والجزر',  'meta' => 'يومان · 5 محطات',   'rate' => '4.92', 'title' => 'المسار البحري وجزر فرسان',  'text' => 'إبحار بالعبارات واليخوت، غوص بين الشعب المرجانية الفيروزية، وزيارة قرية القصار وغابات المانجروف الساحرة.',   'level' => 'صعوبة المسار: سهل ومناسب للعائلات'],
    ];
@endphp
<section class="mg-section mg-bg-dark mg-grid-pattern">
    <div class="mg-orb mg-orb-cyan w-[30rem] h-[30rem] -top-32 right-0" data-speed="0.1"></div>
    <div class="mg-orb mg-orb-sky w-96 h-96 bottom-0 -left-20" data-speed="0.08"></div>
    <div class="mg-wrap">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12 sm:mb-16">
            <x-mg.section-head class="!mb-0" align="right" eyebrow="تجارب متكاملة صممت لك" icon="fa-route" title="اكتشف المسارات"
                text="رحلات سياحية متسلسلة تأخذك في قلب الطبيعة وثقافة جازان الأصيلة." />
            <a href="{{ route('routes.index') }}" class="mg-btn-ghost shrink-0 mg-reveal"><span>عرض جميع المسارات</span><i class="fa-solid fa-arrow-left"></i></a>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 mg-perspective" data-stagger="0.15">
            @foreach($featured as $f)
                <article class="mg-card mg-card-glass mg-reveal group flex flex-col overflow-hidden">
                    <div class="mg-photo mg-photo-tint h-64 rounded-t-[1.75rem] rounded-b-none">
                        <img src="{{ $f['img'] }}" alt="{{ $f['title'] }}" loading="lazy">
                        <span class="mg-badge mg-badge-cyan absolute top-4 right-4 z-10">{{ $f['badge'] }}</span>
                        <div class="absolute bottom-4 inset-x-4 z-10 flex items-center justify-between">
                            <span class="mg-badge"><i class="fa-regular fa-clock"></i> {{ $f['meta'] }}</span>
                            <span class="mg-badge"><i class="fa-solid fa-star"></i> {{ $f['rate'] }}</span>
                        </div>
                    </div>
                    <div class="p-6 flex flex-col flex-grow text-right">
                        <h3 class="text-xl font-black text-white mb-3">{{ $f['title'] }}</h3>
                        <p class="text-sm text-sky-100/80 leading-relaxed mb-6 flex-grow">{{ $f['text'] }}</p>
                        <div class="flex items-center justify-between gap-3 pt-4 border-t border-white/15">
                            <span class="text-xs text-sky-200/80 font-semibold">{{ $f['level'] }}</span>
                            <a href="{{ route('routes.show', $f['slug']) }}" class="inline-flex items-center gap-2 text-[#38BDF8] hover:text-white font-bold text-sm transition shrink-0">
                                <span>تفاصيل المسار</span><i class="fa-solid fa-arrow-left transition group-hover:-translate-x-1.5"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================================================================
     5. SIX ROUTES · asymmetric bento mosaic
     =================================================================== --}}
@php
    $bento = [
        ['slug' => 'mountains-viewpoints-route', 'img' => '/images/al_dharb_viewpoint.jpg', 'tag' => '01 · المسار الأيقوني', 'title' => 'مسار الجبال والمطلات',      'text' => 'قمم فيفا، مطلات الداير، ومطل الريث البانورامي فوق السحاب.',               'rate' => '4.88', 'span' => 'lg:col-span-7'],
        ['slug' => 'saudi-coffee-route',         'img' => '/images/coffee_terraces.jpg',    'tag' => '02 · إرث أصيل',        'title' => 'مسار البن السعودي الخولاني', 'text' => 'مزارع البن في جبال الداير، حصاد الحبوب، وتجربة تحميص القهوة الأصلية.',  'rate' => '4.95', 'span' => 'lg:col-span-5'],
        ['slug' => 'heritage-and-culture-route', 'img' => '/images/heritage_village.jpg',   'tag' => '03 · تاريخ وتراث',     'title' => 'المسار التراثي والثقافي',    'text' => 'القرية التراثية، القلاع التاريخية، ومهرجانات الفنون الشعبية.',           'rate' => null,   'span' => 'lg:col-span-5'],
        ['slug' => 'farasan-marine-route',       'img' => '/images/farasan_islands.jpg',    'tag' => '04 · سحر الجزر',       'title' => 'المسار البحري وجزر فرسان',   'text' => 'رحلات الغوص، شواطئ فرسان البكر، ومحميات الحياة الفطرية.',                'rate' => null,   'span' => 'lg:col-span-7'],
        ['slug' => 'wadi-lajab-adventure-route', 'img' => '/images/wadi_lajab.jpg',         'tag' => '05 · تشويق ومياه',     'title' => 'مسار المغامرات · وادي لجب',  'text' => 'شقوق صخرية شاهقة وشلالات مائية وتحديات المسير الجبلي.',                  'rate' => null,   'span' => 'lg:col-span-6'],
        ['slug' => 'family-entertainment-route', 'img' => '/images/scenic_beach.jpg',       'tag' => '06 · للعائلة',         'title' => 'المسار العائلي الترفيهي',    'text' => 'كورنيش جازان والواجهات البحرية وأنشطة تناسب جميع أفراد الأسرة.',         'rate' => null,   'span' => 'lg:col-span-6'],
    ];
@endphp
<section class="mg-section mg-bg-white">
    <div class="mg-orb mg-orb-cyan w-96 h-96 top-20 -left-24" data-speed="0.08"></div>
    <div class="mg-wrap">
        <x-mg.section-head eyebrow="تنوع الخيارات لتناسب جميع الأذواق" icon="fa-table-cells-large" title="ستة مسارات لكل مسافر"
            text="سواء كنت تبحث عن المغامرة، الاستجمام الساحلي، الثقافة، أو مذاق القهوة الخولانية، صممنا لك مساراً يليق بك." />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mg-perspective" data-stagger="0.1">
            @foreach($bento as $b)
                <a href="{{ route('routes.show', $b['slug']) }}" class="mg-card mg-reveal group {{ $b['span'] }} min-h-[18rem] sm:min-h-[22rem] overflow-hidden block">
                    <div class="mg-photo mg-photo-tint absolute inset-0 rounded-[1.75rem]">
                        <img src="{{ $b['img'] }}" alt="{{ $b['title'] }}" loading="lazy">
                    </div>
                    <span class="mg-badge mg-badge-cyan absolute top-5 right-5 z-10">{{ $b['tag'] }}</span>
                    @if($b['rate'])
                        <span class="mg-badge absolute top-5 left-5 z-10"><i class="fa-solid fa-star"></i> {{ $b['rate'] }}</span>
                    @endif
                    <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8 text-right z-10">
                        <h3 class="text-xl sm:text-2xl font-black text-white mb-2">{{ $b['title'] }}</h3>
                        <p class="text-sm text-sky-100/85 leading-relaxed max-w-md mb-4">{{ $b['text'] }}</p>
                        <span class="inline-flex items-center gap-2 text-[#38BDF8] font-bold text-sm">استكشف المسار ومحطاته <i class="fa-solid fa-arrow-left transition group-hover:-translate-x-2"></i></span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================================================================
     6. INTEGRATED JOURNEY · cinematic 7-station mountain timeline
     =================================================================== --}}
@php
    $stations = [
        ['step' => 1, 'title' => 'مدينة جازان',          'subtitle' => 'نقطة الانطلاق والتجهيز',        'desc' => 'نقطة الانطلاق والتجمع وتجهيز المركبات والتعريف بالمرشد السياحي ومسار الرحلة اليومية واستلام ضيافة الصباح.',                    'icon' => 'fa-car',            'time' => '07:30 ص', 'elevation' => '40 م',    'tag' => 'تجهيز وانطلاق',   'image' => '/images/jazan_coastal_beach.jpg'],
        ['step' => 2, 'title' => 'صعود فيفا',            'subtitle' => 'عناق السحاب والمدرجات',         'desc' => 'عبور الطرق المعلقة الشاهقة والتمتع بظاهرة بحر الضباب ومشاهدة المدرجات الخضراء المصنفة كأعجوبة معمارية زراعية.',               'icon' => 'fa-mountain',       'time' => '09:00 ص', 'elevation' => '1,800 م', 'tag' => 'بانوراما وضباب',  'image' => '/images/al_dharb_viewpoint.jpg'],
        ['step' => 3, 'title' => 'مزرعة البن الخولاني',  'subtitle' => 'تجربة التراث الزراعي العريق',   'desc' => 'جولة حية بين شجيرات البن الخولاني المعمّرة، والتعرف على مراحل الجني والتجفيف، وتذوق فنجان القهوة السعودية الفاخرة.',          'icon' => 'fa-mug-hot',        'time' => '11:00 ص', 'elevation' => '1,650 م', 'tag' => 'تذوق وضيافة',     'image' => '/images/coffee_terraces.jpg'],
        ['step' => 4, 'title' => 'الغداء الجازاني',      'subtitle' => 'مأدبة شعبية في قلب الطبيعة',    'desc' => 'جلسة تقليدية مع مأدبة غداء شعبية حافلة بخيرات المنطقة: سمك المغش، خبز الميفا الحار، والمرق الجبلي المنعش.',                    'icon' => 'fa-utensils',       'time' => '01:30 م', 'elevation' => '1,500 م', 'tag' => 'مذاقات أصيلة',    'image' => '/images/detail_village.jpg'],
        ['step' => 5, 'title' => 'مطل الريث',            'subtitle' => 'وقفة تأمل واستراحة فوق القمم',  'desc' => 'وقفة تصوير بانورامية فوق السحاب وتأمل تشكيلات الجبال الشاهقة والتقاط صور تذكارية في أعلى شرفة بالمنطقة.',                      'icon' => 'fa-camera',         'time' => '03:30 م', 'elevation' => '2,050 م', 'tag' => 'تصوير استثنائي',  'image' => '/images/jazan_alreeth_viewpoint.jpg'],
        ['step' => 6, 'title' => 'وادي لجب',             'subtitle' => 'مغامرة الشقوق والصخور المائية', 'desc' => 'مغامرة مشي واستكشاف خفيفة بين الشقوق الصخرية الشاهقة، وسماع خرير المياه العذبة والشلالات الجارية.',                            'icon' => 'fa-person-hiking',  'time' => '05:00 م', 'elevation' => '650 م',   'tag' => 'مغامرة واستكشاف', 'image' => '/images/wadi_lajab.jpg'],
        ['step' => 7, 'title' => 'العودة للمدينة',       'subtitle' => 'ختام الرحلة واقتناء الهدايا',   'desc' => 'النزول التدريجي نحو جازان محملين بالذكريات والصور الجميلة واقتناء منتجات البن والعسل الطبيعي من المزارعين.',                    'icon' => 'fa-flag-checkered', 'time' => '07:30 م', 'elevation' => '40 م',    'tag' => 'ذكريات وهدايا',   'image' => '/images/sunset_marine.jpg'],
    ];
    $st0 = $stations[0];
@endphp
<section id="journey" class="mg-section mg-bg-dark mg-grid-pattern">
    <div class="mg-orb mg-orb-cyan w-[34rem] h-[34rem] -top-44 -right-24 opacity-80" data-speed="0.1"></div>
    <div class="mg-orb mg-orb-sky w-96 h-96 bottom-0 -left-24 opacity-70" data-speed="0.08"></div>
    <div class="mg-wrap">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-10 sm:mb-12">
            <x-mg.section-head class="!mb-0 lg:text-right" align="right" eyebrow="نموذج رحلة متكاملة · مسار القمم والمطلات" icon="fa-mountain" title="مسار جبال جازان: الرحلة في 7 محطات"
                text="انقر على أي محطة لاستكشاف برنامجها، تفاصيل التوقف، والمذاق الأصيل المعدّ لك من الصباح حتى المساء." />
            <div class="mg-reveal w-full lg:w-auto flex items-center justify-between lg:justify-end gap-4 shrink-0 px-4 py-3 rounded-2xl bg-white/6 border border-white/15 backdrop-blur-xl">
                <div class="text-right">
                    <span class="block text-[10px] font-bold text-sky-200/70 tracking-wide">التقدّم في المسار</span>
                    <div class="flex items-baseline gap-1 font-mono leading-none mt-1">
                        <span id="stHeaderStep" class="text-xl font-black text-[#38BDF8]">01</span>
                        <span class="text-xs text-white/45">/ 07</span>
                    </div>
                </div>
                <div class="w-24 sm:w-28 h-2 rounded-full bg-white/10 overflow-hidden">
                    <div id="stHeaderProgress" class="h-full rounded-full bg-gradient-to-l from-[#38BDF8] to-[#06B6D4] transition-all duration-500" style="width: 14.3%;"></div>
                </div>
            </div>
        </div>

        {{-- Precision Timeline Rail (Desktop aligned line / Mobile snap strip) --}}
        <div class="relative mb-8 sm:mb-10 mg-reveal">
            {{-- Horizontal track connecting circular station nodes on desktop --}}
            <div class="hidden lg:block absolute top-6 inset-x-[7.14%] h-[3px] rounded-full bg-white/12 pointer-events-none" aria-hidden="true">
                <div id="stTrackProgress" class="h-full rounded-full bg-gradient-to-l from-[#38BDF8] via-[#06B6D4] to-[#0891B2] shadow-[0_0_16px_rgba(56,189,248,0.65)] transition-all duration-500 ease-out" style="width: 0%;"></div>
            </div>

            <div id="stTimelineScroll" class="relative overflow-x-auto snap-x snap-mandatory no-scrollbar pb-2 lg:pb-0 -mx-4 px-4 lg:mx-0 lg:px-0 mg-edge-fade-dark">
                <div class="relative flex lg:grid lg:grid-cols-7 gap-2.5 sm:gap-3 w-max lg:w-full">
                    {{-- Mobile connecting rail scrolling with station nodes --}}
                    <div class="lg:hidden absolute top-[1.375rem] sm:top-6 inset-x-16 h-[2px] rounded-full bg-white/15 pointer-events-none" aria-hidden="true"></div>
                    @foreach($stations as $i => $st)
                        <button type="button" data-station="{{ $i }}" aria-label="{{ $st['title'] }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                                class="mg-st-node snap-start group shrink-0 w-[8.25rem] sm:w-[9.5rem] lg:w-auto flex flex-col items-center text-center cursor-pointer focus:outline-none {{ $i === 0 ? 'is-active is-passed' : '' }}">
                            <div class="mg-st-circle relative z-10 w-11 h-11 sm:w-12 sm:h-12 rounded-full flex items-center justify-center text-sm sm:text-base mb-2.5 sm:mb-3">
                                <i class="fa-solid {{ $st['icon'] }}"></i>
                            </div>
                            <div class="mg-st-meta w-full rounded-2xl px-2.5 py-2.5 sm:px-3 sm:py-3 flex flex-col items-center min-h-[4.65rem] sm:min-h-[5.15rem] justify-between backdrop-blur-md">
                                <span class="mg-st-step font-mono text-[10px] font-black tracking-wider text-white/50">0{{ $st['step'] }}</span>
                                <span class="mg-st-name text-xs font-extrabold text-sky-100/85 leading-snug line-clamp-2 my-0.5">{{ $st['title'] }}</span>
                                <span class="text-[10px] font-semibold text-sky-200/55">{{ $st['time'] }}</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Immersive Cinema Stage Card --}}
        <div class="max-w-6xl mx-auto mg-reveal mg-reveal-scale">
            <div id="stCard" class="relative rounded-[2rem] overflow-hidden border border-white/15 bg-[#072430]/95 shadow-[0_32px_90px_-18px_rgba(0,0,0,0.72),0_0_0_1px_rgba(56,189,248,0.14)] backdrop-blur-2xl" style="transition: transform .45s cubic-bezier(.16,1,.3,1), opacity .35s ease;">
                <div class="grid lg:grid-cols-12 items-stretch">
                    {{-- Left / Top Full-Bleed Scenic Media (7 cols) --}}
                    <div class="relative lg:col-span-7 min-h-[16.5rem] sm:min-h-[22rem] lg:min-h-[29rem] overflow-hidden bg-[#051b24]">
                        <img id="stImg" src="{{ $st0['image'] }}" alt="{{ $st0['title'] }}" class="absolute inset-0 w-full h-full object-cover mg-img-live transition-opacity duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#072430] via-[#072430]/25 to-[#072430]/25 lg:bg-gradient-to-l lg:from-[#072430] lg:via-[#072430]/20 lg:to-transparent"></div>

                        {{-- Top Image HUD Pills --}}
                        <div class="absolute top-4 inset-x-4 sm:top-5 sm:inset-x-5 flex items-center justify-between gap-2 z-10">
                            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#072430]/70 backdrop-blur-md border border-white/20 text-[11px] font-black text-white shadow-lg">
                                <i class="fa-solid fa-tag text-[#38BDF8] text-[10px]"></i>
                                <span id="stTag">{{ $st0['tag'] }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#072430]/70 backdrop-blur-md border border-white/20 text-[11px] font-bold text-sky-100 font-mono shadow-lg">
                                <i class="fa-regular fa-clock text-[#38BDF8] text-[10px]"></i>
                                <span id="stTime">{{ $st0['time'] }}</span>
                            </span>
                        </div>

                        {{-- Bottom Station Index Overlay --}}
                        <div class="absolute bottom-4 right-5 sm:bottom-5 sm:right-6 z-10 flex items-end gap-3">
                            <span id="stNum" class="text-6xl sm:text-7xl font-black leading-none text-white/95 drop-shadow-[0_6px_24px_rgba(0,0,0,0.65)] font-mono">01</span>
                            <div class="pb-1.5 hidden sm:block">
                                <span class="block text-[10px] font-bold tracking-widest text-[#38BDF8] uppercase">محطة الرحلة</span>
                                <span class="block text-xs font-bold text-sky-100/80">من أصل 07 محطات</span>
                            </div>
                        </div>
                    </div>

                    {{-- Right / Bottom Editorial Control Panel (5 cols) --}}
                    <div class="lg:col-span-5 p-6 sm:p-8 lg:p-10 flex flex-col justify-between text-right relative">
                        <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-l from-transparent via-[#38BDF8]/40 to-transparent lg:hidden"></div>

                        <div class="space-y-4">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#38BDF8]/12 border border-[#38BDF8]/30 text-[11px] font-black text-[#38BDF8]">
                                <i id="stIcon" class="fa-solid {{ $st0['icon'] }}"></i>
                                <span id="stBadge">المحطة 1 من 7 · مسار جبال جازان</span>
                            </div>

                            <div>
                                <h3 id="stTitle" class="text-2xl sm:text-3xl lg:text-4xl font-black text-white leading-tight">{{ $st0['title'] }}</h3>
                                <p id="stSub" class="text-sm sm:text-base font-bold text-[#38BDF8] mt-1.5">{{ $st0['subtitle'] }}</p>
                            </div>

                            <p id="stDesc" class="text-sm sm:text-[0.96rem] text-sky-100/85 leading-[1.9] pt-1">{{ $st0['desc'] }}</p>

                            {{-- Clean 3-Stat Telemetry Strip --}}
                            <div class="grid grid-cols-3 gap-2.5 pt-3">
                                <div class="rounded-2xl bg-white/5 border border-white/10 p-3 text-center">
                                    <span class="block text-[10px] font-bold text-sky-200/60 mb-0.5">التوقيت</span>
                                    <span id="stStatTime" class="block text-xs sm:text-sm font-black text-white">{{ $st0['time'] }}</span>
                                </div>
                                <div class="rounded-2xl bg-white/5 border border-white/10 p-3 text-center">
                                    <span class="block text-[10px] font-bold text-sky-200/60 mb-0.5">الارتفاع</span>
                                    <span id="stElev" class="block text-xs sm:text-sm font-black text-[#38BDF8]">{{ $st0['elevation'] }}</span>
                                </div>
                                <div class="rounded-2xl bg-white/5 border border-white/10 p-3 text-center">
                                    <span class="block text-[10px] font-bold text-sky-200/60 mb-0.5">الطابع</span>
                                    <span id="stStatTag" class="block text-xs font-black text-white truncate">{{ $st0['tag'] }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Bottom Progress & Controls --}}
                        <div class="mt-7 pt-5 border-t border-white/10 space-y-4">
                            <div class="flex items-center gap-1.5" id="stDots">
                                @foreach($stations as $i => $st)
                                    <button type="button" data-station-dot="{{ $i }}" aria-label="الانتقال للمحطة {{ $st['step'] }}" class="st-dot h-2 rounded-full transition-all duration-300 cursor-pointer {{ $i === 0 ? 'w-8 bg-[#38BDF8]' : 'w-2 bg-white/25 hover:bg-white/50' }}"></button>
                                @endforeach
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-[11px] font-semibold text-sky-200/55 hidden sm:inline">استخدم الأسهم أو مرّر للتبديل</span>
                                <div class="flex items-center gap-2.5 w-full sm:w-auto justify-between sm:justify-end">
                                    <button type="button" id="stPrev" class="w-11 h-11 rounded-xl bg-white/8 hover:bg-white/18 border border-white/15 text-white transition flex items-center justify-center cursor-pointer shrink-0 active:scale-95" aria-label="المحطة السابقة">
                                        <i class="fa-solid fa-chevron-right text-sm"></i>
                                    </button>
                                    <button type="button" id="stNext" class="mg-btn grow sm:grow-0 !py-2.5 !px-6 !text-xs sm:!text-sm" aria-label="المحطة التالية">
                                        <span>المحطة التالية</span>
                                        <i class="fa-solid fa-arrow-left text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================
     7. SMART MAP · architectural command-center Leaflet viewer
     =================================================================== --}}
@php
    $mapFilters = [
        ['all', 'كل الوجهات', 12, 'fa-layer-group', '#06B6D4'],
        ['mountains-and-viewpoints', 'الجبال والمطلات', 3, 'fa-mountain', '#164E63'],
        ['sea-and-islands', 'الجزر والشواطئ', 3, 'fa-umbrella-beach', '#06B6D4'],
        ['adventures-and-valleys', 'الأودية والمغامرات', 3, 'fa-person-hiking', '#38BDF8'],
        ['coffee-and-farms', 'البن والمزارع', 2, 'fa-mug-hot', '#0e3b4d'],
        ['heritage-and-forts', 'التراث والحصون', 1, 'fa-chess-rook', '#D97706'],
    ];
@endphp
<section class="mg-section mg-bg-light mg-grid-pattern">
    <div class="mg-orb mg-orb-cyan w-96 h-96 top-0 -left-20" data-speed="0.09"></div>
    <div class="mg-orb mg-orb-sky w-80 h-80 bottom-0 -right-16" data-speed="0.07"></div>
    <div class="mg-wrap">
        <x-mg.section-head eyebrow="استكشاف جغرافي تفاعلي حي" icon="fa-map-location-dot" title="الخريطة السياحية الذكية"
            text="استعرض شبكة الوجهات المتصلة وتعرّف على المعالم القريبة من مسارك في آنٍ واحد مع بيانات الارتفاع والتقييمات." />

        {{-- Unified Filter Dock --}}
        <div class="mg-reveal mb-5 sm:mb-6 flex justify-center">
            <div class="w-full lg:w-auto flex items-center lg:justify-center overflow-x-auto no-scrollbar gap-2 p-2 rounded-2xl lg:rounded-full bg-white/80 backdrop-blur-xl border border-[#06B6D4]/20 shadow-[0_8px_28px_-12px_rgba(22,78,99,0.2)]">
                @foreach($mapFilters as $i => $mf)
                    <button type="button" data-map-filter="{{ $mf[0] }}" class="map-filter-btn mg-chip shrink-0 !py-2 !px-3.5 sm:!px-4 !text-xs {{ $i === 0 ? 'is-active' : '' }}">
                        <i class="fa-solid {{ $mf[3] }}"></i>
                        <span>{{ $mf[1] }}</span>
                        <span class="mg-count">{{ $mf[2] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Architectural Command-Center Map Shell --}}
        <div class="mg-reveal mg-reveal-scale overflow-hidden rounded-[2rem] bg-gradient-to-br from-[#072430] via-[#0b3140] to-[#164E63] p-2.5 sm:p-3.5 border border-[#38BDF8]/25 shadow-[0_30px_80px_-20px_rgba(7,36,48,0.48)]">
            <div class="grid lg:grid-cols-12 gap-3 items-stretch">
                {{-- Map Canvas (9 cols on desktop) --}}
                <div class="lg:col-span-9 min-w-0 relative rounded-[1.4rem] overflow-hidden border border-white/15 bg-[#E0F2FE]">
                    <div id="homeInteractiveMap" class="isolate w-full h-[340px] sm:h-[440px] lg:h-[560px] z-0"></div>

                    {{-- Floating Top Status Bar --}}
                    <div class="pointer-events-none absolute top-3 inset-x-3 sm:top-4 sm:inset-x-4 z-[400] flex items-center justify-between gap-2">
                        <div class="pointer-events-auto inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#072430]/88 backdrop-blur-md border border-white/20 text-[11px] sm:text-xs font-black text-white shadow-lg">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#38BDF8] mg-pulse"></span>
                            <span id="mapLiveCount">جاري تحميل الوجهات...</span>
                        </div>
                        <button type="button" id="mapResetBtn" class="pointer-events-auto inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/92 hover:bg-white text-[#164E63] border border-[#06B6D4]/25 text-[11px] font-black shadow-lg transition cursor-pointer active:scale-95">
                            <i class="fa-solid fa-crosshairs text-[#06B6D4]"></i>
                            <span class="hidden sm:inline">إعادة ضبط</span>
                        </button>
                    </div>
                </div>

                {{-- Live Destination Sidebar Rail (Desktop vertical / Mobile horizontal snap) --}}
                <aside class="lg:col-span-3 min-w-0 overflow-hidden flex flex-col justify-between rounded-[1.4rem] bg-white/5 border border-white/12 p-3.5 sm:p-4 text-white">
                    <div>
                        <div class="flex items-center justify-between gap-2 pb-3 mb-3 border-b border-white/12">
                            <div class="text-right">
                                <span class="block text-[10px] font-bold text-[#38BDF8] tracking-wide">الدليل الحي</span>
                                <h3 class="text-sm font-black text-white">الوجهات المعروضة</h3>
                            </div>
                            <span id="mapSidebarCount" class="px-2.5 py-1 rounded-lg bg-[#38BDF8]/15 border border-[#38BDF8]/30 text-[11px] font-mono font-black text-[#38BDF8]">12</span>
                        </div>

                        <div id="mapSidebarList" class="flex lg:flex-col overflow-x-auto lg:overflow-x-visible lg:overflow-y-auto no-scrollbar lg:mg-dark-scroll gap-2.5 lg:max-h-[410px] pb-1 lg:pb-0 lg:pl-1 snap-x snap-mandatory">
                            <div class="text-xs text-sky-100/60 py-4 text-center w-full">جاري جلب النقاط التفاعلية...</div>
                        </div>
                    </div>

                    <a href="{{ route('map.index') }}" class="mt-3.5 mg-btn w-full !py-2.5 !px-4 !text-xs shrink-0">
                        <span>فتح الخريطة الكاملة</span>
                        <i class="fa-solid fa-up-right-from-square text-[11px]"></i>
                    </a>
                </aside>
            </div>

            {{-- Sleek Bottom Legend Bar --}}
            <div class="mt-3 px-3 sm:px-4 py-2 rounded-xl bg-white/5 border border-white/10 flex flex-wrap items-center justify-between gap-3 text-[11px] text-sky-100/80 font-bold">
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5">
                    @foreach([['#164E63', 'جبال ومطلات'], ['#06B6D4', 'جزر وشواطئ'], ['#38BDF8', 'أودية ومغامرات'], ['#0e3b4d', 'مزارع بن'], ['#D97706', 'تراث وحصون']] as $leg)
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full ring-2 ring-white/70 shrink-0" style="background: {{ $leg[0] }};"></span>
                            <span>{{ $leg[1] }}</span>
                        </span>
                    @endforeach
                </div>
                <span class="text-sky-200/65 inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-hand-pointer text-[#38BDF8]"></i>
                    <span>انقر على أي وجهة للانتقال إليها مباشرة</span>
                </span>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================
     8. AI TRIP PLANNER · structured cinematic bento console
     =================================================================== --}}
<section class="mg-section mg-bg-white !py-12 sm:!py-20">
    <div class="mg-wrap">
        <div class="mg-aurora relative overflow-hidden rounded-[2rem] sm:rounded-[2.5rem] p-6 sm:p-10 lg:p-14 text-white border border-[#38BDF8]/30 shadow-[0_36px_90px_-24px_rgba(7,36,48,0.58)] mg-reveal mg-reveal-scale">
            <div class="absolute inset-0 opacity-15 pointer-events-none" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 26px 26px;"></div>
            <div class="mg-orb mg-orb-sky w-80 h-80 -top-24 -right-12 opacity-60"></div>
            <div class="mg-orb mg-orb-cyan w-80 h-80 -bottom-24 left-8 opacity-60"></div>

            <div class="relative z-10 grid lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                {{-- Editorial Pitch (5 cols) --}}
                <div class="lg:col-span-5 text-right space-y-5 sm:space-y-6">
                    <span class="mg-eyebrow !text-[#38BDF8] !bg-white/10 !border-white/25"><i class="fa-solid fa-wand-magic-sparkles"></i> مساعدك السياحي الذكي الذاتي</span>
                    <h2 class="mg-title !text-white !text-2xl sm:!text-4xl !leading-snug">مخطط الرحلات (AI):<br class="hidden sm:block"> صمّم جدول رحلتك في <span class="mg-text-grad">ثوانٍ</span></h2>
                    <p class="text-sm sm:text-base text-sky-100/85 leading-[1.9]">حدد عدد أيام إقامتك، اهتماماتك (عائلية، شبابية، استرخاء أو مغامرة)، وسيقوم الذكاء الاصطناعي بإنشاء مسار مخصص بدقة لأجمل محطات جازان مع حساب أوقات القيادة ومواعيد الشمس.</p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-1 gap-2.5 pt-1">
                        @foreach([['fa-clock', 'توزيع ذكي لأوقات القيادة والتوقف'], ['fa-cloud-sun', 'مراعاة الطقس ومواعيد الغروب'], ['fa-sliders', 'قابل للتخصيص حسب الميزانية والاهتمام']] as $feat)
                            <div class="flex items-center gap-3 text-xs sm:text-sm font-bold text-sky-100/90">
                                <span class="w-7 h-7 rounded-lg bg-[#38BDF8]/18 border border-[#38BDF8]/35 text-[#38BDF8] flex items-center justify-center text-xs shrink-0"><i class="fa-solid {{ $feat[0] }}"></i></span>
                                <span>{{ $feat[1] }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('map.index') }}#aiPlanner" class="mg-btn w-full sm:w-auto !px-7 !py-3.5" data-magnetic>
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                            <span>خطط لرحلتك بالذكاء الاصطناعي مجاناً</span>
                            <i class="fa-solid fa-arrow-left text-xs"></i>
                        </a>
                    </div>
                </div>

                {{-- Structured Itinerary Console Preview (7 cols — zero overlap on mobile & desktop!) --}}
                <div class="lg:col-span-7">
                    <div class="rounded-[1.75rem] bg-[#051d27]/78 backdrop-blur-2xl border border-white/18 shadow-[0_24px_60px_-12px_rgba(0,0,0,0.6),inset_0_1px_0_rgba(255,255,255,0.2)] overflow-hidden">
                        {{-- Console Header Chrome --}}
                        <div class="px-5 py-3.5 border-b border-white/12 bg-white/5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="flex items-center gap-1.5" aria-hidden="true">
                                    <span class="w-2.5 h-2.5 rounded-full bg-rose-400/80"></span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400/80"></span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400/80"></span>
                                </span>
                                <span class="text-xs font-extrabold text-white/90 mr-1">معاينة جدول ذكي · يومان</span>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#38BDF8]/15 border border-[#38BDF8]/35 text-[10px] font-black text-[#38BDF8]">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#38BDF8] animate-ping"></span>
                                <span>نشط</span>
                            </span>
                        </div>

                        {{-- Clean Vertical Timeline Cards --}}
                        <div class="p-4 sm:p-6 space-y-4 relative">
                            <div class="hidden sm:block absolute top-10 bottom-10 right-[2.35rem] w-px bg-gradient-to-b from-[#38BDF8]/70 via-[#06B6D4]/40 to-transparent pointer-events-none"></div>

                            {{-- Day 1 --}}
                            <div class="relative rounded-2xl p-4 sm:p-5 bg-white/7 border border-white/14 hover:border-[#38BDF8]/50 transition-colors">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <span class="inline-flex items-center gap-2 text-xs font-black text-[#38BDF8]">
                                        <i class="fa-solid fa-mountain"></i>
                                        <span>اليوم 1 · مسار القمم</span>
                                    </span>
                                    <span class="mg-badge mg-badge-cyan !py-1 !px-2.5 !text-[10px]">100% مكتمل</span>
                                </div>
                                <div class="flex items-start gap-3.5">
                                    <span class="mg-icon-tile !w-11 !h-11 !text-base shrink-0"><i class="fa-solid fa-sun"></i></span>
                                    <div class="min-w-0 grow">
                                        <h4 class="font-black text-white text-sm sm:text-base mb-1.5">صعود فيفا وإقامة النزل الريفي</h4>
                                        <div class="flex flex-wrap gap-1.5 text-[11px] font-semibold text-sky-100/80">
                                            <span class="px-2.5 py-0.5 rounded-lg bg-white/8 border border-white/10">08:00 صعود فيفا</span>
                                            <span class="px-2.5 py-0.5 rounded-lg bg-white/8 border border-white/10">12:30 مأدبة الغداء</span>
                                            <span class="px-2.5 py-0.5 rounded-lg bg-white/8 border border-white/10">04:00 مطل الريث</span>
                                        </div>
                                        <div class="mt-3 h-1.5 w-full rounded-full bg-white/10 overflow-hidden">
                                            <div class="h-full w-full rounded-full bg-gradient-to-l from-[#38BDF8] to-[#06B6D4]"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Day 2 --}}
                            <div class="relative rounded-2xl p-4 sm:p-5 bg-white/7 border border-white/14 hover:border-[#38BDF8]/50 transition-colors">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <span class="inline-flex items-center gap-2 text-xs font-black text-[#38BDF8]">
                                        <i class="fa-solid fa-water"></i>
                                        <span>اليوم 2 · جزر فرسان</span>
                                    </span>
                                    <span class="mg-badge !py-1 !px-2.5 !text-[10px]">تأكيد فوري</span>
                                </div>
                                <div class="flex items-start gap-3.5">
                                    <span class="mg-icon-tile mg-icon-tile-dark !w-11 !h-11 !text-base shrink-0"><i class="fa-solid fa-ship"></i></span>
                                    <div class="min-w-0 grow">
                                        <h4 class="font-black text-white text-sm sm:text-base mb-1.5">إبحار فرسان وسفاري الشعاب</h4>
                                        <div class="flex flex-wrap gap-1.5 text-[11px] font-semibold text-sky-100/80">
                                            <span class="px-2.5 py-0.5 rounded-lg bg-white/8 border border-white/10">07:00 انطلاق العبارة</span>
                                            <span class="px-2.5 py-0.5 rounded-lg bg-white/8 border border-white/10">10:00 غوص الشواطئ</span>
                                            <span class="px-2.5 py-0.5 rounded-lg bg-white/8 border border-white/10">05:00 غروب فرسان</span>
                                        </div>
                                        <div class="mt-3 h-1.5 w-full rounded-full bg-white/10 overflow-hidden">
                                            <div class="h-full w-4/5 rounded-full bg-gradient-to-l from-[#38BDF8] to-[#0891B2]"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Bottom AI Status Bar --}}
                        <div class="px-5 py-3 border-t border-white/12 bg-[#072430]/90 flex flex-wrap items-center justify-between gap-2 text-[11px] font-bold text-[#38BDF8]">
                            <span class="inline-flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-[#38BDF8] animate-ping shrink-0"></span>
                                <span>توليد ذكي وموازنة دقيقة بين القيادة والاسترخاء</span>
                            </span>
                            <span class="text-sky-200/60 font-mono">AI · JAZAN</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================
     9. AR & 360° · cinematic viewfinder stage + structured features
     =================================================================== --}}
<section class="mg-section mg-bg-white !pt-6 sm:!pt-10 overflow-x-clip">
    <div class="mg-orb mg-orb-cyan w-96 h-96 top-16 -right-24 opacity-45" data-speed="0.06"></div>
    <div class="mg-wrap">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            {{-- Cinematic AR Viewport Stage (6 cols) --}}
            <div class="lg:col-span-6 relative mg-reveal mg-reveal-right">
                <div class="relative mx-auto max-w-xl h-[22rem] sm:h-[29rem] lg:h-[32rem]">
                    {{-- Subtle orbiting ring --}}
                    <div class="absolute -inset-2 sm:inset-0 rounded-full border border-dashed border-[#06B6D4]/30 mg-spin-slow pointer-events-none"></div>

                    {{-- Primary Viewfinder Frame --}}
                    <div class="absolute top-2 right-0 w-[86%] h-[82%] rounded-[2rem] overflow-hidden bg-[#072430] border border-[#06B6D4]/35 shadow-[0_32px_70px_-18px_rgba(7,36,48,0.45)]">
                        <img src="/images/wadi_lajab.jpg" alt="وادي لجب" loading="lazy" class="w-full h-full object-cover mg-img-live">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#072430]/85 via-[#072430]/15 to-[#072430]/35"></div>
                        <div class="mg-scanline"></div>

                        {{-- Camera Viewfinder Corner Brackets --}}
                        <span class="mg-ar-bracket top-4 right-4 border-t-2 border-r-2 rounded-tr-lg"></span>
                        <span class="mg-ar-bracket top-4 left-4 border-t-2 border-l-2 rounded-tl-lg"></span>
                        <span class="mg-ar-bracket bottom-4 right-4 border-b-2 border-r-2 rounded-br-lg"></span>
                        <span class="mg-ar-bracket bottom-4 left-4 border-b-2 border-l-2 rounded-bl-lg"></span>

                        {{-- Top Live HUD --}}
                        <div class="absolute top-5 inset-x-6 flex items-center justify-between gap-2 z-10">
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#072430]/80 backdrop-blur-md border border-white/20 text-[11px] font-black text-white">
                                <span class="w-2 h-2 rounded-full bg-[#38BDF8] mg-pulse"></span>
                                <span>360° جولة حية</span>
                            </span>
                            <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#072430]/75 backdrop-blur-md border border-white/15 text-[10px] font-mono font-bold text-[#38BDF8]">AR LIVE</span>
                        </div>

                        {{-- Bottom Coordinates Strip --}}
                        <div class="absolute bottom-5 right-6 z-10 text-right">
                            <span class="block text-[10px] font-mono font-bold text-[#38BDF8]">17.59° N · 42.93° E</span>
                            <span class="block text-sm sm:text-base font-black text-white drop-shadow">وادي لجب · مسح مكاني 3D</span>
                        </div>
                    </div>

                    {{-- Docked Secondary PiP Preview Card --}}
                    <div class="mg-float-b absolute bottom-0 left-0 w-[48%] sm:w-[46%] h-[42%] sm:h-[44%] rounded-[1.5rem] overflow-hidden bg-[#072430] border-2 border-[#072430] ring-1 ring-[#38BDF8]/40 shadow-[0_24px_50px_-10px_rgba(7,36,48,0.55)] z-10">
                        <img src="/images/coastal_beach.jpg" alt="شاطئ جازان" loading="lazy" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#072430]/85 via-transparent to-transparent"></div>
                        <div class="absolute bottom-2.5 inset-x-3 flex items-center justify-between gap-1 text-white">
                            <span class="text-[10px] sm:text-xs font-black truncate">شاطئ جازان</span>
                            <span class="px-1.5 py-0.5 rounded-md bg-[#38BDF8]/25 border border-[#38BDF8]/40 text-[9px] font-mono font-black text-[#38BDF8]">3D</span>
                        </div>
                    </div>

                    {{-- Clean Top-Left Telemetry Badge --}}
                    <div class="mg-float-a absolute top-6 left-2 sm:left-4 z-20 px-3.5 py-2 rounded-2xl bg-[#072430]/92 backdrop-blur-xl border border-[#38BDF8]/40 text-white shadow-xl flex items-center gap-2 text-[11px] font-black">
                        <span class="w-6 h-6 rounded-lg bg-[#38BDF8]/20 text-[#38BDF8] flex items-center justify-center"><i class="fa-solid fa-cube text-xs"></i></span>
                        <span>مجسم ثلاثي الأبعاد 3D</span>
                    </div>
                </div>
            </div>

            {{-- Editorial Content & Structured 3-Feature Cards (6 cols) --}}
            <div class="lg:col-span-6 text-right space-y-6 mg-reveal mg-reveal-left">
                <span class="mg-eyebrow"><i class="fa-solid fa-vr-cardboard"></i> تقنيات المستقبل السياحي</span>
                <h2 class="mg-title !leading-tight">الواقع المعزز (AR) والجولات الافتراضية <span class="mg-text-grad">360°</span></h2>
                <p class="text-sm sm:text-base text-[#183746]/80 leading-[1.95]">عندما يصل السائح إلى قرية أو حصن أثري، يوجّه كاميرا الهاتف فتظهر مجسمات ومعلومات ثلاثية الأبعاد تحكي تاريخ الموقع وتفاصيل عمارته الأصيلة. كما يمكن للمسافر استكشاف الوجهات افتراضياً قبل بدء الرحلة.</p>

                <div class="grid sm:grid-cols-3 gap-3.5 pt-2">
                    @foreach([
                        ['fa-street-view', 'جولات افتراضية 360°', 'معاينة بانورامية حية قبل الزيارة'],
                        ['fa-cube', 'مجسمات تفاعلية', 'طبقات تاريخية ومعمارية ثلاثية الأبعاد'],
                        ['fa-headphones', 'إرشاد صوتي مكاني', 'سرد قصصي تفاعلي في كل محطة'],
                    ] as $arFeat)
                        <div class="p-4 rounded-2xl bg-gradient-to-b from-white to-[#F4FAFC] border border-[#06B6D4]/20 shadow-[0_8px_24px_-12px_rgba(22,78,99,0.16)] hover:border-[#06B6D4]/55 hover:-translate-y-1 transition-all duration-300">
                            <span class="mg-icon-tile !w-11 !h-11 !text-base mb-3"><i class="fa-solid {{ $arFeat[0] }}"></i></span>
                            <h3 class="text-sm font-black text-[#164E63] mb-1">{{ $arFeat[1] }}</h3>
                            <p class="text-xs text-[#183746]/70 leading-relaxed">{{ $arFeat[2] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===================================================================
     10. FAQ · categorized independent two-column knowledge hub
     =================================================================== --}}
@php
    $faqs = [
        ['cat' => 'planning',  'icon' => 'fa-compass',               'tag' => 'الوجهات والمسارات',    'q' => 'أين يذهب السائح في جازان؟', 'a' => 'تتنوع الخيارات بين شواطئ وجزر فرسان الفيروزية، قمم ومطلات جبال فيفا والداير وهروب، أودية وشلالات وادي لجب، وقرى التراث كقرية العشة. توفر منصة «مَطَلّ» مسارات متسلسلة تجمع كل منطقة في خطة واحدة.'],
        ['cat' => 'planning',  'icon' => 'fa-location-dot',          'tag' => 'القرب الجغرافي',        'q' => 'ما أفضل الأماكن القريبة من بعضها؟', 'a' => 'تربط «مَطَلّ» المواقع المتجاورة جغرافياً تلقائياً؛ فمثلاً يربط "مسار الجبال والمطلات" قمم فيفا والداير ومطل الريث، بينما يربط "المسار الساحلي" كورنيش جازان بميناء رحلات فرسان وجزيرة أحبار.'],
        ['cat' => 'planning',  'icon' => 'fa-wand-magic-sparkles',   'tag' => 'الذكاء الاصطناعي',      'q' => 'كيف يرتب رحلته ووقته دون تشتت؟', 'a' => 'عبر ميزة "مخطط الرحلات بالذكاء الاصطناعي (AI)" في مَطَلّ؛ يكفي تحديد عدد الأيام وطبيعة المسافرين (عائلة، شباب، أصدقاء) ليتم توليد جدول زمني يومي كامل بالمحطات وأوقات القيادة.'],
        ['cat' => 'planning',  'icon' => 'fa-people-roof',           'tag' => 'العائلات والأطفال',      'q' => 'ما الأماكن والمسارات المناسبة للعائلات والأطفال؟', 'a' => '"المسار العائلي الترفيهي" والواجهات البحرية بكورنيش جازان الشمالي والجنوبي، إضافة للمنتجعات الريفية في فيفا المزودة بجلسات عائلية مريحة وخدمات متكاملة.'],
        ['cat' => 'adventure', 'icon' => 'fa-person-hiking',         'tag' => 'المغامرات والطقس',      'q' => 'هل زيارة وادي لجب آمنة للجميع؟', 'a' => 'وادي لجب مناسب لمحبي المغامرات، وتؤكد المنصة على أهمية مرافقة مرشد محلي مرخص ومتابعة تنبيهات الطقس وتجنب الدخول أثناء هطول الأمطار وجريان السيول.'],
        ['cat' => 'booking',   'icon' => 'fa-wallet',                'tag' => 'التكاليف والميزانية',    'q' => 'كم تكلفة الرحلة المتوقعة وكيف يحسب ميزانيته؟', 'a' => 'تتيح مَطَلّ حاسبة ميزانية تفاعلية فورية تحسب تكاليف الإقامة، النقل، رسوم الجولات البحرية، والأنشطة بحسب عدد الأفراد مع باقات اقتصادية وVIP.'],
        ['cat' => 'adventure', 'icon' => 'fa-sun',                   'tag' => 'أفضل أوقات الزيارة',    'q' => 'ما أفضل وقت لزيارة جازان؟', 'a' => 'تعد الفترة من نوفمبر إلى إبريل الأروع للمناطق الساحلية وجزر فرسان لأجوائها المعتدلة، بينما تظل المرتفعات الجبلية (فيفا والداير) وجهة صيفية باردة عليلة طوال العام.'],
        ['cat' => 'adventure', 'icon' => 'fa-car-side',              'tag' => 'المواصلات والتنقل',      'q' => 'كيف يتنقل السائح في المرتفعات والجبال؟', 'a' => 'يُفضل استخدام سيارات الدفع الرباعي في قمم فيفا والريث، وتوفر منصة مَطَلّ خدمة حجز سائقين محليين محترفين يعرفون تضاريس الطرق وأفضل المطلات السرية.'],
        ['cat' => 'booking',   'icon' => 'fa-mug-hot',               'tag' => 'البن الخولاني والتسوق', 'q' => 'أين يجد أجود أنواع البن الخولاني الأصيل؟', 'a' => 'مباشرة من مزارع الداير وفيفا المعتمدة الشريكة في المنصة، أو عبر مهرجان البن الدولي السنوي، وتتيح «مَطَلّ» شراء محاصيل موثقة ومطابقة لمعايير الهيئة.'],
        ['cat' => 'booking',   'icon' => 'fa-house-chimney-window',  'tag' => 'الفنادق والنزل',         'q' => 'هل توجد نزل ريفية وأكواخ معلقة للإقامة؟', 'a' => 'نعم، تضم جازان شبكة متنامية من النزل الريفية والأكواخ الخشبية ذات الإطلالات السحابية، بالإضافة إلى فنادق الواجهة البحرية المصنفة 5 نجوم في قلب المدينة.'],
        ['cat' => 'booking',   'icon' => 'fa-credit-card',           'tag' => 'الحجوزات والدفع',       'q' => 'كيف يحجز السائح رحلاته وتجاربه في مَطَلّ؟', 'a' => 'بخطوات يسيرة: اختر المسار أو الوجهة، حدد تاريخ الزيارة وعدد الأفراد، وأتمم الحجز الآمن عبر وسائل الدفع المعتمدة (مدى، فيزا، ماستركارد، Apple Pay) مع تأكيد فوري عبر الرسائل.'],
        ['cat' => 'partners',  'icon' => 'fa-handshake',             'tag' => 'الشراكات والانضمام',    'q' => 'كيف ينضم المرشدون والمزارعون لمنظومة مَطَلّ؟', 'a' => 'عبر بوابة "انضم كشريك"؛ يُسجل مقدم الخدمة (مرشد، صاحب نزل، صاحب مزرعة) بياناته وتراخيصه ليتم اعتماده وتدريبه وإدراج خدماته مباشرة أمام آلاف الزوار.'],
    ];
    $faqTabs = [
        ['all', 'الكل', count($faqs)],
        ['planning', 'التخطيط والوجهات', 4],
        ['adventure', 'الطقس والتنقل', 3],
        ['booking', 'الحجز والتكاليف', 4],
        ['partners', 'الشراكات', 1],
    ];
    $faqRight = array_slice($faqs, 0, 6, true);
    $faqLeft = array_slice($faqs, 6, 6, true);
@endphp
<section id="faqSection" class="mg-section mg-bg-light mg-grid-pattern">
    <div class="mg-orb mg-orb-cyan w-96 h-96 -top-24 right-10" data-speed="0.08"></div>
    <div class="mg-orb mg-orb-sky w-80 h-80 bottom-10 -left-16" data-speed="0.06"></div>
    <div class="mg-wrap">
        <x-mg.section-head eyebrow="إجابات وافية لتخطيط رحلتك في جازان" icon="fa-circle-question" title="أسئلة كل سائح... وإجابة واحدة"
            text="رغم تنوع المقومات الطبيعية والتراثية في جازان، جمعنا لك إجابات دقيقة لأهم 12 تساؤلاً من خبراء منصة «مَطَلّ»:" />

        {{-- FAQ Filter Bar --}}
        <div class="mg-reveal flex justify-center mb-7 sm:mb-9">
            <div id="faqFilterBar" class="w-full sm:w-auto flex items-center sm:justify-center overflow-x-auto no-scrollbar gap-2 p-1.5 rounded-2xl sm:rounded-full bg-white/85 backdrop-blur-xl border border-[#06B6D4]/20 shadow-[0_8px_24px_-12px_rgba(22,78,99,0.18)]">
                @foreach($faqTabs as $i => $ft)
                    <button type="button" data-faq-filter="{{ $ft[0] }}" class="mg-faq-tab shrink-0 inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-extrabold cursor-pointer {{ $i === 0 ? 'is-active' : '' }}">
                        <span>{{ $ft[1] }}</span>
                        <span class="mg-faq-count px-1.5 py-0.5 rounded-full text-[10px] font-mono">{{ $ft[2] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Two Independent Vertical Columns (Prevents awkward empty gaps on open!) --}}
        <div class="grid lg:grid-cols-2 gap-4 items-start" data-acc-single>
            @foreach([$faqRight, $faqLeft] as $col)
                <div class="flex flex-col gap-3.5">
                    @foreach($col as $idx => $f)
                        <div class="mg-acc faq-item mg-reveal rounded-2xl {{ $idx === 0 ? 'is-open' : '' }}" data-faq-cat="{{ $f['cat'] }}">
                            <button type="button" class="mg-acc-trigger w-full flex items-center justify-between gap-3.5 p-4 sm:p-5 text-right cursor-pointer" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <span class="mg-icon-tile !w-11 !h-11 !text-base shrink-0"><i class="fa-solid {{ $f['icon'] }}"></i></span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 mb-0.5">
                                            <span class="font-mono text-[10px] font-black text-[#0891B2]/65">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                            <span class="text-[11px] font-black text-[#06B6D4]">{{ $f['tag'] }}</span>
                                        </div>
                                        <span class="block font-black text-[#164E63] text-sm sm:text-[0.98rem] leading-snug">{{ $f['q'] }}</span>
                                    </div>
                                </div>
                                <span class="mg-acc-chev w-9 h-9 shrink-0 rounded-full bg-[#E0F2FE] text-[#164E63] flex items-center justify-center"><i class="fa-solid fa-chevron-down text-xs"></i></span>
                            </button>
                            <div class="mg-acc-body">
                                <div>
                                    <div class="mx-4 sm:mx-5 mb-4 sm:mb-5 pt-3.5 pr-4 border-t border-[#06B6D4]/15 border-r-2 border-r-[#06B6D4]/55">
                                        <p class="text-sm leading-[1.95] text-[#183746]/82">{{ $f['a'] }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        {{-- Compact Help Footer Strip --}}
        <div class="mg-reveal mt-8 sm:mt-10 rounded-2xl bg-white/85 backdrop-blur-xl border border-[#06B6D4]/20 shadow-[0_10px_28px_-14px_rgba(22,78,99,0.2)] px-5 py-4 sm:px-7 sm:py-5 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3.5 text-center sm:text-right flex-col sm:flex-row">
                <span class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#06B6D4] to-[#164E63] text-white flex items-center justify-center text-base shadow-md shrink-0"><i class="fa-solid fa-headset"></i></span>
                <div>
                    <h4 class="font-black text-[#164E63] text-sm sm:text-base">لديك سؤال آخر حول رحلتك إلى جازان؟</h4>
                    <p class="text-xs text-[#183746]/70">فريق «مَطَلّ» مستعد لمساعدتك في تصميم مسارك المثالي والإجابة عن استفساراتك.</p>
                </div>
            </div>
            <a href="{{ route('contact') }}" class="mg-btn-dark w-full sm:w-auto !py-2.5 !px-6 !text-xs sm:!text-sm shrink-0">
                <span>تواصل معنا</span>
                <i class="fa-solid fa-arrow-left text-xs"></i>
            </a>
        </div>
    </div>
</section>

{{-- ===================================================================
     11. IMPACT + PARTNERS + CINEMATIC PARTNER CTA
     =================================================================== --}}
@php
    $impact = [
        ['n' => '01', 'accent' => 'from-[#06B6D4] to-[#38BDF8]', 'tile' => '',                      'icon' => 'fa-suitcase-rolling', 'tag' => 'المستفيد الأول',    'title' => 'للسائح',          'foot' => 'استكشاف آمن وموثوق',   'items' => ['سهولة التخطيط وتوفير الوقت', 'معلومات دقيقة وموثوقة', 'اكتشاف مواقع مميزة وغير شائعة', 'حجز موثوق ومسارات واضحة']],
        ['n' => '02', 'accent' => 'from-[#164E63] to-[#0891B2]', 'tile' => 'mg-icon-tile-dark',     'icon' => 'fa-chart-line',       'tag' => 'قطاع الأعمال',      'title' => 'للمستثمر',        'foot' => 'تدفق عملاء مستمر',     'items' => ['وصول مباشر لشريحة سياح مهتمة', 'تسويق مستمر للمرافق والخدمات', 'إدارة الحجوزات بسلاسة واحترافية', 'إحصاءات تدعم توسع المشاريع']],
        ['n' => '03', 'accent' => 'from-[#10B981] to-[#06B6D4]', 'tile' => 'mg-icon-tile-emerald',  'icon' => 'fa-people-group',     'tag' => 'التنمية المستدامة', 'title' => 'للمجتمع المحلي',  'foot' => 'تمكين اقتصادي محلي',   'items' => ['فرص عمل للمرشدين والسائقين', 'دخل إضافي مستدام للأسر المنتجة', 'تسويق منتجات البن والعسل', 'إشراك أهالي القرى كشركاء تنمية']],
        ['n' => '04', 'accent' => 'from-[#0284C7] to-[#164E63]', 'tile' => 'mg-icon-tile-sky',      'icon' => 'fa-landmark-flag',    'tag' => 'الرؤية الوطنية',    'title' => 'للمنطقة',         'foot' => 'تحقيق رؤية 2030',      'items' => ['زيادة التدفق والحركة السياحية', 'توزيع الزوار على جميع المحافظات', 'إطالة مدة إقامة السائح في جازان', 'إبراز جازان كوجهة طوال العام']],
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
<section id="impactSection" class="mg-section mg-bg-white">
    <div class="mg-orb mg-orb-cyan w-96 h-96 top-10 -right-24 opacity-50" data-speed="0.08"></div>
    <div class="mg-orb mg-orb-sky w-80 h-80 bottom-20 -left-24 opacity-50" data-speed="0.06"></div>
    <div class="mg-wrap">
        {{-- Part A: Equal-Height Architectural 4-Pillar Grid --}}
        <x-mg.section-head eyebrow="منظومة الأثر والتنمية المستدامة" icon="fa-seedling" title="الأثر المتوقع على سياحة جازان"
            text="قيمة مضافة وحراك تنموي متسلسل يربط رحلة السائح باقتصاد المستثمر وتمكين المجتمع المحلي." />

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 items-stretch mb-20 sm:mb-24" data-stagger="0.1">
            @foreach($impact as $im)
                <article class="mg-pillar-card mg-reveal group rounded-[1.75rem] p-6 sm:p-7 flex flex-col hover:-translate-y-1.5">
                    {{-- Precision Top Accent Bar --}}
                    <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-l {{ $im['accent'] }}"></div>

                    {{-- Header Row --}}
                    <div class="flex items-start justify-between gap-3 mb-5">
                        <span class="mg-icon-tile mg-pop {{ $im['tile'] }} shrink-0"><i class="fa-solid {{ $im['icon'] }}"></i></span>
                        <span class="font-mono text-3xl font-black leading-none text-[#164E63]/10 group-hover:text-[#06B6D4]/25 transition-colors select-none">{{ $im['n'] }}</span>
                    </div>

                    <div class="mb-5 pb-4 border-b border-[#06B6D4]/12">
                        <span class="inline-block text-[11px] font-black text-[#0891B2] mb-1">{{ $im['tag'] }}</span>
                        <h3 class="text-xl sm:text-2xl font-black text-[#164E63]">{{ $im['title'] }}</h3>
                    </div>

                    {{-- Checklist --}}
                    <ul class="space-y-3 text-sm text-[#183746]/82 grow">
                        @foreach($im['items'] as $it)
                            <li class="flex items-start gap-2.5 leading-relaxed">
                                <span class="w-4 h-4 rounded-full bg-[#06B6D4]/12 text-[#0891B2] flex items-center justify-center shrink-0 mt-1 text-[9px]"><i class="fa-solid fa-check"></i></span>
                                <span>{{ $it }}</span>
                            </li>
                        @endforeach
                    </ul>

                    {{-- Pinned Uniform Footer --}}
                    <div class="mt-6 pt-4 border-t border-[#06B6D4]/15 flex items-center justify-between text-xs font-black text-[#164E63]">
                        <span>{{ $im['foot'] }}</span>
                        <span class="w-7 h-7 rounded-full bg-[#E0F2FE] text-[#0891B2] flex items-center justify-center transition-all group-hover:bg-[#06B6D4] group-hover:text-white">
                            <i class="fa-solid fa-arrow-left text-[10px]"></i>
                        </span>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Subtle Section Divider --}}
        <div class="flex items-center gap-4 mb-14 sm:mb-16 mg-reveal" aria-hidden="true">
            <div class="h-px grow bg-gradient-to-l from-[#06B6D4]/30 to-transparent"></div>
            <span class="w-2.5 h-2.5 rounded-sm rotate-45 bg-[#06B6D4]/50"></span>
            <div class="h-px grow bg-gradient-to-r from-[#06B6D4]/30 to-transparent"></div>
        </div>

        {{-- Part B: Two-Tier Partners Showcase --}}
        <div class="text-center mb-10 mg-reveal">
            <span class="mg-eyebrow"><i class="fa-solid fa-building-columns"></i> الجهات الحكومية والمنظومة الاستراتيجية</span>
            <h3 class="mg-title mt-4 !text-3xl sm:!text-4xl">شركاؤنا</h3>
            <div class="mg-divider"></div>
        </div>

        {{-- Tier 1: Government & Strategic Entities --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5 sm:gap-4 items-stretch mb-10 sm:mb-12" data-stagger="0.07">
            @foreach($govs as $g)
                <div class="mg-gov-card mg-reveal group rounded-2xl p-4 sm:p-6 flex {{ $loop->last ? 'col-span-2 sm:col-span-1 flex-row sm:flex-col items-center justify-center gap-4 sm:gap-0 text-right sm:text-center' : 'flex-col items-center text-center' }}">
                    <span class="mg-icon-tile mg-icon-tile-dark !w-12 !h-12 !text-lg sm:!w-14 sm:!h-14 sm:!text-xl sm:mb-4 shrink-0"><i class="fa-solid {{ $g[0] }}"></i></span>
                    <div>
                        <div class="font-black text-[#164E63] text-sm leading-snug">{{ $g[1] }}</div>
                        <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full bg-[#E0F2FE]/85 text-[#0891B2] text-[10px] font-black border border-[#06B6D4]/20">{{ $g[2] }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Tier 2: Field Partners Marquee --}}
        <div class="mb-12 sm:mb-16">
            <div class="flex items-center justify-center gap-3 mb-5 mg-reveal">
                <span class="h-px w-10 bg-[#06B6D4]/30"></span>
                <span class="text-xs font-black text-[#0891B2] tracking-wide">شركاء الميدان والتجارب المحلية</span>
                <span class="h-px w-10 bg-[#06B6D4]/30"></span>
            </div>

            <div class="mg-marquee" dir="rtl">
                <div class="mg-marquee-track py-2">
                    @foreach([false, true] as $dup)
                        @foreach($fieldPartners as $fp)
                            <div class="partner-card group flex items-center gap-3.5 min-w-[16.5rem] px-4 py-3.5 rounded-2xl bg-white border border-[#06B6D4]/18 shadow-[0_6px_18px_-10px_rgba(22,78,99,0.16)] hover:border-[#06B6D4]/60 hover:-translate-y-1 hover:shadow-lg transition-all duration-300" @if($dup) aria-hidden="true" @endif>
                                <span class="mg-icon-tile !w-11 !h-11 !text-base shrink-0"><i class="fa-solid {{ $fp['icon'] }}"></i></span>
                                <div class="text-right min-w-0">
                                    <h5 class="font-black text-[#164E63] text-sm truncate">{{ $fp['title'] }}</h5>
                                    <p class="text-[11px] text-[#183746]/70 truncate">{{ $fp['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Part C: Cinematic Partner Invitation Finale Banner --}}
        <div class="relative overflow-hidden rounded-[2rem] sm:rounded-[2.5rem] border border-[#38BDF8]/30 shadow-[0_32px_80px_-20px_rgba(7,36,48,0.55)] mg-reveal mg-reveal-scale bg-[#072430]">
            {{-- Subtle Scenic Background Photo --}}
            <div class="absolute inset-0 bg-cover bg-center opacity-25 pointer-events-none" style="background-image: url('/images/coffee_terraces.jpg');"></div>
            <div class="absolute inset-0 bg-gradient-to-l from-[#072430]/96 via-[#0e3b4d]/90 to-[#164E63]/82 pointer-events-none"></div>
            <div class="absolute inset-0 opacity-15 pointer-events-none" style="background-image: radial-gradient(rgba(56,189,248,0.6) 1px, transparent 1px); background-size: 24px 24px;"></div>
            <div class="mg-orb mg-orb-sky w-72 h-72 -top-24 -left-12 opacity-60"></div>

            <div class="relative z-10 p-7 sm:p-11 lg:p-14 flex flex-col lg:flex-row items-center justify-between gap-7 lg:gap-10 text-white">
                <div class="text-center lg:text-right space-y-4 max-w-2xl">
                    <span class="mg-badge mg-badge-cyan"><i class="fa-solid fa-handshake"></i> دعوة انضمام للشركاء</span>
                    <h4 class="text-2xl sm:text-3xl font-black leading-snug">هل أنت صاحب مزرعة، نزل ريفي، أو مرشد سياحي في جازان؟</h4>
                    <p class="text-sm sm:text-base text-sky-100/85 leading-[1.85]">انضم إلى شبكة شركاء «مَطَلّ» المعتمدة، وسوّق خدماتك وتجاربك مباشرة لآلاف السياح والزوار بكل موثوقية واحترافية.</p>
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2.5 pt-1 text-xs font-bold text-sky-100/90">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/15"><i class="fa-solid fa-circle-check text-[#38BDF8]"></i> تسجيل سريع وموثوق</span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/15"><i class="fa-solid fa-users text-[#38BDF8]"></i> وصول لآلاف الزوار</span>
                    </div>
                </div>
                <div class="w-full sm:w-auto shrink-0">
                    <a href="{{ route('about') }}#contact" class="mg-btn w-full sm:w-auto !py-4 !px-9 !text-sm sm:!text-base" data-magnetic>
                        <span>انضم كشريك الآن</span>
                        <i class="fa-solid fa-arrow-left text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {

        // ---------- A. Journey stations (Timeline + Dots + Progress + Touch Swipe) ----------
        const stations = @json($stations);
        const btns = document.querySelectorAll('[data-station]');
        const dots = document.querySelectorAll('[data-station-dot]');
        const card = document.getElementById('stCard');
        const $ = id => document.getElementById(id);
        let cur = 0;

        function setStation(i, scrollNode = false) {
            cur = (i + stations.length) % stations.length;
            const d = stations[cur];
            const pct = stations.length > 1 ? (cur / (stations.length - 1)) * 100 : 100;
            const stepPct = ((cur + 1) / stations.length) * 100;

            btns.forEach((b, k) => {
                b.classList.toggle('is-active', k === cur);
                b.classList.toggle('is-passed', k <= cur);
                b.setAttribute('aria-pressed', k === cur ? 'true' : 'false');
            });
            dots.forEach((x, k) => {
                x.className = 'st-dot h-2 rounded-full transition-all duration-300 cursor-pointer ' + (k === cur ? 'w-8 bg-[#38BDF8]' : 'w-2 bg-white/25 hover:bg-white/50');
            });

            if (scrollNode && btns[cur] && window.innerWidth < 1024) {
                btns[cur].scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
            }

            const track = $('stTrackProgress');
            if (track) track.style.width = `${pct.toFixed(1)}%`;
            const headerProg = $('stHeaderProgress');
            if (headerProg) headerProg.style.width = `${stepPct.toFixed(1)}%`;
            const headerStep = $('stHeaderStep');
            if (headerStep) headerStep.textContent = '0' + d.step;

            const img = $('stImg');
            if (img) { img.style.opacity = 0; setTimeout(() => { img.src = d.image; img.alt = d.title; img.style.opacity = 1; }, 180); }
            $('stNum').textContent = '0' + d.step;
            $('stTag').textContent = d.tag;
            $('stTime').textContent = d.time;
            if ($('stStatTime')) $('stStatTime').textContent = d.time;
            if ($('stStatTag')) $('stStatTag').textContent = d.tag;
            $('stBadge').textContent = 'المحطة ' + d.step + ' من ' + stations.length + ' · مسار جبال جازان';
            $('stIcon').className = 'fa-solid ' + d.icon;
            $('stElev').textContent = d.elevation;
            $('stTitle').textContent = d.title;
            $('stSub').textContent = d.subtitle;
            $('stDesc').textContent = d.desc;

            if (card) {
                card.style.transform = 'perspective(1200px) rotateY(-2.5deg) scale(.992)';
                setTimeout(() => { card.style.transform = ''; }, 260);
            }
        }
        btns.forEach((b, k) => b.addEventListener('click', () => setStation(k, true)));
        dots.forEach((x, k) => x.addEventListener('click', () => setStation(k, true)));
        const prev = $('stPrev'), next = $('stNext');
        if (prev) prev.addEventListener('click', () => setStation(cur - 1, true));
        if (next) next.addEventListener('click', () => setStation(cur + 1, true));

        // Mobile touch swipe on station card
        if (card) {
            let stTouchStartX = 0;
            card.addEventListener('touchstart', e => { stTouchStartX = e.changedTouches[0].screenX; }, { passive: true });
            card.addEventListener('touchend', e => {
                const diff = e.changedTouches[0].screenX - stTouchStartX;
                if (Math.abs(diff) > 50) {
                    setStation(diff > 0 ? cur - 1 : cur + 1, true);
                }
            }, { passive: true });
        }

        // Arrow keys work only while the journey section is on screen
        const journey = $('journey');
        let journeyVisible = false;
        if (journey && 'IntersectionObserver' in window) {
            new IntersectionObserver(es => { journeyVisible = es[0].isIntersecting; }, { threshold: 0.35 }).observe(journey);
        }
        document.addEventListener('keydown', e => {
            if (!journeyVisible) return;
            if (e.key === 'ArrowRight') setStation(cur - 1, true);
            if (e.key === 'ArrowLeft') setStation(cur + 1, true);
        });

        // ---------- B. Home Leaflet map with category filter + live sidebar ----------
        const mapEl = document.getElementById('homeInteractiveMap');
        if (mapEl && typeof L !== 'undefined') {
            const defaultCenter = [17.15, 42.85];
            const defaultZoom = 9;
            const map = L.map('homeInteractiveMap', { center: defaultCenter, zoom: defaultZoom, scrollWheelZoom: false, zoomControl: false });
            L.control.zoom({ position: 'bottomleft' }).addTo(map);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18, attribution: '© OpenStreetMap | منصة مَطَلّ'
            }).addTo(map);
            setTimeout(() => map.invalidateSize(), 200);
            window.addEventListener('resize', () => map.invalidateSize(), { passive: true });

            const layer = L.layerGroup().addTo(map);
            let points = [];
            let markerMap = new Map();
            const colors = {
                'mountains-and-viewpoints': '#164E63',
                'sea-and-islands': '#06B6D4',
                'adventures-and-valleys': '#38BDF8',
                'coffee-and-farms': '#0e3b4d',
                'heritage-and-forts': '#D97706'
            };

            const sidebarList = document.getElementById('mapSidebarList');
            const liveCountEl = document.getElementById('mapLiveCount');
            const sidebarCountEl = document.getElementById('mapSidebarCount');
            const resetBtn = document.getElementById('mapResetBtn');

            function escapeHtml(str) {
                const div = document.createElement('div');
                div.textContent = str ?? '';
                return div.innerHTML;
            }

            function render(filter = 'all') {
                layer.clearLayers();
                markerMap.clear();
                const filtered = points.filter(p => filter === 'all' || p.category_slug === filter);

                if (liveCountEl) liveCountEl.textContent = `${filtered.length} وجهة نشطة على الخريطة`;
                if (sidebarCountEl) sidebarCountEl.textContent = filtered.length;

                if (sidebarList) sidebarList.innerHTML = '';

                if (!filtered.length && sidebarList) {
                    sidebarList.innerHTML = '<div class="text-xs text-sky-100/65 py-6 text-center w-full">لا توجد وجهات في هذا التصنيف حالياً</div>';
                    return;
                }

                filtered.forEach((pt, idx) => {
                    const dotColor = colors[pt.category_slug] || '#0891B2';
                    const safeTitle = escapeHtml(pt.title);
                    const safeRegion = escapeHtml(pt.region);
                    const safeTagline = escapeHtml(pt.tagline || '');
                    const safeRating = escapeHtml(String(pt.rating ?? ''));
                    const safeUrl = escapeHtml(pt.url);

                    const m = L.circleMarker([pt.lat, pt.lng], {
                        radius: 9, fillColor: dotColor,
                        color: '#ffffff', weight: 2.5, opacity: 1, fillOpacity: 0.95
                    }).addTo(layer);
                    m.bindPopup(`
                        <div style="direction:rtl;text-align:right;font-family:'Tajawal','Amiri',serif,sans-serif;padding:4px;max-width:210px;">
                            <h4 style="margin:0;color:#164E63;font-weight:800;font-size:14px;">${safeTitle}</h4>
                            <div style="color:#0891B2;font-size:11px;margin-top:2px;font-weight:700;">${safeRegion} · <i class="fa-solid fa-star"></i> ${safeRating}</div>
                            <p style="color:#64748b;font-size:11px;margin:5px 0 7px;line-height:1.5;">${safeTagline}</p>
                            <a href="${safeUrl}" style="color:#06B6D4;font-weight:800;font-size:11px;text-decoration:underline;">عرض التفاصيل والمسار ←</a>
                        </div>`);
                    markerMap.set(idx, m);

                    if (sidebarList) {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'mg-map-item snap-start shrink-0 w-[14.5rem] lg:w-full rounded-xl p-3 text-right cursor-pointer flex items-start gap-2.5';
                        btn.innerHTML = `
                            <span class="w-2.5 h-2.5 rounded-full mt-1.5 ring-2 ring-white/70 shrink-0" style="background:${dotColor};"></span>
                            <div class="min-w-0 grow">
                                <div class="font-black text-white text-xs sm:text-[0.8rem] truncate">${safeTitle}</div>
                                <div class="flex items-center justify-between gap-2 mt-1 text-[10px] text-sky-100/75 font-bold">
                                    <span class="truncate">${safeRegion}</span>
                                    <span class="shrink-0 text-amber-300"><i class="fa-solid fa-star text-[9px]"></i> ${safeRating}</span>
                                </div>
                            </div>`;
                        btn.addEventListener('click', () => {
                            sidebarList.querySelectorAll('.mg-map-item').forEach(el => el.classList.remove('is-selected'));
                            btn.classList.add('is-selected');
                            map.flyTo([pt.lat, pt.lng], 11, { duration: 0.7 });
                            m.openPopup();
                        });
                        sidebarList.appendChild(btn);
                    }
                });
            }

            if (resetBtn) {
                resetBtn.addEventListener('click', () => {
                    map.flyTo(defaultCenter, defaultZoom, { duration: 0.6 });
                    if (sidebarList) sidebarList.querySelectorAll('.mg-map-item').forEach(el => el.classList.remove('is-selected'));
                });
            }

            fetch('{{ route("map.points") }}')
                .then(r => r.json())
                .then(res => { if (res.status === 'success' && res.data) { points = res.data; render('all'); } })
                .catch(err => {
                    console.error('Map points error:', err);
                    if (liveCountEl) liveCountEl.textContent = 'تعذر تحميل النقاط حالياً';
                });

            const chips = document.querySelectorAll('.map-filter-btn');
            chips.forEach(chip => chip.addEventListener('click', () => {
                chips.forEach(c => c.classList.toggle('is-active', c === chip));
                render(chip.getAttribute('data-map-filter'));
                map.flyTo(defaultCenter, defaultZoom, { duration: 0.5 });
            }));
        }

        // ---------- C. FAQ Category Filter ----------
        const faqTabs = document.querySelectorAll('[data-faq-filter]');
        const faqItems = document.querySelectorAll('.faq-item');
        if (faqTabs.length && faqItems.length) {
            faqTabs.forEach(tab => tab.addEventListener('click', () => {
                const cat = tab.getAttribute('data-faq-filter');
                faqTabs.forEach(t => t.classList.toggle('is-active', t === tab));
                let openedFirst = false;
                faqItems.forEach(item => {
                    const match = cat === 'all' || item.getAttribute('data-faq-cat') === cat;
                    item.style.display = match ? '' : 'none';
                    if (match) {
                        item.classList.add('is-in');
                        if (!openedFirst && cat !== 'all') {
                            item.classList.add('is-open');
                            const trig = item.querySelector('.mg-acc-trigger');
                            if (trig) trig.setAttribute('aria-expanded', 'true');
                            openedFirst = true;
                        } else if (cat !== 'all') {
                            item.classList.remove('is-open');
                            const trig = item.querySelector('.mg-acc-trigger');
                            if (trig) trig.setAttribute('aria-expanded', 'false');
                        }
                    }
                });
            }));
        }
    });
</script>
@endpush

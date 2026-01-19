@extends('layouts.app')

@section('title', 'صوتك يوصل - منصة التواصل المجتمعي')

@section('content')
    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-sm shadow-sm">
        <div class="container mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center gap-2">
                    <div
                        class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                            </path>
                        </svg>
                    </div>
                    <span class="text-xl font-bold gradient-text">صوتك يوصل</span>
                </div>

                <nav class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}"
                        class="text-gray-600 hover:text-primary-500 transition-colors font-medium">الرئيسية</a>
                    <a href="{{ route('map') }}"
                        class="text-gray-600 hover:text-primary-500 transition-colors font-medium relative group">
                        <span class="relative z-10">خريطة البحيرة</span>
                        <span class="absolute -top-1 -right-2 w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                    </a>
                    @auth
                        <a href="{{ route('requests.my') }}"
                            class="text-gray-600 hover:text-primary-500 transition-colors font-medium">طلباتي</a>
                    @endauth
                    <a href="#requests"
                        class="text-gray-600 hover:text-primary-500 transition-colors font-medium">الطلبات</a>
                    <a href="#achievements"
                        class="text-gray-600 hover:text-primary-500 transition-colors font-medium">الإنجازات</a>
                    <a href="#contact" class="text-gray-600 hover:text-primary-500 transition-colors font-medium">تواصل
                        معنا</a>
                </nav>

                <!-- Auth Buttons -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}"
                        class="text-gray-600 hover:text-primary-500 transition-colors font-medium">سجل حساب</a>
                    <a href="{{ route('requests.create') }}" class="btn-primary text-sm px-4 py-2">ارسل طلب</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="relative min-h-[600px] flex items-center pt-20">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0 bg-gradient-to-l from-primary-500/90 via-primary-600/85 to-primary-700/90 z-10">
            </div>
            <img src="https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?w=1920&q=80" alt="Background"
                class="w-full h-full object-cover">
        </div>

        <div class="container mx-auto px-4 relative z-20">
            <div class="max-w-3xl text-white">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    صوتك يوصل، مجتمع يتغير
                </h1>
                <p class="text-lg md:text-xl text-white/90 mb-8 leading-relaxed">
                    منصة تواصل فعّال بين المواطنين ومسؤوليهم. أرسل طلباتك، شارك اقتراحاتك وكن جزءاً من التغيير الإيجابي في
                    مجتمعك.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#" class="btn-secondary inline-flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                            </path>
                        </svg>
                        ابدأ مجاناً مع انشئ حساب
                    </a>
                    <a href="{{ route('requests.create') }}"
                        class="bg-accent-500 hover:bg-accent-600 text-white px-6 py-3 rounded-lg font-semibold transition-all inline-flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        أرسل طلبك الآن
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="section-title">إحصائيات المنصة</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-4xl mx-auto">
                <!-- Stat 1 -->
                <div
                    class="text-center p-6 rounded-2xl bg-gradient-to-br from-gray-50 to-white border border-gray-100 card-hover">
                    <div class="w-16 h-16 mx-auto mb-4 bg-primary-100 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                    </div>
                    <div class="stat-number text-4xl font-bold text-primary-500 mb-2">789</div>
                    <p class="text-gray-600 font-medium">الطلبات قيد المعالجة</p>
                </div>

                <!-- Stat 2 -->
                <div
                    class="text-center p-6 rounded-2xl bg-gradient-to-br from-gray-50 to-white border border-gray-100 card-hover">
                    <div class="w-16 h-16 mx-auto mb-4 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="stat-number text-4xl font-bold text-green-500 mb-2">2,543</div>
                    <p class="text-gray-600 font-medium">إجمالي الطلبات المرسلة</p>
                </div>

                <!-- Stat 3 -->
                <div
                    class="text-center p-6 rounded-2xl bg-gradient-to-br from-gray-50 to-white border border-gray-100 card-hover">
                    <div class="w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <div class="stat-number text-4xl font-bold text-blue-500 mb-2">1,890</div>
                    <p class="text-gray-600 font-medium">المستخدمين النشطين</p>
                </div>

                <!-- Stat 4 -->
                <div
                    class="text-center p-6 rounded-2xl bg-gradient-to-br from-gray-50 to-white border border-gray-100 card-hover">
                    <div class="w-16 h-16 mx-auto mb-4 bg-purple-100 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z">
                            </path>
                        </svg>
                    </div>
                    <div class="stat-number text-4xl font-bold text-purple-500 mb-2">95%</div>
                    <p class="text-gray-600 font-medium">نسبة الرضا</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Career Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row gap-12 items-start max-w-6xl mx-auto">
                <!-- Profile Card -->
                <div class="w-full lg:w-1/3 bg-white rounded-3xl shadow-xl p-8 text-center border border-gray-100">
                    <div class="relative w-48 h-48 mx-auto mb-6">
                        <div class="absolute inset-0 bg-primary-100 rounded-full"></div>
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80"
                            alt="Ahmed Al-Mohammad"
                            class="relative z-10 w-full h-full object-cover rounded-full border-4 border-white shadow-lg">
                    </div>
                    <h2 class="text-3xl font-bold text-primary-600 mb-2">أحمد المحمد</h2>
                    <p class="text-lg font-medium text-gray-500 mb-6">نائب الدائرة الأولى</p>
                    <p class="text-gray-600 leading-relaxed mb-8">
                        مدافع قوي عن العدالة الاجتماعية والتنمية المستدامة. يسعى لتعزيز جودة الحياة للمواطنين من خلال العمل
                        التشريعي الفعال والمشاركة المجتمعية.
                    </p>
                    <a href="#" class="btn-primary w-full inline-flex items-center justify-center gap-2 py-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        عرض السيرة الذاتية المفصلة
                    </a>
                </div>

                <!-- Career Details -->
                <div class="w-full lg:w-2/3">
                    <h2 class="text-4xl font-bold text-gray-800 mb-10 text-right">مسيرتي المهنية والبرلمانية</h2>

                    <div class="space-y-10">
                        <!-- Education -->
                        <div>
                            <h3 class="text-2xl font-bold text-primary-500 mb-4 flex items-center gap-2 justify-end">
                                التعليم
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z">
                                    </path>
                                </svg>
                            </h3>
                            <ul class="space-y-3 text-right">
                                <li class="text-gray-600 text-lg flex items-center gap-3 justify-end">
                                    بكالوريوس في القانون، جامعة القاهرة، 2005
                                    <div class="w-2 h-2 bg-primary-400 rounded-full"></div>
                                </li>
                                <li class="text-gray-600 text-lg flex items-center gap-3 justify-end">
                                    ماجستير في العلوم السياسية، جامعة السوربون، 2010
                                    <div class="w-2 h-2 bg-primary-400 rounded-full"></div>
                                </li>
                            </ul>
                        </div>

                        <!-- Professional Experience -->
                        <div>
                            <h3 class="text-2xl font-bold text-primary-500 mb-4 flex items-center gap-2 justify-end">
                                الخبرات الوظيفية الرئيسية
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </h3>
                            <ul class="space-y-3 text-right">
                                <li class="text-gray-600 text-lg flex items-center gap-3 justify-end">
                                    مستشار قانوني في وزارة العدل (2010-2015)
                                    <div class="w-2 h-2 bg-primary-400 rounded-full"></div>
                                </li>
                                <li class="text-gray-600 text-lg flex items-center gap-3 justify-end">
                                    محام مسجل متخصص في قضايا حقوق الإنسان (2015-2019)
                                    <div class="w-2 h-2 bg-primary-400 rounded-full"></div>
                                </li>
                                <li class="text-gray-600 text-lg flex items-center gap-3 justify-end">
                                    أستاذ زائر في كلية الحقوق بجامعة الكويت (2018-2019)
                                    <div class="w-2 h-2 bg-primary-400 rounded-full"></div>
                                </li>
                            </ul>
                        </div>

                        <!-- Parliamentary Tasks -->
                        <div>
                            <h3 class="text-2xl font-bold text-primary-500 mb-4 flex items-center gap-2 justify-end">
                                المهام البرلمانية
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg>
                            </h3>
                            <ul class="space-y-3 text-right">
                                <li class="text-gray-600 text-lg flex items-center gap-3 justify-end">
                                    رئيس لجنة الشؤون التشريعية والقانونية (2020-الآن)
                                    <div class="w-2 h-2 bg-primary-400 rounded-full"></div>
                                </li>
                                <li class="text-gray-600 text-lg flex items-center gap-3 justify-end">
                                    عضو في لجنة التنمية الاقتصادية والاجتماعية (2019-الآن)
                                    <div class="w-2 h-2 bg-primary-400 rounded-full"></div>
                                </li>
                                <li class="text-gray-600 text-lg flex items-center gap-3 justify-end">
                                    مقرر لجنة حقوق الإنسان (2019-2021)
                                    <div class="w-2 h-2 bg-primary-400 rounded-full"></div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Requests Section -->
    <section id="requests" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="section-title">طلبات عامة حديثة</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Request Card 1 -->
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover">
                    <div class="flex items-center justify-between mb-4">
                        <span class="status-badge status-pending">قيد المراجعة</span>
                        <span class="text-sm text-gray-500">منذ ساعتين</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">صيانة إرصفة المشاة في شارع النور</h3>
                    <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                        نطلب من البلدية إصلاح الأرصفة المتضررة في شارع النور حيث تشكل خطراً على المشاة والمسنين.
                    </p>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                                <span class="text-primary-600 font-semibold text-sm">أ</span>
                            </div>
                            <span class="text-sm text-gray-600">أحمد محمد</span>
                        </div>
                        <a href="#" class="text-primary-500 text-sm font-medium hover:underline">عرض المزيد</a>
                    </div>
                </div>

                <!-- Request Card 2 -->
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover">
                    <div class="flex items-center justify-between mb-4">
                        <span class="status-badge status-in-progress">قيد المراجعة</span>
                        <span class="text-sm text-gray-500">منذ 5 ساعات</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">توفير سلة مهملات في حديقة السلام</h3>
                    <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                        نقترح وضع سلات مهملات إضافية في حديقة السلام لتحسين النظافة والمحافظة على جمال الحديقة.
                    </p>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <span class="text-green-600 font-semibold text-sm">س</span>
                            </div>
                            <span class="text-sm text-gray-600">سارة علي</span>
                        </div>
                        <a href="#" class="text-primary-500 text-sm font-medium hover:underline">عرض المزيد</a>
                    </div>
                </div>

                <!-- Request Card 3 -->
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover">
                    <div class="flex items-center justify-between mb-4">
                        <span class="status-badge status-completed">تم الإنجاز</span>
                        <span class="text-sm text-gray-500">منذ يوم</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">تحسين جودة الإنارة في حي الأمل</h3>
                    <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                        تم تركيب أعمدة إنارة جديدة في حي الأمل استجابةً لطلب السكان لتحسين السلامة والأمان.
                    </p>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                <span class="text-purple-600 font-semibold text-sm">م</span>
                            </div>
                            <span class="text-sm text-gray-600">محمد خالد</span>
                        </div>
                        <a href="#" class="text-primary-500 text-sm font-medium hover:underline">عرض المزيد</a>
                    </div>
                </div>

                <!-- Request Card 4 -->
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover">
                    <div class="flex items-center justify-between mb-4">
                        <span class="status-badge status-pending">قيد المراجعة</span>
                        <span class="text-sm text-gray-500">منذ يومين</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">توفير عيادة متنقلة للفحص الدوري</h3>
                    <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                        اقتراح توفير عيادات متنقلة لخدمة المناطق البعيدة وتقديم الفحوصات الدورية للمواطنين.
                    </p>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
                                <span class="text-orange-600 font-semibold text-sm">ف</span>
                            </div>
                            <span class="text-sm text-gray-600">فاطمة أحمد</span>
                        </div>
                        <a href="#" class="text-primary-500 text-sm font-medium hover:underline">عرض المزيد</a>
                    </div>
                </div>

                <!-- Request Card 5 -->
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover">
                    <div class="flex items-center justify-between mb-4">
                        <span class="status-badge status-in-progress">قيد التنفيذ</span>
                        <span class="text-sm text-gray-500">منذ 3 أيام</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">إصلاح حفر الطريق الرئيسي</h3>
                    <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                        طلب إصلاح الحفر الموجودة في الطريق الرئيسي التي تسبب مشاكل للسيارات وتشكل خطراً على السلامة.
                    </p>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-blue-600 font-semibold text-sm">ع</span>
                            </div>
                            <span class="text-sm text-gray-600">عمر سعيد</span>
                        </div>
                        <a href="#" class="text-primary-500 text-sm font-medium hover:underline">عرض المزيد</a>
                    </div>
                </div>

                <!-- Request Card 6 -->
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover">
                    <div class="flex items-center justify-between mb-4">
                        <span class="status-badge status-completed">تم الإنجاز</span>
                        <span class="text-sm text-gray-500">منذ أسبوع</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">تخصيص مواقف سيارات لذوي الاحتياجات</h3>
                    <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                        تم تخصيص مواقف سيارات لذوي الاحتياجات الخاصة في المجمعات التجارية الرئيسية بالمنطقة.
                    </p>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-teal-100 rounded-full flex items-center justify-center">
                                <span class="text-teal-600 font-semibold text-sm">ن</span>
                            </div>
                            <span class="text-sm text-gray-600">نورا حسن</span>
                        </div>
                        <a href="#" class="text-primary-500 text-sm font-medium hover:underline">عرض المزيد</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Achievements Section -->
    <section id="achievements" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="section-title">إنجازات مميزة</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Achievement Card 1 -->
                <div
                    class="achievement-card group bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 card-hover">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1466611653911-95081537e5b7?w=600&q=80"
                            alt="Community Gardening" class="achievement-img w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <div class="absolute bottom-4 right-4 left-4">
                            <span class="bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full">مكتمل</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-3">تجديد حديقة الحي السكني</h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4">
                            تم تجديد وتأهيل حديقة الحي السكني بالكامل مع إضافة ألعاب للأطفال ومناطق جلوس للعائلات.
                        </p>
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            يناير 2026
                        </div>
                    </div>
                </div>

                <!-- Achievement Card 2 -->
                <div
                    class="achievement-card group bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 card-hover">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1515162816999-a0c47dc192f7?w=600&q=80"
                            alt="Road Maintenance" class="achievement-img w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <div class="absolute bottom-4 right-4 left-4">
                            <span class="bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full">مكتمل</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-3">صيانة شاملة للطرق الرئيسية</h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4">
                            أعمال صيانة شاملة للطرق الرئيسية في المنطقة تضمنت إصلاح الحفر وتجديد العلامات المرورية.
                        </p>
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            ديسمبر 2025
                        </div>
                    </div>
                </div>

                <!-- Achievement Card 3 -->
                <div
                    class="achievement-card group bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 card-hover">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1504813184591-01572f98c85f?w=600&q=80"
                            alt="Public Library" class="achievement-img w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <div class="absolute bottom-4 right-4 left-4">
                            <span class="bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full">مكتمل</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-3">افتتاح المكتبة العامة الجديدة</h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4">
                            افتتاح مكتبة عامة جديدة مجهزة بأحدث التقنيات وقاعات للقراءة والدراسة تخدم المجتمع.
                        </p>
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            نوفمبر 2025
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Health Services Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="order-2 lg:order-1">
                    <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=800&q=80" alt="Health Services"
                        class="rounded-2xl shadow-xl w-full">
                </div>
                <div class="order-1 lg:order-2">
                    <span class="text-primary-500 font-semibold text-sm uppercase tracking-wider">خدماتنا</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-2 mb-6">تطوير الخدمات الصحية الأولية</h2>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        نعمل على تحسين جودة الخدمات الصحية المقدمة للمواطنين من خلال تطوير المراكز الصحية وتوفير أحدث
                        المعدات الطبية.
                    </p>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start gap-3">
                            <div
                                class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="text-gray-700">توفير معدات طبية حديثة في المراكز الصحية</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div
                                class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="text-gray-700">زيادة عدد الأطباء والممرضين في المراكز</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div
                                class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="text-gray-700">تحسين أوقات الانتظار وجودة الخدمة</span>
                        </li>
                    </ul>
                    <a href="#contact" class="btn-primary inline-block">تعرف على المزيد</a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="contact" class="cta-section py-20">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">هل لديك طلب أو اقتراح؟</h2>
            <p class="text-gray-600 text-lg mb-8 max-w-2xl mx-auto">
                لا تتردد في رفع صوتك. مساهمتك تحدث فرقاً حقيقياً في مجتمعك.
            </p>
            <a href="{{ route('requests.create') }}" class="btn-primary inline-flex items-center gap-2 text-lg px-8 py-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                    </path>
                </svg>
                أرسل طلبك الآن
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Logo & Description -->
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-2 mb-4">
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                </path>
                            </svg>
                        </div>
                        <span class="text-xl font-bold">صوتك يوصل</span>
                    </div>
                    <p class="text-gray-400 leading-relaxed max-w-md">
                        منصة تواصل مجتمعي تمكّن المواطنين من إرسال طلباتهم ومقترحاتهم للجهات المختصة بطريقة سهلة وفعّالة.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="font-bold text-lg mb-4">روابط سريعة</h4>
                    <ul class="space-y-2">
                        <li><a href="#home" class="text-gray-400 hover:text-primary-400 transition-colors">الرئيسية</a></li>
                        <li><a href="#requests" class="text-gray-400 hover:text-primary-400 transition-colors">الطلبات</a>
                        </li>
                        <li><a href="#achievements"
                                class="text-gray-400 hover:text-primary-400 transition-colors">الإنجازات</a></li>
                        <li><a href="#contact" class="text-gray-400 hover:text-primary-400 transition-colors">تواصل معنا</a>
                        </li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="font-bold text-lg mb-4">تواصل معنا</h4>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                            info@sawtakyasal.com
                        </li>
                        <li class="flex items-center gap-2 text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                </path>
                            </svg>
                            +966 12 345 6789
                        </li>
                    </ul>

                    <!-- Social Icons -->
                    <div class="flex gap-4 mt-6">
                        <a href="#"
                            class="w-10 h-10 bg-gray-800 hover:bg-primary-500 rounded-full flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-gray-800 hover:bg-primary-500 rounded-full flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-gray-800 hover:bg-primary-500 rounded-full flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-gray-800 mt-10 pt-8 text-center text-gray-500">
                <p>© 2026 صوتك يوصل. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>
@endsection
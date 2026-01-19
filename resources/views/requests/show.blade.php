@extends('layouts.app')

@section('title', $request->title . ' - صوتك يوصل')

@section('content')
    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-sm shadow-sm">
        <div class="container mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div
                        class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                            </path>
                        </svg>
                    </div>
                    <span class="text-xl font-bold gradient-text">صوتك يوصل</span>
                </a>
                <div class="flex items-center gap-3">
                    <a href="{{ route('requests.index') }}" class="text-gray-600 hover:text-primary-500 font-medium">جميع
                        الطلبات</a>
                    <a href="{{ route('requests.create') }}" class="btn-primary text-sm px-4 py-2">تقديم طلب جديد</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="pt-24 pb-16 min-h-screen bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <!-- Back Button -->
                <a href="{{ route('requests.index') }}"
                    class="inline-flex items-center gap-2 text-gray-600 hover:text-primary-500 mb-6 transition-colors">
                    <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3">
                        </path>
                    </svg>
                    العودة للطلبات
                </a>

                <!-- Request Card -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

                    @if(session('success'))
                        <div class="bg-green-50 border-b border-green-100 p-6 lg:p-8 text-center animate-pulse">
                            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                    </path>
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold text-green-800 mb-2">تم استلام طلبك بنجاح!</h2>
                            <p class="text-green-700 mb-4">نشكرك على تواصلك معنا. تم تحويل طلبك للجهات المختصة.</p>
                            <div class="inline-block bg-white border-2 border-green-200 rounded-lg px-6 py-2">
                                <span class="text-sm text-gray-500 block mb-1">رقم الطلب المرجعي</span>
                                <span class="text-2xl font-mono font-bold text-gray-800">#{{ $request->id }}</span>
                            </div>
                            <p class="text-sm text-gray-500 mt-4">يرجى الاحتفاظ برقم الطلب للمتابعة</p>
                        </div>
                    @endif

                    <!-- Header -->
                    <div class="p-6 lg:p-8 border-b border-gray-100">
                        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                            <span class="{{ $request->status_badge_class }} text-sm">{{ $request->status_label }}</span>
                            <span class="text-sm text-gray-500">تم الإرسال
                                {{ $request->created_at->diffForHumans() }}</span>
                        </div>
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">{{ $request->title }}</h1>
                        @if($request->category)
                            <span class="inline-flex items-center gap-1 text-sm px-3 py-1 rounded-full"
                                style="background-color: {{ $request->category->color }}20; color: {{ $request->category->color }}">
                                {{ $request->category->name_ar }}
                            </span>
                        @endif
                    </div>

                    <!-- Description -->
                    <div class="p-6 lg:p-8">
                        <h2 class="text-lg font-semibold text-gray-800 mb-3">تفاصيل الطلب</h2>
                        <p class="text-gray-600 leading-relaxed whitespace-pre-line">{{ $request->description }}</p>
                    </div>

                    <!-- Images -->
                    @if($request->images->count() > 0)
                        <div class="p-6 lg:p-8 border-t border-gray-100">
                            <h2 class="text-lg font-semibold text-gray-800 mb-4">الصور المرفقة</h2>
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                @foreach($request->images as $image)
                                    <a href="{{ $image->url }}" target="_blank"
                                        class="block aspect-square rounded-lg overflow-hidden hover:opacity-90 transition-opacity">
                                        <img src="{{ $image->url }}" alt="{{ $image->original_name }}"
                                            class="w-full h-full object-cover">
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Submitter Info -->
                    @if($request->submitter_name)
                        <div class="p-6 lg:p-8 border-t border-gray-100 bg-gray-50">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center">
                                    <span
                                        class="text-primary-600 font-semibold">{{ mb_substr($request->submitter_name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $request->submitter_name }}</p>
                                    <p class="text-sm text-gray-500">مقدم الطلب</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Actions -->
                    <div class="p-6 lg:p-8 border-t border-gray-100 flex flex-wrap gap-3">
                        <button class="btn-outline flex-1 sm:flex-none py-3">
                            <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z">
                                </path>
                            </svg>
                            مشاركة
                        </button>
                        <a href="{{ route('requests.create') }}" class="btn-primary flex-1 sm:flex-none py-3">
                            تقديم طلب مشابه
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-6">
        <div class="container mx-auto px-4 text-center text-gray-400">
            <p>© 2026 صوتك يوصل. All rights reserved.</p>
        </div>
    </footer>
@endsection
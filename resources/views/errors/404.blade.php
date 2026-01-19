@extends('layouts.app')

@section('title', 'الصفحة غير موجودة - صوتك يوصل')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-20">
        <div class="text-center px-4">
            <div class="mb-8 relative">
                <div class="w-24 h-24 bg-primary-100 rounded-full flex items-center justify-center mx-auto animate-pulse">
                    <svg class="w-12 h-12 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
                <!-- 404 Text Effect -->
                <div
                    class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 -z-10 text-[10rem] font-black text-gray-100 opacity-50 select-none">
                    404
                </div>
            </div>

            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">الصفحة غير موجودة</h1>
            <p class="text-gray-500 text-lg mb-8 max-w-md mx-auto">
                عذراً، الصفحة التي تحاول الوصول إليها قد تكون حذفت أو تم تغيير رابطها.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('home') }}"
                    class="btn-primary flex items-center gap-2 px-8 py-3 w-full sm:w-auto justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-10v10a1 1 0 00-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                    العودة للرئيسية
                </a>
                <a href="{{ url()->previous() }}"
                    class="px-8 py-3 bg-white border border-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-50 hover:text-gray-900 transition-colors w-full sm:w-auto">
                    العودة للصفحة السابقة
                </a>
            </div>
        </div>
    </div>
@endsection
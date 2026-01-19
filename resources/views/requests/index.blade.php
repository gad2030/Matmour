@extends('layouts.app')

@section('title', 'جميع الطلبات - صوتك يوصل')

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
                    <a href="{{ route('requests.create') }}" class="btn-primary text-sm px-4 py-2">تقديم طلب جديد</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="pt-24 pb-16 min-h-screen bg-gray-50">
        <div class="container mx-auto px-4">
            <h1 class="section-title">جميع الطلبات العامة</h1>

            <!-- Filters -->
            <div class="flex flex-wrap gap-3 mb-8 justify-center">
                @foreach($categories as $category)
                    <a href="?category={{ $category->id }}"
                        class="px-4 py-2 bg-white border border-gray-200 rounded-full text-sm font-medium hover:bg-primary-50 hover:text-primary-600 hover:border-primary-200 transition-colors">
                        {{ $category->name_ar }}
                    </a>
                @endforeach
            </div>

            <!-- Requests Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($requests as $request)
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover">
                        <div class="flex items-center justify-between mb-4">
                            <span class="{{ $request->status_badge_class }}">{{ $request->status_label }}</span>
                            <span class="text-sm text-gray-500">{{ $request->created_at->diffForHumans() }}</span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">{{ $request->title }}</h3>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed line-clamp-3">
                            {{ Str::limit($request->description, 150) }}
                        </p>

                        @if($request->images->count() > 0)
                            <div class="flex gap-2 mb-4">
                                @foreach($request->images->take(3) as $image)
                                    <img src="{{ $image->url }}" alt="" class="w-16 h-16 object-cover rounded-lg">
                                @endforeach
                                @if($request->images->count() > 3)
                                    <div
                                        class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center text-gray-500 text-sm">
                                        +{{ $request->images->count() - 3 }}
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <div class="flex items-center gap-2">
                                @if($request->category)
                                    <span class="text-xs px-2 py-1 rounded-full"
                                        style="background-color: {{ $request->category->color }}20; color: {{ $request->category->color }}">
                                        {{ $request->category->name_ar }}
                                    </span>
                                @endif
                            </div>
                            <a href="{{ route('requests.show', $request) }}"
                                class="text-primary-500 text-sm font-medium hover:underline">
                                عرض المزيد
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">لا توجد طلبات حالياً</h3>
                        <p class="text-gray-500 mb-4">كن أول من يقدم طلباً!</p>
                        <a href="{{ route('requests.create') }}" class="btn-primary inline-block">تقديم طلب جديد</a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $requests->links() }}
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
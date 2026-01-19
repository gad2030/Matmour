@extends('layouts.app')

@section('title', 'لوحة التحكم - صوتك يوصل')

@section('content')
    <div class="flex h-screen bg-gray-50 overflow-hidden rtl" dir="rtl">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-l border-gray-200 hidden md:flex flex-col">
            <div class="p-6 border-b border-gray-100 flex items-center gap-3">
                <div
                    class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                        </path>
                    </svg>
                </div>
                <span class="text-xl font-bold gradient-text">صوتك يوصل</span>
            </div>

            <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 bg-primary-50 text-primary-700 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                        </path>
                    </svg>
                    <span class="font-medium">الطلبات</span>
                </a>
                <a href="#"
                    class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z">
                        </path>
                    </svg>
                    <span class="font-medium">الإحصائيات</span>
                </a>
                <a href="#"
                    class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    <span class="font-medium">المعرض</span>
                </a>
            </nav>

            <div class="p-4 border-t border-gray-200">
                <a href="{{ route('home') }}"
                    class="flex items-center gap-3 px-4 py-2 text-gray-600 hover:text-gray-900 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                    <span class="font-medium">العودة للموقع</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <!-- Header -->
            <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-8 sticky top-0 z-10">
                <div class="flex items-center gap-4">
                    <h1 class="text-xl font-bold text-gray-800">إدارة الطلبات</h1>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-gray-200 overflow-hidden">
                            <img src="https://ui-avatars.com/api/?name=Admin&background=random" alt="Admin"
                                class="w-full h-full object-cover">
                        </div>
                        <span class="text-sm font-medium text-gray-700">المسؤول</span>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="p-8">
                <!-- Heatmap Section -->
                <div class="mb-8">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">الخريطة الحرارية للبلاغات</h2>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-1">
                        <div id="heatmap" class="w-full h-96 rounded-lg z-0"></div>
                    </div>
                </div>

                <!-- Leaflet CSS & JS -->
                <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
                    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
                <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
                    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.heat/0.2.0/leaflet-heat.js"></script>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        // Center on Beheira Governorate (Damanhour as approximate center)
                        const beheiraCoords = [31.036, 30.468];

                        // Initialize Map with strict bounds for Beheira
                        var map = L.map('heatmap', {
                            center: beheiraCoords,
                            zoom: 9,
                            minZoom: 8,

                        });

                        // Add OpenStreetMap Tile Layer
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                        }).addTo(map);

                        // Heatmap Data from Controller
                        var heatData = @json($heatmapData);

                        if (heatData.length > 0) {
                            // Add Heatmap Layer
                            var heat = L.heatLayer(heatData, {
                                radius: 25,
                                blur: 15,
                                maxZoom: 17,
                            }).addTo(map);

                            // If data exists, fit to data but keep within general area if possible
                            var bounds = L.latLngBounds(heatData);
                            map.fitBounds(bounds, { padding: [50, 50] });
                        }
                    });
                </script>

                <!-- Filters -->
                <div class="mb-8 flex flex-col md:flex-row gap-4 items-center justify-between">
                    <div class="flex gap-2 bg-white p-1 rounded-lg border border-gray-200 shadow-sm">
                        <a href="{{ route('admin.dashboard') }}"
                            class="px-4 py-2 text-sm font-medium rounded-md {{ !request('status') ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:text-gray-700' }}">الكل</a>
                        <a href="{{ route('admin.dashboard', ['status' => 'pending']) }}"
                            class="px-4 py-2 text-sm font-medium rounded-md {{ request('status') == 'pending' ? 'bg-yellow-50 text-yellow-700' : 'text-gray-500 hover:text-gray-700' }}">قيد
                            الانتظار</a>
                        <a href="{{ route('admin.dashboard', ['status' => 'in_progress']) }}"
                            class="px-4 py-2 text-sm font-medium rounded-md {{ request('status') == 'in_progress' ? 'bg-blue-50 text-blue-700' : 'text-gray-500 hover:text-gray-700' }}">قيد
                            التقدم</a>
                        <a href="{{ route('admin.dashboard', ['status' => 'completed']) }}"
                            class="px-4 py-2 text-sm font-medium rounded-md {{ request('status') == 'completed' ? 'bg-green-50 text-green-700' : 'text-gray-500 hover:text-gray-700' }}">مكتملة</a>
                    </div>

                    <form action="{{ route('admin.dashboard') }}" method="GET" class="flex gap-4 w-full md:w-auto">
                        <select name="category" onchange="this.form.submit()"
                            class="border border-gray-200 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <option value="">كل الفئات</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name_ar }}
                                </option>
                            @endforeach
                        </select>
                        <div class="relative flex-1 md:w-64">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="...بحث عن طلب"
                                class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </form>
                </div>

                <!-- Table -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-right">
                            <thead>
                                <tr
                                    class="bg-gray-50 border-b border-gray-100 text-gray-500 text-xs uppercase tracking-wider">
                                    <th class="px-6 py-4 font-semibold">معرف الطلب</th>
                                    <th class="px-6 py-4 font-semibold">المرسل</th>
                                    <th class="px-6 py-4 font-semibold">العنوان</th>
                                    <th class="px-6 py-4 font-semibold">الفئة</th>
                                    <th class="px-6 py-4 font-semibold">الموقع</th>
                                    <th class="px-6 py-4 font-semibold">الحالة</th>
                                    <th class="px-6 py-4 font-semibold">تاريخ الإرسال</th>
                                    <th class="px-6 py-4 font-semibold">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($requests as $request)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            #{{ $request->id }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            <div class="flex items-center gap-2">
                                                <div
                                                    class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-500">
                                                    {{ substr($request->submitter_name ?? 'زائر', 0, 1) }}
                                                </div>
                                                {{ $request->submitter_name ?? 'زائر' }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate">
                                            {{ $request->title }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            @if ($request->category)
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium"
                                                    style="background-color: {{ $request->category->color }}20; color: {{ $request->category->color }}">
                                                    {{ $request->category->name_ar }}
                                                </span>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            @if ($request->latitude && $request->longitude)
                                                <a href="https://www.google.com/maps?q={{ $request->latitude }},{{ $request->longitude }}"
                                                    target="_blank"
                                                    class="text-primary-600 hover:text-primary-800 flex items-center gap-1"
                                                    title="IP: {{ $request->ip_address }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                                        </path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    </svg>
                                                    عرض الخريطة
                                                </a>
                                            @else
                                                <span class="text-gray-400 text-xs flex items-center gap-1">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636">
                                                        </path>
                                                    </svg>
                                                    غير متوفر
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <form action="{{ route('admin.requests.status', $request) }}" method="POST"
                                                class="inline-block">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" onchange="this.form.submit()"
                                                    class="text-xs font-semibold rounded-full px-3 py-1 border-0 cursor-pointer focus:ring-2 focus:ring-primary-500
                                                                                    {{ $request->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                                                                    {{ $request->status === 'in_progress' ? 'bg-blue-100 text-blue-700' : '' }}
                                                                                    {{ $request->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}">
                                                    <option value="pending" {{ $request->status === 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                                                    <option value="in_progress" {{ $request->status === 'in_progress' ? 'selected' : '' }}>قيد التقدم</option>
                                                    <option value="completed" {{ $request->status === 'completed' ? 'selected' : '' }}>مكتملة</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $request->created_at->format('Y-m-d') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('requests.show', $request) }}" target="_blank"
                                                    class="text-gray-400 hover:text-gray-600 transition-colors"
                                                    title="عرض الطلب">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                        </path>
                                                    </svg>
                                                </a>

                                                @if($request->visibility === 'public')
                                                    <form action="{{ route('admin.requests.approve', $request) }}" method="POST"
                                                        class="inline-block">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit"
                                                            class="transition-colors {{ $request->is_approved ? 'text-green-500 hover:text-green-600' : 'text-gray-300 hover:text-gray-500' }}"
                                                            title="{{ $request->is_approved ? 'إلغاء النشر' : 'موافقة على النشر' }}">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                            لا توجد طلبات لعرضها حالياً
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="mt-6 text-left ltr" dir="ltr">
                    {{ $requests->links() }}
                </div>
            </div>
        </main>
    </div>
@endsection
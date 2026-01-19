@extends('layouts.app')

@section('title', 'طلباتي - صوتك يوصل')

@section('content')
    <div class="pt-24 pb-12 bg-gray-50 min-h-screen">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="flex items-center justify-between mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">طلباتي</h1>
                    <a href="{{ route('requests.create') }}" class="btn-primary flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        طلب جديد
                    </a>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    @if($requests->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-right">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                            العنوان</th>
                                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">الفئة
                                        </th>
                                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                            الحالة</th>
                                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                            التاريخ</th>
                                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                            الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($requests as $request)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                                {{ $request->title }}
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-600">
                                                @if($request->category)
                                                    <span
                                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium"
                                                        style="background-color: {{ $request->category->color }}20; color: {{ $request->category->color }}">
                                                        {{ $request->category->name_ar }}
                                                    </span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-sm">
                                                @if($request->status === 'pending')
                                                    <span
                                                        class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">قيد
                                                        الانتظار</span>
                                                @elseif($request->status === 'in_progress')
                                                    <span
                                                        class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">قيد
                                                        التقدم</span>
                                                @elseif($request->status === 'completed')
                                                    <span
                                                        class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">مكتملة</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-500">
                                                {{ $request->created_at->format('Y-m-d') }}
                                            </td>
                                            <td class="px-6 py-4 text-sm">
                                                <a href="{{ route('requests.show', $request) }}"
                                                    class="text-primary-600 hover:text-primary-800 font-medium">عرض التفاصيل</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="px-6 py-4 border-t border-gray-100 ltr" dir="ltr">
                            {{ $requests->links() }}
                        </div>
                    @else
                        <div class="p-12 text-center">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">لا توجد طلبات</h3>
                            <p class="text-gray-500 mb-6">لم تقم بتقديم أي طلبات حتى الآن.</p>
                            <a href="{{ route('requests.create') }}" class="btn-primary">قدم طلبك الأول</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
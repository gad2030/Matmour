@extends('layouts.app')

@section('title', 'تقديم طلب جديد - صوتك يوصل')

@section('content')
    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-sm shadow-sm">
        <div class="container mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                <!-- Logo -->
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

                <!-- Auth Buttons -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-primary-500 transition-colors font-medium">سجل حساب</a>
                    <a href="{{ route('requests.create') }}" class="btn-primary text-sm px-4 py-2">تسجيل طلب</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="pt-24 pb-16 min-h-screen bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 max-w-6xl mx-auto">

                <!-- Form Section -->
                <div class="bg-white rounded-2xl shadow-lg p-6 lg:p-8">
                    <h1 class="text-2xl font-bold text-gray-800 mb-6">تقديم طلب جديد</h1>

                    @if(session('success'))
                        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('requests.store') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-6">
                        @csrf

                        <!-- Title -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">عنوان الطلب</label>
                            <input type="text" id="title" name="title" value="{{ old('title') }}"
                                placeholder="...ادخل عنوان طلبك هنا"
                                class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                                required>
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">تفاصيل
                                الطلب</label>
                            <textarea id="description" name="description" rows="5"
                                placeholder="...اكتب تفاصيل طلبك بشكل واضح ومفصل"
                                class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all resize-none"
                                required>{{ old('description') }}</textarea>
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">الفئة</label>
                            <select id="category_id" name="category_id"
                                class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                                <option value="">اختر الفئة</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name_ar }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Visibility -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">الرؤية</label>
                            <div class="flex items-center gap-6">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="visibility" value="public"
                                        class="text-primary-500 focus:ring-primary-500" {{ old('visibility', 'public') === 'public' ? 'checked' : '' }}>
                                    <span class="text-gray-700">عام</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="visibility" value="private"
                                        class="text-primary-500 focus:ring-primary-500" {{ old('visibility') === 'private' ? 'checked' : '' }}>
                                    <span class="text-gray-700">خاص</span>
                                </label>
                            </div>
                        </div>

                        <!-- Images Upload -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">إرفاق الصور (اختياري)</label>
                            <div
                                class="border-2 border-dashed border-gray-200 rounded-lg p-6 text-center hover:border-primary-400 transition-colors">
                                <input type="file" name="images[]" id="images" multiple accept="image/*" class="hidden"
                                    onchange="previewImages(this)">
                                <label for="images" class="cursor-pointer">
                                    <svg class="w-10 h-10 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <span class="text-gray-500">رفع ملفات</span>
                                </label>
                            </div>
                            <div id="imagePreview" class="flex flex-wrap gap-3 mt-4"></div>
                        </div>

                        <!-- Submitter Info (Optional) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="submitter_name" class="block text-sm font-medium text-gray-700 mb-2">الاسم
                                    (اختياري)</label>
                                <input type="text" id="submitter_name" name="submitter_name"
                                    value="{{ old('submitter_name') }}" placeholder="اسمك"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                            </div>
                            <div>
                                <label for="submitter_email" class="block text-sm font-medium text-gray-700 mb-2">رقم الهاتف
                                    (اختياري)</label>
                                <input type="number" id="submitter_email" name="submitter_email"
                                    value="{{ old('submitter_email') }}" placeholder="01XXXXXXXXX"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <!-- Location Hidden Inputs -->
                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">

                        <!-- Location Status -->
                        <div id="locationStatus" class="flex items-center gap-2 text-sm text-gray-500 mb-4 bg-gray-50 p-3 rounded-lg border border-gray-100">
                            <svg class="w-5 h-5 animate-pulse text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>جاري تحديد موقعك الجغرافي...</span>
                        </div>

                        <button type="submit" class="w-full btn-primary py-4 text-lg">
                            <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            إرسال الطلب
                        </button>
                    </form>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const statusDiv = document.getElementById('locationStatus');
                        
                        if ("geolocation" in navigator) {
                            navigator.geolocation.getCurrentPosition(function(position) {
                                document.getElementById('latitude').value = position.coords.latitude;
                                document.getElementById('longitude').value = position.coords.longitude;
                                
                                // Update status to success
                                statusDiv.classList.remove('bg-gray-50', 'text-gray-500', 'border-gray-100');
                                statusDiv.classList.add('bg-green-50', 'text-green-700', 'border-green-200');
                                statusDiv.innerHTML = `
                                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="font-medium">تم تحديد موقعك بنجاح</span>
                                `;
                            }, function(error) {
                                console.log("Error getting location: " + error.message);
                                // Update status to error
                                statusDiv.classList.remove('bg-gray-50', 'text-gray-500', 'border-gray-100');
                                statusDiv.classList.add('bg-red-50', 'text-red-700', 'border-red-200');
                                statusDiv.innerHTML = `
                                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                    </svg>
                                    <span>تعذر تحديد الموقع (يرجى تفعيل GPS)</span>
                                `;
                            }, {
                                enableHighAccuracy: true,
                                timeout: 5000,
                                maximumAge: 0
                            });
                        } else {
                            statusDiv.style.display = 'none';
                        }
                    });
                </script>

                <!-- AI Assistant Section -->
                <div class="bg-white rounded-2xl shadow-lg p-6 lg:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-primary-500 to-primary-700 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">مساعد الطلبات الذكي</h2>
                            <p class="text-gray-500 text-sm">أهلاً بك! أنا مساعدك الذكي لتقديم الطلبات</p>
                        </div>
                    </div>

                    <!-- Quick Category Buttons -->
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-3">هل ترغب في إضافة بعض المعلومات الأساسية عن نوع الطلب؟</p>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" onclick="fillCategory('maintenance')"
                                class="px-4 py-2 bg-primary-50 text-primary-600 rounded-full text-sm font-medium hover:bg-primary-100 transition-colors">
                                مساعدة في الصيانة
                            </button>
                            <button type="button" onclick="fillCategory('suggestion')"
                                class="px-4 py-2 bg-primary-50 text-primary-600 rounded-full text-sm font-medium hover:bg-primary-100 transition-colors">
                                تقديم مقترح
                            </button>
                            <button type="button" onclick="clearForm()"
                                class="px-4 py-2 bg-gray-100 text-gray-600 rounded-full text-sm font-medium hover:bg-gray-200 transition-colors">
                                البدء من جديد
                            </button>
                        </div>
                    </div>

                    <!-- Chat Messages -->
                    <div id="chatMessages" class="h-80 overflow-y-auto space-y-4 mb-4 p-4 bg-gray-50 rounded-lg">
                        <!-- Bot Welcome Message -->
                        <div class="flex gap-3">
                            <div class="w-8 h-8 bg-primary-500 rounded-full flex-shrink-0 flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <div class="bg-white rounded-lg rounded-tr-none p-3 shadow-sm max-w-xs">
                                <p class="text-gray-700 text-sm">أهلاً بك! أنا روبوت صوتك يوصل. مساعدك الذكي لتقديم الطلبات.
                                    كيف يمكنني مساعدتك اليوم؟</p>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Reply Buttons -->
                    <div class="flex flex-wrap gap-2 mb-4">
                        <button type="button" onclick="sendQuickReply('خدمة عملاء')"
                            class="px-3 py-1.5 border border-gray-200 text-gray-600 rounded-full text-xs hover:bg-gray-50 transition-colors">
                            خدمة عملاء
                        </button>
                        <button type="button" onclick="sendQuickReply('حفرة في الطريق')"
                            class="px-3 py-1.5 border border-gray-200 text-gray-600 rounded-full text-xs hover:bg-gray-50 transition-colors">
                            حفرة في الطريق
                        </button>
                        <button type="button" onclick="sendQuickReply('مشكلة في الضاحية')"
                            class="px-3 py-1.5 border border-gray-200 text-gray-600 rounded-full text-xs hover:bg-gray-50 transition-colors">
                            مشكلة في الضاحية
                        </button>
                    </div>

                    <!-- Chat Input -->
                    <div class="flex gap-2">
                        <input type="text" id="chatInput" placeholder="...اكتب رسالتك هنا"
                            class="flex-1 px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                            onkeypress="if(event.key === 'Enter') sendMessage()">
                        <button type="button" onclick="sendMessage()" class="btn-primary px-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-3 mt-6">
                        <button type="button" onclick="startNewChat()" class="flex-1 btn-outline py-3 text-sm">
                            <svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                </path>
                            </svg>
                            ابدأ المحادثة الذكية
                        </button>
                        <button type="button" onclick="document.querySelector('form').submit()"
                            class="flex-1 btn-primary py-3 text-sm">
                            إنشاء الطلب
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-6">
        <div class="container mx-auto px-4 text-center text-gray-400">
            <p>© 2026 صوتك يوصل. All rights reserved.</p>
            <div class="flex justify-center gap-6 mt-3 text-sm">
                <a href="#" class="hover:text-primary-400 transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-primary-400 transition-colors">Terms of Service</a>
            </div>
        </div>
    </footer>

    <!-- JavaScript for Chat and Image Preview -->
    <script>
        let sessionId = null;

        // Generate session ID
        function generateSessionId() {
            return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
                var r = Math.random() * 16 | 0, v = c == 'x' ? r : (r & 0x3 | 0x8);
                return v.toString(16);
            });
        }

        // Initialize session
        if (!sessionId) {
            sessionId = generateSessionId();
        }

        // Send chat message
        async function sendMessage() {
            const input = document.getElementById('chatInput');
            const message = input.value.trim();
            if (!message) return;

            // Add user message to chat
            addMessageToChat(message, false);
            input.value = '';

            try {
                const response = await fetch('/api/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        message: message,
                        session_id: sessionId
                    })
                });

                const data = await response.json();
                if (data.success) {
                    sessionId = data.session_id;
                    addMessageToChat(data.response, true);
                }
            } catch (error) {
                console.error('Error:', error);
                addMessageToChat('عذراً، حدث خطأ. يرجى المحاولة مرة أخرى.', true);
            }
        }

        // Add message to chat UI
        function addMessageToChat(message, isBot) {
            const container = document.getElementById('chatMessages');
            const div = document.createElement('div');
            div.className = 'flex gap-3' + (isBot ? '' : ' flex-row-reverse');

            const avatar = isBot
                ? `<div class="w-8 h-8 bg-primary-500 rounded-full flex-shrink-0 flex items-center justify-center">
                         <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                         </svg>
                       </div>`
                : `<div class="w-8 h-8 bg-gray-300 rounded-full flex-shrink-0 flex items-center justify-center">
                         <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                         </svg>
                       </div>`;

            const bubbleClass = isBot
                ? 'bg-white rounded-lg rounded-tr-none'
                : 'bg-primary-500 text-white rounded-lg rounded-tl-none';

            div.innerHTML = `
                    ${avatar}
                    <div class="${bubbleClass} p-3 shadow-sm max-w-xs">
                        <p class="text-sm">${message.replace(/\n/g, '<br>')}</p>
                    </div>
                `;

            container.appendChild(div);
            container.scrollTop = container.scrollHeight;
        }

        // Quick reply
        function sendQuickReply(text) {
            document.getElementById('chatInput').value = text;
            sendMessage();
        }

        // Start new chat
        function startNewChat() {
            sessionId = generateSessionId();
            const container = document.getElementById('chatMessages');
            container.innerHTML = `
                    <div class="flex gap-3">
                        <div class="w-8 h-8 bg-primary-500 rounded-full flex-shrink-0 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div class="bg-white rounded-lg rounded-tr-none p-3 shadow-sm max-w-xs">
                            <p class="text-gray-700 text-sm">أهلاً بك! أنا روبوت صوتك يوصل. مساعدك الذكي لتقديم الطلبات. كيف يمكنني مساعدتك اليوم؟</p>
                        </div>
                    </div>
                `;
        }

        // Fill category helpers
        function fillCategory(type) {
            const titleInput = document.getElementById('title');
            const descInput = document.getElementById('description');

            if (type === 'maintenance') {
                titleInput.value = 'طلب صيانة - ';
                descInput.placeholder = 'صف مشكلة الصيانة بالتفصيل: ما هي المشكلة؟ أين موقعها؟';
            } else if (type === 'suggestion') {
                titleInput.value = 'اقتراح - ';
                descInput.placeholder = 'شاركنا اقتراحك لتحسين الخدمات في منطقتك';
            }

            titleInput.focus();
        }

        // Clear form
        function clearForm() {
            document.querySelector('form').reset();
            document.getElementById('imagePreview').innerHTML = '';
        }

        // Preview images
        function previewImages(input) {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';

            if (input.files) {
                Array.from(input.files).forEach((file, index) => {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        const div = document.createElement('div');
                        div.className = 'relative';
                        div.innerHTML = `
                                <img src="${e.target.result}" class="w-20 h-20 object-cover rounded-lg border border-gray-200">
                                <button type="button" onclick="this.parentElement.remove()" class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white rounded-full text-xs flex items-center justify-center hover:bg-red-600">×</button>
                            `;
                        preview.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                });
            }
        }
        // AI Category Suggestion
        const descriptionInput = document.getElementById('description');
        const categorySelect = document.getElementById('category_id');

        descriptionInput.addEventListener('blur', async function() {
            const text = this.value;
            if (text.length < 5) return; // Don't check for very short text

            try {
                const response = await fetch(`/api/categories/suggest?text=${encodeURIComponent(text)}`);
                const data = await response.json();

                if (data.category_id) {
                    // Update category selection
                    categorySelect.value = data.category_id;
                    
                    // Add visual effect
                    categorySelect.classList.add('ring-2', 'ring-green-500', 'bg-green-50');
                    
                    // Optional: Show a small badge/toast
                    const badge = document.createElement('div');
                    badge.className = 'absolute -top-3 right-4 bg-green-500 text-white text-xs px-2 py-1 rounded-full animate-bounce';
                    badge.innerText = '✨ تم اختيار الفئة تلقائياً';
                    categorySelect.parentElement.style.position = 'relative';
                    categorySelect.parentElement.appendChild(badge);

                    // Remove effect after 3 seconds
                    setTimeout(() => {
                        categorySelect.classList.remove('ring-2', 'ring-green-500', 'bg-green-50');
                        badge.remove();
                    }, 3000);
                }
            } catch (error) {
                console.error('Error fetching suggestion:', error);
            }
        });
    </script>
@endsection
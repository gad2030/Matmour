<!-- Floating Chat Widget -->
<div id="chatWidget" class="fixed bottom-6 left-6 z-50">
    <!-- Chat Button -->
    <button id="chatToggle" onclick="toggleChat()"
        class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-700 rounded-full shadow-lg flex items-center justify-center hover:shadow-xl transition-all transform hover:scale-105">
        <svg id="chatIcon" class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
            </path>
        </svg>
        <svg id="closeIcon" class="w-7 h-7 text-white hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>

    <!-- Chat Window -->
    <div id="chatWindow"
        class="hidden absolute bottom-20 left-0 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-primary-500 to-primary-700 p-4 text-white">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold">مساعد صوتك يوصل</h3>
                    <p class="text-xs text-white/80">متصل الآن</p>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <div id="chatMessages" class="h-72 overflow-y-auto p-4 space-y-3 bg-gray-50">
            <!-- Welcome Message -->
            <div class="flex gap-2">
                <div class="w-8 h-8 bg-primary-500 rounded-full flex-shrink-0 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                </div>
                <div class="bg-white rounded-lg rounded-tr-none p-3 shadow-sm max-w-[80%]">
                    <p class="text-gray-700 text-sm">أهلاً بك! 👋 أنا مساعدك الذكي. كيف يمكنني مساعدتك اليوم؟</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="px-4 py-2 border-t border-gray-100 bg-white">
            <div class="flex flex-wrap gap-2">
                <button onclick="sendQuickMessage('كيف أقدم طلب؟')"
                    class="text-xs px-3 py-1.5 bg-primary-50 text-primary-600 rounded-full hover:bg-primary-100 transition-colors">كيف
                    أقدم طلب؟</button>
                <button onclick="sendQuickMessage('تتبع طلب')"
                    class="text-xs px-3 py-1.5 bg-primary-50 text-primary-600 rounded-full hover:bg-primary-100 transition-colors">تتبع
                    طلب</button>
                <button onclick="sendQuickMessage('مساعدة')"
                    class="text-xs px-3 py-1.5 bg-primary-50 text-primary-600 rounded-full hover:bg-primary-100 transition-colors">مساعدة</button>
            </div>
        </div>

        <!-- Input -->
        <div class="p-4 border-t border-gray-100 bg-white">
            <div class="flex gap-2">
                <input type="text" id="chatInput" placeholder="اكتب رسالتك..."
                    class="flex-1 px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm"
                    onkeypress="if(event.key === 'Enter') sendChatMessage()">
                <button onclick="sendChatMessage()"
                    class="px-4 py-2.5 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let chatSessionId = null;
    let isChatOpen = false;

    function generateSessionId() {
        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
            var r = Math.random() * 16 | 0, v = c == 'x' ? r : (r & 0x3 | 0x8);
            return v.toString(16);
        });
    }

    if (!chatSessionId) {
        chatSessionId = generateSessionId();
    }

    function toggleChat() {
        isChatOpen = !isChatOpen;
        document.getElementById('chatWindow').classList.toggle('hidden');
        document.getElementById('chatIcon').classList.toggle('hidden');
        document.getElementById('closeIcon').classList.toggle('hidden');
    }

    async function sendChatMessage() {
        const input = document.getElementById('chatInput');
        const message = input.value.trim();
        if (!message) return;

        addChatMessage(message, false);
        input.value = '';

        try {
            const response = await fetch('/api/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({
                    message: message,
                    session_id: chatSessionId
                })
            });

            const data = await response.json();
            if (data.data && data.data.message) {
                chatSessionId = data.data.session_id;
                addChatMessage(data.data.message, true);
            }
        } catch (error) {
            console.error('Chat error:', error);
            addChatMessage('عذراً، حدث خطأ. يرجى المحاولة مرة أخرى.', true);
        }
    }

    function sendQuickMessage(text) {
        document.getElementById('chatInput').value = text;
        sendChatMessage();
    }

    function addChatMessage(message, isBot) {
        const container = document.getElementById('chatMessages');
        const div = document.createElement('div');
        div.className = 'flex gap-2' + (isBot ? '' : ' flex-row-reverse');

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
            <div class="${bubbleClass} p-3 shadow-sm max-w-[80%]">
                <p class="text-sm">${message.replace(/\n/g, '<br>')}</p>
            </div>
        `;

        container.appendChild(div);
        container.scrollTop = container.scrollHeight;
    }
</script>
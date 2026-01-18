<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    /**
     * Process chat message and return bot response.
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
            'session_id' => 'nullable|string',
        ]);

        $sessionId = $validated['session_id'] ?? Str::uuid()->toString();
        $userMessage = $validated['message'];

        // Save user message
        ChatMessage::create([
            'session_id' => $sessionId,
            'message' => $userMessage,
            'is_bot' => false,
        ]);

        // Generate bot response
        $botResponse = $this->generateResponse($userMessage);

        // Save bot response
        $botMessage = ChatMessage::create([
            'session_id' => $sessionId,
            'message' => $botResponse,
            'is_bot' => true,
        ]);

        return response()->json([
            'success' => true,
            'session_id' => $sessionId,
            'response' => $botResponse,
            'message_id' => $botMessage->id,
        ]);
    }

    /**
     * Get chat history for a session.
     */
    public function history(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (!$sessionId) {
            return response()->json(['messages' => []]);
        }

        $messages = ChatMessage::bySession($sessionId)
            ->orderBy('created_at', 'asc')
            ->get(['message', 'is_bot', 'created_at']);

        return response()->json(['messages' => $messages]);
    }

    /**
     * Get quick reply categories.
     */
    public function quickReplies()
    {
        $categories = Category::all(['id', 'name', 'name_ar', 'icon', 'color']);

        $quickReplies = [
            [
                'id' => 'maintenance',
                'text' => 'مساعدة في الصيانة',
                'icon' => 'wrench',
            ],
            [
                'id' => 'suggestion',
                'text' => 'تقديم مقترح',
                'icon' => 'lightbulb',
            ],
            [
                'id' => 'complaint',
                'text' => 'خدمة عملاء',
                'icon' => 'headset',
            ],
            [
                'id' => 'road',
                'text' => 'حفرة في الطريق',
                'icon' => 'road',
            ],
            [
                'id' => 'community',
                'text' => 'مشكلة في الضاحية',
                'icon' => 'building',
            ],
        ];

        return response()->json([
            'categories' => $categories,
            'quick_replies' => $quickReplies,
        ]);
    }

    /**
     * Generate bot response based on user message.
     */
    private function generateResponse(string $message): string
    {
        $message = mb_strtolower($message);

        // Greetings
        if ($this->containsAny($message, ['مرحبا', 'السلام', 'اهلا', 'هاي', 'صباح', 'مساء'])) {
            return 'أهلاً بك! أنا روبوت صوتك يوصل. مساعدك الذكي لتقديم الطلبات. كيف يمكنني مساعدتك اليوم؟';
        }

        // Maintenance requests
        if ($this->containsAny($message, ['صيانة', 'إصلاح', 'عطل', 'خراب', 'مكسور'])) {
            return 'يمكنني مساعدتك في تقديم طلب صيانة. يرجى إخباري بالتفاصيل: ما هو نوع الصيانة المطلوبة؟ والموقع؟';
        }

        // Road/Street issues
        if ($this->containsAny($message, ['طريق', 'شارع', 'حفرة', 'رصيف', 'إنارة'])) {
            return 'شكراً لتبليغك عن مشكلة في الطريق. هل يمكنك وصف المشكلة بالتفصيل؟ وما هو الشارع أو الحي؟';
        }

        // Suggestions
        if ($this->containsAny($message, ['اقتراح', 'مقترح', 'فكرة', 'تحسين'])) {
            return 'نرحب باقتراحاتك! ما هي فكرتك لتحسين الخدمات في منطقتك؟';
        }

        // Submit request
        if ($this->containsAny($message, ['طلب', 'تقديم', 'إرسال', 'أريد'])) {
            return 'لتقديم طلب جديد، يمكنك الضغط على زر "إنشاء الطلب" أدناه. أو أخبرني بنوع الطلب وسأساعدك في صياغته.';
        }

        // Status inquiry
        if ($this->containsAny($message, ['حالة', 'متابعة', 'وين', 'تحديث'])) {
            return 'لمتابعة حالة طلبك، يرجى زيارة صفحة "طلباتي" أو إدخال رقم الطلب الخاص بك.';
        }

        // Thanks
        if ($this->containsAny($message, ['شكر', 'مشكور', 'جزيل'])) {
            return 'العفو! سعيد بمساعدتك. هل هناك شيء آخر يمكنني مساعدتك فيه؟';
        }

        // Default response
        return 'شكراً لرسالتك. يمكنني مساعدتك في:\n- تقديم طلب صيانة\n- الإبلاغ عن مشكلة في الطريق\n- تقديم اقتراح\n- متابعة طلب سابق\n\nما الذي تود القيام به؟';
    }

    /**
     * Check if message contains any of the keywords.
     */
    private function containsAny(string $message, array $keywords): bool
    {
        foreach ($keywords as $keyword) {
            if (str_contains($message, $keyword)) {
                return true;
            }
        }
        return false;
    }
}

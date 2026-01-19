<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ChatMessageResource;
use App\Models\ChatMessage;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    /**
     * Process chat message and return bot response.
     */
    public function send(Request $request)
    {
        return response()->json(['message' => 'Debugging...']);
    }

    /**
     * Get chat history for a session.
     */
    public function history(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (!$sessionId) {
            return ChatMessageResource::collection(collect());
        }

        $messages = ChatMessage::bySession($sessionId)
            ->orderBy('created_at', 'asc')
            ->get();

        return ChatMessageResource::collection($messages);
    }

    /**
     * Generate bot response based on user message.
     */
    private function generateResponse(string $message, string $sessionId): string
    {
        $messageLower = mb_strtolower($message);

        // simple state management using Cache
        $cacheKey = 'chat_state_' . $sessionId;
        $state = Cache::get($cacheKey, ['step' => 'idle', 'data' => []]);

        // CANCEL COMMAND
        if ($this->containsAny($messageLower, ['الغاء', 'إلغاء', 'cancel', 'stop'])) {
            Cache::forget($cacheKey);
            return 'تم إلغاء العملية الحالية. كيف يمكنني مساعدتك؟';
        }

        // STATE: CONFIRM SUBMISSION
        if ($state['step'] === 'confirm') {
            if ($this->containsAny($messageLower, ['نعم', 'أكيد', 'موافق', 'yes', 'ok', 'tm'])) {
                // Create Request
                $data = $state['data'];

                try {
                    $request = \App\Models\CitizenRequest::create([
                        'title' => 'بلاغ عبر المساعد الذكي',
                        'description' => $data['description'],
                        'category_id' => $data['category_id'],
                        'status' => 'pending',
                        'submitter_name' => 'فاعل خير (Chatbot)',
                        'visibility' => 'public',
                        'is_approved' => false
                    ]);

                    Cache::forget($cacheKey);

                    return "✅ **تم إنشاء البلاغ بنجاح!**\n\nرقم المرجع: **#{$request->id}**\nحالة الطلب: قيد المراجعة.\n\nشكراً لمساهمتك في تحسين مجتمعنا!";
                } catch (\Exception $e) {
                    Log::error($e);
                    return 'عذراً، حدث خطأ أثناء حفظ البلاغ. الرجاء المحاولة لاحقاً.';
                }
            } else {
                Cache::forget($cacheKey);
                return 'حسناً، لم يتم إرسال البلاغ. هل هناك شيء آخر تود الاستفسار عنه؟';
            }
        }

        // STATE: IDLE (Analyze for Intent)

        // 1. Check for Greetings
        if ($this->containsAny($messageLower, ['مرحبا', 'السلام', 'اهلا', 'هاي']) && strlen($message) < 20) {
            return "أهلاً بك! 👋\nأنا مساعدك الذكي.\n\nيمكنك إخباري عن أي مشكلة تراها (مثلاً: 'اللمبة طافية' أو 'حفرة في الطريق') وسأقوم بتحليلها ورفع بلاغ نيابة عنك.";
        }

        // 2. Help Command
        if ($this->containsAny($messageLower, ['مساعدة', 'help', 'كيف'])) {
            return "أنا هنا للمساعدة! 🤖\nفقط اكتب وصف المشكلة مباشرة.\nمثال: 'يوجد تسرب مياه في شارع المطار'.";
        }

        // 3. Analyze Request (Keyword Matching)
        $analysis = $this->analyzeText($message);

        if ($analysis['category_id']) {
            // Save State
            Cache::put($cacheKey, [
                'step' => 'confirm',
                'data' => [
                    'category_id' => $analysis['category_id'],
                    'description' => $message
                ]
            ], 600); // 10 minutes expiry

            $catName = $analysis['category_name'];

            return "🧐 **تحليل الطلب:**\n\nيبدو أنك تبلغ عن مشكلة تتعلق بـ **{$catName}**.\n\n📝 **التفاصيل:**\n{$message}\n\nهل تريد مني إرسال هذا البلاغ للمسؤولين؟ (نعم/لا)";
        }

        // Fallback
        return "عذراً، لم أستطع فهم المشكلة بدقة. 🤔\nهل يمكنك التوضيح أكثر؟ (مثلاً: حدد نوع المشكلة مثل إنارة، طرق، نظافة...)";
    }

    private function analyzeText(string $text): array
    {
        $keywords = [
            'إنارة' => ['لمبة', 'ضوء', 'نور', 'ظلام', 'عمود', 'كشاف', 'كهرباء', 'طافي'],
            'طرق' => ['حفرة', 'رصيف', 'شارع', 'اسفلت', 'مطب', 'تكسير', 'طريق', 'حادث'],
            'نظافة' => ['زبالة', 'قمامة', 'نفايات', 'وسخ', 'حاوية', 'نظيف', 'رائحة'],
            'حدائق' => ['شجر', 'نخل', 'زرع', 'حديقة', 'منتزه', 'ماء', 'سقي', 'يباس'],
            'صحة' => ['حشرات', 'بعوض', 'ذباب', 'كلاب', 'قطط', 'حيوانات', 'مستنقع'],
            'مياه' => ['تسرب', 'ماسورة', 'مياه', 'صرف', 'مجاري', 'بواليع', 'شفط', 'غرق'],
        ];

        foreach ($keywords as $key => $words) {
            foreach ($words as $word) {
                if (str_contains($text, $word)) {
                    // Find actual category ID
                    $category = Category::where('name_ar', 'like', "%{$key}%")->first();
                    if ($category) {
                        return ['category_id' => $category->id, 'category_name' => $category->name_ar];
                    }
                }
            }
        }

        return ['category_id' => null, 'category_name' => null];
    }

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

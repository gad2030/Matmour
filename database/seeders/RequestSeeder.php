<?php

namespace Database\Seeders;

use App\Models\CitizenRequest;
use Illuminate\Database\Seeder;

class RequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $requests = [
            [
                'category_id' => 1,
                'title' => 'صيانة إرصفة المشاة في شارع النور',
                'description' => 'نطلب من البلدية إصلاح الأرصفة المتضررة في شارع النور حيث تشكل خطراً على المشاة والمسنين.',
                'visibility' => 'public',
                'status' => 'pending',
                'submitter_name' => 'أحمد محمد',
            ],
            [
                'category_id' => 5,
                'title' => 'توفير سلة مهملات في حديقة السلام',
                'description' => 'نقترح وضع سلات مهملات إضافية في حديقة السلام لتحسين النظافة والمحافظة على جمال الحديقة.',
                'visibility' => 'public',
                'status' => 'in_progress',
                'submitter_name' => 'سارة علي',
            ],
            [
                'category_id' => 3,
                'title' => 'تحسين جودة الإنارة في حي الأمل',
                'description' => 'تم تركيب أعمدة إنارة جديدة في حي الأمل استجابةً لطلب السكان لتحسين السلامة والأمان.',
                'visibility' => 'public',
                'status' => 'completed',
                'submitter_name' => 'محمد خالد',
            ],
            [
                'category_id' => 7,
                'title' => 'توفير عيادة متنقلة للفحص الدوري',
                'description' => 'اقتراح توفير عيادات متنقلة لخدمة المناطق البعيدة وتقديم الفحوصات الدورية للمواطنين.',
                'visibility' => 'public',
                'status' => 'pending',
                'submitter_name' => 'فاطمة أحمد',
            ],
            [
                'category_id' => 2,
                'title' => 'إصلاح حفر الطريق الرئيسي',
                'description' => 'طلب إصلاح الحفر الموجودة في الطريق الرئيسي التي تسبب مشاكل للسيارات وتشكل خطراً على السلامة.',
                'visibility' => 'public',
                'status' => 'in_progress',
                'submitter_name' => 'عمر سعيد',
            ],
            [
                'category_id' => 6,
                'title' => 'تخصيص مواقف سيارات لذوي الاحتياجات',
                'description' => 'تم تخصيص مواقف سيارات لذوي الاحتياجات الخاصة في المجمعات التجارية الرئيسية بالمنطقة.',
                'visibility' => 'public',
                'status' => 'completed',
                'submitter_name' => 'نورا حسن',
            ],
        ];

        foreach ($requests as $request) {
            CitizenRequest::create($request);
        }
    }
}

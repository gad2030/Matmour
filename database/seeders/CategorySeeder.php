<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Maintenance',
                'name_ar' => 'صيانة',
                'icon' => 'wrench',
                'color' => '#3b82f6',
            ],
            [
                'name' => 'Road Issues',
                'name_ar' => 'مشاكل الطرق',
                'icon' => 'road',
                'color' => '#f59e0b',
            ],
            [
                'name' => 'Lighting',
                'name_ar' => 'إنارة',
                'icon' => 'lightbulb',
                'color' => '#eab308',
            ],
            [
                'name' => 'Cleanliness',
                'name_ar' => 'نظافة',
                'icon' => 'trash',
                'color' => '#22c55e',
            ],
            [
                'name' => 'Parks & Gardens',
                'name_ar' => 'حدائق ومتنزهات',
                'icon' => 'tree',
                'color' => '#10b981',
            ],
            [
                'name' => 'Suggestions',
                'name_ar' => 'اقتراحات',
                'icon' => 'lightbulb',
                'color' => '#8b5cf6',
            ],
            [
                'name' => 'Health Services',
                'name_ar' => 'خدمات صحية',
                'icon' => 'heart',
                'color' => '#ec4899',
            ],
            [
                'name' => 'Other',
                'name_ar' => 'أخرى',
                'icon' => 'ellipsis',
                'color' => '#6b7280',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}

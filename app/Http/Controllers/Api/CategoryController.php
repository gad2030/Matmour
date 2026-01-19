<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::withCount('requests')->get();
        return CategoryResource::collection($categories);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return new CategoryResource($category->loadCount('requests'));
    }
    /**
     * Suggest a category based on description text.
     */
    public function suggest(Request $request)
    {
        $text = $request->input('text');
        if (!$text) {
            return response()->json(['category_id' => null]);
        }

        // Keywords Dictionary (Arabic)
        $keywords = [
            'إنارة' => ['لمبة', 'ضوء', 'نور', 'ظلام', 'عمود', 'كشاف', 'كهرباء', 'طافي'],
            'طرق' => ['حفرة', 'رصيف', 'شارع', 'اسفلت', 'مطب', 'تكسير', 'طريق', 'حادث'],
            'نظافة' => ['زبالة', 'قمامة', 'نفايات', 'وسخ', 'حاوية', 'نظيف', 'رائحة'],
            'حدائق' => ['شجر', 'نخل', 'زرع', 'حديقة', 'منتزه', 'ماء', 'سقي', 'يباس'],
            'صحة' => ['حشرات', 'بعوض', 'ذباب', 'كلاب', 'قطط', 'حيوانات', 'مستنقع'],
            'مياه' => ['تسرب', 'ماسورة', 'مياه', 'صرف', 'مجاري', 'بواليع', 'شفط'],
        ];

        $bestMatchId = null;
        $maxMatches = 0;

        $categories = Category::all();

        foreach ($categories as $category) {
            $catName = $category->name_ar; // Assuming name_ar contains the main keyword like "إنارة" or "طرق"
            $matchCount = 0;

            // Check if any keyword exists in the text
            foreach ($keywords as $key => $words) {
                // If category name matches the key (simplified matching)
                if (str_contains($catName, $key)) {
                    foreach ($words as $word) {
                        if (str_contains($text, $word)) {
                            $matchCount++;
                        }
                    }
                }
            }

            // Also check keywords directly mapped to category IDs if possible, 
            // but for now we rely on name matching which is flexible.
            // Let's iterate all keywords and see which group has most hits, then find category for that group.
        }

        // Simplified Logic: Iterate keywords groups, find winner group, find category by name similar to group key
        $winnerKey = null;

        foreach ($keywords as $key => $words) {
            $currentMatches = 0;
            foreach ($words as $word) {
                if (str_contains($text, $word)) {
                    $currentMatches++;
                }
            }
            if ($currentMatches > $maxMatches) {
                $maxMatches = $currentMatches;
                $winnerKey = $key;
            }
        }

        if ($winnerKey) {
            // Find category that contains the winner key in its name
            $category = Category::where('name_ar', 'like', "%{$winnerKey}%")->first();
            if ($category) {
                $bestMatchId = $category->id;
            }
        }

        return response()->json([
            'category_id' => $bestMatchId,
            'match_key' => $winnerKey
        ]);
    }
}

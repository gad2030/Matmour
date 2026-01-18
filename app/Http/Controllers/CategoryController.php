<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index()
    {
        $categories = Category::withCount('requests')->get();

        return response()->json($categories);
    }

    /**
     * Get a category with its requests.
     */
    public function show(Category $category)
    {
        $category->load([
            'requests' => function ($query) {
                $query->where('visibility', 'public')
                    ->latest()
                    ->limit(10);
            }
        ]);

        return response()->json($category);
    }
}

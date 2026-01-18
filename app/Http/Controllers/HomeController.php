<?php

namespace App\Http\Controllers;

use App\Models\CitizenRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the landing page.
     */
    public function index()
    {
        // Get statistics
        $stats = [
            'total' => CitizenRequest::count(),
            'pending' => CitizenRequest::where('status', 'pending')->count(),
            'in_progress' => CitizenRequest::where('status', 'in_progress')->count(),
            'completed' => CitizenRequest::where('status', 'completed')->count(),
        ];

        // Get recent public requests
        $recentRequests = CitizenRequest::with(['category'])
            ->where('visibility', 'public')
            ->latest()
            ->limit(6)
            ->get();

        // Get categories
        $categories = Category::all();

        return view('welcome', compact('stats', 'recentRequests', 'categories'));
    }
}

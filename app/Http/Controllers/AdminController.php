<?php

namespace App\Http\Controllers;

use App\Models\CitizenRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        // Query builder for filtering
        $query = CitizenRequest::with(['category', 'user'])
            ->latest();

        // Filter by search term
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('submitter_name', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        $requests = $query->paginate(10);
        $categories = Category::all();

        // Statistics for dashboard
        $stats = [
            'total' => CitizenRequest::count(),
            'pending' => CitizenRequest::where('status', 'pending')->count(),
            'in_progress' => CitizenRequest::where('status', 'in_progress')->count(),
            'completed' => CitizenRequest::where('status', 'completed')->count(),
        ];

        // Heatmap Data
        $heatmapData = CitizenRequest::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get(['latitude', 'longitude'])
            ->map(fn($req) => [$req->latitude, $req->longitude]);

        return view('admin.dashboard', compact('requests', 'categories', 'stats', 'heatmapData'));
    }

    public function updateStatus(Request $request, CitizenRequest $citizenRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $citizenRequest->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'تم تحديث حالة الطلب بنجاح');
    }

    public function toggleApproval(CitizenRequest $citizenRequest)
    {
        $citizenRequest->update([
            'is_approved' => !$citizenRequest->is_approved
        ]);

        $message = $citizenRequest->is_approved ? 'تمت الموافقة على نشر الطلب' : 'تم إلغاء نشر الطلب';
        return back()->with('success', $message);
    }
}

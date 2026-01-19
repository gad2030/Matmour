<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CitizenRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RequestController extends Controller
{
    /**
     * Display a listing of public requests.
     */
    public function index()
    {
        $requests = CitizenRequest::with(['category', 'user', 'images'])
            ->where('visibility', 'public')
            ->where('is_approved', true)
            ->latest()
            ->paginate(12);

        $categories = Category::all();

        return view('requests.index', compact('requests', 'categories'));
    }

    /**
     * Show the form for creating a new request.
     */
    public function create()
    {
        $categories = Category::all();
        return view('requests.create', compact('categories'));
    }

    /**
     * Store a newly created request in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'category_id' => 'nullable|exists:categories,id',
            'visibility' => 'required|in:public,private',
            'submitter_name' => 'nullable|string|max:255',
            'submitter_email' => 'nullable|email|max:255',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // Create the request
        // Create the request
        $citizenRequest = CitizenRequest::create([
            'user_id' => auth()->id(),
            'category_id' => $validated['category_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'visibility' => $validated['visibility'],
            'submitter_name' => $validated['submitter_name'] ?? null,
            'submitter_email' => $validated['submitter_email'] ?? null,
            'status' => 'pending',
            'ip_address' => $request->ip(),
            'latitude' => $request->input('latitude'),
            'longitude' => $request->input('longitude'),
        ]);

        // Handle image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('request-images', 'public');
                $citizenRequest->images()->create([
                    'image_path' => $path,
                    'original_name' => $image->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('requests.show', $citizenRequest)
            ->with('success', 'تم إرسال طلبك بنجاح!');
    }

    /**
     * Display the specified request.
     */
    public function show(CitizenRequest $citizenRequest)
    {
        $citizenRequest->load(['category', 'user', 'images']);

        return view('requests.show', [
            'request' => $citizenRequest,
        ]);
    }

    public function myRequests()
    {
        $requests = CitizenRequest::where('user_id', auth()->id())
            ->with(['category'])
            ->latest()
            ->paginate(10);

        return view('requests.my-requests', compact('requests'));
    }

    /**
     * API: Get recent public requests
     */
    public function apiIndex()
    {
        $requests = CitizenRequest::with(['category'])
            ->where('visibility', 'public')
            ->where('is_approved', true)
            ->latest()
            ->limit(6)
            ->get();

        return response()->json($requests);
    }

    /**
     * API: Get statistics
     */
    public function statistics()
    {
        return response()->json([
            'total' => CitizenRequest::count(),
            'pending' => CitizenRequest::where('status', 'pending')->count(),
            'in_progress' => CitizenRequest::where('status', 'in_progress')->count(),
            'completed' => CitizenRequest::where('status', 'completed')->count(),
        ]);
    }
}

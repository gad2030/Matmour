<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CitizenRequestResource;
use App\Models\CitizenRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CitizenRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = CitizenRequest::with(['category', 'images'])
            ->where('visibility', 'public');

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->latest()->paginate(15);
        return CitizenRequestResource::collection($requests);
    }

    /**
     * Store a newly created resource in storage.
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

        $citizenRequest = CitizenRequest::create($validated + [
            'user_id' => auth()->id(),
            'status' => 'pending',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('request-images', 'public');
                $citizenRequest->images()->create([
                    'image_path' => $path,
                    'original_name' => $image->getClientOriginalName(),
                ]);
            }
        }

        return new CitizenRequestResource($citizenRequest->load(['category', 'images']));
    }

    /**
     * Display the specified resource.
     */
    public function show(CitizenRequest $citizenRequest)
    {
        return new CitizenRequestResource($citizenRequest->load(['category', 'images']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CitizenRequest $citizenRequest)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string|min:10',
            'category_id' => 'nullable|exists:categories,id',
            'status' => 'sometimes|required|in:pending,in_progress,completed,rejected',
        ]);

        $citizenRequest->update($validated);
        return new CitizenRequestResource($citizenRequest->load(['category', 'images']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CitizenRequest $citizenRequest)
    {
        $citizenRequest->delete();
        return response()->json(['message' => 'Request deleted successfully']);
    }

    /**
     * Get statistics.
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

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Space;
use App\Models\Feature;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SpaceController extends Controller
{
    // Middleware is handled in routes/web.php

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $spaces = Space::with('features')->paginate(10);
        return view('admin.spaces.index', compact('spaces'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $features = Feature::all();
        return view('admin.spaces.create', compact('features'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price_per_hour' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'type' => 'required|string|max:255',
            'cover_image' => 'nullable|image|max:10240',
            'features' => 'array',
            'features.*' => 'exists:features,id',
            'is_available' => 'boolean',
        ]);

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $fileUploadService = new FileUploadService();
            $validated['cover_image'] = $fileUploadService->uploadSpaceCoverImage($request->file('cover_image'));
        }

        $validated['is_available'] = $request->has('is_available');

        $space = Space::create($validated);

        // Attach features
        if (isset($validated['features'])) {
            $space->features()->attach($validated['features']);
        }

        return redirect()->route('admin.spaces.index')
            ->with('success', 'Space created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Space $space): View
    {
        $space->load('features');
        return view('admin.spaces.show', compact('space'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Space $space): View
    {
        $features = Feature::all();
        $space->load('features');
        return view('admin.spaces.edit', compact('space', 'features'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Space $space): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price_per_hour' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'type' => 'required|string|max:255',
            'cover_image' => 'nullable|image|max:10240',
            'features' => 'array',
            'features.*' => 'exists:features,id',
            'is_available' => 'boolean',
        ]);

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $fileUploadService = new FileUploadService();

            // Delete old cover image
            if ($space->cover_image) {
                $fileUploadService->deleteFile($space->cover_image);
            }

            $validated['cover_image'] = $fileUploadService->uploadSpaceCoverImage($request->file('cover_image'));
        }

        $validated['is_available'] = $request->has('is_available');

        $space->update($validated);

        // Sync features
        if (isset($validated['features'])) {
            $space->features()->sync($validated['features']);
        } else {
            $space->features()->detach();
        }

        return redirect()->route('admin.spaces.index')
            ->with('success', 'Space updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Space $space): RedirectResponse
    {
        // Delete cover image if exists
        if ($space->cover_image) {
            $fileUploadService = new FileUploadService();
            $fileUploadService->deleteFile($space->cover_image);
        }

        $space->delete();

        return redirect()->route('admin.spaces.index')
            ->with('success', 'Space deleted successfully.');
    }
}

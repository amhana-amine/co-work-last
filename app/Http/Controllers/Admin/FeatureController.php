<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FeatureController extends Controller
{
    /**
     * Display a listing of the features.
     */
    public function index(): View
    {
        $features = Feature::withCount('spaces')->paginate(15);
        return view('admin.features.index', compact('features'));
    }

    /**
     * Show the form for creating a new feature.
     */
    public function create(): View
    {
        $availableIcons = [
            'wifi' => '📶 WiFi',
            'coffee' => '☕ Coffee',
            'projector' => '📽️ Projector',
            'parking' => '🚗 Parking',
            'printer' => '🖨️ Printer',
            'phone' => '📞 Phone',
            'whiteboard' => '📋 Whiteboard',
            'snowflake' => '❄️ Air Conditioning',
            'sun' => '☀️ Natural Light',
            'speaker' => '🔊 Sound System',
            'star' => '⭐ Premium',
            'shield' => '🛡️ Security',
            'clock' => '🕐 24/7 Access',
            'camera' => '📷 Video Conference',
            'kitchen' => '🍽️ Kitchen',
            'tv' => '📺 TV Screen',
            'microphone' => '🎤 Microphone',
            'computer' => '💻 Computer',
            'chair' => '🪑 Ergonomic Chairs',
            'plant' => '🌱 Plants'
        ];

        return view('admin.features.create', compact('availableIcons'));
    }

    /**
     * Store a newly created feature in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:features,name',
            'description' => 'required|string|max:500',
            'icon' => 'required|string|max:50',
        ]);

        Feature::create($validated);

        return redirect()->route('admin.features.index')
            ->with('success', 'Feature created successfully.');
    }

    /**
     * Display the specified feature.
     */
    public function show(Feature $feature): View
    {
        $feature->loadCount('spaces');
        $spaces = $feature->spaces()->paginate(10);
        return view('admin.features.show', compact('feature', 'spaces'));
    }

    /**
     * Show the form for editing the specified feature.
     */
    public function edit(Feature $feature): View
    {
        $availableIcons = [
            'wifi' => '📶 WiFi',
            'coffee' => '☕ Coffee',
            'projector' => '📽️ Projector',
            'parking' => '🚗 Parking',
            'printer' => '🖨️ Printer',
            'phone' => '📞 Phone',
            'whiteboard' => '📋 Whiteboard',
            'snowflake' => '❄️ Air Conditioning',
            'sun' => '☀️ Natural Light',
            'speaker' => '🔊 Sound System',
            'star' => '⭐ Premium',
            'shield' => '🛡️ Security',
            'clock' => '🕐 24/7 Access',
            'camera' => '📷 Video Conference',
            'kitchen' => '🍽️ Kitchen',
            'tv' => '📺 TV Screen',
            'microphone' => '🎤 Microphone',
            'computer' => '💻 Computer',
            'chair' => '🪑 Ergonomic Chairs',
            'plant' => '🌱 Plants'
        ];

        return view('admin.features.edit', compact('feature', 'availableIcons'));
    }

    /**
     * Update the specified feature in storage.
     */
    public function update(Request $request, Feature $feature): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:features,name,' . $feature->id,
            'description' => 'required|string|max:500',
            'icon' => 'required|string|max:50',
        ]);

        $feature->update($validated);

        return redirect()->route('admin.features.index')
            ->with('success', 'Feature updated successfully.');
    }

    /**
     * Remove the specified feature from storage.
     */
    public function destroy(Feature $feature): RedirectResponse
    {
        // Check if feature is used by any spaces
        if ($feature->spaces()->count() > 0) {
            return redirect()->route('admin.features.index')
                ->with('error', 'Cannot delete feature that is used by spaces.');
        }

        $feature->delete();

        return redirect()->route('admin.features.index')
            ->with('success', 'Feature deleted successfully.');
    }
}

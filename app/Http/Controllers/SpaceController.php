<?php

namespace App\Http\Controllers;

use App\Models\Space;
use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SpaceController extends Controller
{
    /**
     * Display a listing of spaces with filtering
     */
    public function index(Request $request): View
    {
        $query = Space::with('features');

        // Filter by title
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('price_per_hour', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price_per_hour', '<=', $request->max_price);
        }

        // Filter by capacity
        if ($request->filled('capacity')) {
            $query->where('capacity', '>=', $request->capacity);
        }

        // Filter by features
        if ($request->filled('features')) {
            $featureIds = is_array($request->features) ? $request->features : [$request->features];
            $query->whereHas('features', function ($q) use ($featureIds) {
                $q->whereIn('features.id', $featureIds);
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Only show available spaces
        $query->where('is_available', true);

        $spaces = $query->paginate(12);
        $features = Feature::all();
        $types = Space::distinct()->pluck('type');

        return view('spaces.index', compact('spaces', 'features', 'types'));
    }

    /**
     * Display the specified space
     */
    public function show(Space $space): View
    {
        $space->load('features');
        return view('spaces.show', compact('space'));
    }
}

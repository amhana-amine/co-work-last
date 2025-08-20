<?php

namespace App\Http\Controllers;

use App\Models\Space;
use App\Models\Feature;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the home page with featured spaces
     */
    public function index(): View
    {
        $featuredSpaces = Space::with('features')
            ->where('is_available', true)
            ->take(6)
            ->get();

        $features = Feature::take(8)->get();

        return view('home', compact('featuredSpaces', 'features'));
    }
}

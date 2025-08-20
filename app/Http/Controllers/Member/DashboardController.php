<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Space;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Middleware is handled in routes/web.php

    /**
     * Display the member dashboard
     */
    public function index(): View
    {
        $user = Auth::user();

        // Get user's booking statistics
        $totalBookings = $user->bookings()->count();
        $upcomingBookings = $user->bookings()
            ->where('status', 'confirmed')
            ->where('start_time', '>', now())
            ->count();
        $pastBookings = $user->bookings()
            ->where('end_time', '<', now())
            ->count();
        $totalSpent = $user->bookings()
            ->where('status', 'confirmed')
            ->sum('total_price');

        // Get recent bookings
        $recentBookings = $user->bookings()
            ->with('space')
            ->latest()
            ->take(5)
            ->get();

        // Get upcoming bookings
        $upcomingBookingsList = $user->bookings()
            ->with('space')
            ->where('status', 'confirmed')
            ->where('start_time', '>', now())
            ->orderBy('start_time')
            ->take(3)
            ->get();

        // Get popular spaces (most booked by all users)
        $popularSpaces = Space::withCount(['bookings' => function ($query) {
            $query->where('status', 'confirmed');
        }])
        ->where('is_available', true)
        ->orderBy('bookings_count', 'desc')
        ->take(6)
        ->get();

        return view('member.dashboard', compact(
            'totalBookings',
            'upcomingBookings',
            'pastBookings',
            'totalSpent',
            'recentBookings',
            'upcomingBookingsList',
            'popularSpaces'
        ));
    }
}

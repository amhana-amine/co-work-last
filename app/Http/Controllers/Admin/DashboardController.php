<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Space;
use App\Models\Booking;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Middleware is handled in routes/web.php

    /**
     * Display the admin dashboard with statistics
     */
    public function index(): View
    {
        // Get statistics
        $totalSpaces = Space::count();
        $availableSpaces = Space::where('is_available', true)->count();
        $totalUsers = User::count();
        $totalMembers = User::role('member')->count();
        $totalBookings = Booking::count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();
        $totalRevenue = Booking::where('status', 'confirmed')->sum('total_price');

        // Recent bookings
        $recentBookings = Booking::with(['user', 'space'])
            ->latest()
            ->take(5)
            ->get();

        // Popular spaces (most booked)
        $popularSpaces = Space::withCount(['bookings' => function ($query) {
            $query->where('status', 'confirmed');
        }])
        ->orderBy('bookings_count', 'desc')
        ->take(5)
        ->get();

        return view('admin.dashboard', compact(
            'totalSpaces',
            'availableSpaces',
            'totalUsers',
            'totalMembers',
            'totalBookings',
            'confirmedBookings',
            'totalRevenue',
            'recentBookings',
            'popularSpaces'
        ));
    }
}

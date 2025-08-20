<?php

namespace App\Http\Controllers;

use App\Models\Space;
use App\Models\Booking;
use App\Mail\BookingConfirmation;
use App\Mail\BookingCancellation;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Carbon\Carbon;

class BookingController extends Controller
{
    // Middleware is handled in routes/web.php

    /**
     * Display user's bookings
     */
    public function index(): View
    {
        $bookings = Auth::user()->bookings()
            ->with('space')
            ->orderBy('start_time', 'desc')
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new booking
     */
    public function create(Space $space): View
    {
        if (!$space->is_available) {
            abort(404, 'Space is not available for booking.');
        }

        return view('bookings.create', compact('space'));
    }

    /**
     * Get available time slots for a space on a specific date
     */
    public function getAvailableSlots(Request $request, Space $space): JsonResponse
    {
        $date = $request->input('date');

        if (!$date) {
            return response()->json(['error' => 'Date is required'], 400);
        }

        $selectedDate = Carbon::parse($date);

        // Don't allow booking in the past
        if ($selectedDate->isPast()) {
            return response()->json(['slots' => []]);
        }

        // Get existing bookings for this space on this date
        $existingBookings = $space->bookings()
            ->whereDate('start_time', $selectedDate)
            ->where('status', '!=', 'cancelled')
            ->get(['start_time', 'end_time']);

        // Generate time slots (9 AM to 9 PM, 1-hour intervals)
        $slots = [];
        $startHour = 9;
        $endHour = 21;

        for ($hour = $startHour; $hour < $endHour; $hour++) {
            $slotStart = $selectedDate->copy()->setTime($hour, 0);
            $slotEnd = $slotStart->copy()->addHour();

            // Check if this slot conflicts with existing bookings
            $isAvailable = true;
            foreach ($existingBookings as $booking) {
                $bookingStart = Carbon::parse($booking->start_time);
                $bookingEnd = Carbon::parse($booking->end_time);

                if ($slotStart->lt($bookingEnd) && $slotEnd->gt($bookingStart)) {
                    $isAvailable = false;
                    break;
                }
            }

            $slots[] = [
                'start' => $slotStart->format('H:i'),
                'end' => $slotEnd->format('H:i'),
                'available' => $isAvailable,
                'label' => $slotStart->format('g:i A') . ' - ' . $slotEnd->format('g:i A')
            ];
        }

        return response()->json(['slots' => $slots]);
    }

    /**
     * Store a newly created booking
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'space_id' => 'required|exists:spaces,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|string',
            'duration' => 'required|integer|min:1|max:8',
            'notes' => 'nullable|string|max:500',
        ]);

        $space = Space::findOrFail($validated['space_id']);

        if (!$space->is_available) {
            return back()->withErrors(['space_id' => 'This space is not available for booking.']);
        }

        // Parse the date and time
        $date = Carbon::parse($validated['date']);
        $startTime = $date->copy()->setTimeFromTimeString($validated['start_time']);
        $duration = (int) $validated['duration']; // Ensure duration is an integer
        $endTime = $startTime->copy()->addHours($duration);

        // Check if the space is available for this time period
        if (!$space->isAvailableForPeriod($startTime, $endTime)) {
            return back()->withErrors(['time' => 'The selected time slot is not available.']);
        }

        // Calculate total price
        $totalPrice = $space->price_per_hour * $duration;

        // Create the booking
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'space_id' => $space->id,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'duration_hours' => $duration,
            'total_price' => $totalPrice,
            'status' => 'confirmed', // Auto-confirm for now
            'notes' => $validated['notes'],
        ]);

        // Load relationships for email
        $booking->load(['space.features', 'user']);

        // Send confirmation email
        try {
            Mail::to($booking->user->email)->send(new BookingConfirmation($booking));
        } catch (\Exception $e) {
            // Log the error but don't fail the booking
            Log::error('Failed to send booking confirmation email: ' . $e->getMessage());
        }

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Booking created successfully! A confirmation email has been sent.');
    }

    /**
     * Display the specified booking
     */
    public function show(Booking $booking): View
    {
        // Ensure user can only view their own bookings (or admin can view all)
        if ($booking->user_id !== Auth::id() && !Auth::user()->hasRole('admin')) {
            abort(403);
        }

        $booking->load('space', 'user');
        return view('bookings.show', compact('booking'));
    }

    /**
     * Show the form for editing the specified booking
     */
    public function edit(Booking $booking): View
    {
        // Ensure user can only edit their own bookings
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'You can only edit your own bookings.');
        }

        $booking->load(['space.features', 'user']);

        return view('bookings.edit', compact('booking'));
    }

    /**
     * Cancel a booking
     */
    public function cancel(Booking $booking): RedirectResponse
    {
        // Ensure user can only cancel their own bookings
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        // Can't cancel past bookings
        if ($booking->start_time->isPast()) {
            return back()->withErrors(['booking' => 'Cannot cancel past bookings.']);
        }

        // Can't cancel already cancelled bookings
        if ($booking->status === 'cancelled') {
            return back()->withErrors(['booking' => 'This booking is already cancelled.']);
        }

        $booking->update(['status' => 'cancelled']);

        // Load relationships for email
        $booking->load(['space.features', 'user']);

        // Send cancellation email
        try {
            Mail::to($booking->user->email)->send(new BookingCancellation($booking));
        } catch (\Exception $e) {
            // Log the error but don't fail the cancellation
            Log::error('Failed to send booking cancellation email: ' . $e->getMessage());
        }

        return redirect()->route('bookings.index')
            ->with('success', 'Booking cancelled successfully. A confirmation email has been sent.');
    }
}

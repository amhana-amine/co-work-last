<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Booking Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Booking Status -->
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                                Booking #{{ $booking->id }}
                            </h3>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                @if($booking->status === 'confirmed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                @elseif($booking->status === 'cancelled') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                @else bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200 @endif">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>
                        
                        @if($booking->status !== 'cancelled' && $booking->start_time->isFuture() && $booking->user_id === auth()->id())
                            <form action="{{ route('bookings.cancel', $booking) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    Cancel Booking
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Space Information -->
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Space Details</h4>
                            
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-4">
                                @if($booking->space->cover_image)
                                    <img src="{{ asset('storage/' . $booking->space->cover_image) }}" 
                                         alt="{{ $booking->space->title }}" 
                                         class="w-full h-32 object-cover rounded-lg mb-3">
                                @else
                                    <div class="w-full h-32 bg-gradient-to-r from-blue-400 to-purple-500 flex items-center justify-center rounded-lg mb-3">
                                        <span class="text-white text-lg font-semibold">{{ $booking->space->title }}</span>
                                    </div>
                                @endif
                                
                                <h5 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">
                                    {{ $booking->space->title }}
                                </h5>
                                
                                <div class="flex items-center space-x-4 text-sm text-gray-600 dark:text-gray-400">
                                    <span>{{ ucfirst($booking->space->type) }}</span>
                                    <span>Capacity: {{ $booking->space->capacity }}</span>
                                    <span>${{ $booking->space->price_per_hour }}/hour</span>
                                </div>
                            </div>

                            <a href="{{ route('spaces.show', $booking->space) }}" 
                               class="inline-flex items-center px-3 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                View Space Details
                            </a>
                        </div>

                        <!-- Booking Information -->
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Booking Information</h4>
                            
                            <dl class="space-y-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Date</dt>
                                    <dd class="text-lg text-gray-900 dark:text-gray-100">
                                        {{ $booking->start_time->format('l, F d, Y') }}
                                    </dd>
                                </div>
                                
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Time</dt>
                                    <dd class="text-lg text-gray-900 dark:text-gray-100">
                                        {{ $booking->start_time->format('g:i A') }} - {{ $booking->end_time->format('g:i A') }}
                                    </dd>
                                </div>
                                
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Duration</dt>
                                    <dd class="text-lg text-gray-900 dark:text-gray-100">
                                        {{ $booking->duration_hours }} {{ Str::plural('hour', $booking->duration_hours) }}
                                    </dd>
                                </div>
                                
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Price</dt>
                                    <dd class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                                        ${{ $booking->total_price }}
                                    </dd>
                                </div>
                                
                                @if($booking->notes)
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Notes</dt>
                                        <dd class="text-sm text-gray-900 dark:text-gray-100 bg-gray-50 dark:bg-gray-700 p-3 rounded">
                                            {{ $booking->notes }}
                                        </dd>
                                    </div>
                                @endif
                                
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Booked By</dt>
                                    <dd class="text-sm text-gray-900 dark:text-gray-100">
                                        {{ $booking->user->name }} ({{ $booking->user->email }})
                                    </dd>
                                </div>
                                
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Booking Date</dt>
                                    <dd class="text-sm text-gray-900 dark:text-gray-100">
                                        {{ $booking->created_at->format('M d, Y g:i A') }}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <!-- Booking Status Information -->
                    @if($booking->status === 'confirmed')
                        <div class="mt-8 p-4 bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-700 rounded-lg">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-green-800 dark:text-green-200">
                                        Booking Confirmed
                                    </h3>
                                    <div class="mt-1 text-sm text-green-700 dark:text-green-300">
                                        Your booking has been confirmed. You will receive an email confirmation shortly.
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($booking->status === 'cancelled')
                        <div class="mt-8 p-4 bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-700 rounded-lg">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800 dark:text-red-200">
                                        Booking Cancelled
                                    </h3>
                                    <div class="mt-1 text-sm text-red-700 dark:text-red-300">
                                        This booking has been cancelled.
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Back Button -->
                    <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('bookings.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                            ← Back to My Bookings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

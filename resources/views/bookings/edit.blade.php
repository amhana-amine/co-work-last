<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Booking') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">
                            Edit Booking #{{ $booking->id }}
                        </h3>
                        <p class="text-gray-600 dark:text-gray-400">
                            Modify your booking details for {{ $booking->space->title }}
                        </p>
                    </div>

                    @if($booking->start_time->isPast())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                            <strong>Notice:</strong> This booking has already started and cannot be modified.
                        </div>
                        
                        <div class="flex justify-center">
                            <a href="{{ route('bookings.show', $booking) }}" 
                               class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                View Booking Details
                            </a>
                        </div>
                    @elseif($booking->status === 'cancelled')
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                            <strong>Notice:</strong> This booking has been cancelled and cannot be modified.
                        </div>
                        
                        <div class="flex justify-center">
                            <a href="{{ route('bookings.show', $booking) }}" 
                               class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                View Booking Details
                            </a>
                        </div>
                    @else
                        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-yellow-800">
                                        Booking Modification Not Available
                                    </h3>
                                    <div class="mt-1 text-sm text-yellow-700">
                                        <p>Currently, booking modifications are not supported through the web interface. To modify your booking, please:</p>
                                        <ul class="list-disc list-inside mt-2 space-y-1">
                                            <li>Cancel this booking if needed</li>
                                            <li>Create a new booking with your preferred details</li>
                                            <li>Contact support for assistance</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Booking Details Display -->
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6 mb-6">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Current Booking Details</h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h5 class="font-medium text-gray-900 dark:text-gray-100 mb-3">Space Information</h5>
                                    <dl class="space-y-2">
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Space</dt>
                                            <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $booking->space->title }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Type</dt>
                                            <dd class="text-sm text-gray-900 dark:text-gray-100">{{ ucfirst($booking->space->type) }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Capacity</dt>
                                            <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $booking->space->capacity }} people</dd>
                                        </div>
                                    </dl>
                                </div>
                                
                                <div>
                                    <h5 class="font-medium text-gray-900 dark:text-gray-100 mb-3">Booking Information</h5>
                                    <dl class="space-y-2">
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Date</dt>
                                            <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $booking->start_time->format('l, F d, Y') }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Time</dt>
                                            <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $booking->start_time->format('g:i A') }} - {{ $booking->end_time->format('g:i A') }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Duration</dt>
                                            <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $booking->duration_hours }} {{ Str::plural('hour', $booking->duration_hours) }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Price</dt>
                                            <dd class="text-lg font-bold text-blue-600 dark:text-blue-400">${{ $booking->total_price }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                                            <dd>
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                                    @if($booking->status === 'confirmed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                                    @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                                    @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 @endif">
                                                    {{ ucfirst($booking->status) }}
                                                </span>
                                            </dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>
                            
                            @if($booking->notes)
                                <div class="mt-4">
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Notes</dt>
                                    <dd class="text-sm text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-800 p-3 rounded border">
                                        {{ $booking->notes }}
                                    </dd>
                                </div>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 justify-between">
                            <div class="flex gap-4">
                                <a href="{{ route('bookings.index') }}" 
                                   class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    ← Back to Bookings
                                </a>
                                
                                <a href="{{ route('bookings.show', $booking) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    View Details
                                </a>
                            </div>
                            
                            @if($booking->status !== 'cancelled' && $booking->start_time->isFuture())
                                <form action="{{ route('bookings.cancel', $booking) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Are you sure you want to cancel this booking?')"
                                      class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                        Cancel Booking
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

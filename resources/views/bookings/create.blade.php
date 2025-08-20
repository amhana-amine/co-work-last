<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Book Space: ') . $space->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Space Information -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        @if($space->cover_image)
                            <img src="{{ asset('storage/' . $space->cover_image) }}" 
                                 alt="{{ $space->title }}" 
                                 class="w-full h-48 object-cover rounded-lg mb-4">
                        @else
                            <div class="w-full h-48 bg-gradient-to-r from-blue-400 to-purple-500 flex items-center justify-center rounded-lg mb-4">
                                <span class="text-white text-xl font-semibold">{{ $space->title }}</span>
                            </div>
                        @endif

                        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                            {{ $space->title }}
                        </h3>
                        
                        <div class="flex items-center space-x-4 mb-4">
                            <span class="text-lg font-bold text-blue-600 dark:text-blue-400">
                                ${{ $space->price_per_hour }}/hour
                            </span>
                            <span class="text-sm text-gray-600 dark:text-gray-400">
                                Capacity: {{ $space->capacity }} people
                            </span>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                {{ ucfirst($space->type) }}
                            </span>
                        </div>

                        <p class="text-gray-700 dark:text-gray-300 mb-4">
                            {{ $space->description }}
                        </p>

                        <!-- Features -->
                        @if($space->features->count() > 0)
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Features</h4>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($space->features as $feature)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                            {{ $feature->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Booking Form -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Book This Space</h3>
                        
                        <form method="POST" action="{{ route('bookings.store') }}" class="space-y-6">
                            @csrf
                            <input type="hidden" name="space_id" value="{{ $space->id }}">

                            <!-- Date Selection -->
                            <div>
                                <x-input-label for="date" :value="__('Select Date')" />
                                <input type="date" 
                                       id="date" 
                                       name="date" 
                                       value="{{ old('date', now()->format('Y-m-d')) }}"
                                       min="{{ now()->format('Y-m-d') }}"
                                       max="{{ now()->addMonths(3)->format('Y-m-d') }}"
                                       class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" 
                                       required>
                                <x-input-error class="mt-2" :messages="$errors->get('date')" />
                            </div>

                            <!-- Time Slots -->
                            <div>
                                <x-input-label for="start_time" :value="__('Available Time Slots')" />
                                <div id="time-slots" class="mt-2 grid grid-cols-2 gap-2">
                                    <p class="col-span-2 text-sm text-gray-600 dark:text-gray-400">
                                        Please select a date to see available time slots.
                                    </p>
                                </div>
                                <input type="hidden" id="start_time" name="start_time" value="{{ old('start_time') }}">
                                <x-input-error class="mt-2" :messages="$errors->get('start_time')" />
                            </div>

                            <!-- Duration -->
                            <div>
                                <x-input-label for="duration" :value="__('Duration (hours)')" />
                                <select id="duration" 
                                        name="duration" 
                                        class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" 
                                        required>
                                    <option value="">Select Duration</option>
                                    @for($i = 1; $i <= 8; $i++)
                                        <option value="{{ $i }}" {{ old('duration') == $i ? 'selected' : '' }}>
                                            {{ $i }} {{ Str::plural('hour', $i) }}
                                        </option>
                                    @endfor
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('duration')" />
                            </div>

                            <!-- Price Calculation -->
                            <div id="price-calculation" class="hidden">
                                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">Total Price:</span>
                                        <span id="total-price" class="text-lg font-bold text-blue-600 dark:text-blue-400">$0.00</span>
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                                        <span id="price-breakdown"></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Notes -->
                            <div>
                                <x-input-label for="notes" :value="__('Notes (Optional)')" />
                                <textarea id="notes" 
                                          name="notes" 
                                          rows="3" 
                                          class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" 
                                          placeholder="Any special requirements or notes...">{{ old('notes') }}</textarea>
                                <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                            </div>

                            <div class="flex items-center justify-between">
                                <a href="{{ route('spaces.show', $space) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    Cancel
                                </a>
                                <x-primary-button id="submit-booking" disabled>
                                    {{ __('Book Space') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const spaceId = {{ $space->id }};
        const pricePerHour = {{ $space->price_per_hour }};
        
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('date');
            const timeSlotsContainer = document.getElementById('time-slots');
            const startTimeInput = document.getElementById('start_time');
            const durationSelect = document.getElementById('duration');
            const priceCalculation = document.getElementById('price-calculation');
            const totalPriceSpan = document.getElementById('total-price');
            const priceBreakdown = document.getElementById('price-breakdown');
            const submitButton = document.getElementById('submit-booking');

            // Load time slots when date changes
            dateInput.addEventListener('change', loadTimeSlots);
            
            // Calculate price when duration changes
            durationSelect.addEventListener('change', calculatePrice);

            // Load initial time slots if date is set
            if (dateInput.value) {
                loadTimeSlots();
            }

            function loadTimeSlots() {
                const date = dateInput.value;
                if (!date) return;

                timeSlotsContainer.innerHTML = '<p class="col-span-2 text-sm text-gray-600 dark:text-gray-400">Loading available time slots...</p>';

                fetch(`/bookings/available-slots/${spaceId}?date=${date}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.slots && data.slots.length > 0) {
                            timeSlotsContainer.innerHTML = '';
                            data.slots.forEach(slot => {
                                const button = document.createElement('button');
                                button.type = 'button';
                                button.className = `p-2 text-sm rounded border ${slot.available 
                                    ? 'border-gray-300 hover:border-blue-500 hover:bg-blue-50 dark:border-gray-600 dark:hover:border-blue-400 dark:hover:bg-blue-900' 
                                    : 'border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed dark:border-gray-700 dark:bg-gray-800 dark:text-gray-600'}`;
                                button.textContent = slot.label;
                                button.disabled = !slot.available;
                                
                                if (slot.available) {
                                    button.addEventListener('click', () => selectTimeSlot(slot.start, button));
                                }
                                
                                timeSlotsContainer.appendChild(button);
                            });
                        } else {
                            timeSlotsContainer.innerHTML = '<p class="col-span-2 text-sm text-gray-600 dark:text-gray-400">No available time slots for this date.</p>';
                        }
                    })
                    .catch(error => {
                        console.error('Error loading time slots:', error);
                        timeSlotsContainer.innerHTML = '<p class="col-span-2 text-sm text-red-600">Error loading time slots. Please try again.</p>';
                    });
            }

            function selectTimeSlot(startTime, button) {
                // Remove selection from other buttons
                timeSlotsContainer.querySelectorAll('button').forEach(btn => {
                    btn.classList.remove('bg-blue-500', 'text-white', 'border-blue-500');
                });
                
                // Add selection to clicked button
                button.classList.add('bg-blue-500', 'text-white', 'border-blue-500');
                
                // Set the start time
                startTimeInput.value = startTime;
                
                // Calculate price if duration is selected
                calculatePrice();
            }

            function calculatePrice() {
                const duration = parseInt(durationSelect.value);
                const startTime = startTimeInput.value;
                
                if (duration && startTime) {
                    const totalPrice = pricePerHour * duration;
                    totalPriceSpan.textContent = `$${totalPrice.toFixed(2)}`;
                    priceBreakdown.textContent = `${duration} hour${duration > 1 ? 's' : ''} × $${pricePerHour}/hour`;
                    priceCalculation.classList.remove('hidden');
                    submitButton.disabled = false;
                } else {
                    priceCalculation.classList.add('hidden');
                    submitButton.disabled = true;
                }
            }
        });
    </script>
    @endpush
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Browse Spaces') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('spaces.index') }}" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <!-- Title Filter -->
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Title</label>
                                <input type="text" 
                                       name="title" 
                                       id="title" 
                                       value="{{ request('title') }}"
                                       placeholder="Search by title..."
                                       class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            </div>

                            <!-- Price Range -->
                            <div>
                                <label for="min_price" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Min Price/Hour</label>
                                <input type="number" 
                                       name="min_price" 
                                       id="min_price" 
                                       value="{{ request('min_price') }}"
                                       placeholder="0"
                                       min="0"
                                       step="0.01"
                                       class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            </div>

                            <div>
                                <label for="max_price" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Max Price/Hour</label>
                                <input type="number" 
                                       name="max_price" 
                                       id="max_price" 
                                       value="{{ request('max_price') }}"
                                       placeholder="1000"
                                       min="0"
                                       step="0.01"
                                       class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            </div>

                            <!-- Capacity -->
                            <div>
                                <label for="capacity" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Min Capacity</label>
                                <input type="number" 
                                       name="capacity" 
                                       id="capacity" 
                                       value="{{ request('capacity') }}"
                                       placeholder="1"
                                       min="1"
                                       class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Type Filter -->
                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Type</label>
                                <select name="type" 
                                        id="type"
                                        class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="">All Types</option>
                                    @foreach($types as $type)
                                        <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                                            {{ ucfirst($type) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Features Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Features</label>
                                <div class="mt-1 grid grid-cols-1 gap-2 max-h-40 overflow-y-auto">
                                    @foreach($features as $feature)
                                        <label class="inline-flex items-center p-2 bg-gray-50 dark:bg-gray-700 rounded hover:bg-gray-100 dark:hover:bg-gray-600 cursor-pointer">
                                            <input type="checkbox"
                                                   name="features[]"
                                                   value="{{ $feature->id }}"
                                                   {{ in_array($feature->id, request('features', [])) ? 'checked' : '' }}
                                                   class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:bg-gray-900 dark:border-gray-700">
                                            <span class="ml-2 text-sm">
                                                @switch($feature->icon)
                                                    @case('wifi') 📶 @break
                                                    @case('coffee') ☕ @break
                                                    @case('projector') 📽️ @break
                                                    @case('parking') 🚗 @break
                                                    @case('printer') 🖨️ @break
                                                    @case('phone') 📞 @break
                                                    @case('whiteboard') 📋 @break
                                                    @case('snowflake') ❄️ @break
                                                    @case('sun') ☀️ @break
                                                    @case('speaker') 🔊 @break
                                                    @case('star') ⭐ @break
                                                    @case('shield') 🛡️ @break
                                                    @case('clock') 🕐 @break
                                                    @case('camera') 📷 @break
                                                    @case('kitchen') 🍽️ @break
                                                    @case('tv') 📺 @break
                                                    @case('microphone') 🎤 @break
                                                    @case('computer') 💻 @break
                                                    @case('chair') 🪑 @break
                                                    @case('plant') 🌱 @break
                                                    @default ⭐
                                                @endswitch
                                            </span>
                                            <span class="ml-1 text-sm text-gray-700 dark:text-gray-300">{{ $feature->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-between">
                            <a href="{{ route('spaces.index') }}" 
                               class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                Clear Filters
                            </a>
                            <button type="submit" 
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                Apply Filters
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Results -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            {{ $spaces->total() }} Spaces Found
                        </h3>
                    </div>

                    @if($spaces->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($spaces as $space)
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg overflow-hidden shadow-md hover:shadow-lg transition-shadow duration-300">
                                    @if($space->cover_image)
                                        <img src="{{ asset('storage/' . $space->cover_image) }}" 
                                             alt="{{ $space->title }}" 
                                             class="w-full h-48 object-cover">
                                    @else
                                        <div class="w-full h-48 bg-gradient-to-r from-blue-400 to-purple-500 flex items-center justify-center">
                                            <span class="text-white text-lg font-semibold">{{ $space->title }}</span>
                                        </div>
                                    @endif
                                    
                                    <div class="p-4">
                                        <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">
                                            {{ $space->title }}
                                        </h4>
                                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-3 line-clamp-2">
                                            {{ Str::limit($space->description, 100) }}
                                        </p>
                                        
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="text-lg font-bold text-blue-600 dark:text-blue-400">
                                                ${{ $space->price_per_hour }}/hour
                                            </span>
                                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                                Capacity: {{ $space->capacity }}
                                            </span>
                                        </div>
                                        
                                        <div class="flex flex-wrap gap-1 mb-3">
                                            @foreach($space->features->take(4) as $feature)
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                    <span class="mr-1">
                                                        @switch($feature->icon)
                                                            @case('wifi') 📶 @break
                                                            @case('coffee') ☕ @break
                                                            @case('projector') 📽️ @break
                                                            @case('parking') 🚗 @break
                                                            @case('printer') 🖨️ @break
                                                            @case('phone') 📞 @break
                                                            @case('whiteboard') 📋 @break
                                                            @case('snowflake') ❄️ @break
                                                            @case('sun') ☀️ @break
                                                            @case('speaker') 🔊 @break
                                                            @case('star') ⭐ @break
                                                            @case('shield') 🛡️ @break
                                                            @case('clock') 🕐 @break
                                                            @case('camera') 📷 @break
                                                            @case('kitchen') 🍽️ @break
                                                            @case('tv') 📺 @break
                                                            @case('microphone') 🎤 @break
                                                            @case('computer') 💻 @break
                                                            @case('chair') 🪑 @break
                                                            @case('plant') 🌱 @break
                                                            @default ⭐
                                                        @endswitch
                                                    </span>
                                                    {{ $feature->name }}
                                                </span>
                                            @endforeach
                                            @if($space->features->count() > 4)
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200">
                                                    +{{ $space->features->count() - 4 }} more
                                                </span>
                                            @endif
                                        </div>
                                        
                                        <a href="{{ route('spaces.show', $space) }}" 
                                           class="w-full inline-flex justify-center items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $spaces->withQueryString()->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="text-gray-400 text-6xl mb-4">🏢</div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">No spaces found</h3>
                            <p class="text-gray-600 dark:text-gray-400">Try adjusting your filters to find more spaces.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

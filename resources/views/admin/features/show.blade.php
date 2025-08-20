<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Feature Details: ') . $feature->name }}
            </h2>
            <div class="flex space-x-3">
                <a href="{{ route('admin.features.edit', $feature) }}" 
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    Edit Feature
                </a>
                <a href="{{ route('admin.features.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    Back to Features
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Feature Information -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-start space-x-6">
                        <div class="flex-shrink-0">
                            <span class="text-6xl">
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
                        </div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-2">
                                {{ $feature->name }}
                            </h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">
                                {{ $feature->description }}
                            </p>
                            <div class="flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400">
                                <span>Created: {{ $feature->created_at->format('M d, Y') }}</span>
                                @if($feature->updated_at != $feature->created_at)
                                    <span>•</span>
                                    <span>Updated: {{ $feature->updated_at->format('M d, Y') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Usage Statistics -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                        Usage Statistics
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-blue-50 dark:bg-blue-900 p-4 rounded-lg">
                            <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                                {{ $feature->spaces_count }}
                            </div>
                            <div class="text-sm text-blue-700 dark:text-blue-300">
                                {{ Str::plural('Space', $feature->spaces_count) }} Using This Feature
                            </div>
                        </div>
                        <div class="bg-green-50 dark:bg-green-900 p-4 rounded-lg">
                            <div class="text-2xl font-bold text-green-600 dark:text-green-400">
                                {{ $feature->spaces()->where('is_available', true)->count() }}
                            </div>
                            <div class="text-sm text-green-700 dark:text-green-300">
                                Available Spaces
                            </div>
                        </div>
                        <div class="bg-purple-50 dark:bg-purple-900 p-4 rounded-lg">
                            <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                                {{ $feature->spaces()->sum('capacity') }}
                            </div>
                            <div class="text-sm text-purple-700 dark:text-purple-300">
                                Total Capacity
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Spaces Using This Feature -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                        Spaces Using This Feature
                    </h4>
                    
                    @if($spaces->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($spaces as $space)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                                    @if($space->cover_image)
                                        <img src="{{ asset('storage/' . $space->cover_image) }}" 
                                             alt="{{ $space->title }}" 
                                             class="w-full h-32 object-cover rounded-lg mb-3">
                                    @else
                                        <div class="w-full h-32 bg-gray-200 dark:bg-gray-700 rounded-lg mb-3 flex items-center justify-center">
                                            <span class="text-4xl">🏢</span>
                                        </div>
                                    @endif
                                    
                                    <h5 class="font-semibold text-gray-900 dark:text-gray-100 mb-1">
                                        {{ $space->title }}
                                    </h5>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                        {{ Str::limit($space->description, 60) }}
                                    </p>
                                    
                                    <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                                        <span>{{ ucfirst($space->type) }}</span>
                                        <span>{{ $space->capacity }} people</span>
                                        <span>${{ $space->price_per_hour }}/hr</span>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <a href="{{ route('admin.spaces.show', $space) }}" 
                                           class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">
                                            View Space →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($spaces->hasPages())
                            <div class="mt-6">
                                {{ $spaces->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-8">
                            <div class="text-4xl mb-3">🏢</div>
                            <p class="text-gray-600 dark:text-gray-400">
                                No spaces are currently using this feature.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

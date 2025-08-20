<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $space->title }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('admin.spaces.edit', $space) }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    Edit Space
                </a>
                <a href="{{ route('spaces.show', $space) }}" 
                   class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    View Public Page
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Space Image -->
                    <div class="mb-6">
                        @if($space->cover_image)
                            <img src="{{ asset('storage/' . $space->cover_image) }}" 
                                 alt="{{ $space->title }}" 
                                 class="w-full h-64 md:h-96 object-cover rounded-lg">
                        @else
                            <div class="w-full h-64 md:h-96 bg-gradient-to-r from-blue-400 to-purple-500 flex items-center justify-center rounded-lg">
                                <span class="text-white text-2xl font-semibold">{{ $space->title }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Space Details -->
                        <div class="lg:col-span-2">
                            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4">
                                {{ $space->title }}
                            </h1>
                            
                            <div class="flex items-center space-x-4 mb-6">
                                <span class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                                    ${{ $space->price_per_hour }}/hour
                                </span>
                                <span class="text-lg text-gray-600 dark:text-gray-400">
                                    Capacity: {{ $space->capacity }} {{ Str::plural('person', $space->capacity) }}
                                </span>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                    {{ ucfirst($space->type) }}
                                </span>
                                @if($space->is_available)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                        Available
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                        Unavailable
                                    </span>
                                @endif
                            </div>

                            <div class="prose dark:prose-invert max-w-none mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">Description</h3>
                                <p class="text-gray-700 dark:text-gray-300">{{ $space->description }}</p>
                            </div>

                            <!-- Features -->
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">Features</h3>
                                @if($space->features->count() > 0)
                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                        @foreach($space->features as $feature)
                                            <div class="flex items-center space-x-2 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                                <span class="text-lg">
                                                    @switch($feature->icon)
                                                        @case('wifi')
                                                            📶
                                                            @break
                                                        @case('coffee')
                                                            ☕
                                                            @break
                                                        @case('projector')
                                                            📽️
                                                            @break
                                                        @case('parking')
                                                            🚗
                                                            @break
                                                        @case('printer')
                                                            🖨️
                                                            @break
                                                        @case('phone')
                                                            📞
                                                            @break
                                                        @case('whiteboard')
                                                            📋
                                                            @break
                                                        @case('snowflake')
                                                            ❄️
                                                            @break
                                                        @case('sun')
                                                            ☀️
                                                            @break
                                                        @case('speaker')
                                                            🔊
                                                            @break
                                                        @default
                                                            ⭐
                                                    @endswitch
                                                </span>
                                                <div>
                                                    <div class="font-medium text-gray-900 dark:text-gray-100">{{ $feature->name }}</div>
                                                    @if($feature->description)
                                                        <div class="text-xs text-gray-600 dark:text-gray-400">{{ $feature->description }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-gray-600 dark:text-gray-400">No features assigned to this space.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Admin Panel -->
                        <div class="lg:col-span-1">
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6 sticky top-6">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Admin Actions</h3>
                                
                                <div class="space-y-3">
                                    <a href="{{ route('admin.spaces.edit', $space) }}" 
                                       class="w-full inline-flex justify-center items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                        Edit Space
                                    </a>
                                    
                                    <a href="{{ route('spaces.show', $space) }}" 
                                       class="w-full inline-flex justify-center items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                        View Public Page
                                    </a>
                                    
                                    <form action="{{ route('admin.spaces.destroy', $space) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Are you sure you want to delete this space? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="w-full inline-flex justify-center items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                            Delete Space
                                        </button>
                                    </form>
                                </div>

                                <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-600">
                                    <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Space Statistics</h4>
                                    <div class="text-sm text-gray-600 dark:text-gray-400">
                                        <p>Created: {{ $space->created_at->format('M d, Y') }}</p>
                                        <p>Last Updated: {{ $space->updated_at->format('M d, Y') }}</p>
                                        <p>Features: {{ $space->features->count() }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Back Button -->
                    <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('admin.spaces.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                            ← Back to Spaces
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

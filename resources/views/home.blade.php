<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Welcome to CoWork Space') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Hero Section -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="text-center">
                        <h1 class="text-4xl font-bold mb-4">Find Your Perfect Workspace</h1>
                        <p class="text-lg text-gray-600 dark:text-gray-400 mb-6">
                            Discover premium co-working spaces designed for productivity and collaboration
                        </p>
                        <a href="{{ route('spaces.index') }}" 
                           class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                            Browse All Spaces
                        </a>
                    </div>
                </div>
            </div>

            <!-- Featured Spaces -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Featured Spaces</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($featuredSpaces as $space)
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
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">
                                        {{ $space->title }}
                                    </h3>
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
                                        @foreach($space->features->take(3) as $feature)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                {{ $feature->name }}
                                            </span>
                                        @endforeach
                                        @if($space->features->count() > 3)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200">
                                                +{{ $space->features->count() - 3 }} more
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
                </div>
            </div>

            <!-- Features Section -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">Available Features</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($features as $feature)
                            <div class="text-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div class="text-2xl mb-2">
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
                                        @default
                                            ⭐
                                    @endswitch
                                </div>
                                <h3 class="font-semibold text-gray-900 dark:text-gray-100">{{ $feature->name }}</h3>
                                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">{{ $feature->description }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create New Space') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.spaces.store') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <!-- Title -->
                        <div>
                            <x-input-label for="title" :value="__('Title')" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('title')" />
                        </div>

                        <!-- Description -->
                        <div>
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" 
                                      name="description" 
                                      rows="4" 
                                      class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" 
                                      required>{{ old('description') }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Price per Hour -->
                            <div>
                                <x-input-label for="price_per_hour" :value="__('Price per Hour ($)')" />
                                <x-text-input id="price_per_hour" name="price_per_hour" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('price_per_hour')" required />
                                <x-input-error class="mt-2" :messages="$errors->get('price_per_hour')" />
                            </div>

                            <!-- Capacity -->
                            <div>
                                <x-input-label for="capacity" :value="__('Capacity (people)')" />
                                <x-text-input id="capacity" name="capacity" type="number" min="1" class="mt-1 block w-full" :value="old('capacity')" required />
                                <x-input-error class="mt-2" :messages="$errors->get('capacity')" />
                            </div>

                            <!-- Type -->
                            <div>
                                <x-input-label for="type" :value="__('Type')" />
                                <select id="type" name="type" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
                                    <option value="">Select Type</option>
                                    <option value="meeting room" {{ old('type') == 'meeting room' ? 'selected' : '' }}>Meeting Room</option>
                                    <option value="workspace" {{ old('type') == 'workspace' ? 'selected' : '' }}>Workspace</option>
                                    <option value="office" {{ old('type') == 'office' ? 'selected' : '' }}>Office</option>
                                    <option value="desk" {{ old('type') == 'desk' ? 'selected' : '' }}>Desk</option>
                                    <option value="conference hall" {{ old('type') == 'conference hall' ? 'selected' : '' }}>Conference Hall</option>
                                    <option value="study room" {{ old('type') == 'study room' ? 'selected' : '' }}>Study Room</option>
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('type')" />
                            </div>
                        </div>

                        <!-- Cover Image -->
                        <div>
                            <x-input-label for="cover_image" :value="__('Cover Image')" />
                            <input id="cover_image" 
                                   name="cover_image" 
                                   type="file" 
                                   class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                   accept="image/*" />
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Upload a cover image for the space (max 10MB)</p>
                            <x-input-error class="mt-2" :messages="$errors->get('cover_image')" />
                        </div>

                        <!-- Features -->
                        <div>
                            <x-input-label :value="__('Features')" />
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Select the features available in this space</p>
                            <div class="mt-3 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                @foreach($features as $feature)
                                    <label class="relative flex items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 cursor-pointer transition-colors">
                                        <input type="checkbox"
                                               name="features[]"
                                               value="{{ $feature->id }}"
                                               {{ in_array($feature->id, old('features', [])) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:bg-gray-900 dark:border-gray-700">
                                        <span class="ml-3 text-lg">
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
                                        <div class="ml-2">
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $feature->name }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ Str::limit($feature->description, 40) }}</div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            <x-input-error class="mt-2" :messages="$errors->get('features')" />
                        </div>

                        <!-- Availability -->
                        <div>
                            <label class="inline-flex items-center">
                                <input type="checkbox" 
                                       name="is_available" 
                                       value="1"
                                       {{ old('is_available', true) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:bg-gray-900 dark:border-gray-700">
                                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Space is available for booking</span>
                            </label>
                        </div>

                        <div class="flex items-center justify-between">
                            <a href="{{ route('admin.spaces.index') }}" 
                               class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                Cancel
                            </a>
                            <x-primary-button>
                                {{ __('Create Space') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

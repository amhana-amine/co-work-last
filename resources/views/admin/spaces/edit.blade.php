<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Space: {{ $space->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.spaces.update', $space) }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div>
                            <x-input-label for="title" :value="__('Space Title')" />
                            <x-text-input id="title" 
                                          name="title" 
                                          type="text" 
                                          class="mt-1 block w-full" 
                                          :value="old('title', $space->title)" 
                                          required 
                                          autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('title')" />
                        </div>

                        <!-- Description -->
                        <div>
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" 
                                      name="description" 
                                      rows="4" 
                                      class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" 
                                      required>{{ old('description', $space->description) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Price per Hour -->
                            <div>
                                <x-input-label for="price_per_hour" :value="__('Price per Hour ($)')" />
                                <x-text-input id="price_per_hour" 
                                              name="price_per_hour" 
                                              type="number" 
                                              step="0.01" 
                                              min="0" 
                                              class="mt-1 block w-full" 
                                              :value="old('price_per_hour', $space->price_per_hour)" 
                                              required />
                                <x-input-error class="mt-2" :messages="$errors->get('price_per_hour')" />
                            </div>

                            <!-- Capacity -->
                            <div>
                                <x-input-label for="capacity" :value="__('Capacity (people)')" />
                                <x-text-input id="capacity" 
                                              name="capacity" 
                                              type="number" 
                                              min="1" 
                                              class="mt-1 block w-full" 
                                              :value="old('capacity', $space->capacity)" 
                                              required />
                                <x-input-error class="mt-2" :messages="$errors->get('capacity')" />
                            </div>
                        </div>

                        <!-- Type -->
                        <div>
                            <x-input-label for="type" :value="__('Space Type')" />
                            <select id="type" 
                                    name="type" 
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" 
                                    required>
                                <option value="">Select a type</option>
                                <option value="meeting room" {{ old('type', $space->type) === 'meeting room' ? 'selected' : '' }}>Meeting Room</option>
                                <option value="workspace" {{ old('type', $space->type) === 'workspace' ? 'selected' : '' }}>Workspace</option>
                                <option value="office" {{ old('type', $space->type) === 'office' ? 'selected' : '' }}>Office</option>
                                <option value="desk" {{ old('type', $space->type) === 'desk' ? 'selected' : '' }}>Desk</option>
                                <option value="conference hall" {{ old('type', $space->type) === 'conference hall' ? 'selected' : '' }}>Conference Hall</option>
                                <option value="study room" {{ old('type', $space->type) === 'study room' ? 'selected' : '' }}>Study Room</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('type')" />
                        </div>

                        <!-- Current Cover Image -->
                        @if($space->cover_image)
                            <div>
                                <x-input-label :value="__('Current Cover Image')" />
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $space->cover_image) }}" 
                                         alt="{{ $space->title }}" 
                                         class="w-32 h-24 object-cover rounded-lg border border-gray-300 dark:border-gray-600">
                                </div>
                            </div>
                        @endif

                        <!-- Cover Image -->
                        <div>
                            <x-input-label for="cover_image" :value="__('Cover Image (optional)')" />
                            <input id="cover_image" 
                                   name="cover_image" 
                                   type="file" 
                                   accept="image/*" 
                                   class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-900 dark:file:text-blue-300" />
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                Upload a new image to replace the current one. Leave empty to keep the current image.
                            </p>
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
                                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:focus:ring-indigo-600"
                                               {{ in_array($feature->id, old('features', $space->features->pluck('id')->toArray())) ? 'checked' : '' }}>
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
                            <label class="flex items-center">
                                <input type="checkbox" 
                                       name="is_available" 
                                       value="1" 
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:focus:ring-indigo-600"
                                       {{ old('is_available', $space->is_available) ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                                    Space is available for booking
                                </span>
                            </label>
                            <x-input-error class="mt-2" :messages="$errors->get('is_available')" />
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                            <a href="{{ route('admin.spaces.index') }}" 
                               class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                Cancel
                            </a>

                            <div class="flex space-x-3">
                                <a href="{{ route('admin.spaces.show', $space) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    View Space
                                </a>

                                <x-primary-button>
                                    Update Space
                                </x-primary-button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create New Feature') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.features.store') }}" class="space-y-6">
                        @csrf

                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('Feature Name')" />
                            <x-text-input id="name" 
                                          name="name" 
                                          type="text" 
                                          class="mt-1 block w-full" 
                                          :value="old('name')" 
                                          required 
                                          autofocus 
                                          placeholder="e.g., WiFi, Air Conditioning, Projector" />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <!-- Description -->
                        <div>
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" 
                                      name="description" 
                                      rows="3" 
                                      class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" 
                                      required
                                      placeholder="Describe what this feature provides...">{{ old('description') }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>

                        <!-- Icon -->
                        <div>
                            <x-input-label for="icon" :value="__('Icon')" />
                            <select id="icon" 
                                    name="icon" 
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" 
                                    required>
                                <option value="">Select an icon</option>
                                @foreach($availableIcons as $iconKey => $iconLabel)
                                    <option value="{{ $iconKey }}" {{ old('icon') === $iconKey ? 'selected' : '' }}>
                                        {{ $iconLabel }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                Choose an icon that best represents this feature
                            </p>
                            <x-input-error class="mt-2" :messages="$errors->get('icon')" />
                        </div>

                        <!-- Preview -->
                        <div id="feature-preview" class="hidden">
                            <x-input-label :value="__('Preview')" />
                            <div class="mt-2 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg border">
                                <div class="flex items-center space-x-3">
                                    <span id="preview-icon" class="text-2xl"></span>
                                    <div>
                                        <div id="preview-name" class="font-medium text-gray-900 dark:text-gray-100"></div>
                                        <div id="preview-description" class="text-sm text-gray-600 dark:text-gray-400"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                            <a href="{{ route('admin.features.index') }}" 
                               class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                Cancel
                            </a>

                            <x-primary-button>
                                {{ __('Create Feature') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Icon mapping for preview
        const iconMap = {
            'wifi': '📶',
            'coffee': '☕',
            'projector': '📽️',
            'parking': '🚗',
            'printer': '🖨️',
            'phone': '📞',
            'whiteboard': '📋',
            'snowflake': '❄️',
            'sun': '☀️',
            'speaker': '🔊',
            'star': '⭐',
            'shield': '🛡️',
            'clock': '🕐',
            'camera': '📷',
            'kitchen': '🍽️',
            'tv': '📺',
            'microphone': '🎤',
            'computer': '💻',
            'chair': '🪑',
            'plant': '🌱'
        };

        function updatePreview() {
            const name = document.getElementById('name').value;
            const description = document.getElementById('description').value;
            const icon = document.getElementById('icon').value;
            const preview = document.getElementById('feature-preview');

            if (name && description && icon) {
                document.getElementById('preview-name').textContent = name;
                document.getElementById('preview-description').textContent = description;
                document.getElementById('preview-icon').textContent = iconMap[icon] || '⭐';
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
            }
        }

        // Add event listeners
        document.getElementById('name').addEventListener('input', updatePreview);
        document.getElementById('description').addEventListener('input', updatePreview);
        document.getElementById('icon').addEventListener('change', updatePreview);
    </script>
    @endpush
</x-app-layout>

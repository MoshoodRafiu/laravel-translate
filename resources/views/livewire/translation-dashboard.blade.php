<div class="py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                {{ config('laravel-translate.ui.title', 'Translation Manager') }}
            </h1>
            <p class="mt-2 text-sm text-gray-600">
                Manage your application translations
            </p>
        </div>

        <!-- Locale and Group Selectors -->
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Locale Selector -->
                <div>
                    <label for="locale" class="block text-sm font-medium text-gray-700 mb-2">
                        Locale
                    </label>
                    <select
                        id="locale"
                        wire:model.live="selectedLocale"
                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >
                        <option value="">Select a locale</option>
                        @foreach($locales as $locale)
                            <option value="{{ $locale }}">{{ strtoupper($locale) }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Group Selector -->
                <div>
                    <label for="group" class="block text-sm font-medium text-gray-700 mb-2">
                        Translation Group
                    </label>
                    <select
                        id="group"
                        wire:model.live="selectedGroup"
                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        @if(empty($groups)) disabled @endif
                    >
                        <option value="">Select a group</option>
                        @foreach($groups as $group)
                            <option value="{{ $group }}">{{ $group }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Search -->
            @if(!empty($translations) && config('laravel-translate.ui.enable_search', true))
                <div class="mt-4">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                        Search Translations
                    </label>
                    <input
                        type="text"
                        id="search"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Search by key or value..."
                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >
                </div>
            @endif
        </div>

        <!-- Add New Translation Form -->
        @if(!empty($selectedLocale) && !empty($selectedGroup))
            <div class="bg-white shadow rounded-lg p-6 mb-6" x-data="{ showForm: false }">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-medium text-gray-900">Add New Translation</h2>
                    <button
                        @click="showForm = !showForm"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    >
                        <span x-show="!showForm">Add Translation</span>
                        <span x-show="showForm">Cancel</span>
                    </button>
                </div>

                <div x-show="showForm" x-cloak class="mt-4">
                    <form wire:submit.prevent="addTranslation">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="new-key" class="block text-sm font-medium text-gray-700 mb-2">
                                    Translation Key
                                </label>
                                <input
                                    type="text"
                                    id="new-key"
                                    wire:model="newTranslation.key"
                                    placeholder="e.g., welcome.message"
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('newTranslation.key') border-red-300 @enderror"
                                >
                                @error('newTranslation.key')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="new-value" class="block text-sm font-medium text-gray-700 mb-2">
                                    Translation Value
                                </label>
                                <input
                                    type="text"
                                    id="new-value"
                                    wire:model="newTranslation.value"
                                    placeholder="e.g., Welcome to our application"
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('newTranslation.value') border-red-300 @enderror"
                                >
                                @error('newTranslation.value')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <button
                                type="submit"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
                            >
                                Save Translation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <!-- Translations Table -->
        @if(!empty($translations) && !empty($selectedLocale) && !empty($selectedGroup))
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">
                        Translations ({{ count($this->filteredTranslations) }})
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Key
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Value
                                </th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($this->filteredTranslations as $key => $value)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-mono text-gray-900">{{ $key }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if(isset($editing[$key]))
                                            <input
                                                type="text"
                                                wire:model="editing.{{ $key }}"
                                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                                wire:keydown.enter="saveTranslation('{{ $key }}')"
                                                wire:keydown.escape="cancelEdit('{{ $key }}')"
                                            >
                                        @else
                                            <div class="text-sm text-gray-900">
                                                @if(is_array($value))
                                                    {{ json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
                                                @else
                                                    {{ $value }}
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        @if(isset($editing[$key]))
                                            <div class="flex justify-end space-x-2">
                                                <button
                                                    wire:click="saveTranslation('{{ $key }}')"
                                                    class="text-green-600 hover:text-green-900"
                                                    title="Save"
                                                >
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                </button>
                                                <button
                                                    wire:click="cancelEdit('{{ $key }}')"
                                                    class="text-red-600 hover:text-red-900"
                                                    title="Cancel"
                                                >
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        @else
                                            <div class="flex justify-end space-x-2">
                                                <button
                                                    wire:click="editTranslation('{{ $key }}')"
                                                    class="text-indigo-600 hover:text-indigo-900"
                                                    title="Edit"
                                                >
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                </button>
                                                <button
                                                    wire:click="deleteTranslation('{{ $key }}')"
                                                    wire:confirm="Are you sure you want to delete this translation?"
                                                    class="text-red-600 hover:text-red-900"
                                                    title="Delete"
                                                >
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-sm text-gray-500">
                                        @if(!empty($search))
                                            No translations found matching "{{ $search }}"
                                        @else
                                            No translations found for this group
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @elseif(empty($locales))
            <div class="bg-white shadow rounded-lg p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No locales found</h3>
                <p class="mt-1 text-sm text-gray-500">Create translation files in your lang directory to get started.</p>
            </div>
        @else
            <div class="bg-white shadow rounded-lg p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Select a locale and group</h3>
                <p class="mt-1 text-sm text-gray-500">Choose a locale and translation group from the dropdowns above to view translations.</p>
            </div>
        @endif
    </div>
</div>

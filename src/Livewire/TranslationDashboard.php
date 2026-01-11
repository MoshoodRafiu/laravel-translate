<?php

namespace MoshoodRafiu\LaravelTranslate\Livewire;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Arr;
use Livewire\Component;

class TranslationDashboard extends Component
{
    protected static ?string $componentName = 'moshood-rafiu.laravel-translate.livewire.translation-dashboard';

    public array $locales = [];
    public array $groups = [];
    public string $selectedLocale = '';
    public string $selectedGroup = '';
    public array $translations = [];
    public string $search = '';
    public array $editing = [];
    public array $newTranslation = ['key' => '', 'value' => ''];

    protected Filesystem $filesystem;

    public function boot(Filesystem $filesystem)
    {
        $this->filesystem = $filesystem;
    }

    public function mount()
    {
        $this->loadLocales();
    }

    public function loadLocales()
    {
        $this->locales = $this->getAvailableLocales();

        if (empty($this->selectedLocale) && !empty($this->locales)) {
            $this->selectedLocale = $this->locales[0];
            $this->loadGroups();
        }
    }

    public function loadGroups()
    {
        if (empty($this->selectedLocale)) {
            return;
        }

        $this->groups = $this->getAvailableGroups($this->selectedLocale);

        if (empty($this->selectedGroup) && !empty($this->groups)) {
            $this->selectedGroup = $this->groups[0];
            $this->loadTranslations();
        }
    }

    public function loadTranslations()
    {
        if (empty($this->selectedLocale) || empty($this->selectedGroup)) {
            $this->translations = [];
            return;
        }

        $rawTranslations = $this->getTranslations($this->selectedLocale, $this->selectedGroup);

        // Flatten nested arrays for display and editing
        $flattened = Arr::dot($rawTranslations);

        // Ensure all values are strings (convert arrays to JSON) and filter out empty arrays
        $this->translations = [];
        foreach ($flattened as $key => $value) {
            // Skip empty arrays
            if (is_array($value) && empty($value)) {
                continue;
            }

            $this->translations[$key] = is_array($value)
                ? json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                : (string) $value;
        }

        $this->editing = [];
    }

    public function updatedSelectedLocale()
    {
        $this->selectedGroup = '';
        $this->loadGroups();
    }

    public function updatedSelectedGroup()
    {
        $this->loadTranslations();
    }

    public function editTranslation(string $key)
    {
        $value = Arr::get($this->translations, $key, '');
        $this->editing[$key] = is_string($value) ? $value : (string) $value;
    }

    public function saveTranslation(string $key)
    {
        $value = $this->editing[$key] ?? '';

        // Update the flattened translations array
        $this->translations[$key] = $value;
        unset($this->editing[$key]);

        // TODO: Save to file (will be implemented later - will need to unflatten using Arr::undot())
        $this->dispatch('translation-saved', ['key' => $key]);
    }

    public function cancelEdit(string $key)
    {
        unset($this->editing[$key]);
    }

    public function addTranslation()
    {
        $this->validate([
            'newTranslation.key' => 'required|string|max:255',
            'newTranslation.value' => 'required|string',
        ], [
            'newTranslation.key.required' => 'The translation key is required.',
            'newTranslation.value.required' => 'The translation value is required.',
        ]);

        $key = $this->newTranslation['key'];
        $value = $this->newTranslation['value'];

        if (Arr::has($this->translations, $key)) {
            $this->addError('newTranslation.key', 'This translation key already exists.');
            return;
        }

        Arr::set($this->translations, $key, $value);
        $this->newTranslation = ['key' => '', 'value' => ''];

        // TODO: Save to file (will be implemented later)
        $this->dispatch('translation-added', ['key' => $key]);
    }

    public function deleteTranslation(string $key)
    {
        Arr::forget($this->translations, $key);

        // TODO: Save to file (will be implemented later)
        $this->dispatch('translation-deleted', ['key' => $key]);
    }

    public function getFilteredTranslationsProperty()
    {
        $translations = $this->translations;

        if (empty($this->search)) {
            return $translations;
        }

        $filtered = [];
        $searchLower = strtolower($this->search);

        foreach ($translations as $key => $value) {
            // Ensure value is a string for comparison
            $valueString = is_array($value)
                ? json_encode($value, JSON_UNESCAPED_UNICODE)
                : (string) $value;

            if (
                str_contains(strtolower($key), $searchLower) ||
                str_contains(strtolower($valueString), $searchLower)
            ) {
                $filtered[$key] = $value;
            }
        }

        return $filtered;
    }

    protected function getAvailableLocales(): array
    {
        $paths = config('laravel-translate.paths', [resource_path('lang')]);
        $locales = [];
        $supportedLocales = config('laravel-translate.supported_locales', []);

        foreach ($paths as $path) {
            if (! $this->filesystem->exists($path)) {
                continue;
            }

            $directories = $this->filesystem->directories($path);

            foreach ($directories as $directory) {
                $locale = basename($directory);

                if (
                    !in_array($locale, $locales) &&
                    (empty($supportedLocales) || in_array($locale, $supportedLocales))
                ) {
                    $locales[] = $locale;
                }
            }
        }

        sort($locales);

        return $locales;
    }

    protected function getAvailableGroups(string $locale): array
    {
        $paths = config('laravel-translate.paths', [resource_path('lang')]);
        $groups = [];

        foreach ($paths as $path) {
            $localePath = $path.'/'.$locale;

            if (! $this->filesystem->exists($localePath)) {
                continue;
            }

            $files = $this->filesystem->files($localePath);

            foreach ($files as $file) {
                if ($file->getExtension() === 'php') {
                    $group = $file->getFilenameWithoutExtension();
                    if (!in_array($group, $groups)) {
                        $groups[] = $group;
                    }
                }
            }
        }

        sort($groups);

        return $groups;
    }

    protected function getTranslations(string $locale, string $group): array
    {
        $paths = config('laravel-translate.paths', [resource_path('lang')]);

        foreach ($paths as $path) {
            $filePath = $path.'/'.$locale.'/'.$group.'.php';

            if ($this->filesystem->exists($filePath)) {
                try {
                    $translations = $this->filesystem->getRequire($filePath);
                    return is_array($translations) ? $translations : [];
                } catch (\Exception $e) {
                    return [];
                }
            }
        }

        return [];
    }

    public function render()
    {
        return view('laravel-translate::livewire.translation-dashboard')
            ->layout('laravel-translate::layouts.app')
            ->title(config('laravel-translate.ui.title', 'Translation Manager'));
    }
}

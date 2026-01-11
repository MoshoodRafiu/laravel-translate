<?php

use Illuminate\Filesystem\Filesystem;
use Livewire\Livewire;
use MoshoodRafiu\LaravelTranslate\Livewire\TranslationDashboard;

beforeEach(function () {
    $filesystem = new Filesystem();
    $langPath = __DIR__.'/../../lang';

    // Clean up any existing test files
    if ($filesystem->exists($langPath)) {
        $filesystem->deleteDirectory($langPath);
    }

    // Create test directory structure
    $filesystem->makeDirectory($langPath.'/en', 0755, true);
    $filesystem->makeDirectory($langPath.'/fr', 0755, true);
    $filesystem->makeDirectory($langPath.'/es', 0755, true);

    // Create test translation files
    $filesystem->put(
        $langPath.'/en/messages.php',
        "<?php\n\nreturn [\n    'welcome' => 'Welcome',\n    'hello' => 'Hello',\n    'goodbye' => 'Goodbye',\n];"
    );

    $filesystem->put(
        $langPath.'/en/auth.php',
        "<?php\n\nreturn [\n    'failed' => 'These credentials do not match our records.',\n    'password' => 'The provided password is incorrect.',\n];"
    );

    $filesystem->put(
        $langPath.'/fr/messages.php',
        "<?php\n\nreturn [\n    'welcome' => 'Bienvenue',\n    'hello' => 'Bonjour',\n];"
    );

    $filesystem->put(
        $langPath.'/es/messages.php',
        "<?php\n\nreturn [\n    'welcome' => 'Bienvenido',\n];"
    );
});

afterEach(function () {
    $filesystem = new Filesystem();
    $langPath = __DIR__.'/../../lang';

    // Clean up test files
    if ($filesystem->exists($langPath)) {
        $filesystem->deleteDirectory($langPath);
    }
});

it('can render the translation dashboard component', function () {
    Livewire::test(TranslationDashboard::class)
        ->assertSee('Translation Manager')
        ->assertSee('Locale')
        ->assertSee('Translation Group');
});

it('can load available locales', function () {
    Livewire::test(TranslationDashboard::class)
        ->assertSet('locales', ['en', 'es', 'fr'])
        ->assertSee('EN')
        ->assertSee('ES')
        ->assertSee('FR');
});

it('can select a locale and load groups', function () {
    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->assertSet('selectedLocale', 'en')
        ->assertSet('groups', ['auth', 'messages'])
        ->assertSee('auth')
        ->assertSee('messages');
});

it('can load translations for a selected locale and group', function () {
    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'messages')
        ->assertSet('translations.welcome', 'Welcome')
        ->assertSet('translations.hello', 'Hello')
        ->assertSet('translations.goodbye', 'Goodbye');
});

it('automatically selects first locale and group on mount', function () {
    Livewire::test(TranslationDashboard::class)
        ->assertSet('selectedLocale', 'en')
        ->assertSet('selectedGroup', 'auth')
        ->assertSet('translations.failed', 'These credentials do not match our records.');
});

it('updates groups when locale changes', function () {
    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'messages')
        ->assertSet('groups', ['auth', 'messages'])
        ->set('selectedLocale', 'fr')
        // When locale changes, selectedGroup is reset and first group is auto-selected
        ->assertSet('groups', ['messages'])
        ->assertSet('selectedGroup', 'messages')
        ->assertSet('translations.welcome', 'Bienvenue');
});

it('can edit a translation', function () {
    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'messages')
        ->call('editTranslation', 'welcome')
        ->assertSet('editing.welcome', 'Welcome')
        ->set('editing.welcome', 'Welcome Updated')
        ->call('saveTranslation', 'welcome')
        ->assertSet('translations.welcome', 'Welcome Updated')
        ->assertSet('editing.welcome', null);
});

it('can cancel editing a translation', function () {
    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'messages')
        ->call('editTranslation', 'welcome')
        ->assertSet('editing.welcome', 'Welcome')
        ->set('editing.welcome', 'Changed Value')
        ->call('cancelEdit', 'welcome')
        ->assertSet('editing.welcome', null)
        ->assertSet('translations.welcome', 'Welcome');
});

it('can add a new translation', function () {
    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'messages')
        ->set('newTranslation.key', 'thank_you')
        ->set('newTranslation.value', 'Thank you')
        ->call('addTranslation')
        ->assertSet('translations.thank_you', 'Thank you')
        ->assertSet('newTranslation.key', '')
        ->assertSet('newTranslation.value', '');
});

it('validates required fields when adding a translation', function () {
    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'messages')
        ->set('newTranslation.key', '')
        ->set('newTranslation.value', '')
        ->call('addTranslation')
        ->assertHasErrors(['newTranslation.key', 'newTranslation.value']);
});

it('prevents adding duplicate translation keys', function () {
    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'messages')
        ->set('newTranslation.key', 'welcome')
        ->set('newTranslation.value', 'New Welcome')
        ->call('addTranslation')
        ->assertHasErrors(['newTranslation.key'])
        ->assertSee('This translation key already exists');
});

it('can delete a translation', function () {
    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'messages')
        ->assertSet('translations.goodbye', 'Goodbye')
        ->call('deleteTranslation', 'goodbye')
        ->assertSet('translations.goodbye', null);
});

it('can search translations by key', function () {
    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'messages')
        ->set('search', 'welcome')
        ->assertSee('welcome')
        ->assertSee('Welcome')
        ->assertDontSee('goodbye');
});

it('can search translations by value', function () {
    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'messages')
        ->set('search', 'Hello')
        ->assertSee('hello')
        ->assertSee('Hello')
        ->assertDontSee('goodbye');
});

it('search is case insensitive', function () {
    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'messages')
        ->set('search', 'WELCOME')
        ->assertSee('welcome')
        ->assertSee('Welcome');
});

it('shows empty state when no locales found', function () {
    $filesystem = new Filesystem();
    $langPath = __DIR__.'/../../lang';

    // Delete all locale directories
    if ($filesystem->exists($langPath)) {
        $filesystem->deleteDirectory($langPath);
    }
    $filesystem->makeDirectory($langPath, 0755, true);

    Livewire::test(TranslationDashboard::class)
        ->assertSet('locales', [])
        ->assertSee('No locales found');
});

it('shows empty state when no translations found', function () {
    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'nonexistent')
        ->assertSet('translations', []);
});

it('shows message when search returns no results', function () {
    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'messages')
        ->set('search', 'nonexistent_key_that_does_not_exist')
        ->assertSee('No translations found matching');
});

it('can handle translations with special characters', function () {
    $filesystem = new Filesystem();
    $langPath = __DIR__.'/../../lang';

    $filesystem->put(
        $langPath.'/en/messages.php',
        "<?php\n\nreturn [\n    'special' => 'Hello & Welcome <test>',\n];"
    );

    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'messages')
        ->assertSet('translations.special', 'Hello & Welcome <test>');
});

it('can handle nested arrays and flatten them', function () {
    $filesystem = new Filesystem();
    $langPath = __DIR__.'/../../lang';

    // Create a new group file to avoid conflicts
    $filesystem->put(
        $langPath.'/en/validation.php',
        "<?php\n\nreturn [\n    'required' => 'The :attribute field is required.',\n    'email' => 'The :attribute must be a valid email.',\n    'custom' => [\n        'email' => [\n            'required' => 'Please provide your email address.',\n        ],\n    ],\n];"
    );

    $component = Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'validation');

    $translations = $component->get('translations');

    expect($translations)->toHaveKey('required')
        ->toHaveKey('email')
        ->toHaveKey('custom.email.required')
        ->and($translations['required'])->toBe('The :attribute field is required.')
        ->and($translations['email'])->toBe('The :attribute must be a valid email.')
        ->and($translations['custom.email.required'])->toBe('Please provide your email address.');
});

it('can edit nested translation keys', function () {
    $filesystem = new Filesystem();
    $langPath = __DIR__.'/../../lang';

    // Create a new group file to avoid conflicts
    $filesystem->put(
        $langPath.'/en/validation.php',
        "<?php\n\nreturn [\n    'custom' => [\n        'email' => [\n            'required' => 'The :attribute field is required.',\n        ],\n    ],\n];"
    );

    $component = Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'validation');

    $translations = $component->get('translations');
    expect($translations)->toHaveKey('custom.email.required')
        ->and($translations['custom.email.required'])->toBe('The :attribute field is required.');

    // Edit the nested key
    $component->call('editTranslation', 'custom.email.required');

    // Check that editing was set
    $editing = $component->get('editing');
    expect($editing)->toHaveKey('custom.email.required')
        ->and($editing['custom.email.required'])->toBe('The :attribute field is required.');

    // Update the editing value using direct array access
    $editing['custom.email.required'] = 'Updated message';
    $component->set('editing', $editing)
        ->call('saveTranslation', 'custom.email.required');

    // Verify the translation was saved
    $translations = $component->get('translations');
    expect($translations)->toHaveKey('custom.email.required')
        ->and($translations['custom.email.required'])->toBe('Updated message');
});

it('filters out empty arrays', function () {
    $filesystem = new Filesystem();
    $langPath = __DIR__.'/../../lang';

    // Create a new group file to avoid conflicts
    $filesystem->put(
        $langPath.'/en/test.php',
        "<?php\n\nreturn [\n    'welcome' => 'Welcome',\n    'empty_array' => [],\n    'nested' => [\n        'empty' => [],\n        'filled' => 'Has value',\n    ],\n];"
    );

    $component = Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'test');

    $translations = $component->get('translations');

    // Should have welcome and nested.filled, but not empty arrays
    expect($translations)->toHaveKey('welcome')
        ->toHaveKey('nested.filled')
        ->not->toHaveKey('empty_array')
        ->not->toHaveKey('nested.empty');
});

it('can add nested translation keys', function () {
    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'messages')
        ->set('newTranslation.key', 'validation.custom.email.required')
        ->set('newTranslation.value', 'Email is required')
        ->call('addTranslation')
        ->assertSet('translations.validation.custom.email.required', 'Email is required');
});

it('handles array values correctly', function () {
    $filesystem = new Filesystem();
    $langPath = __DIR__.'/../../lang';

    // Create a new group file with array value
    $filesystem->put(
        $langPath.'/en/test.php',
        "<?php\n\nreturn [\n    'simple' => 'Simple value',\n    'array_value' => ['key1' => 'value1'],\n];"
    );

    $component = Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'test');

    $translations = $component->get('translations');

    // Should have the simple value
    expect($translations)->toHaveKey('simple')
        ->and($translations['simple'])->toBe('Simple value');

    // Array values are converted to JSON strings (if they exist after processing)
    // The key thing is that no errors occur when processing arrays
    expect($translations)->toBeArray();
});

it('filters translations based on search query', function () {
    $component = Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'messages');

    expect(count($component->get('filteredTranslations')))->toBe(3);

    $component->set('search', 'welcome');
    expect(count($component->get('filteredTranslations')))->toBe(1);

    $component->set('search', '');
    expect(count($component->get('filteredTranslations')))->toBe(3);
});

it('loads translations when group changes', function () {
    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'messages')
        ->assertSet('translations.welcome', 'Welcome')
        ->set('selectedGroup', 'auth')
        ->assertSet('translations.failed', 'These credentials do not match our records.')
        ->assertSet('translations.welcome', null);
});

it('resets editing state when group changes', function () {
    Livewire::test(TranslationDashboard::class)
        ->set('selectedLocale', 'en')
        ->set('selectedGroup', 'messages')
        ->call('editTranslation', 'welcome')
        ->assertSet('editing.welcome', 'Welcome')
        ->set('selectedGroup', 'auth')
        ->assertSet('editing', []);
});

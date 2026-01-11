<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Dashboard Route Prefix
    |--------------------------------------------------------------------------
    |
    | This prefix will be used for all translation dashboard routes.
    | For example, if set to 'translations', routes will be:
    | /translations, /translations/{locale}, etc.
    |
    */
    'route_prefix' => env('LARAVEL_TRANSLATE_ROUTE_PREFIX', 'translations'),

    /*
    |--------------------------------------------------------------------------
    | Dashboard Route Middleware
    |--------------------------------------------------------------------------
    |
    | Middleware to apply to translation dashboard routes.
    | You can add authentication and authorization here.
    |
    */
    'middleware' => [
        'web',
        // 'auth',
        // 'can:manage-translations',
    ],

    /*
    |--------------------------------------------------------------------------
    | Supported Locales
    |--------------------------------------------------------------------------
    |
    | List of locales that your application supports.
    | If empty, all locales found in the lang directory will be used.
    |
    */
    'supported_locales' => [],

    /*
    |--------------------------------------------------------------------------
    | Default Locale
    |--------------------------------------------------------------------------
    |
    | The default locale used when displaying translations.
    |
    */
    'default_locale' => env('APP_LOCALE', 'en'),

    /*
    |--------------------------------------------------------------------------
    | Translation Paths
    |--------------------------------------------------------------------------
    |
    | Paths where translation files are stored.
    | These will be searched recursively for translation files.
    |
    */
    'paths' => [
        resource_path('lang'),
        base_path('vendor/laravel/framework/src/Illuminate/Translation/lang'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Vendor Package Paths
    |--------------------------------------------------------------------------
    |
    | Paths to vendor packages that may contain translations.
    | These will be included when scanning for available translations.
    |
    */
    'vendor_paths' => [
        // base_path('vendor/package-name/lang'),
    ],

    /*
    |--------------------------------------------------------------------------
    | File Extensions
    |--------------------------------------------------------------------------
    |
    | File extensions to look for when scanning translation files.
    |
    */
    'file_extensions' => ['php'],

    /*
    |--------------------------------------------------------------------------
    | Backup Translations
    |--------------------------------------------------------------------------
    |
    | Whether to create backup files before modifying translations.
    | Backups will be stored in the same directory with .bak extension.
    |
    */
    'backup_enabled' => env('LARAVEL_TRANSLATE_BACKUP', true),

    /*
    |--------------------------------------------------------------------------
    | UI Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for the translation dashboard UI.
    |
    */
    'ui' => [
        'title' => 'Translation Manager',
        'enable_search' => true,
        'enable_bulk_edit' => false,
        'items_per_page' => 50,
    ],
];

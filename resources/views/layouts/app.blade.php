<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('laravel-translate.ui.title', 'Translation Manager') }}</title>

    @livewireStyles

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-50 antialiased">
    <div class="min-h-screen">
        {{ $slot }}
    </div>

    @livewireScripts

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('translation-saved', (event) => {
                // Show success notification
                console.log('Translation saved:', event);
            });

            Livewire.on('translation-added', (event) => {
                // Show success notification
                console.log('Translation added:', event);
            });

            Livewire.on('translation-deleted', (event) => {
                // Show success notification
                console.log('Translation deleted:', event);
            });
        });
    </script>
</body>
</html>

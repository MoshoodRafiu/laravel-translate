<?php

namespace MoshoodRafiu\LaravelTranslate\Tests;

use Livewire\LivewireServiceProvider;
use MoshoodRafiu\LaravelTranslate\LaravelTranslateServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app)
    {
        return [
            LivewireServiceProvider::class,
            LaravelTranslateServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        // Set up app key for Livewire encryption
        $app['config']->set('app.key', 'base64:'.base64_encode(
            \Illuminate\Support\Str::random(32)
        ));

        // Set up config for testing
        $app['config']->set('laravel-translate.paths', [
            $this->getTestLangPath(),
        ]);

        $app['config']->set('laravel-translate.supported_locales', []);
        $app['config']->set('laravel-translate.default_locale', 'en');

        // Create test lang directory
        $this->ensureTestLangDirectoryExists();
    }

    protected function getTestLangPath(): string
    {
        return __DIR__.'/../lang';
    }

    protected function ensureTestLangDirectoryExists(): void
    {
        $langPath = $this->getTestLangPath();

        if (!file_exists($langPath)) {
            mkdir($langPath, 0755, true);
        }
    }

    protected function tearDown(): void
    {
        // Clean up test files after each test
        $this->cleanupTestFiles();

        parent::tearDown();
    }

    protected function cleanupTestFiles(): void
    {
        $langPath = $this->getTestLangPath();

        if (file_exists($langPath)) {
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($langPath, \RecursiveDirectoryIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::CHILD_FIRST
            );

            foreach ($files as $fileinfo) {
                $todo = ($fileinfo->isDir() ? 'rmdir' : 'unlink');
                @$todo($fileinfo->getRealPath());
            }
        }
    }
}

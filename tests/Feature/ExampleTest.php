<?php

it('can load the service provider', function () {
    expect($this->app->getProvider(MoshoodRafiu\LaravelTranslate\LaravelTranslateServiceProvider::class))
        ->toBeInstanceOf(MoshoodRafiu\LaravelTranslate\LaravelTranslateServiceProvider::class);
});

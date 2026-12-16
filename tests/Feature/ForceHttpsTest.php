<?php

use App\Providers\AppServiceProvider;

it('generates https urls only in production', function (string $environment, string $scheme) {
    $this->app['env'] = $environment;

    (new AppServiceProvider($this->app))->boot();

    expect(url('/login'))->toStartWith($scheme)
        ->and(asset('favicon.ico'))->toStartWith($scheme);
})->with([
    'production' => ['production', 'https://'],
    'local' => ['local', 'http://'],
]);

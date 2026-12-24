<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production') || str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        if (! $this->app->runningInConsole()) {
            $host = request()->getHost();
            if ($host !== '' && ! in_array($host, ['localhost', '127.0.0.1'], true)) {
                URL::forceScheme('https');
            }
        }
    }
}

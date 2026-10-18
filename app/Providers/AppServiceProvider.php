<?php

namespace App\Providers;

use App\Integrations\Instagram\Contracts\InstagramClientInterface;
use App\Integrations\Instagram\InstagramClient;
use App\Integrations\Socialite\InstagramProvider;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Laravel\Socialite\Facades\Socialite;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            InstagramClientInterface::class,
            InstagramClient::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->registerSocialiteDrivers();
    }

    /**
     * Register custom OAuth providers with Laravel Socialite.
     */
    protected function registerSocialiteDrivers(): void
    {
        Socialite::extend('instagram', function ($app) {
            $config = $app['config']['services.instagram'] ?? [];

            return new InstagramProvider(
                $app['request'],
                $config['client_id'] ?? '',
                $config['client_secret'] ?? '',
                $config['redirect'] ?? '',
            );
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}

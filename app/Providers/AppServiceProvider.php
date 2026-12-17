<?php

namespace App\Providers;

use App\Integrations\YoutubeClient;
use Barryvdh\LaravelIdeHelper\IdeHelperServiceProvider;
use Brevo\Brevo;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Laravel\Cashier\Cashier;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->initIntegrationClient();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Pagination
        Paginator::useBootstrapFive();

        // Cashier
        Cashier::calculateTaxes();

        if ($this->app->isLocal()) {
            $this->app->register(IdeHelperServiceProvider::class);
        }
    }

    private function initIntegrationClient(): void
    {
        $this->app->singleton(YoutubeClient::class, fn () => new YoutubeClient(config('services.youtube.api_key')));
        $this->app->singleton(Brevo::class, fn () => new Brevo(apiKey: config('services.brevo.api_key')));
    }
}

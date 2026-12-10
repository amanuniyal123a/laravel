<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\LeadRepositoryInterface;
use App\Repositories\LeadRepository;
use App\Interfaces\PaymentGatewayInterface;
use App\Gateways\RazorpayGateway;
use Illuminate\Support\Facades\URL;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
        LeadRepositoryInterface::class,
        LeadRepository::class
        );
        $this->app->bind(
        PaymentGatewayInterface::class,
        RazorpayGateway::class
        );
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }
        //
    }
}

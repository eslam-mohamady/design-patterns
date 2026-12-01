<?php

namespace App\Providers;

use App\Notifications\{LogNotifier, Notifier};
use App\Orders\{EloquentOrderRepository, OrderRepository, TicketService};
use App\Payments\SimulatedCardProviderClient;
use App\Pricing\{BulkDiscount, CouponDiscount, DiscountCalculator, EarlyBirdDiscount};
use Illuminate\Support\ServiceProvider;
use Psr\Log\LoggerInterface;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // singleton: one shared instance per request (the container is our "Singleton")
        $this->app->singleton(SimulatedCardProviderClient::class);
        $this->app->singleton(
            Notifier::class,
            fn ($app) => new LogNotifier($app->make(LoggerInterface::class))
        );
        $this->app->bind(OrderRepository::class, EloquentOrderRepository::class);
        $this->app->bind(DiscountCalculator::class, fn () => new DiscountCalculator([
            new CouponDiscount(), new BulkDiscount(), new EarlyBirdDiscount(),
        ]));
        $this->app->singleton('tickets', fn ($app) => $app->make(TicketService::class));
    }

    public function boot(): void
    {
        // No Event::listen() here on purpose. Laravel 12 auto-discovers listeners
        // in app/Listeners by the type hint of their handle() method.
        // Registering them again by hand made every listener run twice
        // (a bug we found while testing).
    }
}

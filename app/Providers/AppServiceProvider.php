<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Services\HBLKonnectService;
use App\Services\WalletService;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Policies\WalletPolicy;
use App\Policies\TransactionPolicy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register HBL Konnect Service
        $this->app->singleton(HBLKonnectService::class, function ($app) {
            return new HBLKonnectService();
        });

        // Register Wallet Service
        $this->app->singleton(WalletService::class, function ($app) {
            return new WalletService($app->make(HBLKonnectService::class));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register policies
        Gate::policy(Wallet::class, WalletPolicy::class);
        Gate::policy(Transaction::class, TransactionPolicy::class);
    }
}
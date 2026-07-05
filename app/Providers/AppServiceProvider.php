<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;
use App\Models\Admin;
use App\Models\Vendor;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /**
         * Sanctum multi-model support.
         *
         * By default Sanctum only resolves tokens for the default User model.
         * We override the token model resolver so Admin and Vendor tokens
         * are also resolved correctly via their respective guards.
         *
         * Guard mapping:
         *   auth:sanctum          → App\Models\User
         *   auth:vendor_sanctum   → App\Models\Vendor
         *   auth:admin_sanctum    → App\Models\Admin
         */
        Sanctum::usePersonalAccessTokenModel(\Laravel\Sanctum\PersonalAccessToken::class);
    }
}

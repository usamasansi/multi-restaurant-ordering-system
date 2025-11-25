<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Laravel\Passport\Passport;
use Laravel\Passport\PersonalAccessToken;


class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function boot(): void
    {
        $this->registerPolicies();

        // Laravel 11 + Passport 13 automatically registers routes
        Passport::ignoreRoutes(); // optional if you want to register manually
        Passport::useTokenModel(\Laravel\Passport\Token::class);

        Passport::loadKeysFrom(storage_path('oauth')); // required for v13 key structure
    }
}

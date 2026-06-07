<?php

namespace App\Providers;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        JsonResource::withoutWrapping();
        Paginator::useBootstrapFive();

        if (class_exists(Passport::class) && filter_var(env('PASSPORT_HASH_CLIENT_SECRETS', false), FILTER_VALIDATE_BOOLEAN)) {
            Passport::hashClientSecrets();
        }
    }
}

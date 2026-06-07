<?php

namespace App\Http\Controllers\Api\ServiceProvider;

use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\Concerns\InteractsWithPortalAuth;

class AuthController extends ApiController
{
    use InteractsWithPortalAuth;

    protected function portal(): string
    {
        return 'service_provider';
    }
}

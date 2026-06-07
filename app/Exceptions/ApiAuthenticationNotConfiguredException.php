<?php

namespace App\Exceptions;

use RuntimeException;
use Throwable;

class ApiAuthenticationNotConfiguredException extends RuntimeException
{
    public static function passportClientsMissing(?Throwable $previous = null): self
    {
        return new self(
            'API authentication is not configured on this server. Run php artisan passport:install --force and try again.',
            0,
            $previous
        );
    }
}

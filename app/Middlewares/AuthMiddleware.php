<?php

declare(strict_types=1);

namespace App\Middlewares;

use App\Policies\AuthPolicy;

final class AuthMiddleware
{
    public static function handle(): void
    {
        AuthPolicy::requireAuthenticated();
    }
}

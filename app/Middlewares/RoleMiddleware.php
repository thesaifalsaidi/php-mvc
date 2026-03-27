<?php

declare(strict_types=1);

namespace App\Middlewares;

use App\Policies\AuthPolicy;

final class RoleMiddleware
{
    /**
     * @param string[] $roles
     */
    public static function handle(array $roles): void
    {
        AuthPolicy::requireRole($roles);
    }
}

<?php

declare(strict_types=1);

namespace App\Middlewares;

final class GuestMiddleware
{
    public static function handle(): void
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: /dashboard');
            exit;
        }
    }
}

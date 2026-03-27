<?php

declare(strict_types=1);

namespace App\Policies;

use App\Services\AuthService;

final class AuthPolicy
{
    public static function requireAuthenticated(): void
    {
        if (!AuthService::check()) {
            $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'] ?? '/';
            header('Location: /login');
            exit;
        }
    }

    public static function requireGuest(): void
    {
        if (AuthService::check()) {
            header('Location: /dashboard');
            exit;
        }
    }

    public static function requireRole(array $roles): void
    {
        self::requireAuthenticated();

        if (!AuthService::hasRole($roles)) {
            http_response_code(403);
            $viewPath = dirname(__DIR__) . '/Views/errors/403.php';
            if (file_exists($viewPath)) {
                $title = '403 Forbidden';
                require $viewPath;
            } else {
                echo '403 Forbidden';
            }
            exit;
        }
    }
}

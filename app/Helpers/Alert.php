<?php

declare(strict_types=1);

namespace App\Helpers;

final class Alert
{
    public static function success(string $message): void
    {
        $_SESSION['alert'] = ['type' => 'success', 'message' => $message];
    }

    public static function error(string $message): void
    {
        $_SESSION['alert'] = ['type' => 'error', 'message' => $message];
    }

    public static function warning(string $message): void
    {
        $_SESSION['alert'] = ['type' => 'warning', 'message' => $message];
    }

    public static function info(string $message): void
    {
        $_SESSION['alert'] = ['type' => 'info', 'message' => $message];
    }

    public static function get(): ?array
    {
        $alert = $_SESSION['alert'] ?? null;
        unset($_SESSION['alert']);
        return $alert;
    }

    public static function render(): string
    {
        $alert = self::get();
        if ($alert === null) {
            return '';
        }

        $type = $alert['type'];
        $message = htmlspecialchars($alert['message'], ENT_QUOTES, 'UTF-8');

        $colors = [
            'success' => 'bg-green-100 border-green-500 text-green-700',
            'error' => 'bg-red-100 border-red-500 text-red-700',
            'warning' => 'bg-yellow-100 border-yellow-500 text-yellow-700',
            'info' => 'bg-blue-100 border-blue-500 text-blue-700',
        ];

        $colorClass = $colors[$type] ?? $colors['info'];

        return sprintf(
            '<div class="border-l-4 p-4 mb-4 %s" role="alert">%s</div>',
            $colorClass,
            $message
        );
    }
}

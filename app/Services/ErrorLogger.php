<?php

declare(strict_types=1);

namespace App\Services;

use App\Helpers\DateHelper;
use Throwable;

final class ErrorLogger
{
    private const LOG_FILE = 'error.log';
    private static bool $registered = false;

    public static function register(bool $debug = false): void
    {
        if (self::$registered) {
            return;
        }
        self::$registered = true;

        // Handle uncaught exceptions
        set_exception_handler(function (Throwable $e) use ($debug): void {
            self::logException($e);

            http_response_code(500);
            if ($debug) {
                echo '<pre>' . htmlspecialchars((string)$e) . '</pre>';
            } else {
                self::renderError500();
            }
        });

        // Log fatal errors on shutdown
        register_shutdown_function(function () use ($debug): void {
            $error = error_get_last();
            if ($error === null) {
                return;
            }

            $fatalTypes = [
                E_ERROR,
                E_PARSE,
                E_CORE_ERROR,
                E_COMPILE_ERROR,
                E_USER_ERROR,
            ];

            if (!in_array($error['type'] ?? 0, $fatalTypes, true)) {
                return;
            }

            self::log($error['message'] ?? 'Fatal error', [
                'file' => $error['file'] ?? null,
                'line' => $error['line'] ?? null,
                'type' => $error['type'] ?? null,
            ]);

            http_response_code(500);
            if ($debug) {
                echo 'Fatal error: ' . ($error['message'] ?? '') . ' in ' . ($error['file'] ?? '') . ':' . ($error['line'] ?? 0);
            } else {
                self::renderError500();
            }
        });

        // Log non-fatal PHP errors
        set_error_handler(function (int $severity, string $message, string $file = '', int $line = 0): bool {
            if (!(error_reporting() & $severity)) {
                return false;
            }

            self::log($message, [
                'file'     => $file,
                'line'     => $line,
                'severity' => $severity,
            ]);

            return false;
        });
    }

    public static function logException(Throwable $e, array $context = []): void
    {
        $context = $context + [
            'exception' => get_class($e),
            'message'   => $e->getMessage(),
            'file'      => $e->getFile(),
            'line'      => $e->getLine(),
        ];

        self::write('exception', $e->getMessage(), $context);
    }

    public static function log(string $message, array $context = []): void
    {
        self::write('error', $message, $context);
    }

    private static function renderError500(): void
    {
        try {
            $viewPath = dirname(__DIR__) . '/Views/errors/500.php';
            if (is_file($viewPath)) {
                $title = 'Internal Server Error';
                require $viewPath;
                return;
            }
        } catch (\Throwable $ignored) {
        }

        echo 'An unexpected error occurred. Please try again later.';
    }

    private static function write(string $level, string $message, array $context): void
    {
        $baseDir = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'logs';
        if (!is_dir($baseDir) && !mkdir($baseDir, 0775, true) && !is_dir($baseDir)) {
            return;
        }

        $record = [
            'ts'      => DateHelper::nowIso(),
            'level'   => $level,
            'message' => $message,
            'context' => $context,
        ];

        $line = json_encode($record, JSON_UNESCAPED_UNICODE) . PHP_EOL;
        @file_put_contents($baseDir . DIRECTORY_SEPARATOR . self::LOG_FILE, $line, FILE_APPEND | LOCK_EX);
    }
}

<?php

declare(strict_types=1);

namespace Core;

class Controller
{
    /**
     * Render a view with optional data and assets.
     *
     * @param string $view View name using dot notation (e.g., 'home.index')
     * @param array $data Data to pass to the view
     * @param array $assets Optional assets (css, js) to include
     */
    protected function view(string $view, array $data = [], array $assets = []): void
    {
        $viewPath = __DIR__ . '/../app/Views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewPath)) {
            throw new \RuntimeException('View not found: ' . $viewPath);
        }

        $data['assets'] = $assets;
        extract($data, EXTR_SKIP);
        require $viewPath;
    }

    /**
     * Render an error view (403, 404, or 500).
     *
     * @param int $code HTTP error code
     */
    protected function renderError(int $code): void
    {
        http_response_code($code);

        $allowedCodes = [400, 403, 404, 500];
        if (!in_array($code, $allowedCodes, true)) {
            $code = 500;
        }

        $viewPath = __DIR__ . '/../app/Views/errors/' . $code . '.php';
        if (file_exists($viewPath)) {
            $title = match ($code) {
                400 => '400 Bad Request',
                403 => '403 Forbidden',
                404 => '404 Not Found',
                500 => '500 Internal Server Error',
                default => 'Error',
            };
            require $viewPath;
        } else {
            echo 'Error ' . $code;
        }
        exit;
    }

    /**
     * Redirect to a URL.
     *
     * @param string $url The URL to redirect to
     * @param int $code HTTP status code (default 302)
     */
    protected function redirect(string $url, int $code = 302): void
    {
        http_response_code($code);
        header('Location: ' . $url);
        exit;
    }

    /**
     * Return a JSON response.
     *
     * @param mixed $data Data to encode as JSON
     * @param int $code HTTP status code (default 200)
     */
    protected function json(mixed $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Get a validated input value.
     *
     * @param string $key Input key
     * @param mixed $default Default value if key not found
     * @return mixed
     */
    protected function input(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    /**
     * Get all input data.
     *
     * @return array
     */
    protected function all(): array
    {
        return array_merge($_GET, $_POST);
    }
}

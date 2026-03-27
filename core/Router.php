<?php

declare(strict_types=1);

namespace Core;

class Router
{
    /** @var array<string, array<string, array{action:string,middlewares:array}>> */
    protected array $routes = [];

    /** @var array<string, array<string, array{action:string,middlewares:array,params:array}>> */
    protected array $dynamicRoutes = [];

    public function get(string $path, string $action, array $middlewares = []): void
    {
        $this->addRoute('GET', $path, $action, $middlewares);
    }

    public function post(string $path, string $action, array $middlewares = []): void
    {
        $this->addRoute('POST', $path, $action, $middlewares);
    }

    public function put(string $path, string $action, array $middlewares = []): void
    {
        $this->addRoute('PUT', $path, $action, $middlewares);
    }

    public function delete(string $path, string $action, array $middlewares = []): void
    {
        $this->addRoute('DELETE', $path, $action, $middlewares);
    }

    public function patch(string $path, string $action, array $middlewares = []): void
    {
        $this->addRoute('PATCH', $path, $action, $middlewares);
    }

    private function addRoute(string $method, string $path, string $action, array $middlewares): void
    {
        if (strpos($path, '{') !== false) {
            // Dynamic route with parameters
            $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $path);
            $pattern = '#^' . $pattern . '$#';
            $this->dynamicRoutes[$method][$pattern] = [
                'action' => $action,
                'middlewares' => $middlewares,
            ];
        } else {
            $this->routes[$method][$path] = [
                'action' => $action,
                'middlewares' => $middlewares,
            ];
        }
    }

    public function dispatch(string $uri): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // Handle PUT, DELETE, PATCH via _method field
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }

        // First check static routes
        $entry = $this->routes[$method][$uri] ?? null;
        $params = [];

        // If no static route, check dynamic routes
        if ($entry === null && isset($this->dynamicRoutes[$method])) {
            foreach ($this->dynamicRoutes[$method] as $pattern => $routeEntry) {
                if (preg_match($pattern, $uri, $matches)) {
                    $entry = $routeEntry;
                    // Extract named parameters
                    foreach ($matches as $key => $value) {
                        if (is_string($key)) {
                            $params[$key] = $value;
                        }
                    }
                    break;
                }
            }
        }

        if ($entry === null) {
            http_response_code(404);
            $this->renderError(404);
            return;
        }

        $action = $entry['action'] ?? '';
        $middlewares = $entry['middlewares'] ?? [];

        if (strpos($action, '@') === false) {
            throw new \RuntimeException('Invalid route action: ' . $action);
        }

        // Run middlewares
        foreach ($middlewares as $mw) {
            $this->runMiddleware($mw);
        }

        [$controller, $methodName] = explode('@', $action, 2);
        $controllerClass = 'App\\Controllers\\' . $controller;

        if (!class_exists($controllerClass)) {
            throw new \RuntimeException('Controller not found: ' . $controllerClass);
        }

        $instance = new $controllerClass();

        if (!method_exists($instance, $methodName)) {
            throw new \RuntimeException('Method ' . $methodName . ' not found on controller ' . $controllerClass);
        }

        // Call controller method with or without parameters
        if (!empty($params)) {
            $instance->{$methodName}(...array_values($params));
        } else {
            $instance->{$methodName}();
        }
    }

    private function runMiddleware(string $definition): void
    {
        // Handle 'auth' middleware
        if ($definition === 'auth') {
            if (class_exists('App\\Middlewares\\AuthMiddleware')) {
                \App\Middlewares\AuthMiddleware::handle();
            }
            return;
        }

        // Handle 'role:admin,user' middleware
        if (strpos($definition, 'role:') === 0) {
            $rolesPart = substr($definition, 5);
            $roles = array_filter(array_map('trim', explode(',', $rolesPart)));
            if ($roles && class_exists('App\\Middlewares\\RoleMiddleware')) {
                \App\Middlewares\RoleMiddleware::handle($roles);
            }
            return;
        }

        // Handle custom middleware 'CustomMiddleware' or 'CustomMiddleware:param1,param2'
        if (strpos($definition, ':') !== false) {
            [$middlewareName, $paramsPart] = explode(':', $definition, 2);
            $params = array_filter(array_map('trim', explode(',', $paramsPart)));
        } else {
            $middlewareName = $definition;
            $params = [];
        }

        $middlewareClass = 'App\\Middlewares\\' . $middlewareName;
        if (class_exists($middlewareClass) && method_exists($middlewareClass, 'handle')) {
            if (!empty($params)) {
                $middlewareClass::handle($params);
            } else {
                $middlewareClass::handle();
            }
        }
    }

    private function renderError(int $code): void
    {
        $viewPath = __DIR__ . '/../app/Views/errors/' . $code . '.php';
        if (file_exists($viewPath)) {
            $title = match ($code) {
                403 => '403 Forbidden',
                404 => '404 Not Found',
                500 => '500 Internal Server Error',
                default => 'Error',
            };
            require $viewPath;
        } else {
            echo 'Error ' . $code;
        }
    }
}

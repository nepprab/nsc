<?php

namespace App\Http;

class Router
{
    private array $routes = [];

    public function get(string $path, $handler, array $options = []): void
    {
        $this->addRoute('GET', $path, $handler, $options);
    }

    public function post(string $path, $handler, array $options = []): void
    {
        $this->addRoute('POST', $path, $handler, $options);
    }

    private function addRoute(string $method, string $path, $handler, array $options): void
    {
        $this->routes[] = compact('method', 'path', 'handler', 'options');
    }

    public function dispatch(string $uri, string $method): void
    {
        $uri = parse_url($uri, PHP_URL_PATH) ?: '/';
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        if ($basePath && $basePath !== '/') {
            $uri = preg_replace('@^' . preg_quote($basePath, '@') . '@', '', $uri);
        }
        $uri = rtrim($uri, '/');
        if ($uri === '') {
            $uri = '/';
        }

        $method = $this->normalizeMethod($method);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $routePath = $route['path'] === '/' ? '/' : rtrim($route['path'], '/');
            $pattern = '@^' . preg_replace('/\{[^\/]+\}/', '([^/]+)', $routePath) . '$@';
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                $controller = $route['handler'][0];
                $action = $route['handler'][1];

                if (!class_exists($controller)) {
                    http_response_code(500);
                    echo 'Controller not found: ' . htmlspecialchars($controller);
                    return;
                }

                $instance = new $controller();
                if (!method_exists($instance, $action)) {
                    http_response_code(500);
                    echo 'Action not found: ' . htmlspecialchars($action);
                    return;
                }

                if (!empty($route['options']['middleware'])) {
                    foreach ($route['options']['middleware'] as $middleware) {
                        $middlewareClass = $this->resolveMiddleware($middleware);
                        if ($middlewareClass && class_exists($middlewareClass)) {
                            $middlewareInstance = $this->createMiddlewareInstance($middlewareClass, $middleware);
                            $middlewareInstance->handle();
                        }
                    }
                }

                call_user_func_array([$instance, $action], $matches);
                return;
            }
        }

        http_response_code(404);
        echo 'Route not found';
    }

    private function normalizeMethod(string $method): string
    {
        if ($method === 'POST' && isset($_POST['_method'])) {
            $override = strtoupper($_POST['_method']);
            if (in_array($override, ['PUT', 'PATCH', 'DELETE'], true)) {
                return $override;
            }
        }
        return $method;
    }

    private function resolveMiddleware(string $middleware): ?string
    {
        $mapping = [
            'auth:user' => 'App\\Middleware\\AuthMiddleware',
            'auth:admin' => 'App\\Middleware\\AdminMiddleware',
            'csrf' => 'App\\Middleware\\CsrfMiddleware',
        ];

        if (strpos($middleware, 'permission:') === 0) {
            return 'App\\Middleware\\PermissionMiddleware';
        }

        return $mapping[$middleware] ?? null;
    }

    private function createMiddlewareInstance(string $class, string $middleware)
    {
        if ($class === 'App\\Middleware\\PermissionMiddleware' && strpos($middleware, 'permission:') === 0) {
            return new $class(substr($middleware, strlen('permission:')));
        }

        return new $class();
    }
}

<?php
declare(strict_types=1);

class Router
{
    private static array $routes = [];

    public static function add(string $method, string $path, $handler, array $middleware = []): void
    {
        $method = strtoupper($method);
        $path = self::normalizePath($path);
        self::$routes[$method][$path] = [
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    public static function dispatch(string $uri, string $method)
    {
        $method = strtoupper($method);
        $path = self::normalizePath(parse_url($uri, PHP_URL_PATH) ?? '/');

        if (!isset(self::$routes[$method][$path])) {
            http_response_code(404);
            echo '404 Not Found';
            return null;
        }

        $route = self::$routes[$method][$path];
        $request = [
            'method' => $method,
            'uri' => $path,
            'get' => $_GET,
            'post' => $_POST,
            'session' => $_SESSION,
        ];

        $handler = function () use ($route, $request) {
            return self::invokeHandler($route['handler'], $request);
        };

        if (!empty($route['middleware'])) {
            return Middleware::run($route['middleware'], $request, $handler);
        }

        return $handler();
    }

    private static function invokeHandler($handler, array $request)
    {
        if (is_callable($handler)) {
            return call_user_func($handler, $request);
        }

        if (is_array($handler) && count($handler) === 2) {
            [$class, $method] = $handler;
            if (is_string($class) && class_exists($class)) {
                $class = new $class();
            }

            if (is_object($class) && method_exists($class, $method)) {
                return $class->{$method}($request);
            }
        }

        http_response_code(500);
        echo 'Route handler not callable';
        return null;
    }

    private static function normalizePath(string $path): string
    {
        $path = '/' . ltrim($path, '/');
        if ($path !== '/' && str_ends_with($path, '/')) {
            $path = rtrim($path, '/');
        }

        return $path;
    }
}

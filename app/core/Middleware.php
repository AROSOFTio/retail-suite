<?php
declare(strict_types=1);

class Middleware
{
    public static function run(array $middlewares, array $request, callable $final)
    {
        $runner = array_reduce(
            array_reverse($middlewares),
            function ($next, $middleware) use ($request) {
                return function () use ($middleware, $request, $next) {
                    $instance = self::resolve($middleware);
                    if (method_exists($instance, 'handle')) {
                        return $instance->handle($request, $next);
                    }

                    throw new RuntimeException('Invalid middleware: ' . $middleware);
                };
            },
            $final
        );

        return $runner();
    }

    private static function resolve($middleware)
    {
        if (is_object($middleware)) {
            return $middleware;
        }

        $params = [];
        $class = $middleware;

        if (is_string($middleware) && str_contains($middleware, ':')) {
            [$class, $paramString] = explode(':', $middleware, 2);
            $params = array_map('trim', explode(',', $paramString));
        }

        if (!class_exists($class)) {
            throw new RuntimeException("Middleware {$class} not found");
        }

        return new $class($params);
    }
}

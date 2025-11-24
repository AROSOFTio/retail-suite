<?php
declare(strict_types=1);

class AuthMiddleware
{
    public function __construct(array $params = [])
    {
    }

    public function handle(array $request, callable $next)
    {
        if (!Auth::check()) {
            redirect('/login');
        }

        return $next();
    }
}

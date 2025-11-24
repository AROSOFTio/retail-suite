<?php
declare(strict_types=1);

class RoleMiddleware
{
    private array $roles;

    public function __construct(array $roles = [])
    {
        $this->roles = $roles;
    }

    public function handle(array $request, callable $next)
    {
        if (!Auth::check() || !Auth::hasRole($this->roles)) {
            http_response_code(403);
            echo 'Forbidden';
            return null;
        }

        return $next();
    }
}

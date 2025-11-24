<?php
declare(strict_types=1);

class CsrfMiddleware
{
    public function __construct(array $params = [])
    {
    }

    public function handle(array $request, callable $next)
    {
        if (!isset($_SESSION['_token'])) {
            $_SESSION['_token'] = bin2hex(random_bytes(16));
        }

        if (in_array($request['method'], ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            $token = $_POST['_token'] ?? '';

            if (!hash_equals($_SESSION['_token'], $token)) {
                http_response_code(419);
                echo 'CSRF token mismatch';
                exit;
            }
        }

        return $next();
    }

    public static function token(): string
    {
        if (!isset($_SESSION['_token'])) {
            $_SESSION['_token'] = bin2hex(random_bytes(16));
        }

        return $_SESSION['_token'];
    }
}

<?php
declare(strict_types=1);

class Auth
{
    public static function attempt(string $email, string $password): bool
    {
        $stmt = Model::db()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'] ?? $user['email'],
            'email' => $user['email'],
        ];
        $_SESSION['roles'] = self::roles($user['id']);

        return true;
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function logout(): void
    {
        session_destroy();
        session_start();
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            redirect('/login');
        }
    }

    public static function hasRole($roles): bool
    {
        if (empty($roles)) {
            return true;
        }

        $roles = is_array($roles) ? $roles : [$roles];
        $userRoles = $_SESSION['roles'] ?? [];

        return count(array_intersect($roles, $userRoles)) > 0;
    }

    private static function roles(int $userId): array
    {
        $stmt = Model::db()->prepare(
            'SELECT r.name FROM roles r 
             INNER JOIN role_user ru ON ru.role_id = r.id 
             WHERE ru.user_id = :user_id'
        );
        $stmt->execute(['user_id' => $userId]);

        return array_column($stmt->fetchAll(), 'name');
    }
}

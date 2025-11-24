<?php
declare(strict_types=1);

class AuthController extends Controller
{
    public function showLogin(): void
    {
        $error = $_SESSION['auth_error'] ?? null;
        unset($_SESSION['auth_error']);

        $this->view('auth/login', [
            'title' => 'Sign in',
            'error' => $error,
            'csrf' => CsrfMiddleware::token(),
        ], 'layouts/auth');
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $_SESSION['auth_error'] = 'Email and password are required.';
            back();
        }

        if (!Auth::attempt($email, $password)) {
            $_SESSION['auth_error'] = 'Invalid credentials.';
            back();
        }

        redirect('/');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('/login');
    }
}

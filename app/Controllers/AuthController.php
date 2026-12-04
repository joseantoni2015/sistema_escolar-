<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->view('auth/login', [
            'title' => 'Iniciar sesión',
            'error' => $_SESSION['auth_error'] ?? null,
            'standalone' => true,
        ]);
        unset($_SESSION['auth_error']);
    }

    public function login(): void
    {
        $email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
        $password = (string) ($_POST['password'] ?? '');
        $token = (string) ($_POST['_token'] ?? '');

        if (!hash_equals((string) ($_SESSION['_token'] ?? ''), $token)) {
            http_response_code(419);
            $_SESSION['auth_error'] = 'La sesión expiró. Inténtalo de nuevo.';
            $this->redirect('/login');
        }

        if ($email === false || $password === '') {
            $_SESSION['auth_error'] = 'Ingresa un correo y una contraseña válidos.';
            $this->redirect('/login');
        }

        $user = User::findByEmail($email);
        if ($user === null || !password_verify($password, $user['password_hash'])) {
            $_SESSION['auth_error'] = 'El correo o la contraseña no son correctos.';
            $this->redirect('/login');
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
        ];
        $_SESSION['_token'] = bin2hex(random_bytes(32));
        $this->redirect('/');
    }

    public function logout(): void
    {
        $token = (string) ($_POST['_token'] ?? '');
        if (!hash_equals((string) ($_SESSION['_token'] ?? ''), $token)) {
            http_response_code(419);
            return;
        }

        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['_token'] = bin2hex(random_bytes(32));
        $this->redirect('/');
    }
}

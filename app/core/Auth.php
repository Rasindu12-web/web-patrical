<?php
namespace core;

use models\User;

class Auth {
    public static function user(): ?array {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool {
        return !empty($_SESSION['user']);
    }

    public static function attempt(string $email, string $password): bool {
        $u = User::findByEmail($email);
        if (!$u) return false;
        if (!password_verify($password, $u['password_hash'])) return false;

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => (int)$u['id'],
            'name' => $u['name'],
            'email' => $u['email'],
            'role' => $u['role']
        ];
        return true;
    }

    public static function logout(): void {
        unset($_SESSION['user']);
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            if (ini_get('session.use_cookies')) {
                $p = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000, $p['path'] ?? '/', $p['domain'] ?? '', (bool)($p['secure'] ?? false), (bool)($p['httponly'] ?? true));
            }
            session_destroy();
        }
    }

    public static function requireLogin(): void {
        if (!self::check()) {
            header('Location: ' . rtrim(BASE_URL,'/') . '/login');
            exit;
        }
    }

    public static function requireAdmin(): void {
        if (!self::check() || (self::user()['role'] ?? '') !== 'admin') {
            header('Location: ' . rtrim(BASE_URL,'/') . '/admin/login');
            exit;
        }
    }
}

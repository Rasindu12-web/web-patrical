<?php
namespace core;

class Csrf {
    public static function token(): string {
        if (empty($_SESSION[CSRF_KEY])) {
            $_SESSION[CSRF_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[CSRF_KEY];
    }

    public static function check(?string $token): bool {
        if (!$token) return false;
        return hash_equals($_SESSION[CSRF_KEY] ?? '', $token);
    }
}

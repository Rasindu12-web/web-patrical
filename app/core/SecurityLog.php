<?php
declare(strict_types=1);

namespace core;

class SecurityLog {
    public static function authFail(string $route, string $email = ''): void {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $ts = gmdate('Y-m-d\TH:i:s\Z');
        $line = $ts . " AUTH_FAIL route=" . $route . " ip=" . $ip . " email=" . $email . " ua=" . substr($ua,0,160) . "\n";

        if (!defined('STORAGE_PATH')) return;
        $dir = STORAGE_PATH . '/logs';
        if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
        @file_put_contents($dir . '/auth.log', $line, FILE_APPEND);
    }
}

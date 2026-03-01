<?php
declare(strict_types=1);

namespace core;

class Recaptcha {
    public static function enabled(): bool {
        return defined('RECAPTCHA_SECRET') && RECAPTCHA_SECRET !== '' && defined('RECAPTCHA_SITE_KEY') && RECAPTCHA_SITE_KEY !== '';
    }

    public static function verify(?string $token, ?string $ip = null): bool {
        // If keys are not set, do not block local/dev environments.
        if (!self::enabled()) {
            return true;
        }
        if (!$token) return false;

        $data = http_build_query([
            'secret' => RECAPTCHA_SECRET,
            'response' => $token,
            'remoteip' => $ip ?? ($_SERVER['REMOTE_ADDR'] ?? null),
        ]);

        $opts = [
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $data,
                'timeout' => 5,
            ],
        ];
        $ctx = stream_context_create($opts);
        $resp = @file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, $ctx);
        if ($resp === false) return false;

        $json = json_decode($resp, true);
        return is_array($json) && !empty($json['success']);
    }
}

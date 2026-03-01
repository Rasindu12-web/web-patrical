<?php
namespace core;

/**
 * Simple rate limiter (per key) using APCu when available, otherwise file-based.
 */
class RateLimiter {
    private static function now(): int { return time(); }

    private static function hasApcu(): bool {
        return function_exists('apcu_fetch') && (bool)ini_get('apc.enabled');
    }

    private static function storeGet(string $k): ?array {
        if (self::hasApcu()) {
            $v = apcu_fetch($k);
            return is_array($v) ? $v : null;
        }
        $file = sys_get_temp_dir() . '/rl_' . hash('sha256', $k) . '.json';
        if (!is_file($file)) return null;
        $raw = @file_get_contents($file);
        if ($raw === false) return null;
        $v = json_decode($raw, true);
        return is_array($v) ? $v : null;
    }

    private static function storeSet(string $k, array $v, int $ttl): void {
        $v['_exp'] = self::now() + $ttl;
        if (self::hasApcu()) {
            apcu_store($k, $v, $ttl);
            return;
        }
        $file = sys_get_temp_dir() . '/rl_' . hash('sha256', $k) . '.json';
        @file_put_contents($file, json_encode($v), LOCK_EX);
    }

    /**
     * Sliding-window counter:
     * - $max attempts per $windowSeconds.
     * Returns [allowed(bool), remaining(int), retryAfter(int seconds)]
     */
    public static function check(string $key, int $max, int $windowSeconds): array {
        $now = self::now();
        $data = self::storeGet($key);

        if (!$data || !isset($data['ts']) || !isset($data['count']) || (($data['_exp'] ?? 0) < $now)) {
            $data = ['ts' => $now, 'count' => 0];
        }

        if (($data['ts'] + $windowSeconds) <= $now) {
            $data['ts'] = $now;
            $data['count'] = 0;
        }

        $data['count']++;
        $remaining = max(0, $max - $data['count']);
        $retryAfter = max(0, ($data['ts'] + $windowSeconds) - $now);

        self::storeSet($key, $data, max(60, $windowSeconds));
        return [($data['count'] <= $max), $remaining, $retryAfter];
    }
}

<?php
namespace core;

class Validator {
    public static function str(?string $v, int $min=0, int $max=10000): string {
        $v = trim((string)$v);
        if (mb_strlen($v) < $min) throw new \InvalidArgumentException("Too short");
        if (mb_strlen($v) > $max) throw new \InvalidArgumentException("Too long");
        return $v;
    }
    public static function email(?string $v): string {
        $v = trim((string)$v);
        if (!filter_var($v, FILTER_VALIDATE_EMAIL)) throw new \InvalidArgumentException("Invalid email");
        return $v;
    }
    public static function int($v, int $min=null, int $max=null): int {
        if (!is_numeric($v)) throw new \InvalidArgumentException("Invalid number");
        $i = (int)$v;
        if ($min !== null && $i < $min) throw new \InvalidArgumentException("Too small");
        if ($max !== null && $i > $max) throw new \InvalidArgumentException("Too big");
        return $i;
    }
    public static function money($v): float {
        if (!is_numeric($v)) throw new \InvalidArgumentException("Invalid amount");
        return round((float)$v, 2);
    }
}

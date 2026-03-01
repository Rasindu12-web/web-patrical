<?php
namespace models;

class Brand {
    public static function all(): array {
        $st = DB->query("SELECT id,name FROM brands ORDER BY name ASC");
        return $st->fetchAll();
    }
    public static function create(string $name): int {
        $st = DB->prepare("INSERT INTO brands (name) VALUES (?)");
        $st->execute([$name]);
        return (int)DB->lastInsertId();
    }
    public static function delete(int $id): void {
        $st = DB->prepare("DELETE FROM brands WHERE id=?");
        $st->execute([$id]);
    }
}

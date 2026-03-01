<?php
namespace models;

class User {
    public static function find(int $id): ?array {
        $st = DB->prepare("SELECT id,name,email,role,phone,address,created_at FROM users WHERE id=? LIMIT 1");
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public static function findByEmail(string $email): ?array {
        $st = DB->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
        $st->execute([$email]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public static function create(string $name, string $email, string $password): int {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $st = DB->prepare("INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,'user')");
        $st->execute([$name,$email,$hash]);
        return (int)DB->lastInsertId();
    }

    public static function updateProfile(int $id, string $name, string $phone, string $address): void {
        $st = DB->prepare("UPDATE users SET name=?, phone=?, address=? WHERE id=?");
        $st->execute([$name, $phone ?: null, $address ?: null, $id]);
    }

    public static function all(): array {
        $st = DB->query("SELECT id,name,email,role,created_at FROM users ORDER BY id DESC");
        return $st->fetchAll();
    }

    public static function setRole(int $id, string $role): void {
        $st = DB->prepare("UPDATE users SET role=? WHERE id=?");
        $st->execute([$role,$id]);
    }


    public static function setTotpSecret(int $id, string $secret): void {
        $st = DB->prepare("UPDATE users SET totp_secret=?, totp_enabled=0 WHERE id=?");
        $st->execute([$secret, $id]);
    }

    public static function enableTotp(int $id): void {
        $st = DB->prepare("UPDATE users SET totp_enabled=1 WHERE id=?");
        $st->execute([$id]);
    }

    public static function disableTotp(int $id): void {
        $st = DB->prepare("UPDATE users SET totp_enabled=0, totp_secret=NULL WHERE id=?");
        $st->execute([$id]);
    }
}

<?php
namespace models;

class Prescription {
    public static function create(int $userId, string $filePath): int {
        $st = DB->prepare("INSERT INTO prescriptions (user_id,file_path,status) VALUES (?,?, 'Pending')");
        $st->execute([$userId,$filePath]);
        return (int)DB->lastInsertId();
    }

    public static function byUser(int $userId): array {
        $st = DB->prepare("SELECT id,status,admin_note,created_at FROM prescriptions WHERE user_id=? ORDER BY id DESC");
        $st->execute([$userId]);
        return $st->fetchAll();
    }

    public static function all(): array {
        $sql="SELECT pr.*, u.email FROM prescriptions pr JOIN users u ON u.id=pr.user_id ORDER BY pr.id DESC";
        return DB->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array {
        $st=DB->prepare("SELECT * FROM prescriptions WHERE id=? LIMIT 1");
        $st->execute([$id]);
        $r=$st->fetch();
        return $r ?: null;
    }

    public static function decision(int $id, string $status, string $note=''): void {
        $st=DB->prepare("UPDATE prescriptions SET status=?, admin_note=?, updated_at=NOW() WHERE id=?");
        $st->execute([$status, $note ?: null, $id]);
    }
}

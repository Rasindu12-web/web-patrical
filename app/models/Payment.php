<?php
namespace models;

class Payment {
    public static function getByOrder(int $orderId): ?array {
        $st = DB->prepare("SELECT * FROM payments WHERE order_id=? LIMIT 1");
        $st->execute([$orderId]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public static function submitSlip(int $orderId, string $fileName): void {
        $st = DB->prepare("UPDATE payments SET slip_path=?, status='Submitted', updated_at=NOW() WHERE order_id=?");
        $st->execute([$fileName,$orderId]);
    }

    public static function all(): array {
        $sql="SELECT p.*, o.order_number, u.email
              FROM payments p
              JOIN orders o ON o.id=p.order_id
              JOIN users u ON u.id=o.user_id
              ORDER BY p.id DESC";
        return DB->query($sql)->fetchAll();
    }

    public static function verify(int $paymentId, string $status, string $note=''): void {
        DB->beginTransaction();
        try {
            $st = DB->prepare("UPDATE payments SET status=?, admin_note=?, updated_at=NOW() WHERE id=?");
            $st->execute([$status, $note ?: null, $paymentId]);

            // if approved -> mark order Verified
            if ($status === 'Approved') {
                $oSt = DB->prepare("UPDATE orders o JOIN payments p ON p.order_id=o.id SET o.status='Verified', o.updated_at=NOW() WHERE p.id=?");
                $oSt->execute([$paymentId]);
            }
            DB->commit();
        } catch (\Throwable $e) {
            DB->rollBack();
            throw $e;
        }
    }
}

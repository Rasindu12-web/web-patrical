<?php
namespace models;

class Order {
    public static function create(array $o, array $items): int {
        DB->beginTransaction();
        try {
            $st = DB->prepare("INSERT INTO orders (user_id,order_number,status,payment_method,delivery_fee,subtotal,total,delivery_name,delivery_phone,delivery_address,notes)
                               VALUES (?,?, 'Pending', ?, ?, ?, ?, ?, ?, ?, ?)");
            $st->execute([
                $o['user_id'], $o['order_number'], $o['payment_method'],
                $o['delivery_fee'], $o['subtotal'], $o['total'],
                $o['delivery_name'], $o['delivery_phone'], $o['delivery_address'],
                $o['notes'] ?? null
            ]);
            $orderId = (int)DB->lastInsertId();

            $itSt = DB->prepare("INSERT INTO order_items (order_id,product_id,product_name,unit_price,qty,line_total) VALUES (?,?,?,?,?,?)");
            $stockSt = DB->prepare("UPDATE products SET stock=stock-? WHERE id=? AND stock>=?");
            foreach ($items as $it) {
                $itSt->execute([$orderId,$it['product_id'],$it['product_name'],$it['unit_price'],$it['qty'],$it['line_total']]);
                $stockSt->execute([$it['qty'],$it['product_id'],$it['qty']]);
                if ($stockSt->rowCount() !== 1) throw new \RuntimeException("Stock update failed");
            }

            // Create payment record
            $pSt = DB->prepare("INSERT INTO payments (order_id,method,amount,status) VALUES (?,?,?,?)");
            $status = ($o['payment_method'] === 'COD') ? 'Pending' : 'Submitted';
            $pSt->execute([$orderId,$o['payment_method'],$o['total'],$status]);

            DB->commit();
            return $orderId;
        } catch (\Throwable $e) {
            DB->rollBack();
            throw $e;
        }
    }

    public static function get(int $id): ?array {
        $st = DB->prepare("SELECT o.*, u.email FROM orders o JOIN users u ON u.id=o.user_id WHERE o.id=? LIMIT 1");
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public static function items(int $orderId): array {
        $st = DB->prepare("SELECT * FROM order_items WHERE order_id=? ORDER BY id ASC");
        $st->execute([$orderId]);
        return $st->fetchAll();
    }

    public static function byUser(int $userId): array {
        $sql="SELECT o.id,o.order_number,o.status,o.total,o.created_at,
                    (SELECT p.status FROM payments p WHERE p.order_id=o.id LIMIT 1) AS payment_status
              FROM orders o
              WHERE o.user_id=?
              ORDER BY o.id DESC";
        $st = DB->prepare($sql);
        $st->execute([$userId]);
        return $st->fetchAll();
    }

    public static function all(): array {
        $sql="SELECT o.id,o.order_number,o.status,o.total,o.created_at,u.email,
                    (SELECT p.status FROM payments p WHERE p.order_id=o.id LIMIT 1) AS payment_status
              FROM orders o
              JOIN users u ON u.id=o.user_id
              ORDER BY o.id DESC";
        return DB->query($sql)->fetchAll();
    }

    public static function updateStatus(int $id, string $status): void {
        $st = DB->prepare("UPDATE orders SET status=?, updated_at=NOW() WHERE id=?");
        $st->execute([$status,$id]);
    }

    public static function stats(): array {
        $total = (int)(DB->query("SELECT COUNT(*) AS c FROM orders")->fetch()['c'] ?? 0);
        $pending = (int)(DB->query("SELECT COUNT(*) AS c FROM orders WHERE status='Pending'")->fetch()['c'] ?? 0);
        $rev = (float)(DB->query("SELECT COALESCE(SUM(total),0) AS s FROM orders WHERE status IN ('Processing','Shipped','Delivered')")->fetch()['s'] ?? 0);
        return ['total_orders'=>$total,'pending_orders'=>$pending,'revenue'=>$rev];
    }
}

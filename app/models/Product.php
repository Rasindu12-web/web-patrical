<?php
namespace models;

class Product {
    public static function find(int $id): ?array {
        $sql = "SELECT p.*, c.name AS category_name, b.name AS brand_name
                FROM products p
                JOIN categories c ON c.id=p.category_id
                JOIN brands b ON b.id=p.brand_id
                WHERE p.id=? AND p.is_active=1
                LIMIT 1";
        $st = DB->prepare($sql);
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public static function list(array $filters, int $page, int $perPage): array {
        $where = ["p.is_active=1"];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = "p.name LIKE ?";
            $params[] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['category_id'])) {
            $where[] = "p.category_id = ?";
            $params[] = (int)$filters['category_id'];
        }
        if (!empty($filters['brand_id'])) {
            $where[] = "p.brand_id = ?";
            $params[] = (int)$filters['brand_id'];
        }
        $min = $filters['min_price'] ?? null;
        if ($min !== null && $min !== '') {
            $where[] = "p.price >= ?";
            $params[] = (float)$min;
        }
        $max = $filters['max_price'] ?? null;
        if ($max !== null && $max !== '') {
            $where[] = "p.price <= ?";
            $params[] = (float)$max;
        }
        if (!empty($filters['in_stock'])) {
            $where[] = "p.stock > 0";
        }

        $order = "p.id DESC";
        switch ($filters['sort'] ?? '') {
            case 'price_asc': $order = "p.price ASC"; break;
            case 'price_desc': $order = "p.price DESC"; break;
            case 'name_asc': $order = "p.name ASC"; break;
        }

        $whereSql = implode(" AND ", $where);

        $countSt = DB->prepare("SELECT COUNT(*) AS cnt FROM products p WHERE $whereSql");
        $countSt->execute($params);
        $total = (int)($countSt->fetch()['cnt'] ?? 0);

        $offset = ($page - 1) * $perPage;
        $sql = "SELECT p.id,p.name,p.price,p.stock,p.image,c.name AS category_name,b.name AS brand_name
                FROM products p
                JOIN categories c ON c.id=p.category_id
                JOIN brands b ON b.id=p.brand_id
                WHERE $whereSql
                ORDER BY $order
                LIMIT $perPage OFFSET $offset";
        $st = DB->prepare($sql);
        $st->execute($params);
        return ['items'=>$st->fetchAll(), 'total'=>$total];
    }

    public static function search(string $q, int $limit=8): array {
        $st = DB->prepare("SELECT id,name,price FROM products WHERE is_active=1 AND name LIKE ? ORDER BY stock DESC, id DESC LIMIT $limit");
        $st->execute(['%'.$q.'%']);
        return $st->fetchAll();
    }

    public static function adminAll(): array {
        $sql="SELECT p.id,p.category_id,p.brand_id,p.name,p.price,p.stock,p.image,c.name AS category_name,b.name AS brand_name
              FROM products p
              JOIN categories c ON c.id=p.category_id
              JOIN brands b ON b.id=p.brand_id
              ORDER BY p.id DESC";
        return DB->query($sql)->fetchAll();
    }

    public static function create(array $d): int {
        $sql="INSERT INTO products (category_id,brand_id,name,price,stock,description,dosage,warnings,image,is_active)
              VALUES (?,?,?,?,?,?,?,?,?,1)";
        $st=DB->prepare($sql);
        $st->execute([
            $d['category_id'],$d['brand_id'],$d['name'],$d['price'],$d['stock'],
            $d['description'],$d['dosage'],$d['warnings'],$d['image']
        ]);
        return (int)DB->lastInsertId();
    }

    public static function update(int $id, array $d): void {
        $sql="UPDATE products SET category_id=?,brand_id=?,name=?,price=?,stock=?,description=?,dosage=?,warnings=?,image=?,updated_at=NOW() WHERE id=?";
        $st=DB->prepare($sql);
        $st->execute([
            $d['category_id'],$d['brand_id'],$d['name'],$d['price'],$d['stock'],
            $d['description'],$d['dosage'],$d['warnings'],$d['image'],$id
        ]);
    }

    public static function delete(int $id): void {
        $st=DB->prepare("DELETE FROM products WHERE id=?");
        $st->execute([$id]);
    }

    public static function lowStock(int $threshold=10): array {
        $st = DB->prepare("SELECT id,name,stock FROM products WHERE is_active=1 AND stock <= ? ORDER BY stock ASC, id ASC LIMIT 20");
        $st->execute([$threshold]);
        return $st->fetchAll();
    }
}
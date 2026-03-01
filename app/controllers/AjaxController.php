<?php
namespace controllers;

use core\Controller;
use core\Csrf;
use core\Validator;
use models\Product;

class AjaxController extends Controller {

    public function search(): void {
        $q = trim((string)($_GET['q'] ?? ''));
        if ($q === '' || mb_strlen($q) < 1) {
            $this->json(['success'=>false,'message'=>'Query required','data'=>[]], 400);
            return;
        }
        $items = Product::search($q, 8);
        $this->json(['success'=>true,'message'=>'OK','data'=>['items'=>$items]]);
    }

    public function cartAdd(): void {
        $this->requireCsrf();
        $pid = Validator::int($_POST['product_id'] ?? 0, 1);
        $qty = Validator::int($_POST['qty'] ?? 1, 1, 99);
        $p = Product::find($pid);
        if (!$p) { $this->json(['success'=>false,'message'=>'Product not found','data'=>[]],404); return; }
        if ((int)$p['stock'] <= 0) { $this->json(['success'=>false,'message'=>'Out of stock','data'=>[]],400); return; }

        $_SESSION['cart'] = $_SESSION['cart'] ?? [];
        $current = (int)($_SESSION['cart'][$pid] ?? 0);
        $new = min(99, $current + $qty);
        $new = min($new, (int)$p['stock']);
        $_SESSION['cart'][$pid] = $new;

        $this->json(['success'=>true,'message'=>'Added to cart','data'=>['cart_count'=>$this->cartCount()]]);
    }

    public function cartUpdate(): void {
        $this->requireCsrf();
        $pid = Validator::int($_POST['product_id'] ?? 0, 1);
        $qty = Validator::int($_POST['qty'] ?? 1, 1, 99);
        $p = Product::find($pid);
        if (!$p) { $this->json(['success'=>false,'message'=>'Product not found','data'=>[]],404); return; }

        $_SESSION['cart'] = $_SESSION['cart'] ?? [];
        $qty = min($qty, max(1, (int)$p['stock']));
        $_SESSION['cart'][$pid] = $qty;
        $this->json(['success'=>true,'message'=>'Updated','data'=>['cart_count'=>$this->cartCount()]]);
    }

    public function cartRemove(): void {
        $this->requireCsrf();
        $pid = Validator::int($_POST['product_id'] ?? 0, 1);
        $_SESSION['cart'] = $_SESSION['cart'] ?? [];
        unset($_SESSION['cart'][$pid]);
        $this->json(['success'=>true,'message'=>'Removed','data'=>['cart_count'=>$this->cartCount()]]);
    }

    public function cartClear(): void {
        $this->requireCsrf();
        $_SESSION['cart'] = [];
        $this->json(['success'=>true,'message'=>'Cleared','data'=>['cart_count'=>0]]);
    }

    private function cartCount(): int {
        $count = 0;
        foreach (($_SESSION['cart'] ?? []) as $q) $count += (int)$q;
        return $count;
    }

    private function requireCsrf(): void {
        if (!Csrf::check($_POST['csrf'] ?? null)) {
            $this->json(['success'=>false,'message'=>'Invalid CSRF token','data'=>[]], 403);
            exit;
        }
    }
}

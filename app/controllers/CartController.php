<?php
namespace controllers;

use core\Controller;
use models\Product;
use models\Settings;

class CartController extends Controller {
    public function index(): void {
        $settings=Settings::get();
        $cart = $_SESSION['cart'] ?? [];
        $items=[];
        $subtotal=0;
        foreach ($cart as $pid => $qty) {
            $p = Product::find((int)$pid);
            if (!$p) continue;
            $line = $qty * (float)$p['price'];
            $subtotal += $line;
            $items[] = ['p'=>$p, 'qty'=>$qty, 'line_total'=>$line];
        }
        $this->view('cart', ['settings'=>$settings,'items'=>$items,'subtotal'=>$subtotal]);
    }
}

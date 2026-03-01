<?php
namespace controllers;

use core\Controller;
use core\Auth;
use core\Csrf;
use core\Validator;
use models\Product;
use models\Order;
use models\Payment;
use models\Settings;

class OrderController extends Controller {
    public function checkout(): void {
        Auth::requireLogin();
        $settings = Settings::get();
        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) { $this->flash('error','Your cart is empty'); $this->redirect('/cart'); }

        $items=[]; $subtotal=0;
        foreach ($cart as $pid=>$qty) {
            $p = Product::find((int)$pid);
            if (!$p) continue;
            $line = (int)$qty * (float)$p['price'];
            $subtotal += $line;
            $items[] = ['p'=>$p,'qty'=>(int)$qty,'line_total'=>$line];
        }
        $deliveryFee = (float)($settings['delivery_fee'] ?? 0);
        $total = $subtotal + $deliveryFee;

        $this->view('checkout', [
            'settings'=>$settings,
            'items'=>$items,
            'subtotal'=>$subtotal,
            'deliveryFee'=>$deliveryFee,
            'total'=>$total
        ]);
    }

    public function placeOrder(): void {
        Auth::requireLogin();
        if (!Csrf::check($_POST['csrf'] ?? null)) {
            $this->flash('error','Invalid CSRF token');
            $this->redirect('/checkout');
        }
        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) { $this->flash('error','Your cart is empty'); $this->redirect('/cart'); }

        $settings = Settings::get();

        try {
            $deliveryName = Validator::str($_POST['delivery_name'] ?? '', 2, 120);
            $deliveryPhone = Validator::str($_POST['delivery_phone'] ?? '', 5, 40);
            $deliveryAddress = Validator::str($_POST['delivery_address'] ?? '', 5, 5000);
            $notes = trim((string)($_POST['notes'] ?? ''));
            $paymentMethod = ($_POST['payment_method'] ?? 'COD') === 'BANK_TRANSFER' ? 'BANK_TRANSFER' : 'COD';

            $items=[]; $subtotal=0;
            foreach ($cart as $pid=>$qty) {
                $p = Product::find((int)$pid);
                if (!$p) throw new \RuntimeException("Product not found");
                $qty = (int)$qty;
                if ($qty < 1) continue;
                if ((int)$p['stock'] < $qty) throw new \RuntimeException("Not enough stock: ".$p['name']);
                $line = $qty * (float)$p['price'];
                $subtotal += $line;
                $items[] = [
                    'product_id'=>(int)$p['id'],
                    'product_name'=>$p['name'],
                    'unit_price'=>(float)$p['price'],
                    'qty'=>$qty,
                    'line_total'=>$line
                ];
            }

            $deliveryFee = (float)($settings['delivery_fee'] ?? 0);
            $total = $subtotal + $deliveryFee;
            $orderNumber = 'HC' . date('Ymd') . '-' . random_int(1000,9999);

            $orderId = Order::create([
                'user_id'=>(int)Auth::user()['id'],
                'order_number'=>$orderNumber,
                'payment_method'=>$paymentMethod,
                'delivery_fee'=>$deliveryFee,
                'subtotal'=>$subtotal,
                'total'=>$total,
                'delivery_name'=>$deliveryName,
                'delivery_phone'=>$deliveryPhone,
                'delivery_address'=>$deliveryAddress,
                'notes'=>$notes,
            ], $items);

            // Bank transfer slip upload
            if ($paymentMethod === 'BANK_TRANSFER') {
                if (!isset($_FILES['slip']) || $_FILES['slip']['error'] !== UPLOAD_ERR_OK) {
                    throw new \RuntimeException("Please upload payment slip for bank transfer");
                }
                $path = $this->storeSlip($_FILES['slip'], $orderId);
                \models\Payment::submitSlip($orderId, $path);
            }

            $_SESSION['cart'] = [];
            $this->flash('success',"Order placed! Order No: $orderNumber");
            $this->redirect('/invoice?id=' . $orderId);
        } catch (\Throwable $e) {
            $this->flash('error', $e->getMessage());
            $this->redirect('/checkout');
        }
    }

    private function storeSlip(array $file, int $orderId): string {
        $allowed = ['image/jpeg','image/png','application/pdf'];
        if (!in_array($file['type'], $allowed, true)) throw new \RuntimeException("Invalid slip type");
        if ($file['size'] > MAX_UPLOAD_BYTES) throw new \RuntimeException("Slip too large (max 5MB)");
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $safeExt = preg_replace('/[^a-zA-Z0-9]/', '', $ext);
        $name = 'slip_' . $orderId . '_' . time() . '.' . strtolower($safeExt);
        $dest = STORAGE_PATH . '/slips/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $dest)) throw new \RuntimeException("Upload failed");
        return $name; // stored in storage/slips
    }

    public function invoice(): void {
        Auth::requireLogin();
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) $this->redirect('/profile');

        $o = Order::get($id);
        if (!$o || (int)$o['user_id'] !== (int)Auth::user()['id']) {
            $this->flash('error','Invoice not found');
            $this->redirect('/profile');
        }
        $items = Order::items($id);
        $pay = Payment::getByOrder($id);
        $this->view('invoice', ['settings'=>Settings::get(),'o'=>$o,'items'=>$items,'pay'=>$pay]);
    }
}

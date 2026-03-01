<?php
namespace controllers\Admin;

use core\Controller;
use core\Auth;
use core\Csrf;
use core\Validator;
use models\Order;
use models\Settings;

class OrderController extends Controller {
    public function index(): void {
        Auth::requireAdmin();
        $this->adminView('admin/orders/index', ['settings'=>Settings::get(),'items'=>Order::all()]);
    }

    // NOTE: do not name this method "view" because base Controller already has a protected view()
    // method used for rendering templates. Naming an action "view" causes a PHP fatal error due
    // to incompatible method signatures.
    public function show(): void {
        Auth::requireAdmin();
        $id=(int)($_GET['id'] ?? 0);
        $o = \models\Order::get($id);
        if (!$o) { $this->flash('error','Not found'); $this->redirect('/admin/orders'); }
        $items = \models\Order::items($id);
        $pay = \models\Payment::getByOrder($id);
        $this->adminView('admin/orders/view', ['settings'=>Settings::get(),'o'=>$o,'items'=>$items,'pay'=>$pay]);
    }

    public function updateStatus(): void {
        Auth::requireAdmin();
        if (!Csrf::check($_POST['csrf'] ?? null)) { $this->flash('error','Invalid CSRF'); $this->redirect('/admin/orders'); }
        $id=(int)($_POST['id'] ?? 0);
        $status=$_POST['status'] ?? 'Pending';
        $allowed=['Pending','Verified','Processing','Shipped','Delivered','Cancelled'];
        if (!in_array($status,$allowed,true)) $status='Pending';
        Order::updateStatus($id,$status);
        $this->flash('success','Status updated');
        $this->redirect('/admin/orders/show?id='.$id);
    }

    public function exportCsv(): void {
        Auth::requireAdmin();
        $rows = Order::all();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="orders.csv"');
        $out=fopen('php://output','w');
        fputcsv($out, ['id','order_number','user_email','status','payment_status','total','created_at']);
        foreach ($rows as $r) {
            fputcsv($out, [$r['id'],$r['order_number'],$r['email'],$r['status'],$r['payment_status'],$r['total'],$r['created_at']]);
        }
        fclose($out);
        exit;
    }
}

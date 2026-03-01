<?php
namespace controllers\Admin;

use core\Controller;
use core\Auth;
use core\Csrf;
use models\Payment;
use models\Settings;

class PaymentController extends Controller {
    public function index(): void {
        Auth::requireAdmin();
        $this->adminView('admin/payments', ['settings'=>Settings::get(),'items'=>Payment::all()]);
    }

    public function verify(): void {
        Auth::requireAdmin();
        if (!Csrf::check($_POST['csrf'] ?? null)) { $this->flash('error','Invalid CSRF'); $this->redirect('/admin/payments'); }
        $id=(int)($_POST['id'] ?? 0);
        $status=$_POST['status'] ?? 'Pending';
        $note=trim((string)($_POST['note'] ?? ''));
        $allowed=['Approved','Rejected'];
        if (!in_array($status,$allowed,true)) $status='Rejected';
        Payment::verify($id,$status,$note);
        $this->flash('success','Payment updated');
        $this->redirect('/admin/payments');
    }
}

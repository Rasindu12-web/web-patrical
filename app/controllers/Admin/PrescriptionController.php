<?php
namespace controllers\Admin;

use core\Controller;
use core\Auth;
use core\Csrf;
use models\Prescription;
use models\Settings;

class PrescriptionController extends Controller {
    public function index(): void {
        Auth::requireAdmin();
        $this->adminView('admin/prescriptions', ['settings'=>Settings::get(),'items'=>Prescription::all()]);
    }

    public function decision(): void {
        Auth::requireAdmin();
        if (!Csrf::check($_POST['csrf'] ?? null)) { $this->flash('error','Invalid CSRF'); $this->redirect('/admin/prescriptions'); }
        $id=(int)($_POST['id'] ?? 0);
        $status=$_POST['status'] ?? 'Pending';
        $note=trim((string)($_POST['note'] ?? ''));
        $allowed=['Approved','Rejected'];
        if (!in_array($status,$allowed,true)) $status='Rejected';
        Prescription::decision($id,$status,$note);
        $this->flash('success','Updated');
        $this->redirect('/admin/prescriptions');
    }
}

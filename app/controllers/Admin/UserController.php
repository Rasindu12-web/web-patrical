<?php
namespace controllers\Admin;

use core\Controller;
use core\Auth;
use core\Csrf;
use models\User;
use models\Settings;

class UserController extends Controller {
    public function index(): void {
        Auth::requireAdmin();
        $this->adminView('admin/users', ['settings'=>Settings::get(),'items'=>User::all()]);
    }

    public function role(): void {
        Auth::requireAdmin();
        if (!Csrf::check($_POST['csrf'] ?? null)) { $this->flash('error','Invalid CSRF'); $this->redirect('/admin/users'); }
        $id=(int)($_POST['id'] ?? 0);
        $role=($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';
        if ($id === 1) { $this->flash('error','Cannot change main admin'); $this->redirect('/admin/users'); }
        User::setRole($id,$role);
        $this->flash('success','Role updated');
        $this->redirect('/admin/users');
    }
}

<?php
namespace controllers\Admin;

use core\Controller;
use core\Auth;
use core\Csrf;
use core\Validator;
use models\Category;
use models\Settings;

class CategoryController extends Controller {
    public function index(): void {
        Auth::requireAdmin();
        $this->adminView('admin/categories', ['settings'=>Settings::get(),'items'=>Category::all()]);
    }
    public function store(): void {
        Auth::requireAdmin();
        if (!Csrf::check($_POST['csrf'] ?? null)) { $this->flash('error','Invalid CSRF'); $this->redirect('/admin/categories'); }
        try { Category::create(Validator::str($_POST['name'] ?? '', 2, 120)); $this->flash('success','Saved'); }
        catch (\Throwable $e) { $this->flash('error','Invalid name'); }
        $this->redirect('/admin/categories');
    }
    public function delete(): void {
        Auth::requireAdmin();
        if (!Csrf::check($_POST['csrf'] ?? null)) { $this->flash('error','Invalid CSRF'); $this->redirect('/admin/categories'); }
        Category::delete((int)($_POST['id'] ?? 0));
        $this->flash('success','Deleted');
        $this->redirect('/admin/categories');
    }
}

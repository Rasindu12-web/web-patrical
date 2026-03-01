<?php
namespace controllers\Admin;

use core\Controller;
use core\Auth;
use core\Csrf;
use core\Validator;
use models\Brand;
use models\Settings;

class BrandController extends Controller {
    public function index(): void {
        Auth::requireAdmin();
        $this->adminView('admin/brands', ['settings'=>Settings::get(),'items'=>Brand::all()]);
    }
    public function store(): void {
        Auth::requireAdmin();
        if (!Csrf::check($_POST['csrf'] ?? null)) { $this->flash('error','Invalid CSRF'); $this->redirect('/admin/brands'); }
        try { Brand::create(Validator::str($_POST['name'] ?? '', 2, 120)); $this->flash('success','Saved'); }
        catch (\Throwable $e) { $this->flash('error','Invalid name'); }
        $this->redirect('/admin/brands');
    }
    public function delete(): void {
        Auth::requireAdmin();
        if (!Csrf::check($_POST['csrf'] ?? null)) { $this->flash('error','Invalid CSRF'); $this->redirect('/admin/brands'); }
        Brand::delete((int)($_POST['id'] ?? 0));
        $this->flash('success','Deleted');
        $this->redirect('/admin/brands');
    }
}

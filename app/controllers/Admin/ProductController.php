<?php
namespace controllers\Admin;

use core\Controller;
use core\Auth;
use core\Csrf;
use core\Validator;
use models\Product;
use models\Category;
use models\Brand;
use models\Settings;

class ProductController extends Controller {
    public function index(): void {
        Auth::requireAdmin();
        $this->adminView('admin/products/index', [
            'settings'=>Settings::get(),
            'items'=>Product::adminAll()
        ]);
    }

    public function create(): void {
        Auth::requireAdmin();
        $this->adminView('admin/products/create', [
            'settings'=>Settings::get(),
            'categories'=>Category::all(),
            'brands'=>Brand::all()
        ]);
    }

    public function store(): void {
        Auth::requireAdmin();
        if (!Csrf::check($_POST['csrf'] ?? null)) { $this->flash('error','Invalid CSRF'); $this->redirect('/admin/products/create'); }
        try {
            $d = $this->validateForm();
            $d['image'] = trim((string)($_POST['image'] ?? 'plumbing.svg')) ?: 'plumbing.svg';
            Product::create($d);
            $this->flash('success','Product created');
            $this->redirect('/admin/products');
        } catch (\Throwable $e) {
            $this->flash('error',$e->getMessage());
            $this->redirect('/admin/products/create');
        }
    }

    public function edit(): void {
        Auth::requireAdmin();
        $id = (int)($_GET['id'] ?? 0);
        $p = Product::find($id);
        if (!$p) { $this->flash('error','Not found'); $this->redirect('/admin/products'); }
        $this->adminView('admin/products/edit', [
            'settings'=>Settings::get(),
            'p'=>$p,
            'categories'=>Category::all(),
            'brands'=>Brand::all()
        ]);
    }

    public function update(): void {
        Auth::requireAdmin();
        if (!Csrf::check($_POST['csrf'] ?? null)) { $this->flash('error','Invalid CSRF'); $this->redirect('/admin/products'); }
        $id = (int)($_POST['id'] ?? 0);
        try {
            $d = $this->validateForm();
            $currentImage = trim((string)($_POST['current_image'] ?? 'default.png'));
            $selected = trim((string)($_POST['image'] ?? ''));
            $d['image'] = $selected ?: $currentImage;
            Product::update($id, $d);
            $this->flash('success','Product updated');
        } catch (\Throwable $e) {
            $this->flash('error',$e->getMessage());
        }
        $this->redirect('/admin/products');
    }

    public function delete(): void {
        Auth::requireAdmin();
        if (!Csrf::check($_POST['csrf'] ?? null)) { $this->flash('error','Invalid CSRF'); $this->redirect('/admin/products'); }
        $id = (int)($_POST['id'] ?? 0);
        Product::delete($id);
        $this->flash('success','Deleted');
        $this->redirect('/admin/products');
    }

    private function validateForm(): array {
        return [
            'category_id' => Validator::int($_POST['category_id'] ?? 0, 1),
            'brand_id' => Validator::int($_POST['brand_id'] ?? 0, 1),
            'name' => Validator::str($_POST['name'] ?? '', 2, 200),
            'price' => Validator::money($_POST['price'] ?? 0),
            'stock' => Validator::int($_POST['stock'] ?? 0, 0, 999999),
            'description' => trim((string)($_POST['description'] ?? '')),
            'dosage' => trim((string)($_POST['dosage'] ?? '')),
            'warnings' => trim((string)($_POST['warnings'] ?? '')),
        ];
    }

    private function handleImageUpload(?array $file): ?string {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) throw new \RuntimeException("Image upload error");
        $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
        $type = $file['type'] ?? '';
        if (!isset($allowed[$type])) throw new \RuntimeException("Only JPG/PNG/WEBP images allowed");
        if (($file['size'] ?? 0) > MAX_UPLOAD_BYTES) throw new \RuntimeException("Image too large (max 5MB)");
        $ext = $allowed[$type];
        $name = 'p_' . time() . '_' . random_int(1000,9999) . '.' . $ext;
        $dest = PUBLIC_PATH . '/uploads/products/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $dest)) throw new \RuntimeException("Upload failed");
        return $name;
    }
}

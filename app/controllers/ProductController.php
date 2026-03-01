<?php
namespace controllers;

use core\Controller;
use core\Validator;
use models\Product;
use models\Category;
use models\Brand;
use models\Settings;

class ProductController extends Controller {
    public function index(): void {
        $settings = Settings::get();
        $page = max(1, (int)($_GET['page'] ?? 1));
        $filters = [
            'q' => trim((string)($_GET['q'] ?? '')),
            'category_id' => (int)($_GET['category_id'] ?? 0),
            'brand_id' => (int)($_GET['brand_id'] ?? 0),
            'min_price' => $_GET['min_price'] ?? null,
            'max_price' => $_GET['max_price'] ?? null,
            'in_stock' => isset($_GET['in_stock']) ? 1 : 0,
            'sort' => $_GET['sort'] ?? '',
        ];
        $perPage = 12;
        $res = Product::list($filters, $page, $perPage);
        $totalPages = (int)ceil(($res['total'] ?: 0) / $perPage);

        $this->view('products', [
            'settings'=>$settings,
            'items'=>$res['items'],
            'total'=>$res['total'],
            'page'=>$page,
            'totalPages'=>$totalPages,
            'filters'=>$filters,
            'categories'=>Category::all(),
            'brands'=>Brand::all(),
        ]);
    }

    public function show(): void {
        $settings = Settings::get();
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) { $this->redirect('/products'); }
        $p = Product::find($id);
        if (!$p) { $this->flash('error','Product not found'); $this->redirect('/products'); }
        $this->view('product_details', ['settings'=>$settings, 'p'=>$p]);
    }
}

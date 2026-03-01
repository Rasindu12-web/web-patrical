<?php
namespace controllers;

use core\Controller;
use models\Product;
use models\Settings;

class HomeController extends Controller {
    public function index(): void {
        $settings = Settings::get();
        // featured: first 7 for coverflow
        $list = Product::list([], 1, 7);
        $featured = $list['items'];
        $this->view('home', ['settings'=>$settings, 'featured'=>$featured]);
    }
}

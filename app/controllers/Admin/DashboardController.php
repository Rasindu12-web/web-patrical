<?php
namespace controllers\Admin;

use core\Controller;
use core\Auth;
use models\Order;
use models\Product;
use models\Settings;

class DashboardController extends Controller {
    public function index(): void {
        Auth::requireAdmin();
        $settings = Settings::get();
        $stats = Order::stats();
        $low = Product::lowStock(10);
        $orders = Order::all();
        // chart: counts by status
        $byStatus = ['Pending'=>0,'Verified'=>0,'Processing'=>0,'Shipped'=>0,'Delivered'=>0,'Cancelled'=>0];
        foreach ($orders as $o) { $byStatus[$o['status']] = ($byStatus[$o['status']] ?? 0) + 1; }

        $this->adminView('admin/dashboard', [
            'settings'=>$settings,
            'stats'=>$stats,
            'low'=>$low,
            'byStatus'=>$byStatus
        ]);
    }
}

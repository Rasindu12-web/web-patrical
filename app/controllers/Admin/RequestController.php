<?php
namespace controllers\Admin;

use core\Controller;
use core\Auth;
use core\Csrf;
use models\Settings;

class RequestController extends Controller {

    public function index(): void {
        Auth::requireAdmin();
        $settings = Settings::get();

        $st = DB->query("SELECT r.*, 
                                c.name AS category_name,
                                p.name AS service_name
                         FROM service_requests r
                         JOIN categories c ON c.id = r.category_id
                         LEFT JOIN products p ON p.id = r.service_id
                         ORDER BY r.id DESC");
        $items = $st->fetchAll();

        $this->adminView('admin/requests/index', [
            'settings'=>$settings,
            'items'=>$items,
        ]);
    }

    public function updateStatus(): void {
        Auth::requireAdmin();
        if (!Csrf::check($_POST['csrf'] ?? null)) {
            $this->flash('error','Invalid CSRF token');
            $this->redirect('/admin/requests');
        }

        $id = (int)($_POST['id'] ?? 0);
        $status = (string)($_POST['status'] ?? '');
        $allowed = ['new','contacted','scheduled','completed','cancelled'];

        if ($id<=0 || !in_array($status, $allowed, true)) {
            $this->flash('error','Invalid request');
            $this->redirect('/admin/requests');
        }

        $st = DB->prepare("UPDATE service_requests SET status=?, updated_at=NOW() WHERE id=?");
        $st->execute([$status, $id]);

        $this->flash('success','Status updated');
        $this->redirect('/admin/requests');
    }
}

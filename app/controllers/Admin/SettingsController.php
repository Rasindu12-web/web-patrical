<?php
namespace controllers\Admin;

use core\Controller;
use core\Auth;
use core\Csrf;
use core\Validator;
use models\Settings;

class SettingsController extends Controller {
    public function index(): void {
        Auth::requireAdmin();
        $this->adminView('admin/settings', ['settings'=>Settings::get()]);
    }

    public function save(): void {
        Auth::requireAdmin();
        if (!Csrf::check($_POST['csrf'] ?? null)) { $this->flash('error','Invalid CSRF'); $this->redirect('/admin/settings'); }
        try {
            $data = [
                'site_name' => Validator::str($_POST['site_name'] ?? '', 2, 120),
                'hotline' => Validator::str($_POST['hotline'] ?? '', 0, 50),
                'delivery_fee' => Validator::money($_POST['delivery_fee'] ?? 0),
                'bank_name' => Validator::str($_POST['bank_name'] ?? '', 0, 120),
                'bank_account_name' => Validator::str($_POST['bank_account_name'] ?? '', 0, 120),
                'bank_account_number' => Validator::str($_POST['bank_account_number'] ?? '', 0, 80),
                'bank_branch' => Validator::str($_POST['bank_branch'] ?? '', 0, 120),
                'facebook' => Validator::str($_POST['facebook'] ?? '', 0, 255),
                'instagram' => Validator::str($_POST['instagram'] ?? '', 0, 255),
                'whatsapp' => Validator::str($_POST['whatsapp'] ?? '', 0, 255),
            ];
            Settings::save($data);
            $this->flash('success','Settings saved');
        } catch (\Throwable $e) {
            $this->flash('error','Invalid settings');
        }
        $this->redirect('/admin/settings');
    }
}

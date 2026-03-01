<?php
namespace controllers\Admin;

use core\Controller;
use core\Csrf;
use core\Validator;
use core\Recaptcha;
use core\RateLimiter;
use core\SecurityLog;
use models\Settings;
use models\User;

class AdminAuthController extends Controller {

    public function login(): void {
        $this->view('admin/login', ['settings' => Settings::get()], 'admin/layouts/auth');
    }

    public function loginPost(): void {
        if (!Csrf::check($_POST['csrf'] ?? null)) {
            $this->flash('error', 'Invalid CSRF token');
            $this->redirect('/admin/login');
        }

        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

        if (!Recaptcha::verify($_POST['g-recaptcha-response'] ?? null, $ip)) {
            $this->flash('error', 'reCAPTCHA verification failed.');
            $this->redirect('/admin/login');
        }

        $emailKey = strtolower(trim((string)($_POST['email'] ?? '')));
        $key = 'admin_login:' . $ip . ':' . $emailKey;
        [$ok, $remaining, $retryAfter] = RateLimiter::check($key, 8, 600); // 8 tries / 10 minutes
        if (!$ok) {
            $this->flash('error', 'Too many attempts. Try again in ' . $retryAfter . ' seconds.');
            $this->redirect('/admin/login');
        }

        try {
            $email = Validator::email($_POST['email'] ?? '');
            $password = Validator::str($_POST['password'] ?? '', 6, 100);

            $u = User::findByEmail($email);

            if (!$u || ($u['role'] ?? '') !== 'admin' || !password_verify($password, $u['password_hash'] ?? '')) {
                SecurityLog::authFail('/admin/login', $emailKey);
                $this->flash('error', 'Invalid admin credentials');
                $this->redirect('/admin/login');
            }

            // Finalize login (NO 2FA)
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int)$u['id'],
                'name' => $u['name'],
                'email' => $u['email'],
                'role' => $u['role'],
            ];

            $this->flash('success', 'Welcome admin');
            $this->redirect('/admin/dashboard');

        } catch (\Throwable $e) {
            $this->flash('error', 'Invalid input');
            $this->redirect('/admin/login');
        }
    }

    public function logout(): void {
        unset($_SESSION['user']);
        $this->redirect('/admin/login');
    }
}

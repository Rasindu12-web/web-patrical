<?php
namespace controllers;

use core\Controller;
use core\Auth;
use core\Csrf;
use core\Validator;
use core\Recaptcha;
use core\RateLimiter;
use core\SecurityLog;
use models\User;
use models\Order;
use models\Settings;

class AuthController extends Controller {
    public function login(): void { $this->view('login', ['settings'=>Settings::get()]); }

    public function loginPost(): void {
        if (!Csrf::check($_POST['csrf'] ?? null)) {
            $this->flash('error','Invalid CSRF token');
            $this->redirect('/login');
        }

        

$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
if (!Recaptcha::verify($_POST['g-recaptcha-response'] ?? null, $ip)) {
    $this->flash('error','reCAPTCHA verification failed.');
    $this->redirect('/login');
}

$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $emailKey = strtolower(trim((string)($_POST['email'] ?? '')));
        $key = 'login:' . $ip . ':' . $emailKey;
        [$ok, $remaining, $retryAfter] = RateLimiter::check($key, 8, 600); // 8 tries / 10 minutes
        if (!$ok) {
            $this->flash('error', 'Too many attempts. Try again in ' . $retryAfter . ' seconds.');
            $this->redirect('/login');
        }

        try {
            $email = Validator::email($_POST['email'] ?? '');
            $password = Validator::str($_POST['password'] ?? '', 6, 100);
            if (Auth::attempt($email, $password)) {
                $this->flash('success','Login success');
                $this->redirect('/');
            }
            SecurityLog::authFail('/login', $emailKey);
            $this->flash('error','Invalid email or password');
        } catch (\Throwable $e) {
            $this->flash('error','Please enter valid credentials');
        }
        $this->redirect('/login');
    }

    public function register(): void { $this->view('register', ['settings'=>Settings::get()]); }

    public function registerPost(): void {
        if (!Csrf::check($_POST['csrf'] ?? null)) {
            $this->flash('error','Invalid CSRF token');
            $this->redirect('/register');
        }
        try {
            $name = Validator::str($_POST['name'] ?? '', 2, 120);
            $email = Validator::email($_POST['email'] ?? '');
            $password = Validator::str($_POST['password'] ?? '', 6, 100);

            if (User::findByEmail($email)) {
                $this->flash('error','Email already used');
                $this->redirect('/register');
            }

            User::create($name, $email, $password);
            $this->flash('success','Account created, please login');
            $this->redirect('/login');
        } catch (\Throwable $e) {
            $this->flash('error','Please fill all fields correctly');
            $this->redirect('/register');
        }
    }

    public function logout(): void {
        Auth::logout();
        $this->flash('success','Logged out');
        $this->redirect('/');
    }

    public function profile(): void {
        Auth::requireLogin();
        $u = User::find((int)Auth::user()['id']);
        $orders = Order::byUser((int)Auth::user()['id']);
        $this->view('profile', ['settings'=>Settings::get(),'u'=>$u,'orders'=>$orders]);
    }

    public function profilePost(): void {
        Auth::requireLogin();
        if (!Csrf::check($_POST['csrf'] ?? null)) {
            $this->flash('error','Invalid CSRF token');
            $this->redirect('/profile');
        }
        try {
            $name = Validator::str($_POST['name'] ?? '', 2, 120);
            $phone = Validator::str($_POST['phone'] ?? '', 0, 40);
            $address = Validator::str($_POST['address'] ?? '', 0, 5000);
            User::updateProfile((int)Auth::user()['id'], $name, $phone, $address);
            $_SESSION['user']['name'] = $name;
            $this->flash('success','Profile updated');
        } catch (\Throwable $e) {
            $this->flash('error','Invalid profile data');
        }
        $this->redirect('/profile');
    }
}

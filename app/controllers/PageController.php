<?php
namespace controllers;

use core\Controller;
use core\Csrf;
use core\Validator;
use core\Recaptcha;
use models\Settings;
use models\Product;
use models\Category;

class PageController extends Controller {
    public function about(): void { $this->view('about', ['settings'=>Settings::get()]); }
    public function delivery(): void { $this->view('delivery_info', ['settings'=>Settings::get()]); }
    public function offers(): void { $this->view('offers', ['settings'=>Settings::get()]); }
    public function contact(): void { $this->view('contact', ['settings'=>Settings::get()]); }

    public function contactPost(): void {
        if (!Csrf::check($_POST['csrf'] ?? null)) {
            $this->flash('error','Invalid CSRF token'); 
            $this->redirect('/contact');
        }
        try {
            $name = Validator::str($_POST['name'] ?? '', 2, 120);
            $email = Validator::email($_POST['email'] ?? '');
            $subject = Validator::str($_POST['subject'] ?? '', 2, 200);
            $message = Validator::str($_POST['message'] ?? '', 5, 5000);
            $st = DB->prepare("INSERT INTO contact_messages (name,email,subject,message) VALUES (?,?,?,?)");
            $st->execute([$name,$email,$subject,$message]);
            $this->flash('success','Message sent successfully!');
        } catch (\Throwable $e) {
            $this->flash('error','Please fill all fields correctly.');
        }
        $this->redirect('/contact');
    
    }

    public function requestService(): void {
        $settings = Settings::get();
        $serviceId = (int)($_GET['service_id'] ?? 0);
        $service = $serviceId>0 ? Product::find($serviceId) : null;
        $this->view('request_service', [
            'settings'=>$settings,
            'service'=>$service,
            'categories'=>Category::all(),
        ]);
    }

    public function requestServicePost(): void {
        if (!Csrf::check($_POST['csrf'] ?? null)) {
            $this->flash('error','Invalid CSRF token');
            $this->redirect('/request-service');
        }
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        if (!Recaptcha::verify($_POST['g-recaptcha-response'] ?? null, $ip)) {
            $this->flash('error','reCAPTCHA verification failed.');
            $this->redirect('/request-service');
        }

try {
            $name = Validator::str($_POST['name'] ?? '', 2, 120);
            $phone = Validator::str($_POST['phone'] ?? '', 7, 40);
            $email = trim((string)($_POST['email'] ?? ''));
            if ($email !== '') { $email = Validator::email($email); } else { $email = null; }
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $serviceId = (int)($_POST['service_id'] ?? 0);
            $address = Validator::str($_POST['address'] ?? '', 3, 500);
            $preferred = trim((string)($_POST['preferred_date'] ?? ''));
            $notes = trim((string)($_POST['notes'] ?? ''));
            if ($categoryId<=0) { throw new \Exception('category'); }

            $st = DB->prepare("INSERT INTO service_requests (service_id, category_id, name, phone, email, address, preferred_date, notes, status) VALUES (?,?,?,?,?,?,?,?, 'new')");
            $st->execute([$serviceId?:null, $categoryId, $name, $phone, $email, $address, $preferred?:null, $notes?:null]);

            $this->flash('success','Request submitted! We will contact you shortly.');
            $this->redirect('/request-service');
        } catch (\Throwable $e) {
            $this->flash('error','Please fill the form correctly.');
            $this->redirect('/request-service');
        }
    }
}
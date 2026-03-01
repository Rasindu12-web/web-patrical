<?php
namespace controllers;

use core\Controller;
use core\Auth;
use core\Csrf;
use models\Prescription;
use models\Settings;

class PrescriptionController extends Controller {
    public function index(): void {
        Auth::requireLogin();
        $list = Prescription::byUser((int)Auth::user()['id']);
        $this->view('prescription', ['settings'=>Settings::get(),'list'=>$list]);
    }

    public function upload(): void {
        Auth::requireLogin();
        if (!Csrf::check($_POST['csrf'] ?? null)) {
            $this->flash('error','Invalid CSRF token');
            $this->redirect('/prescription');
        }
        try {
            if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
                throw new \RuntimeException("Please choose a file");
            }
            $file = $_FILES['file'];
            $allowed = ['image/jpeg','image/png','application/pdf'];
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!in_array($mime, $allowed, true)) throw new \RuntimeException("Only JPG/PNG/PDF allowed");
            if ($file['size'] > MAX_UPLOAD_BYTES) throw new \RuntimeException("File too large (max 5MB)");

            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $ext = preg_replace('/[^a-z0-9]/','',$ext);
            $name = 'presc_' . (int)Auth::user()['id'] . '_' . time() . '.' . $ext;
            $dest = STORAGE_PATH . '/prescriptions/' . $name;
            if (!move_uploaded_file($file['tmp_name'], $dest)) throw new \RuntimeException("Upload failed");

            Prescription::create((int)Auth::user()['id'], $name);
            $this->flash('success','Prescription uploaded');
        } catch (\Throwable $e) {
            $this->flash('error', $e->getMessage());
        }
        $this->redirect('/prescription');
    }
}

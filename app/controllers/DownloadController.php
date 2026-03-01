<?php
namespace controllers;

use core\Controller;
use core\Auth;
use models\Payment;
use models\Prescription;

class DownloadController extends Controller {
    public function file(): void {
        Auth::requireLogin();
        $type = $_GET['type'] ?? '';
        $id = (int)($_GET['id'] ?? 0);

        if ($type === 'slip') {
            // Admin only for slips
        }

        if ($type === 'slip') {
            Auth::requireAdmin();
            $st = DB->prepare("SELECT slip_path FROM payments WHERE id=? LIMIT 1");
            $st->execute([$id]);
            $r = $st->fetch();
            if (!$r || empty($r['slip_path'])) { http_response_code(404); echo "Not found"; return; }
            $path = PUBLIC_PATH . '/uploads/slips/' . basename($r['slip_path']);
            $this->sendFile($path);
            return;
        }

        if ($type === 'prescription') {
            // user can download own prescription OR admin
            $pr = Prescription::find($id);
            if (!$pr) { http_response_code(404); echo "Not found"; return; }
            if (!Auth::isAdmin() && (int)$pr['user_id'] !== (int)Auth::id()) { http_response_code(403); echo "Forbidden"; return; }
            $path = PUBLIC_PATH . '/uploads/prescriptions/' . basename($pr['file_path']);
            $this->sendFile($path);
            return;
        }

        http_response_code(400);
        echo "Bad request";
    }

    private function sendFile(string $path): void {
        if (!is_file($path)) { http_response_code(404); echo "Not found"; return; }
        $mime = mime_content_type($path) ?: 'application/octet-stream';
        header('Content-Type: '.$mime);
        header('Content-Length: '.filesize($path));
        header('Content-Disposition: attachment; filename="'.basename($path).'"');
        readfile($path);
        exit;
    }
}

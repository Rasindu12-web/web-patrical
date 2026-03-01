<?php
namespace controllers;

use core\Controller;
use core\Auth;
use models\Payment;
use models\Prescription;

class FileController extends Controller {
    public function download(): void {
        Auth::requireAdmin();

        $type = $_GET['type'] ?? '';
        $id = (int)($_GET['id'] ?? 0);

        $file = null;
        $diskPath = null;
        $downloadName = null;

        if ($type === 'slip') {
            $p = Payment::all(); // not ideal but quick
            foreach ($p as $row) {
                if ((int)$row['id'] === $id) { $file = $row['slip_path']; break; }
            }
            if ($file) { $diskPath = STORAGE_PATH . '/slips/' . $file; $downloadName = $file; }
        } elseif ($type === 'prescription') {
            $pr = Prescription::find($id);
            if ($pr) { $file = $pr['file_path']; $diskPath = STORAGE_PATH . '/prescriptions/' . $file; $downloadName = $file; }
        }

        // harden path traversal
        $file = $file ? basename((string)$file) : null;
        if ($diskPath) {
            $real = realpath($diskPath);
            $root = realpath(STORAGE_PATH);
            if (!$real || !$root || strpos($real, $root) !== 0) {
                http_response_code(404);
                echo "File not found";
                return;
            }
            $diskPath = $real;
        }

        if (!$diskPath || !is_file($diskPath)) {
            http_response_code(404);
            echo "File not found";
            return;
        }

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.basename($downloadName).'"');
        header('Content-Length: ' . filesize($diskPath));
        readfile($diskPath);
        exit;
    }
}

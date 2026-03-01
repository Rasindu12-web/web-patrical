<?php
namespace core;

class Controller {
    protected function view(string $view, array $data = [], string $layout = 'layouts/main'): void {
        $GLOBALS['__view'] = $view;
        extract($data, EXTR_SKIP);
        $viewFile = ROOT_PATH . '/app/views/' . $view . '.php';
        if (!file_exists($viewFile)) { throw new \RuntimeException("View not found: $viewFile"); }
        $layoutFile = ROOT_PATH . '/app/views/' . $layout . '.php';
        include $layoutFile;
    }

    protected function adminView(string $view, array $data = [], string $layout = 'admin/layouts/main'): void {
        $this->view($view, $data, $layout);
    }

    protected function redirect(string $path): void {
        header('Location: ' . $this->url($path));
        exit;
    }

    protected function url(string $path): string {
        $base = rtrim(BASE_URL, '/');
        return $base . ($path === '/' ? '/' : $path);
    }

    protected function json(array $payload, int $code=200): void {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload);
        exit;
    }

    protected function flash(string $type, string $message): void {
        $_SESSION['flash'][] = ['type'=>$type, 'message'=>$message];
    }
}

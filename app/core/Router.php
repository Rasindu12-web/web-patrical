<?php
namespace core;

class Router {
    private array $routes = ['GET'=>[], 'POST'=>[]];

    public function get(string $path, string $handler): void { $this->routes['GET'][$path] = $handler; }
    public function post(string $path, string $handler): void { $this->routes['POST'][$path] = $handler; }

    private function normalizePath(string $uri): string {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';
        // If project in subfolder, trim /public part already included in BASE_URL, so keep raw path.
        // Ensure leading slash
        if ($path === '') $path = '/';
        return rtrim($path, '/') ?: '/';
    }

    public function dispatch(string $method, string $uri): void {
        $method = strtoupper($method);
        $path = $this->normalizePath($uri);

        // If installed inside a subfolder, remove that prefix (publicDir)
        $publicDir = parse_url(BASE_URL, PHP_URL_PATH) ?? '';
        $publicDir = rtrim($publicDir, '/');
        // str_starts_with() exists in PHP 8+. Some XAMPP installs still ship older PHP.
        // Use a compatible prefix check.
        $startsWith = function (string $haystack, string $needle): bool {
            return $needle === '' || substr($haystack, 0, strlen($needle)) === $needle;
        };

        if ($publicDir && $startsWith($path, $publicDir)) {
            $path = substr($path, strlen($publicDir)) ?: '/';
            $path = rtrim($path, '/') ?: '/';
        }

        $handler = $this->routes[$method][$path] ?? null;

        // fallback: /product.php?id=... style
        if (!$handler && $path === '/product.php') {
            $handler = $this->routes[$method]['/product'] ?? null;
            $path = '/product';
        }

        if (!$handler) {
            http_response_code(404);
            echo "404 Not Found";
            return;
        }

        [$class, $action] = explode('@', $handler);
        if (!class_exists($class)) { throw new \RuntimeException("Controller not found: $class"); }
        $controller = new $class();
        if (!method_exists($controller, $action)) { throw new \RuntimeException("Action not found: $handler"); }
        $controller->$action();
    }
}

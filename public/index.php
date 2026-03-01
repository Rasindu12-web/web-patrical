<?php
declare(strict_types=1);

// ---- Security hardening (sessions + headers) ----
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_secure', $https ? '1' : '0');
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.sid_length', '48');
ini_set('session.sid_bits_per_character', '6');

session_set_cookie_params([
  'lifetime' => 0,
  'path' => '/',
  'domain' => '',
  'secure' => $https,
  'httponly' => true,
  'samesite' => 'Lax',
]);

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
header('Cross-Origin-Opener-Policy: same-origin');
header('Cross-Origin-Resource-Policy: same-origin');
header('Cross-Origin-Embedder-Policy: require-corp');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https://www.google.com https://www.gstatic.com; style-src 'self' 'unsafe-inline'; script-src 'self' https://www.google.com/recaptcha/ https://www.gstatic.com/recaptcha/; frame-src https://www.google.com/recaptcha/; object-src 'none'; base-uri 'self'; frame-ancestors 'none'");

// Enable ONLY when HTTPS is working:
// if ($https) header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');

session_start();

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/config/database.php';

spl_autoload_register(function ($class) {
    $baseDir = __DIR__ . '/../app/';
    $class = ltrim($class, '\\');
    $file = $baseDir . str_replace(['\\', '..'], ['/', ''], $class) . '.php';
    if (file_exists($file)) { require_once $file; }
});

use core\Router;

$router = new Router();

// User routes
$router->get('/', 'controllers\\HomeController@index');
$router->get('/home', 'controllers\\HomeController@index');
$router->get('/services', 'controllers\\ProductController@index');
$router->get('/products', 'controllers\\ProductController@index'); // backward compatibility
$router->get('/service', 'controllers\\ProductController@show');
$router->get('/product', 'controllers\\ProductController@show'); // backward compatibility
$router->get('/cart', 'controllers\\CartController@index');
$router->get('/checkout', 'controllers\\OrderController@checkout');
$router->post('/checkout', 'controllers\\OrderController@placeOrder');
$router->get('/prescription', 'controllers\\PrescriptionController@index');
$router->post('/prescription/upload', 'controllers\\PrescriptionController@upload');
$router->get('/login', 'controllers\\AuthController@login');
$router->post('/login', 'controllers\\AuthController@loginPost');
$router->get('/register', 'controllers\\AuthController@register');
$router->post('/register', 'controllers\\AuthController@registerPost');
$router->get('/logout', 'controllers\\AuthController@logout');
$router->get('/profile', 'controllers\\AuthController@profile');
$router->post('/profile', 'controllers\\AuthController@profilePost');

$router->get('/about', 'controllers\\PageController@about');
$router->get('/delivery-info', 'controllers\\PageController@delivery');
$router->get('/offers', 'controllers\\PageController@offers');
$router->get('/contact', 'controllers\\PageController@contact');
$router->post('/contact', 'controllers\\PageController@contactPost');

// Service request
$router->get('/request-service', 'controllers\\PageController@requestService');
$router->post('/request-service', 'controllers\\PageController@requestServicePost');

// AJAX JSON endpoints
$router->get('/ajax/search', 'controllers\\AjaxController@search');
$router->post('/ajax/cart/add', 'controllers\\AjaxController@cartAdd');
$router->post('/ajax/cart/update', 'controllers\\AjaxController@cartUpdate');
$router->post('/ajax/cart/remove', 'controllers\\AjaxController@cartRemove');
$router->post('/ajax/cart/clear', 'controllers\\AjaxController@cartClear');

// Secure download for slips/prescriptions
$router->get('/download', 'controllers\\DownloadController@file');

// Invoice
$router->get('/invoice', 'controllers\\OrderController@invoice');

// Admin routes
$router->get('/admin/login', 'controllers\\Admin\\AdminAuthController@login');
$router->post('/admin/login', 'controllers\\Admin\\AdminAuthController@loginPost');

$router->get('/admin/logout', 'controllers\\Admin\\AdminAuthController@logout');

$router->get('/admin', 'controllers\\Admin\\DashboardController@index');
$router->get('/admin/dashboard', 'controllers\\Admin\\DashboardController@index');

$router->get('/admin/products', 'controllers\\Admin\\ProductController@index');
$router->get('/admin/products/create', 'controllers\\Admin\\ProductController@create');
$router->post('/admin/products/store', 'controllers\\Admin\\ProductController@store');
$router->get('/admin/products/edit', 'controllers\\Admin\\ProductController@edit');
$router->post('/admin/products/update', 'controllers\\Admin\\ProductController@update');
$router->post('/admin/products/delete', 'controllers\\Admin\\ProductController@delete');

$router->get('/admin/categories', 'controllers\\Admin\\CategoryController@index');
$router->post('/admin/categories/store', 'controllers\\Admin\\CategoryController@store');
$router->post('/admin/categories/delete', 'controllers\\Admin\\CategoryController@delete');

$router->get('/admin/brands', 'controllers\\Admin\\BrandController@index');
$router->post('/admin/brands/store', 'controllers\\Admin\\BrandController@store');
$router->post('/admin/brands/delete', 'controllers\\Admin\\BrandController@delete');

$router->get('/admin/orders', 'controllers\\Admin\\OrderController@index');
$router->get('/admin/orders/show', 'controllers\\Admin\\OrderController@show');
$router->post('/admin/orders/status', 'controllers\\Admin\\OrderController@updateStatus');
$router->get('/admin/orders/export', 'controllers\\Admin\\OrderController@exportCsv');

$router->get('/admin/payments', 'controllers\\Admin\\PaymentController@index');
$router->post('/admin/payments/verify', 'controllers\\Admin\\PaymentController@verify');

$router->get('/admin/prescriptions', 'controllers\\Admin\\PrescriptionController@index');
$router->post('/admin/prescriptions/decision', 'controllers\\Admin\\PrescriptionController@decision');

$router->get('/admin/users', 'controllers\\Admin\\UserController@index');
$router->post('/admin/users/role', 'controllers\\Admin\\UserController@role');


$router->get('/admin/categories', 'controllers\\Admin\\CategoryController@index');
$router->post('/admin/categories/store', 'controllers\\Admin\\CategoryController@store');
$router->post('/admin/categories/delete', 'controllers\\Admin\\CategoryController@delete');

$router->get('/admin/brands', 'controllers\\Admin\\BrandController@index');
$router->post('/admin/brands/store', 'controllers\\Admin\\BrandController@store');
$router->post('/admin/brands/delete', 'controllers\\Admin\\BrandController@delete');

$router->get('/admin/users', 'controllers\\Admin\\UserController@index');
$router->post('/admin/users/role', 'controllers\\Admin\\UserController@role');

$router->get('/admin/orders/export', 'controllers\\Admin\\OrderController@exportCsv');

$router->get('/admin/requests', 'controllers\\Admin\\RequestController@index');
$router->post('/admin/requests/status', 'controllers\\Admin\\RequestController@updateStatus');

$router->get('/admin/settings', 'controllers\\Admin\\SettingsController@index');
$router->post('/admin/settings', 'controllers\\Admin\\SettingsController@save');

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);

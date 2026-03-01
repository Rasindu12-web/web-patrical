<?php
declare(strict_types=1);

// Base URL (auto-detect)
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$publicDir = rtrim(str_replace('\\','/', dirname($scriptName)), '/');
define('BASE_URL', $scheme . '://' . $host . $publicDir);

// Paths
define('APP_PATH', dirname(__DIR__));
define('ROOT_PATH', dirname(APP_PATH));
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('STORAGE_PATH', ROOT_PATH . '/storage');

// App settings
define('APP_NAME_DEFAULT','Livera Service Center');

// Security
define('CSRF_KEY', 'csrf_token');


// reCAPTCHA v2 (checkbox)
define('RECAPTCHA_SITE_KEY', getenv('RECAPTCHA_SITE_KEY') ?: '');
define('RECAPTCHA_SECRET', getenv('RECAPTCHA_SECRET') ?: '');

define('MAX_UPLOAD_BYTES', 5 * 1024 * 1024); // 5MB

// Session defaults
if (!isset($_SESSION['flash'])) { $_SESSION['flash'] = []; }

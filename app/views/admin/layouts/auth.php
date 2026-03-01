<?php
use core\Csrf;
use models\Settings;

// Resilient: if a controller forgets to pass $settings, load it here.
if (!isset($settings) || !is_array($settings)) {
  $settings = Settings::get();
}

$base = rtrim(BASE_URL,'/');
$csrf = Csrf::token();
$site = $settings['site_name'] ?? APP_NAME_DEFAULT;
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login • <?= htmlspecialchars($site) ?></title>
  <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head>
<body>
  <?php include ROOT_PATH . '/app/views/partials/admin_flash.php'; ?>
  <?php include $viewFile; ?>
  <script>window.__CSRF__="<?= htmlspecialchars($csrf) ?>";</script>
  <script src="<?= $base ?>/assets/js/app.js"></script>
</body>
</html>

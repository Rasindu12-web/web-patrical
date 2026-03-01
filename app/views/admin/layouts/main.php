<?php
use core\Csrf;
use core\Auth;
use models\Settings;

// Resilient: if a controller forgets to pass $settings, load it here.
if (!isset($settings) || !is_array($settings)) {
  $settings = Settings::get();
}

$base=rtrim(BASE_URL,'/');
$csrf=Csrf::token();
$site=$settings['site_name'] ?? APP_NAME_DEFAULT;
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin • <?= htmlspecialchars($site) ?></title>
  <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head>
<body class="admin-body">
  <div class="admin-shell">
    <aside class="admin-aside">
      <div class="admin-brand">
        <div class="brand-badge">LS</div>
        <div>
          <div class="admin-title">Admin Panel</div>
          <div class="muted small"><?= htmlspecialchars($site) ?></div>
        </div>
      </div>
      <nav class="admin-nav">
        <a href="<?= $base ?>/admin/dashboard">Dashboard</a>
        <a href="<?= $base ?>/admin/requests">Service Requests</a>
        <a href="<?= $base ?>/admin/products">Services</a>
        <a href="<?= $base ?>/admin/categories">Service Types</a>
        <a href="<?= $base ?>/admin/users">Users</a>
        <a href="<?= $base ?>/admin/settings">Settings</a>
        <a href="<?= $base ?>/admin/logout">Logout</a>
      </nav>
    </aside>

    <div class="admin-main">
      <header class="admin-top">
        <div class="muted">Logged in as: <?= htmlspecialchars(Auth::user()['email'] ?? '') ?></div>
      </header>

      <div class="admin-content">
        <?php include ROOT_PATH . '/app/views/partials/admin_flash.php'; ?>
        <?php include $viewFile; ?>
      </div>
    </div>
  </div>

  <script>window.__CSRF__ = "<?= htmlspecialchars($csrf) ?>";</script>
  <script src="<?= $base ?>/assets/js/app.js"></script>
</body>
</html>

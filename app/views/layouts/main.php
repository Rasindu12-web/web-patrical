<?php
use core\Csrf;
use core\Auth;
use models\Settings;

// Make layouts resilient: some pages may forget to pass $settings.
if (!isset($settings) || !is_array($settings)) {
  $settings = Settings::get();
}

$csrf = Csrf::token();
$site = $settings['site_name'] ?? APP_NAME_DEFAULT;
$hotline = $settings['hotline'] ?? '';
$cartCount = 0;
$cart = $_SESSION['cart'] ?? [];
foreach ($cart as $q) { $cartCount += (int)$q; }

?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($site) ?></title>
  <?php if (($GLOBALS['__view'] ?? '') === 'home'): ?>
  <link rel="stylesheet" href="<?= rtrim(BASE_URL,'/') ?>/assets/vendor/coverflow/templatemo-3d-coverflow.css">
  <?php endif; ?>
  <link rel="stylesheet" href="<?= rtrim(BASE_URL,'/') ?>/assets/css/style.css">
</head>
<body>
  <?php include ROOT_PATH . '/app/views/partials/header.php'; ?>
  <main class="container">
    <?php include $viewFile; ?>
  </main>
  <?php include ROOT_PATH . '/app/views/partials/footer.php'; ?>

  <script>window.__CSRF__ = "<?= htmlspecialchars($csrf) ?>";</script>
  <script src="<?= rtrim(BASE_URL,'/') ?>/assets/js/app.js"></script>
  <?php if (($GLOBALS['__view'] ?? '') === 'home'): ?>
  <script src="<?= rtrim(BASE_URL,'/') ?>/assets/vendor/coverflow/templatemo-3d-coverflow-scripts.js" defer></script>
  <?php endif; ?>
</body>
</html>

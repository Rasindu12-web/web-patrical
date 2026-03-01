<?php
use core\Auth;
$base = rtrim(BASE_URL,'/');
$site = $settings['site_name'] ?? APP_NAME_DEFAULT;
?>
<header class="hc-header">
  <div class="hc-topbar">
    <div class="hc-topbar-left">
      <span class="pill">Hotline: <?= htmlspecialchars($settings['hotline'] ?? '011-555-1234') ?></span>
      <span class="pill">WhatsApp: <?= htmlspecialchars($settings['whatsapp'] ?? '0700000000') ?></span>
      <span class="pill">Service areas: Colombo • Negombo</span>
    </div>
    <div class="hc-topbar-right">
      <?php if (Auth::check()): ?>
        <span class="pill">Hi, <?= htmlspecialchars(Auth::user()['name']) ?></span>
        <?php if ((Auth::user()['role'] ?? '') === 'admin'): ?>
          <a class="pill link" href="<?= $base ?>/admin/dashboard">Admin</a>
        <?php endif; ?>
        <a class="pill link" href="<?= $base ?>/logout">Logout</a>
      <?php else: ?>
        <a class="pill link" href="<?= $base ?>/login">Login</a>
        <a class="pill link" href="<?= $base ?>/register">Register</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="hc-nav">
    <a class="brand" href="<?= $base ?>/">
      <span class="brand-badge">LS</span>
      <span class="brand-text"><?= htmlspecialchars($site) ?></span>
    </a>

    <form class="search" action="<?= $base ?>/services" method="get" autocomplete="off">
      <input id="searchInput" name="q" type="text" placeholder="Search services..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
      <button type="submit">Search</button>
      <div id="searchSuggestions" class="suggestions"></div>
    </form>

    <nav class="navlinks">
      <a href="<?= $base ?>/">Home</a>
      <a href="<?= $base ?>/services">Services</a>
      <a href="<?= $base ?>/request-service">Request Service</a>
      <a href="<?= $base ?>/about">About</a>
      <a href="<?= $base ?>/contact">Contact</a>
      <?php if (Auth::check()): ?>
        <a href="<?= $base ?>/profile">Profile</a>
      <?php endif; ?>
    </nav>

    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">☰</button>
  </div>

  <div class="hc-nav-mobile" id="navMobile">
    <a href="<?= $base ?>/">Home</a>
    <a href="<?= $base ?>/services">Services</a>
    <a href="<?= $base ?>/request-service">Request Service</a>
    <a href="<?= $base ?>/about">About</a>
    <a href="<?= $base ?>/contact">Contact</a>
    <?php if (Auth::check()): ?><a href="<?= $base ?>/profile">Profile</a><?php endif; ?>
  </div>
</header>


<?php if (!empty($_SESSION['flash'])): ?>
  <div id="flashData" data-flash='<?= json_encode($_SESSION['flash'], JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>'></div>
  <?php $_SESSION['flash'] = []; ?>
<?php endif; ?>

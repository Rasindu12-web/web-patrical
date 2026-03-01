<?php $base = rtrim(BASE_URL,'/'); $site = $settings['site_name'] ?? APP_NAME_DEFAULT; ?>
<footer class="hc-footer">
  <div class="footer-grid">
    <div>
      <div class="footer-brand"><?= htmlspecialchars($site) ?></div>
      <p class="muted">Reliable home services. Fast response. Sri Lanka.</p>
      <div class="footer-pills">
        <span class="pill">Same-day</span>
        <span class="pill">Trusted</span>
        <span class="pill">Quality</span>
      </div>
    </div>
    <div>
      <div class="footer-title">Quick Links</div>
      <a href="<?= $base ?>/services">Services</a>
      <a href="<?= $base ?>/request-service">Request Service</a>
      <a href="<?= $base ?>/about">About</a>
      <a href="<?= $base ?>/contact">Contact</a>
    </div>
    <div>
      <div class="footer-title">Contact</div>
      <div class="muted">Hotline: <?= htmlspecialchars($settings['hotline'] ?? '') ?></div>
      <div class="muted">WhatsApp: <?= htmlspecialchars($settings['whatsapp'] ?? '') ?></div>
      <div class="muted">Address: Pettah, Colombo</div>
    </div>
  </div>
  <div class="footer-bottom">
    <span class="muted">© <?= date('Y') ?> <?= htmlspecialchars($site) ?>. All rights reserved.</span>
  </div>
</footer>

<div id="toastRoot" class="toast-root"></div>

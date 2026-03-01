<?php use core\Csrf; $base=rtrim(BASE_URL,'/'); ?>
<div class="page-head">
  <h1>Contact</h1>
  <p class="muted">Send us a message. We will reply soon.</p>
</div>

<div class="grid2">
  <form class="card pad" method="post" action="<?= $base ?>/contact">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
    <div class="field"><label>Name</label><input name="name" required></div>
    <div class="field"><label>Email</label><input type="email" name="email" required></div>
    <div class="field"><label>Subject</label><input name="subject" required></div>
    <div class="field"><label>Message</label><textarea name="message" rows="4" required></textarea></div>
    <button class="btn primary">Send</button>
  </form>

  <div class="card pad">
    <h3>Our location</h3>
    <p class="muted">Pettah, Colombo (Map section placeholder)</p>
    <div class="map-box">Map</div>
    <hr>
    <div class="muted">
      Hotline: <?= htmlspecialchars($settings['hotline'] ?? '') ?><br>
      WhatsApp: <?= htmlspecialchars($settings['whatsapp'] ?? '') ?><br>
      Facebook: <?= htmlspecialchars($settings['facebook'] ?? '') ?>
    </div>
  </div>
</div>

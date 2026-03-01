<?php $base=rtrim(BASE_URL,'/'); ?>
<div class="page-head">
  <h1>About <?= htmlspecialchars($settings['site_name'] ?? APP_NAME_DEFAULT) ?></h1>
  <p class="muted">Modern service marketplace with trusted technicians and fast response.</p>
</div>

<div class="card pad">
  <h3>Why choose us?</h3>
  <ul class="list">
    <li>Skilled technicians and verified teams</li>
    <li>Secure requests (PDO + CSRF + validation)</li>
    <li>Request tracking: New → Contacted → Scheduled → Completed</li>
  </ul>
</div>

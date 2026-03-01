<?php if (!empty($_SESSION['flash'])): ?>
  <div id="flashData" data-flash='<?= json_encode($_SESSION['flash'], JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>'></div>
  <?php $_SESSION['flash'] = []; ?>
<?php endif; ?>

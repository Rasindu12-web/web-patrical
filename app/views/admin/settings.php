<?php use core\Csrf; $base=rtrim(BASE_URL,'/'); ?>
<h1>Settings</h1>
<form class="card pad" method="post" action="<?= $base ?>/admin/settings">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">

  <div class="grid2">
    <div class="field"><label>Site name</label><input name="site_name" value="<?= htmlspecialchars($settings['site_name'] ?? '') ?>" required></div>
    <div class="field"><label>Hotline</label><input name="hotline" value="<?= htmlspecialchars($settings['hotline'] ?? '') ?>"></div>
  </div>

  <div class="field"><label>Delivery fee (Rs)</label><input type="number" step="0.01" name="delivery_fee" value="<?= htmlspecialchars($settings['delivery_fee'] ?? '0') ?>"></div>

  <h3>Bank details</h3>
  <div class="grid2">
    <div class="field"><label>Bank</label><input name="bank_name" value="<?= htmlspecialchars($settings['bank_name'] ?? '') ?>"></div>
    <div class="field"><label>Account name</label><input name="bank_account_name" value="<?= htmlspecialchars($settings['bank_account_name'] ?? '') ?>"></div>
  </div>
  <div class="grid2">
    <div class="field"><label>Account number</label><input name="bank_account_number" value="<?= htmlspecialchars($settings['bank_account_number'] ?? '') ?>"></div>
    <div class="field"><label>Branch</label><input name="bank_branch" value="<?= htmlspecialchars($settings['bank_branch'] ?? '') ?>"></div>
  </div>

  <h3>Social links</h3>
  <div class="grid2">
    <div class="field"><label>Facebook</label><input name="facebook" value="<?= htmlspecialchars($settings['facebook'] ?? '') ?>"></div>
    <div class="field"><label>Instagram</label><input name="instagram" value="<?= htmlspecialchars($settings['instagram'] ?? '') ?>"></div>
  </div>
  <div class="field"><label>WhatsApp</label><input name="whatsapp" value="<?= htmlspecialchars($settings['whatsapp'] ?? '') ?>"></div>

  <button class="btn primary">Save</button>
</form>

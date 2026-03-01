<?php use core\Csrf; $base=rtrim(BASE_URL,'/'); ?>
<div class="auth">
  <div class="auth-card">
    <h1>Admin Login</h1>
    <form method="post" action="<?= $base ?>/admin/login">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
      <div class="field"><label>Email</label><input type="email" name="email" required value="admin@pharmacy.com"></div>
      <div class="field"><label>Password</label><input type="password" name="password" required value="Admin@123"></div>
      <button class="btn primary full">Login</button>
    </form>
    <p class="muted small"><a href="<?= $base ?>/">Back to site</a></p>
  </div>
</div>
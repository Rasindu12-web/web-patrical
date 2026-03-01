<?php use core\Csrf; $base=rtrim(BASE_URL,'/'); ?>
<div class="auth">
  <div class="auth-card">
    <h1>Login</h1>
    <form method="post" action="<?= $base ?>/login">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
      <div class="field"><label>Email</label><input type="email" name="email" required></div>
      <div class="field"><label>Password</label><input type="password" name="password" required></div>
      <button class="btn primary full">Login</button>
    </form>
    <p class="muted small">No account? <a href="<?= $base ?>/register">Register</a></p>
    <p class="muted small">Admin? <a href="<?= $base ?>/admin/login">Go to admin login</a></p>
  </div>
</div>
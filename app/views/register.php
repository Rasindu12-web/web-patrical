<?php use core\Csrf; $base=rtrim(BASE_URL,'/'); ?>
<div class="auth">
  <div class="auth-card">
    <h1>Create Account</h1>
    <form method="post" action="<?= $base ?>/register">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
      <div class="field"><label>Name</label><input name="name" required></div>
      <div class="field"><label>Email</label><input type="email" name="email" required></div>
      <div class="field"><label>Password</label><input type="password" name="password" required placeholder="Min 6 chars"></div>
      <button class="btn primary full">Register</button>
    </form>
    <p class="muted small">Already have account? <a href="<?= $base ?>/login">Login</a></p>
  </div>
</div>

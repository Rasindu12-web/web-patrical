<?php use core\Csrf; $base=rtrim(BASE_URL,'/'); ?>
<h1>Users</h1>
<div class="card pad">
  <div class="table">
    <div class="tr th"><div>ID</div><div>Name</div><div>Email</div><div>Role</div><div>Created</div><div></div></div>
    <?php foreach ($items as $u): ?>
      <div class="tr">
        <div>#<?= (int)$u['id'] ?></div>
        <div><?= htmlspecialchars($u['name']) ?></div>
        <div class="muted small"><?= htmlspecialchars($u['email']) ?></div>
        <div><span class="pill"><?= htmlspecialchars($u['role']) ?></span></div>
        <div class="muted small"><?= htmlspecialchars($u['created_at']) ?></div>
        <div class="row-end">
          <?php if ((int)$u['id'] !== 1): ?>
            <form method="post" action="<?= $base ?>/admin/users/role">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
              <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
              <select name="role">
                <option value="user" <?= $u['role']==='user'?'selected':'' ?>>user</option>
                <option value="admin" <?= $u['role']==='admin'?'selected':'' ?>>admin</option>
              </select>
              <button class="btn small primary">Update</button>
            </form>
          <?php else: ?>
            <span class="muted small">Main admin</span>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

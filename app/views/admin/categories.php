<?php use core\Csrf; $base=rtrim(BASE_URL,'/'); ?>
<h1>Categories</h1>
<div class="grid2">
  <form class="card pad" method="post" action="<?= $base ?>/admin/categories/store">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
    <div class="field"><label>New category</label><input name="name" required></div>
    <button class="btn primary">Save</button>
  </form>

  <div class="card pad">
    <h3>List</h3>
    <div class="table">
      <div class="tr th"><div>ID</div><div>Name</div><div></div></div>
      <?php foreach ($items as $c): ?>
        <div class="tr">
          <div>#<?= (int)$c['id'] ?></div>
          <div><?= htmlspecialchars($c['name']) ?></div>
          <div class="row-end">
            <form method="post" action="<?= $base ?>/admin/categories/delete" onsubmit="return confirm('Delete?')" style="display:inline">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
              <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
              <button class="btn small ghost">Delete</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

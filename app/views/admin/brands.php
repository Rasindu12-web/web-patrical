<?php use core\Csrf; $base=rtrim(BASE_URL,'/'); ?>
<h1>Brands</h1>
<div class="grid2">
  <form class="card pad" method="post" action="<?= $base ?>/admin/brands/store">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
    <div class="field"><label>New brand</label><input name="name" required></div>
    <button class="btn primary">Save</button>
  </form>

  <div class="card pad">
    <h3>List</h3>
    <div class="table">
      <div class="tr th"><div>ID</div><div>Name</div><div></div></div>
      <?php foreach ($items as $b): ?>
        <div class="tr">
          <div>#<?= (int)$b['id'] ?></div>
          <div><?= htmlspecialchars($b['name']) ?></div>
          <div class="row-end">
            <form method="post" action="<?= $base ?>/admin/brands/delete" onsubmit="return confirm('Delete?')" style="display:inline">
              <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
              <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
              <button class="btn small ghost">Delete</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

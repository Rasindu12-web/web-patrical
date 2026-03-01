<?php
use core\Csrf;
$base=rtrim(BASE_URL,'/');
?>
<div class="row-between">
  <h1>Services</h1>
  <a class="btn primary" href="<?= $base ?>/admin/products/create">+ Add Service</a>
</div>

<div class="card pad">
  <div class="table">
    <div class="tr th">
      <div>ID</div><div>Name</div><div>Category</div><div>Brand</div><div>Price</div><div>Stock</div><div></div>
    </div>
    <?php foreach ($items as $p): ?>
      <div class="tr">
        <div>#<?= (int)$p['id'] ?></div>
        <div><?= htmlspecialchars($p['name']) ?></div>
        <div><?= htmlspecialchars($p['category_name']) ?></div>
        <div><?= htmlspecialchars($p['brand_name']) ?></div>
        <div>Rs <?= htmlspecialchars($p['price']) ?></div>
        <div><span class="pill <?= ((int)$p['stock']<=10)?'warn':'' ?>"><?= (int)$p['stock'] ?></span></div>
        <div class="row-end">
          <a class="btn small outline" href="<?= $base ?>/admin/products/edit?id=<?= (int)$p['id'] ?>">Edit</a>
          <form method="post" action="<?= $base ?>/admin/products/delete" onsubmit="return confirm('Delete?')" style="display:inline">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <button class="btn small ghost" type="submit">Delete</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php use core\Csrf; $base=rtrim(BASE_URL,'/'); ?>
<h1>Edit Service</h1>

<form class="card pad" method="post" action="<?= $base ?>/admin/products/update" enctype="multipart/form-data">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
  <input type="hidden" name="brand_id" value="1">
  <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
  <input type="hidden" name="current_image" value="<?= htmlspecialchars($p['image'] ?? 'default.png') ?>">
  <div class="muted small">Current image: <?= htmlspecialchars($p['image'] ?? 'default.png') ?></div>
  
<div class="grid2">
  <div class="field">
    <label>Category</label>
    <select name="category_id" required>
      <?php foreach ($categories as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= isset($p) && (int)$p['category_id']===(int)$c['id']?'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  </div>

<div class="grid2">
  <div class="field"><label>Name</label><input name="name" required value="<?= htmlspecialchars($p['name'] ?? '') ?>"></div>
  <div class="field"><label>Price (Rs)</label><input type="number" step="0.01" name="price" required value="<?= htmlspecialchars($p['price'] ?? '') ?>"></div>
</div>

<div class="field">
  <label>Image</label>
  <select name="image">
    <option value="plumbing.svg" <?= (isset($p) && ($p['image'] ?? '')==='plumbing.svg')?'selected':'' ?>>plumbing.svg</option>
    <option value="water.svg" <?= (isset($p) && ($p['image'] ?? '')==='water.svg')?'selected':'' ?>>water.svg</option>
    <option value="electrical.svg" <?= (isset($p) && ($p['image'] ?? '')==='electrical.svg')?'selected':'' ?>>electrical.svg</option>
    <option value="cleaning.svg" <?= (isset($p) && ($p['image'] ?? '')==='cleaning.svg')?'selected':'' ?>>cleaning.svg</option>
    <option value="maintenance.svg" <?= (isset($p) && ($p['image'] ?? '')==='maintenance.svg')?'selected':'' ?>>maintenance.svg</option>
  </select>
  <div class="muted small">Images are in /assets/images/services</div>
</div>
<input type="hidden" name="stock" value="1">

<div class="field"><label>Description</label><textarea name="description" rows="3"><?= htmlspecialchars($p['description'] ?? '') ?></textarea></div>
<div class="grid2">
  <div class="field"><label>What's included</label><textarea name="dosage" rows="2"><?= htmlspecialchars($p['dosage'] ?? '') ?></textarea></div>
  <div class="field"><label>Notes</label><textarea name="warnings" rows="2"><?= htmlspecialchars($p['warnings'] ?? '') ?></textarea></div>
</div>

  <button class="btn primary">Update</button>
  <a class="btn ghost" href="<?= $base ?>/admin/products">Back</a>
</form>

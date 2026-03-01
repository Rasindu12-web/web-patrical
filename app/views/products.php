<?php $base=rtrim(BASE_URL,'/'); ?>
<div class="page-head">
  <h1>Services</h1>
  <p class="muted">Choose a service type and request a visit.</p>
</div>

<form class="filters" method="get" action="<?= $base ?>/services">
  <input type="text" name="q" placeholder="Search services..." value="<?= htmlspecialchars($filters['q'] ?? '') ?>">
  <select name="category_id" aria-label="Service type">
    <option value="">All service types</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= (int)$c['id'] ?>" <?= ((int)($filters['category_id'] ?? 0)===(int)$c['id'])?'selected':'' ?>>
        <?= htmlspecialchars($c['name']) ?>
      </option>
    <?php endforeach; ?>
  </select>
  <button class="btn primary" type="submit">Filter</button>
  <a class="btn ghost" href="<?= $base ?>/services">Reset</a>
</form>

<div class="grid product-grid">
  <?php foreach ($items as $p): ?>
    <div class="product-card">
      <a href="<?= $base ?>/service?id=<?= (int)$p['id'] ?>">
        <img src="<?= $base ?>/assets/images/services/<?= htmlspecialchars($p['image'] ?: 'default.png') ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.src='<?= $base ?>/assets/images/placeholder.png'">
      </a>
      <div class="product-body">
        <div class="product-title"><?= htmlspecialchars($p['name']) ?></div>
        <div class="muted small"><?= htmlspecialchars($p['category_name']) ?></div>
        <div class="row-between">
          <div class="price">From Rs <?= htmlspecialchars($p['price']) ?></div>
          <span class="stock-badge <?= ((int)$p['stock']>0)?'in':'out' ?>"><?= ((int)$p['stock']>0)?'In stock':'Out of stock' ?></span>
        </div>
        <div class="actions">
          <button class="btn small primary" data-add-cart="<?= (int)$p['id'] ?>" <?= ((int)$p['stock']<=0)?'disabled':'' ?>>Add to cart</button>
          <a class="btn small outline" href="<?= $base ?>/service?id=<?= (int)$p['id'] ?>">View</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php if ($totalPages > 1): ?>
  <div class="pagination">
    <?php for ($i=1; $i<=$totalPages; $i++): 
      $q = $_GET; $q['page']=$i;
      $url = $base . '/services?' . http_build_query($q);
    ?>
      <a class="<?= $i===$page?'active':'' ?>" href="<?= htmlspecialchars($url) ?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
<?php endif; ?>

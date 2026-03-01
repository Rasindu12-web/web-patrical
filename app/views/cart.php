<?php $base=rtrim(BASE_URL,'/'); ?>
<div class="page-head">
  <h1>Your Cart</h1>
  <p class="muted">Update quantities and checkout when ready.</p>
</div>

<?php if (!$items): ?>
  <div class="empty">
    <p>Your cart is empty.</p>
    <a class="btn primary" href="<?= $base ?>/products">Shop now</a>
  </div>
<?php else: ?>
  <div class="cart">
    <div class="cart-items">
      <?php foreach ($items as $it): $p=$it['p']; ?>
        <div class="cart-row">
          <img src="<?= $base ?>/uploads/products/<?= htmlspecialchars($p['image'] ?: 'default.png') ?>" alt="">
          <div class="cart-info">
            <div class="cart-title"><?= htmlspecialchars($p['name']) ?></div>
            <div class="muted small">Rs <?= htmlspecialchars($p['price']) ?></div>
          </div>
          <div class="cart-qty">
            <button class="qty-btn" data-qty-minus="<?= (int)$p['id'] ?>">-</button>
            <input class="qty-input" type="number" min="1" max="99" value="<?= (int)$it['qty'] ?>" data-qty-input="<?= (int)$p['id'] ?>">
            <button class="qty-btn" data-qty-plus="<?= (int)$p['id'] ?>">+</button>
          </div>
          <div class="cart-line">Rs <?= number_format((float)$it['line_total'],2) ?></div>
          <button class="icon-btn" title="Remove" data-remove-cart="<?= (int)$p['id'] ?>">✕</button>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="cart-summary">
      <div class="summary-card">
        <h3>Summary</h3>
        <div class="row-between"><span>Subtotal</span><b>Rs <?= number_format((float)$subtotal,2) ?></b></div>
        <div class="muted small">Delivery fee is added at checkout.</div>
        <a class="btn primary full" href="<?= $base ?>/checkout">Checkout</a>
        <button class="btn ghost full" id="btnClearCart">Clear cart</button>
      </div>
    </div>
  </div>
<?php endif; ?>

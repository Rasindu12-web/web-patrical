<?php $base=rtrim(BASE_URL,'/'); ?>
<h1>Orders</h1>
<div class="card pad">
  <div class="table">
    <div class="tr th"><div>Order #</div><div>User</div><div>Status</div><div>Payment</div><div>Total</div><div></div></div>
    <?php foreach ($items as $o): ?>
      <div class="tr">
        <div><?= htmlspecialchars($o['order_number']) ?></div>
        <div class="muted small"><?= htmlspecialchars($o['email']) ?></div>
        <div><span class="pill"><?= htmlspecialchars($o['status']) ?></span></div>
        <div><span class="pill"><?= htmlspecialchars($o['payment_status']) ?></span></div>
        <div>Rs <?= htmlspecialchars($o['total']) ?></div>
        <div><a class="btn small outline" href="<?= $base ?>/admin/orders/show?id=<?= (int)$o['id'] ?>">View</a></div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

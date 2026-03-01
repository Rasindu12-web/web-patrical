<?php use core\Csrf; $base=rtrim(BASE_URL,'/'); ?>
<div class="page-head">
  <h1>My Profile</h1>
  <p class="muted">Update your details and view order history.</p>
</div>

<div class="profile">
  <form class="card pad" method="post" action="<?= $base ?>/profile">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
    <h3>Profile details</h3>
    <div class="grid2">
      <div class="field"><label>Name</label><input name="name" value="<?= htmlspecialchars($u['name'] ?? '') ?>" required></div>
      <div class="field"><label>Phone</label><input name="phone" value="<?= htmlspecialchars($u['phone'] ?? '') ?>"></div>
    </div>
    <div class="field"><label>Address</label><textarea name="address" rows="3"><?= htmlspecialchars($u['address'] ?? '') ?></textarea></div>
    <button class="btn primary">Save</button>
  </form>

  <div class="card pad">
    <h3>Order history</h3>
    <?php if (!$orders): ?>
      <p class="muted">No orders yet.</p>
    <?php else: ?>
      <div class="table">
        <div class="tr th">
          <div>Order #</div><div>Status</div><div>Payment</div><div>Total</div><div></div>
        </div>
        <?php foreach ($orders as $o): ?>
          <div class="tr">
            <div><?= htmlspecialchars($o['order_number']) ?></div>
            <div><span class="pill"><?= htmlspecialchars($o['status']) ?></span></div>
            <div><span class="pill"><?= htmlspecialchars($o['payment_status']) ?></span></div>
            <div>Rs <?= htmlspecialchars($o['total']) ?></div>
            <div><a class="btn small outline" href="<?= $base ?>/invoice?id=<?= (int)$o['id'] ?>">Invoice</a></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

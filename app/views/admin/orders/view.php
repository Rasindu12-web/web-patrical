<?php use core\Csrf; $base=rtrim(BASE_URL,'/'); ?>
<div class="row-between">
  <h1>Order <?= htmlspecialchars($o['order_number']) ?></h1>
  <a class="btn outline" href="<?= $base ?>/admin/orders">Back</a>
</div>

<div class="grid2">
  <div class="card pad">
    <h3>Customer</h3>
    <div class="muted">
      Email: <?= htmlspecialchars($o['email']) ?><br>
      Name: <?= htmlspecialchars($o['delivery_name']) ?><br>
      Phone: <?= htmlspecialchars($o['delivery_phone']) ?><br>
      Address: <?= nl2br(htmlspecialchars($o['delivery_address'])) ?>
    </div>
    <hr>
    <h3>Status</h3>
    <form method="post" action="<?= $base ?>/admin/orders/status">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
      <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
      <select name="status">
        <?php foreach (['Pending','Verified','Processing','Shipped','Delivered','Cancelled'] as $s): ?>
          <option value="<?= $s ?>" <?= $o['status']===$s?'selected':'' ?>><?= $s ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn primary">Update</button>
    </form>
  </div>

  <div class="card pad">
    <h3>Payment</h3>
    <div class="row-between"><span>Method</span><b><?= htmlspecialchars($pay['method'] ?? '-') ?></b></div>
    <div class="row-between"><span>Status</span><b><?= htmlspecialchars($pay['status'] ?? '-') ?></b></div>
    <?php if (!empty($pay['slip_path'])): ?>
      <a class="btn outline" href="<?= $base ?>/download?type=slip&id=<?= (int)$pay['id'] ?>">Download Slip</a>
    <?php endif; ?>
  </div>
</div>

<div class="card pad">
  <h3>Items</h3>
  <div class="table">
    <div class="tr th"><div>Item</div><div>Qty</div><div>Price</div><div>Total</div></div>
    <?php foreach ($items as $it): ?>
      <div class="tr">
        <div><?= htmlspecialchars($it['product_name']) ?></div>
        <div><?= (int)$it['qty'] ?></div>
        <div>Rs <?= number_format((float)$it['unit_price'],2) ?></div>
        <div>Rs <?= number_format((float)$it['line_total'],2) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

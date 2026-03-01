<?php $base=rtrim(BASE_URL,'/'); ?>
<div class="page-head">
  <h1>Invoice</h1>
  <p class="muted">Order <?= htmlspecialchars($o['order_number']) ?> • Status: <?= htmlspecialchars($o['status']) ?></p>
</div>

<div class="invoice">
  <div class="card pad">
    <h3>Delivery</h3>
    <div class="muted">
      <?= htmlspecialchars($o['delivery_name']) ?><br>
      <?= htmlspecialchars($o['delivery_phone']) ?><br>
      <?= nl2br(htmlspecialchars($o['delivery_address'])) ?>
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
    <hr>
    <div class="row-between"><span>Subtotal</span><b>Rs <?= number_format((float)$o['subtotal'],2) ?></b></div>
    <div class="row-between"><span>Delivery</span><b>Rs <?= number_format((float)$o['delivery_fee'],2) ?></b></div>
    <div class="row-between total"><span>Total</span><b>Rs <?= number_format((float)$o['total'],2) ?></b></div>
  </div>

  <div class="card pad">
    <h3>Payment</h3>
    <div class="row-between"><span>Method</span><b><?= htmlspecialchars($pay['method'] ?? '-') ?></b></div>
    <div class="row-between"><span>Status</span><b><?= htmlspecialchars($pay['status'] ?? '-') ?></b></div>
    <?php if (($pay['method'] ?? '') === 'BANK_TRANSFER'): ?>
      <p class="muted small">Slip is submitted at checkout. Admin will verify.</p>
    <?php else: ?>
      <p class="muted small">Pay cash on delivery.</p>
    <?php endif; ?>
    <button class="btn outline" onclick="window.print()">Print</button>
  </div>
</div>

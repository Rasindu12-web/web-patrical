<?php
use core\Csrf;
$base=rtrim(BASE_URL,'/');
?>
<div class="page-head">
  <h1>Checkout</h1>
  <p class="muted">Choose payment method: COD or Bank Transfer.</p>
</div>

<div class="checkout">
  <form class="checkout-form" method="post" action="<?= $base ?>/checkout" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">

    <div class="grid2">
      <div class="field">
        <label>Name</label>
        <input name="delivery_name" required value="<?= htmlspecialchars($_SESSION['user']['name'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Phone</label>
        <input name="delivery_phone" required placeholder="07X-XXXXXXX">
      </div>
    </div>

    <div class="field">
      <label>Delivery Address</label>
      <textarea name="delivery_address" required rows="3" placeholder="Your address"></textarea>
    </div>

    <div class="field">
      <label>Notes (optional)</label>
      <textarea name="notes" rows="2" placeholder="Any notes..."></textarea>
    </div>

    <div class="field">
      <label>Payment Method</label>
      <select name="payment_method" id="paymentMethod">
        <option value="COD">Cash on Delivery (COD)</option>
        <option value="BANK_TRANSFER">Bank Transfer (Upload slip)</option>
      </select>
    </div>

    <div class="bank-box" id="bankBox" style="display:none;">
      <div class="muted">
        <b>Bank Details:</b><br>
        Bank: <?= htmlspecialchars($settings['bank_name'] ?? '-') ?><br>
        Account Name: <?= htmlspecialchars($settings['bank_account_name'] ?? '-') ?><br>
        Account No: <?= htmlspecialchars($settings['bank_account_number'] ?? '-') ?><br>
        Branch: <?= htmlspecialchars($settings['bank_branch'] ?? '-') ?><br>
      </div>
      <div class="field">
        <label>Upload payment slip (JPG/PNG/PDF)</label>
        <input type="file" name="slip" accept=".jpg,.jpeg,.png,.pdf">
      </div>
    </div>

    <button class="btn primary full" type="submit">Place Order</button>
  </form>

  <div class="order-summary">
    <div class="summary-card">
      <h3>Order Summary</h3>
      <?php foreach ($items as $it): ?>
        <div class="row-between small">
          <span><?= htmlspecialchars($it['p']['name']) ?> × <?= (int)$it['qty'] ?></span>
          <span>Rs <?= number_format((float)$it['line_total'],2) ?></span>
        </div>
      <?php endforeach; ?>
      <hr>
      <div class="row-between"><span>Subtotal</span><b>Rs <?= number_format((float)$subtotal,2) ?></b></div>
      <div class="row-between"><span>Delivery fee</span><b>Rs <?= number_format((float)$deliveryFee,2) ?></b></div>
      <div class="row-between total"><span>Total</span><b>Rs <?= number_format((float)$total,2) ?></b></div>
      <div class="muted small">After placing order, you can view invoice.</div>
    </div>
  </div>
</div>

<script>
  (function(){
    const pm = document.getElementById('paymentMethod');
    const bank = document.getElementById('bankBox');
    const toggle = ()=> { bank.style.display = (pm.value === 'BANK_TRANSFER') ? 'block' : 'none'; };
    pm.addEventListener('change', toggle);
    toggle();
  })();
</script>

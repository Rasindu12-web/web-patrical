<?php use core\Csrf; $base=rtrim(BASE_URL,'/'); ?>
<h1>Payments</h1>
<div class="card pad">
  <div class="table">
    <div class="tr th"><div>ID</div><div>Order</div><div>User</div><div>Method</div><div>Status</div><div>Amount</div><div></div></div>
    <?php foreach ($items as $p): ?>
      <div class="tr">
        <div>#<?= (int)$p['id'] ?></div>
        <div><?= htmlspecialchars($p['order_number']) ?></div>
        <div class="muted small"><?= htmlspecialchars($p['email']) ?></div>
        <div><?= htmlspecialchars($p['method']) ?></div>
        <div><span class="pill"><?= htmlspecialchars($p['status']) ?></span></div>
        <div>Rs <?= htmlspecialchars($p['amount']) ?></div>
        <div class="row-end">
          <?php if (!empty($p['slip_path'])): ?>
            <a class="btn small outline" href="<?= $base ?>/download?type=slip&id=<?= (int)$p['id'] ?>">Slip</a>
          <?php endif; ?>
          <form method="post" action="<?= $base ?>/admin/payments/verify" style="display:flex;gap:6px;align-items:center;">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <select name="status">
              <option value="Approved">Approve</option>
              <option value="Rejected">Reject</option>
            </select>
            <input name="note" placeholder="note" style="width:160px;">
            <button class="btn small primary">Save</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

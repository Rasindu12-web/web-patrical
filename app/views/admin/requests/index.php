<?php
use core\Csrf;
$base=rtrim(BASE_URL,'/');
$csrf = Csrf::token();
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function labelStatus($s){
  switch($s){
    case 'new': return 'New';
    case 'contacted': return 'Contacted';
    case 'scheduled': return 'Scheduled';
    case 'completed': return 'Completed';
    case 'cancelled': return 'Cancelled';
    default: return $s;
  }
}
?>
<div class="page-head">
  <h1>Service Requests</h1>
  <p class="muted">Manage customer requests and update status.</p>
</div>

<div class="card pad">
  <div style="overflow:auto">
  <table class="table">
    <thead>
      <tr>
        <th>#</th>
        <th>Customer</th>
        <th>Phone</th>
        <th>Service type</th>
        <th>Service</th>
        <th>Address</th>
        <th>Preferred</th>
        <th>Notes</th>
        <th>Status</th>
        <th>Updated</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $r): ?>
        <tr>
          <td><?= (int)$r['id'] ?></td>
          <td><?= h($r['name']) ?><?php if (!empty($r['email'])): ?><div class="muted small"><?= h($r['email']) ?></div><?php endif; ?></td>
          <td><?= h($r['phone']) ?></td>
          <td><?= h($r['category_name']) ?></td>
          <td><?= h($r['service_name'] ?? '-') ?></td>
          <td><?= h($r['address']) ?></td>
          <td><?= h($r['preferred_date'] ?? '-') ?></td>
          <td><?= h($r['notes'] ?? '-') ?></td>
          <td>
            <form method="post" action="<?= $base ?>/admin/requests/status" style="display:flex;gap:8px;align-items:center">
              <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
              <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
              <select name="status">
                <?php foreach (['new','contacted','scheduled','completed','cancelled'] as $s): ?>
                  <option value="<?= h($s) ?>" <?= ($r['status'] ?? 'new')===$s?'selected':'' ?>><?= h(labelStatus($s)) ?></option>
                <?php endforeach; ?>
              </select>
              <button class="btn small outline" type="submit">Save</button>
            </form>
          </td>
          <td class="muted small"><?= h($r['updated_at'] ?? $r['created_at'] ?? '') ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($items)): ?>
        <tr><td colspan="10" class="muted">No requests yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
  </div>
</div>

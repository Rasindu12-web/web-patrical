<?php use core\Csrf; $base=rtrim(BASE_URL,'/'); ?>
<h1>Prescriptions</h1>
<div class="card pad">
  <div class="table">
    <div class="tr th"><div>ID</div><div>User</div><div>Status</div><div>File</div><div>Action</div></div>
    <?php foreach ($items as $r): ?>
      <div class="tr">
        <div>#<?= (int)$r['id'] ?></div>
        <div class="muted small"><?= htmlspecialchars($r['email']) ?></div>
        <div><span class="pill"><?= htmlspecialchars($r['status']) ?></span></div>
        <div><a class="btn small outline" href="<?= $base ?>/download?type=prescription&id=<?= (int)$r['id'] ?>">Download</a></div>
        <div>
          <form method="post" action="<?= $base ?>/admin/prescriptions/decision" class="row-end">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <select name="status">
              <option value="Approved">Approve</option>
              <option value="Rejected">Reject</option>
            </select>
            <input name="note" placeholder="note" style="width:180px;">
            <button class="btn small primary">Save</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php use core\Csrf; $base=rtrim(BASE_URL,'/'); ?>
<div class="page-head">
  <h1>Upload Prescription</h1>
  <p class="muted">Upload JPG/PNG/PDF. Admin will review and update status.</p>
</div>

<div class="grid2">
  <form class="card pad" method="post" action="<?= $base ?>/prescription/upload" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">
    <div class="field">
      <label>Select file</label>
      <input type="file" name="file" required accept=".jpg,.jpeg,.png,.pdf">
    </div>
    <button class="btn primary">Upload</button>
  </form>

  <div class="card pad">
    <h3>Status Tracking</h3>
    <?php if (!$list): ?>
      <p class="muted">No uploads yet.</p>
    <?php else: ?>
      <div class="table">
        <div class="tr th"><div>ID</div><div>Status</div><div>Note</div></div>
        <?php foreach ($list as $r): ?>
          <div class="tr">
            <div>#<?= (int)$r['id'] ?></div>
            <div><span class="pill"><?= htmlspecialchars($r['status']) ?></span></div>
            <div class="muted small"><?= htmlspecialchars($r['admin_note'] ?? '-') ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

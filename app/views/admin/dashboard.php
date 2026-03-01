<?php $base=rtrim(BASE_URL,'/'); ?>
<h1>Dashboard</h1>

<div class="grid cards">
  <div class="card pad">
    <div class="muted small">Total Orders</div>
    <div class="kpi"><?= (int)$stats['total_orders'] ?></div>
  </div>
  <div class="card pad">
    <div class="muted small">Pending Orders</div>
    <div class="kpi"><?= (int)$stats['pending_orders'] ?></div>
  </div>
  <div class="card pad">
    <div class="muted small">Revenue (Processed/Delivered)</div>
    <div class="kpi">Rs <?= number_format((float)$stats['revenue'],2) ?></div>
  </div>
</div>

<div class="grid2">
  <div class="card pad">
    <h3>Orders by Status</h3>
    <canvas id="statusChart" width="600" height="260" aria-label="Status chart"></canvas>
    <script>
      (function(){
        const data = <?= json_encode($byStatus) ?>;
        window.drawBarChart('statusChart', data);
      })();
    </script>
  </div>
  <div class="card pad">
    <h3>Low Stock</h3>
    <?php if (!$low): ?>
      <p class="muted">No low stock items.</p>
    <?php else: ?>
      <div class="table">
        <div class="tr th"><div>Product</div><div>Stock</div></div>
        <?php foreach ($low as $r): ?>
          <div class="tr">
            <div><?= htmlspecialchars($r['name']) ?></div>
            <div><span class="pill"><?= (int)$r['stock'] ?></span></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php $base=rtrim(BASE_URL,'/'); ?>
<div class="details">
  <div class="details-img">
    <img src="<?= $base ?>/assets/images/services/<?= htmlspecialchars($p['image'] ?: 'default.png') ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.src='<?= $base ?>/assets/images/placeholder.png'">
  </div>
  <div class="details-body">
    <h1><?= htmlspecialchars($p['name']) ?></h1>
    <div class="muted"><?= htmlspecialchars($p['category_name']) ?></div>
    <div class="details-price">From Rs <?= htmlspecialchars($p['price']) ?></div>
    <div class="details-actions">
      <a class="btn primary" href="<?= $base ?>/request-service?service_id=<?= (int)$p['id'] ?>">Request this service</a>
      <a class="btn outline" href="<?= $base ?>/services">Back to services</a>
    </div>

    <div class="tabs">
      <div class="tab">
        <h3>Description</h3>
        <p><?= nl2br(htmlspecialchars($p['description'] ?? '')) ?></p>
      </div>
      <div class="tab">
        <h3>What's included</h3>
        <p><?= nl2br(htmlspecialchars($p['dosage'] ?? '')) ?></p>
      </div>
      <div class="tab">
        <h3>Notes</h3>
        <p><?= nl2br(htmlspecialchars($p['warnings'] ?? '')) ?></p>
      </div>
    </div>
  </div>
</div>

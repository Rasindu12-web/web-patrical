<?php $base=rtrim(BASE_URL,'/'); ?>
<section class="home-banner">
  <div class="banner-inner container">
    <h1>Livera Service Center</h1>
    <p>Fast, reliable home services • 7 days a week</p>
    <a class="btn primary" href="<?= $base ?>/services">View Services</a>
  </div>
</section>
<section class="hero">
  <div class="hero-left">
    <h1>Home Services, Delivered with Care</h1>
    <p class="lead">Book plumbing, water, electrical, cleaning and maintenance services with fast response.</p>
    <div class="hero-actions">
      <a class="btn primary" href="<?= $base ?>/services">Browse Services</a>
      <a class="btn outline" href="<?= $base ?>/request-service">Request a Visit</a>
    </div>
    <div class="hero-badges">
      <span class="chip">Same-day options</span>
      <span class="chip">Trusted technicians</span>
      <span class="chip">Transparent pricing</span>
    </div>
  </div>
  <div class="hero-right">
    <div class="hero-card">
      <div class="hero-card-title">Search suggestions</div>
      <div class="muted">Type a service name in the search box (autocomplete enabled).</div>
      <div class="hero-mini-grid">
        <div class="mini-stat"><b>5</b><span>Service types</span></div>
        <div class="mini-stat"><b>Colombo</b><span>Coverage</span></div>
        <div class="mini-stat"><b>Quick</b><span>Booking</span></div>
      </div>
    </div>
  </div>
</section>

<section class="section coverflow-wrapper" id="home">
  <div class="coverflow-container" tabindex="0">
    <div class="info">
      <h2 id="current-title">Featured Services</h2>
      <p id="current-description">Tap a card to view details</p>
    </div>

    <button class="nav-button prev" type="button" aria-label="Previous">‹</button>

    <div class="coverflow">
      <?php foreach ($featured as $idx=>$p): ?>
        <div class="coverflow-item <?= $idx===3 ? 'active':'' ?>"
             data-title="<?= htmlspecialchars($p['name']) ?>"
             data-desc="Rs <?= htmlspecialchars($p['price']) ?> • <?= ((int)$p['stock']>0?'In stock':'Out of stock') ?>">
          <div class="cover image-loading">
            <img src="<?= $base ?>/uploads/products/<?= htmlspecialchars($p['image'] ?: 'default.png') ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.src='<?= $base ?>/assets/images/placeholder.png'">
          </div>
          <div class="reflection"></div>
        </div>
      <?php endforeach; ?>
    </div>

    <button class="nav-button next" type="button" aria-label="Next">›</button>
    <div class="dots-container" id="dots"></div>
  </div>
</section>

<section class="section-block">
  <h2 class="section-title">Categories</h2>
  <div class="grid cards">
    <a class="card" href="<?= $base ?>/products?category_id=1"><h3>Pain Relief</h3><p>Tablets, creams & more</p></a>
    <a class="card" href="<?= $base ?>/products?category_id=2"><h3>Cold & Flu</h3><p>Cough, allergy, nasal care</p></a>
    <a class="card" href="<?= $base ?>/products?category_id=3"><h3>Vitamins</h3><p>Daily supplements</p></a>
    <a class="card" href="<?= $base ?>/products?category_id=4"><h3>Diabetes Care</h3><p>Devices & essentials</p></a>
  </div>
</section>

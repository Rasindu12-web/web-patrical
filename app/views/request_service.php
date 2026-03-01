<?php use core\Csrf; $base=rtrim(BASE_URL,'/'); ?>
<div class="page-head">
  <h1>Request a Service</h1>
  <p class="muted">Tell us what you need. We will call you and confirm the schedule.</p>
</div>

<div class="grid2">
  <form class="card pad" method="post" action="<?= $base ?>/request-service">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars(Csrf::token()) ?>">

    <div class="field">
      <label>Service type</label>
      <select name="category_id" required>
        <option value="">Select a service type</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= (!empty($service) && (int)$service['category_id']===(int)$c['id'])?'selected':'' ?>>
            <?= htmlspecialchars($c['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="field">
      <label>Service (optional)</label>
      <input name="service_name" value="<?= htmlspecialchars($service['name'] ?? '') ?>" placeholder="E.g., Leak fixing / Water tank cleaning" readonly>
      <input type="hidden" name="service_id" value="<?= (int)($service['id'] ?? 0) ?>">
    </div>

    <div class="field"><label>Your name</label><input name="name" required></div>
    <div class="field"><label>Phone</label><input name="phone" required placeholder="07XXXXXXXX"></div>
    <div class="field"><label>Email (optional)</label><input type="email" name="email" placeholder="you@example.com"></div>
    <div class="field"><label>Address</label><input name="address" required placeholder="Area, city"></div>

    <div class="field">
      <label>Preferred date/time (optional)</label>
      <input name="preferred_date" placeholder="E.g., 2026-03-05 morning">
    </div>

    <div class="field"><label>Notes (optional)</label><textarea name="notes" rows="4" placeholder="Describe the issue or requirements"></textarea></div>

    <button class="btn primary">Submit Request</button>
  </form>

  <div class="card pad">
    <h3>How it works</h3>
    <ol class="list">
      <li>Submit your request</li>
      <li>We call and confirm details</li>
      <li>Technician visit & service</li>
      <li>You confirm completion</li>
    </ol>
    <hr>
    <div class="muted">
      Hotline: <?= htmlspecialchars($settings['hotline'] ?? '') ?><br>
      WhatsApp: <?= htmlspecialchars($settings['whatsapp'] ?? '') ?><br>
      Service areas: Colombo • Negombo
    </div>
  </div>
</div>
<?php
require_once __DIR__ . '/includes/functions.php';

$pdo = getDB();
$bikeId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($bikeId <= 0) {
    setFlash('warning', 'Invalid motorcycle selection. Please browse from the catalog.');
    redirect('bikes.php');
}

// Fetch Bike Details with Category
$stmt = $pdo->prepare("
    SELECT b.*, c.category_name, c.slug as category_slug, c.description as category_desc
    FROM bikes b
    JOIN categories c ON b.category_id = c.id
    WHERE b.id = :id
");
$stmt->execute([':id' => $bikeId]);
$bike = $stmt->fetch();

if (!$bike) {
    setFlash('danger', 'Motorcycle not found in inventory.');
    redirect('bikes.php');
}

$pageTitle = $bike['bike_name'] . ' (' . $bike['brand'] . ') — Specs & Booking';
require_once __DIR__ . '/includes/header.php';

// Fetch Related Bikes in same category
$relatedStmt = $pdo->prepare("
    SELECT b.*, c.category_name 
    FROM bikes b 
    JOIN categories c ON b.category_id = c.id 
    WHERE b.category_id = :cat_id AND b.id != :id 
    ORDER BY RAND() 
    LIMIT 3
");
$relatedStmt->execute([':cat_id' => $bike['category_id'], ':id' => $bike['id']]);
$relatedBikes = $relatedStmt->fetchAll();
?>

<div class="container">
  <!-- Breadcrumbs -->
  <div style="margin: 24px 0 10px; font-size: 0.85rem; color: var(--text-muted);">
    <a href="<?= SITE_URL ?>/index.php" style="color: var(--text-secondary);">Home</a> &nbsp;/&nbsp; 
    <a href="<?= SITE_URL ?>/bikes.php" style="color: var(--text-secondary);">Motorcycles</a> &nbsp;/&nbsp; 
    <a href="<?= SITE_URL ?>/bikes.php?category=<?= urlencode($bike['category_slug']) ?>" style="color: var(--text-secondary);"><?= e($bike['category_name']) ?></a> &nbsp;/&nbsp; 
    <span style="color: var(--color-primary);"><?= e($bike['bike_name']) ?></span>
  </div>

  <div class="bike-details-grid">
    <!-- Left Column: High-Res Visual Gallery -->
    <div class="details-gallery">
      <div class="details-main-img-card">
        <div class="bike-card-badges" style="top: 20px; left: 20px; right: 20px;">
          <span class="brand-badge" style="font-size: 0.85rem; padding: 6px 14px;"><?= e($bike['brand']) ?></span>
          <?= getStockBadge((int)$bike['stock']) ?>
        </div>
        <img 
          src="<?= getBikeImage($bike['image']) ?>" 
          alt="<?= e($bike['bike_name']) ?>" 
          class="details-main-img"
        >
      </div>

      <!-- Quick Highlights Strip under image -->
      <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-top: 18px;">
        <div style="background: var(--bg-surface); padding: 14px; border-radius: var(--radius-md); border: 1px solid var(--border-subtle); text-align: center;">
          <span style="font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase;">Category</span>
          <div style="font-weight: 700; color: #FFFFFF; font-size: 0.95rem; margin-top: 2px;"><?= e($bike['category_name']) ?></div>
        </div>
        <div style="background: var(--bg-surface); padding: 14px; border-radius: var(--radius-md); border: 1px solid var(--border-subtle); text-align: center;">
          <span style="font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase;">Color Variant</span>
          <div style="font-weight: 700; color: #FFFFFF; font-size: 0.95rem; margin-top: 2px;"><?= e($bike['color']) ?></div>
        </div>
        <div style="background: var(--bg-surface); padding: 14px; border-radius: var(--radius-md); border: 1px solid var(--border-subtle); text-align: center;">
          <span style="font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase;">Availability</span>
          <div style="font-weight: 700; color: var(--color-primary); font-size: 0.95rem; margin-top: 2px;"><?= (int)$bike['stock'] > 0 ? (int)$bike['stock'] . ' Units in Showroom' : 'Backorder Only' ?></div>
        </div>
      </div>
    </div>

    <!-- Right Column: Specs & Booking Engine -->
    <div class="details-info-panel">
      <div class="details-header">
        <span class="details-brand"><?= e($bike['brand']) ?> Motoring</span>
        <h1 class="details-title"><?= e($bike['bike_name']) ?></h1>
        <div class="details-price-tag"><?= formatPrice($bike['price']) ?></div>
        <span style="font-size: 0.8rem; color: var(--text-muted);">*Estimated Ex-Showroom Price (Taxes, RTO & Insurance calculated during final delivery)</span>
      </div>

      <!-- Description -->
      <div class="details-description">
        <?= nl2br(e($bike['description'])) ?>
      </div>

      <!-- Technical Specifications Sheet -->
      <div class="specs-table-card">
        <div class="specs-table-header">
          <span>⚙️ Technical Specifications & Performance</span>
        </div>
        <div class="specs-table-row">
          <span class="spec-name">Engine & Displacement</span>
          <span class="spec-val"><?= e($bike['engine']) ?></span>
        </div>
        <div class="specs-table-row">
          <span class="spec-name">Max Horsepower</span>
          <span class="spec-val"><?= e($bike['max_power'] ?: 'Manufacturer Unlisted') ?></span>
        </div>
        <div class="specs-table-row">
          <span class="spec-name">Peak Torque</span>
          <span class="spec-val"><?= e($bike['max_torque'] ?: 'Manufacturer Unlisted') ?></span>
        </div>
        <div class="specs-table-row">
          <span class="spec-name">Certified Mileage</span>
          <span class="spec-val text-accent"><?= e($bike['mileage'] ?: 'As per riding conditions') ?></span>
        </div>
        <div class="specs-table-row">
          <span class="spec-name">Fuel Tank Capacity</span>
          <span class="spec-val"><?= e($bike['fuel_capacity'] ?: '12 Litres') ?></span>
        </div>
        <div class="specs-table-row">
          <span class="spec-name">Transmission</span>
          <span class="spec-val"><?= e($bike['transmission'] ?: 'Manual') ?></span>
        </div>
        <div class="specs-table-row">
          <span class="spec-name">Braking Architecture</span>
          <span class="spec-val"><?= e($bike['brakes'] ?: 'Disc Brakes with ABS') ?></span>
        </div>
        <div class="specs-table-row">
          <span class="spec-name">Standard Finish</span>
          <span class="spec-val"><?= e($bike['color']) ?></span>
        </div>
      </div>

      <!-- Booking / Cart Action Form -->
      <?php if ((int)$bike['stock'] > 0): ?>
        <form action="<?= SITE_URL ?>/cart.php" method="POST" style="background: var(--bg-surface); padding: 24px; border-radius: var(--radius-md); border: 1px solid var(--border-card);">
          <input type="hidden" name="action" value="add">
          <input type="hidden" name="bike_id" value="<?= $bike['id'] ?>">
          <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

          <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 20px;">
            <label for="orderQty" style="font-weight: 600; font-size: 0.95rem;">Select Quantity:</label>
            <div class="qty-control">
              <button type="button" class="qty-btn qty-minus" aria-label="Decrease quantity">-</button>
              <input 
                type="number" 
                id="orderQty" 
                name="quantity" 
                value="1" 
                min="1" 
                max="<?= min(5, (int)$bike['stock']) ?>" 
                class="form-control qty-val" 
                readonly
              >
              <button type="button" class="qty-btn qty-plus" aria-label="Increase quantity">+</button>
            </div>
            <span style="font-size: 0.82rem; color: var(--text-muted);">(Max 5 units per booking)</span>
          </div>

          <div class="details-cta-actions">
            <button type="submit" class="btn btn-primary btn-lg" style="flex: 1;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
              <span>Add to Booking Cart</span>
            </button>
            <a href="<?= SITE_URL ?>/contact.php?bike=<?= urlencode($bike['bike_name']) ?>" class="btn btn-outline btn-lg">
              Test Ride
            </a>
          </div>
        </form>
      <?php else: ?>
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid var(--status-danger); padding: 24px; border-radius: var(--radius-md); text-align: center;">
          <h4 style="color: #EF4444; margin-bottom: 8px;">Temporarily Out of Stock</h4>
          <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 16px;">This model is currently sold out in all experience hubs. Contact our team to be notified of the next dealer shipment.</p>
          <a href="<?= SITE_URL ?>/contact.php?subject=Stock+Inquiry+<?= urlencode($bike['bike_name']) ?>" class="btn btn-outline">Notify Me When Available</a>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Related Motorcycles -->
  <?php if (!empty($relatedBikes)): ?>
    <section style="margin: 60px 0 80px; border-top: 1px solid var(--border-subtle); padding-top: 50px;">
      <h3 style="font-size: 1.6rem; margin-bottom: 26px;">Explore Similar <?= e($bike['category_name']) ?> Motorcycles</h3>
      <div class="bike-grid">
        <?php foreach ($relatedBikes as $rel): ?>
          <article class="bike-card">
            <div class="bike-card-img-wrap">
              <div class="bike-card-badges">
                <span class="brand-badge"><?= e($rel['brand']) ?></span>
                <?= getStockBadge((int)$rel['stock']) ?>
              </div>
              <a href="<?= SITE_URL ?>/bike_details.php?id=<?= $rel['id'] ?>">
                <img src="<?= getBikeImage($rel['image']) ?>" alt="<?= e($rel['bike_name']) ?>" class="bike-card-img" loading="lazy">
              </a>
            </div>
            <div class="bike-card-body">
              <h4 class="bike-card-title">
                <a href="<?= SITE_URL ?>/bike_details.php?id=<?= $rel['id'] ?>"><?= e($rel['bike_name']) ?></a>
              </h4>
              <div class="bike-card-color"><?= e($rel['color']) ?></div>
              <div class="bike-card-footer" style="margin-top: 18px;">
                <span class="bike-card-price"><?= formatPrice($rel['price']) ?></span>
                <a href="<?= SITE_URL ?>/bike_details.php?id=<?= $rel['id'] ?>" class="btn btn-sm btn-outline">View Specs</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

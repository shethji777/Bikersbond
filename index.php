<?php
$pageTitle = 'Home — Find Your Ride, Feel The Bond';
require_once __DIR__ . '/includes/header.php';

$pdo = getDB();

// Fetch Categories
$catStmt = $pdo->query("SELECT * FROM categories ORDER BY id ASC");
$categories = $catStmt->fetchAll();

// Fetch Featured Motorcycles
$featuredStmt = $pdo->query("
    SELECT b.*, c.category_name, c.slug as category_slug 
    FROM bikes b 
    JOIN categories c ON b.category_id = c.id 
    WHERE b.is_featured = 1 
    ORDER BY b.id ASC 
    LIMIT 6
");
$featuredBikes = $featuredStmt->fetchAll();

// Fetch hero bike showcase (e.g., Yamaha R15 or Duke 390)
$heroBike = $featuredBikes[1] ?? $featuredBikes[0] ?? null;
?>

<!-- Hero Section -->
<section class="hero-section">
  <div class="hero-glow"></div>
  <div class="container">
    <div class="hero-grid">
      <!-- Hero Copy -->
      <div>
        <div class="hero-badge">
          <span>⚡ 2026 Premium Lineup Live</span>
        </div>
        <h1 class="hero-title">
          FIND YOUR RIDE.<br>
          <span class="text-gradient">FEEL THE BOND.</span>
        </h1>
        <p class="hero-description">
          Welcome to BikersBond — India's premier digital motorcycle showroom. Explore authentic technical specifications, compare power figures, and reserve your dream superbike or daily commuter online in minutes.
        </p>
        <div class="hero-actions">
          <a href="<?= SITE_URL ?>/bikes.php" class="btn btn-primary btn-lg" id="heroExploreBtn">
            <span>Explore Motorcycles</span>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          </a>
          <a href="<?= SITE_URL ?>/contact.php" class="btn btn-outline btn-lg" id="heroTestRideBtn">Book Test Ride</a>
        </div>

        <!-- Real-time Stats -->
        <div class="hero-stats">
          <div>
            <div class="stat-item-number text-flame">12+</div>
            <div class="stat-item-label">Verified Models</div>
          </div>
          <div>
            <div class="stat-item-number text-accent">5</div>
            <div class="stat-item-label">Ride Categories</div>
          </div>
          <div>
            <div class="stat-item-number text-gold">100%</div>
            <div class="stat-item-label">Direct Showroom Delivery</div>
          </div>
        </div>
      </div>

      <!-- Hero Visual Card -->
      <div>
        <?php if ($heroBike): ?>
          <div class="hero-visual-card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
              <span class="badge badge-primary"><?= e($heroBike['brand']) ?></span>
              <span class="badge badge-accent">Featured Machine</span>
            </div>
            <img 
              src="<?= getBikeImage($heroBike['image']) ?>" 
              alt="<?= e($heroBike['bike_name']) ?>" 
              class="hero-bike-img"
            >
            <div style="display:flex; justify-content:space-between; align-items:flex-end;">
              <div>
                <h3 style="font-size: 1.4rem; margin-bottom: 4px;"><?= e($heroBike['bike_name']) ?></h3>
                <p style="font-size:0.85rem; color:var(--text-muted);"><?= e($heroBike['engine']) ?></p>
              </div>
              <div style="text-align:right;">
                <span style="font-size:0.75rem; color:var(--text-muted); display:block;">Starting at</span>
                <span style="font-family:var(--font-mono); font-size:1.45rem; font-weight:800; color:var(--color-primary);">
                  <?= formatPrice($heroBike['price']) ?>
                </span>
              </div>
            </div>
            <div style="margin-top: 18px;">
              <a href="<?= SITE_URL ?>/bike_details.php?id=<?= $heroBike['id'] ?>" class="btn btn-primary btn-block">
                View Full Specs & Reserve
              </a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- Categories Showcase Section -->
<section style="padding: 40px 0 60px;">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Choose Your Riding Style</span>
      <h2 class="section-title">Explore Motorcycle Categories</h2>
      <p class="section-subtitle">Whether carving race tracks, cruising endless highways, or tackling gravel trails, discover the machine built for you.</p>
    </div>

    <div class="categories-grid">
      <?php foreach ($categories as $cat): ?>
        <a href="<?= SITE_URL ?>/bikes.php?category=<?= urlencode($cat['slug']) ?>" class="category-card" id="catCard_<?= e($cat['slug']) ?>">
          <div class="category-icon-box">
            <?php if ($cat['slug'] === 'sports'): ?>
              <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"></path></svg>
            <?php elseif ($cat['slug'] === 'cruiser'): ?>
              <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path></svg>
            <?php elseif ($cat['slug'] === 'adventure'): ?>
              <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"></polygon></svg>
            <?php elseif ($cat['slug'] === 'tourer'): ?>
              <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            <?php else: ?>
              <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
            <?php endif; ?>
          </div>
          <h3 class="category-title"><?= e($cat['category_name']) ?></h3>
          <p class="category-desc"><?= e($cat['description']) ?></p>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Featured Motorcycles Section -->
<section style="padding: 60px 0 80px; background: rgba(20, 24, 34, 0.4); border-top: 1px solid var(--border-subtle); border-bottom: 1px solid var(--border-subtle);">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Adrenaline & Engineering</span>
      <h2 class="section-title">Featured Motorcycles</h2>
      <p class="section-subtitle">Hand-picked powerhouses and customer favorites ready for immediate booking.</p>
    </div>

    <div class="bike-grid">
      <?php foreach ($featuredBikes as $bike): ?>
        <article class="bike-card" id="bikeCard_<?= $bike['id'] ?>">
          <div class="bike-card-img-wrap">
            <div class="bike-card-badges">
              <span class="brand-badge"><?= e($bike['brand']) ?></span>
              <?= getStockBadge((int)$bike['stock']) ?>
            </div>
            <a href="<?= SITE_URL ?>/bike_details.php?id=<?= $bike['id'] ?>">
              <img 
                src="<?= getBikeImage($bike['image']) ?>" 
                alt="<?= e($bike['bike_name']) ?>" 
                class="bike-card-img"
                loading="lazy"
              >
            </a>
          </div>

          <div class="bike-card-body">
            <div class="bike-card-header">
              <span class="badge badge-accent" style="margin-bottom: 6px;"><?= e($bike['category_name']) ?></span>
              <h3 class="bike-card-title">
                <a href="<?= SITE_URL ?>/bike_details.php?id=<?= $bike['id'] ?>"><?= e($bike['bike_name']) ?></a>
              </h3>
              <div class="bike-card-color">Color: <?= e($bike['color']) ?></div>
            </div>

            <!-- Specs Mini Strip -->
            <div class="bike-specs-strip">
              <div>
                <span class="spec-strip-item-val"><?= e(explode(',', $bike['engine'])[0]) ?></span>
                <span class="spec-strip-item-lbl">Displacement</span>
              </div>
              <div>
                <span class="spec-strip-item-val"><?= e($bike['max_power'] ?: 'N/A') ?></span>
                <span class="spec-strip-item-lbl">Max Power</span>
              </div>
              <div>
                <span class="spec-strip-item-val"><?= e($bike['mileage'] ?: 'N/A') ?></span>
                <span class="spec-strip-item-lbl">Mileage</span>
              </div>
            </div>

            <div class="bike-card-footer">
              <div>
                <span class="bike-card-price-label">Ex-Showroom Price</span>
                <span class="bike-card-price"><?= formatPrice($bike['price']) ?></span>
              </div>
              <a href="<?= SITE_URL ?>/bike_details.php?id=<?= $bike['id'] ?>" class="btn btn-sm btn-primary">
                View & Book
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div style="text-align: center; margin-top: 10px;">
      <a href="<?= SITE_URL ?>/bikes.php" class="btn btn-outline btn-lg">
        <span>View Full Catalog (All 12 Models)</span>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
      </a>
    </div>
  </div>
</section>

<!-- Value Propositions / Why BikersBond -->
<section style="padding: 90px 0;">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">The BikersBond Advantage</span>
      <h2 class="section-title">Built For Passionate Riders</h2>
      <p class="section-subtitle">We remove the frustration of traditional bike shopping with modern transparency.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 30px;">
      <div style="background: var(--bg-surface); padding: 32px; border-radius: var(--radius-lg); border: 1px solid var(--border-card);">
        <div style="width: 50px; height: 50px; border-radius: 12px; background: rgba(255, 85, 0, 0.15); color: var(--color-primary); display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
        </div>
        <h4 style="font-size: 1.2rem; margin-bottom: 10px;">Verified OEM Specifications</h4>
        <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.6;">Every single motorcycle model features 100% verified mechanical specifications directly confirmed by manufacturer datasheets.</p>
      </div>

      <div style="background: var(--bg-surface); padding: 32px; border-radius: var(--radius-lg); border: 1px solid var(--border-card);">
        <div style="width: 50px; height: 50px; border-radius: 12px; background: rgba(0, 210, 255, 0.15); color: var(--color-accent); display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
        </div>
        <h4 style="font-size: 1.2rem; margin-bottom: 10px;">Instant Digital Booking</h4>
        <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.6;">Lock in showroom price guarantees and reserve limited edition models online with zero waiting lines or paper bureaucracy.</p>
      </div>

      <div style="background: var(--bg-surface); padding: 32px; border-radius: var(--radius-lg); border: 1px solid var(--border-card);">
        <div style="width: 50px; height: 50px; border-radius: 12px; background: rgba(16, 185, 129, 0.15); color: var(--status-success); display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        </div>
        <h4 style="font-size: 1.2rem; margin-bottom: 10px;">Doorstep or Showroom Pickup</h4>
        <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.6;">Choose convenient doorstep delivery in secure motorcycle transport carriers, or enjoy an executive handover at our experience hub.</p>
      </div>

      <div style="background: var(--bg-surface); padding: 32px; border-radius: var(--radius-lg); border: 1px solid var(--border-card);">
        <div style="width: 50px; height: 50px; border-radius: 12px; background: rgba(255, 183, 3, 0.15); color: var(--color-gold); display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path></svg>
        </div>
        <h4 style="font-size: 1.2rem; margin-bottom: 10px;">Test Rides On Demand</h4>
        <p style="color: var(--text-secondary); font-size: 0.9rem; line-height: 1.6;">Schedule personalized 30-minute test rides for any superbike, cruiser, or commuter directly through our online scheduler.</p>
      </div>
    </div>
  </div>
</section>

<!-- Call to Action Banner -->
<section style="padding: 40px 0 80px;">
  <div class="container">
    <div style="background: linear-gradient(135deg, #1C2333 0%, #121620 100%); border: 1px solid var(--border-glow); border-radius: var(--radius-lg); padding: 50px 40px; text-align: center; position: relative; overflow: hidden; box-shadow: var(--shadow-flame);">
      <div style="position: absolute; right: -50px; top: -50px; width: 200px; height: 200px; background: var(--color-primary); filter: blur(90px); opacity: 0.25; pointer-events: none;"></div>
      <h2 style="font-size: clamp(2rem, 3.5vw, 2.8rem); margin-bottom: 14px;">READY TO RULE THE ROADS?</h2>
      <p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto 30px; font-size: 1.05rem;">
        Browse our full lineup of superbikes, cruisers, and city commuters. Reserve your bike online today with an official booking receipt.
      </p>
      <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
        <a href="<?= SITE_URL ?>/bikes.php" class="btn btn-primary btn-lg">Explore All Motorcycles</a>
        <a href="<?= SITE_URL ?>/auth/register.php" class="btn btn-outline btn-lg">Create Rider Account</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

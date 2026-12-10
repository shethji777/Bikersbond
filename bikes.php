<?php
$pageTitle = 'Motorcycle Catalog — Explore & Filter Bikes';
$extraScript = 'catalog.js';
require_once __DIR__ . '/includes/header.php';

$pdo = getDB();

// 1. Fetch available filter options
$categories = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll();
$brands = $pdo->query("SELECT DISTINCT brand FROM bikes ORDER BY brand ASC")->fetchAll(PDO::FETCH_COLUMN);

// Max price in inventory
$maxInventoryPrice = (float)$pdo->query("SELECT MAX(price) FROM bikes")->fetchColumn();
if ($maxInventoryPrice < 100000) $maxInventoryPrice = 2000000;

// 2. Parse Filter Query Parameters
$search = trim($_GET['search'] ?? '');
$selectedCategory = trim($_GET['category'] ?? '');
$selectedBrands = isset($_GET['brand']) ? (array)$_GET['brand'] : [];
$priceLimit = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? (float)$_GET['max_price'] : $maxInventoryPrice;
$sort = trim($_GET['sort'] ?? 'popular');

// 3. Construct Dynamic PDO Prepared Query
$sql = "
    SELECT b.*, c.category_name, c.slug as category_slug 
    FROM bikes b
    JOIN categories c ON b.category_id = c.id
    WHERE 1=1
";
$params = [];

// Filter by search query
if (!empty($search)) {
    $sql .= " AND (b.bike_name LIKE :search OR b.brand LIKE :search OR b.description LIKE :search OR c.category_name LIKE :search)";
    $params[':search'] = '%' . $search . '%';
}

// Filter by category slug
if (!empty($selectedCategory) && $selectedCategory !== 'all') {
    $sql .= " AND c.slug = :category";
    $params[':category'] = $selectedCategory;
}

// Filter by brand
if (!empty($selectedBrands)) {
    $brandPlaceholders = [];
    foreach ($selectedBrands as $idx => $b) {
        $ph = ':brand_' . $idx;
        $brandPlaceholders[] = $ph;
        $params[$ph] = $b;
    }
    $sql .= " AND b.brand IN (" . implode(',', $brandPlaceholders) . ")";
}

// Filter by price range
$sql .= " AND b.price <= :max_price";
$params[':max_price'] = $priceLimit;

// Sorting
switch ($sort) {
    case 'price_low':
        $sql .= " ORDER BY b.price ASC";
        break;
    case 'price_high':
        $sql .= " ORDER BY b.price DESC";
        break;
    case 'name_asc':
        $sql .= " ORDER BY b.bike_name ASC";
        break;
    case 'newest':
        $sql .= " ORDER BY b.created_at DESC";
        break;
    default:
        $sql .= " ORDER BY b.is_featured DESC, b.id ASC";
        break;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bikes = $stmt->fetchAll();
$totalBikes = count($bikes);
?>

<div class="container">
  <!-- Page Breadcrumbs -->
  <div style="margin-top: 24px; font-size: 0.85rem; color: var(--text-muted);">
    <a href="<?= SITE_URL ?>/index.php" style="color: var(--text-secondary);">Home</a> &nbsp;/&nbsp; 
    <span style="color: var(--color-primary);">Motorcycle Catalog</span>
  </div>

  <div class="catalog-layout">
    <!-- Filter Sidebar -->
    <aside>
      <form action="<?= SITE_URL ?>/bikes.php" method="GET" id="catalogFilterForm" class="filters-panel">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
          <h3 style="font-size: 1.15rem; font-weight:700;">Filter Bikes</h3>
          <a href="<?= SITE_URL ?>/bikes.php" style="font-size: 0.8rem; color: var(--color-primary);">Reset All</a>
        </div>

        <!-- Keyword Search in Sidebar for mobile fallback -->
        <div class="filter-group">
          <label class="filter-heading" for="catalogSearch">Search Model</label>
          <input 
            type="text" 
            name="search" 
            id="catalogSearch" 
            class="form-control" 
            placeholder="e.g. Hunter, Ninja, 390..." 
            value="<?= e($search) ?>"
          >
        </div>

        <!-- Category Filter -->
        <div class="filter-group">
          <div class="filter-heading">Category</div>
          <label class="filter-option">
            <input 
              type="radio" 
              name="category" 
              value="" 
              class="auto-submit" 
              <?= empty($selectedCategory) ? 'checked' : '' ?>
            >
            <span>All Categories</span>
          </label>
          <?php foreach ($categories as $cat): ?>
            <label class="filter-option">
              <input 
                type="radio" 
                name="category" 
                value="<?= e($cat['slug']) ?>" 
                class="auto-submit" 
                <?= $selectedCategory === $cat['slug'] ? 'checked' : '' ?>
              >
              <span><?= e($cat['category_name']) ?></span>
            </label>
          <?php endforeach; ?>
        </div>

        <!-- Brand Filter -->
        <div class="filter-group">
          <div class="filter-heading">Manufacturer Brand</div>
          <?php foreach ($brands as $brand): ?>
            <label class="filter-option">
              <input 
                type="checkbox" 
                name="brand[]" 
                value="<?= e($brand) ?>" 
                class="filter-checkbox auto-submit"
                <?= in_array($brand, $selectedBrands) ? 'checked' : '' ?>
              >
              <span><?= e($brand) ?></span>
            </label>
          <?php endforeach; ?>
        </div>

        <!-- Price Range Slider -->
        <div class="filter-group">
          <div class="filter-heading">Max Price Budget</div>
          <input 
            type="range" 
            name="max_price" 
            id="priceRangeSlider" 
            class="range-slider" 
            min="50000" 
            max="<?= (int)$maxInventoryPrice ?>" 
            step="10000" 
            value="<?= (int)$priceLimit ?>"
          >
          <div class="price-range-labels">
            <span>₹ 50,000</span>
            <span id="priceDisplay" style="color:var(--color-primary); font-weight:700;">
              ₹ <?= number_format($priceLimit) ?>
            </span>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block" style="margin-top: 20px;">
          Apply Filters
        </button>
      </form>
    </aside>

    <!-- Catalog Content -->
    <main>
      <!-- Catalog Toolbar -->
      <div class="catalog-toolbar">
        <div>
          <span style="font-size: 1.05rem; font-weight: 700; color: #FFFFFF;">
            <?= $totalBikes ?> Motorcycle<?= $totalBikes === 1 ? '' : 's' ?> Available
          </span>
          <?php if (!empty($search) || !empty($selectedCategory) || !empty($selectedBrands)): ?>
            <span style="font-size: 0.85rem; color: var(--text-muted); margin-left: 8px;">(Filtered results)</span>
          <?php endif; ?>
        </div>

        <!-- Sort Control -->
        <div style="display: flex; align-items: center; gap: 10px;">
          <label for="catalogSort" style="font-size: 0.88rem; color: var(--text-secondary);">Sort By:</label>
          <select name="sort" id="catalogSort" class="sort-select auto-submit" form="catalogFilterForm">
            <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Featured & Popular</option>
            <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
            <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
            <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Model Name: A to Z</option>
            <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest Arrivals</option>
          </select>
        </div>
      </div>

      <!-- Bikes Grid -->
      <?php if ($totalBikes > 0): ?>
        <div class="bike-grid">
          <?php foreach ($bikes as $bike): ?>
            <article class="bike-card" id="catalogBike_<?= $bike['id'] ?>">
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
                    <span class="spec-strip-item-lbl">Power</span>
                  </div>
                  <div>
                    <span class="spec-strip-item-val"><?= e($bike['mileage'] ?: 'N/A') ?></span>
                    <span class="spec-strip-item-lbl">Mileage</span>
                  </div>
                </div>

                <div class="bike-card-footer">
                  <div>
                    <span class="bike-card-price-label">Ex-Showroom</span>
                    <span class="bike-card-price"><?= formatPrice($bike['price']) ?></span>
                  </div>
                  <a href="<?= SITE_URL ?>/bike_details.php?id=<?= $bike['id'] ?>" class="btn btn-sm btn-primary">
                    Details & Book
                  </a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div style="background: var(--bg-surface); border: 1px solid var(--border-card); border-radius: var(--radius-lg); padding: 60px 30px; text-align: center;">
          <div style="width: 70px; height: 70px; border-radius: 50%; background: rgba(255, 85, 0, 0.1); color: var(--color-primary); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="8" y1="12" x2="16" y2="12"></line></svg>
          </div>
          <h3 style="font-size: 1.5rem; margin-bottom: 8px;">No Motorcycles Found</h3>
          <p style="color: var(--text-secondary); max-width: 450px; margin: 0 auto 24px; font-size: 0.95rem;">
            We couldn't find any motorcycles matching your selected combination of brand, category, and budget criteria.
          </p>
          <a href="<?= SITE_URL ?>/bikes.php" class="btn btn-primary">Reset Filter Options</a>
        </div>
      <?php endif; ?>
    </main>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

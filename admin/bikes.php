<?php
$pageTitle = 'Motorcycles Inventory';
$pageHeading = 'Motorcycle Catalog Management';
require_once __DIR__ . '/header.php';

$search = trim($_GET['search'] ?? '');
$categoryFilter = (int)($_GET['category'] ?? 0);

// Fetch categories for filter dropdown
$categories = $pdo->query("SELECT id, category_name FROM categories ORDER BY category_name ASC")->fetchAll();

// Construct Query
$sql = "
    SELECT b.*, c.category_name 
    FROM bikes b 
    JOIN categories c ON b.category_id = c.id 
    WHERE 1=1
";
$params = [];

if (!empty($search)) {
    $sql .= " AND (b.bike_name LIKE :search OR b.brand LIKE :search2)";
    $params[':search'] = "%$search%";
    $params[':search2'] = "%$search%";
}

if ($categoryFilter > 0) {
    $sql .= " AND b.category_id = :cat";
    $params[':cat'] = $categoryFilter;
}

$sql .= " ORDER BY b.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bikes = $stmt->fetchAll();
?>

<div class="admin-toolbar">
  <form action="<?= SITE_URL ?>/admin/bikes.php" method="GET" style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
    <div class="admin-search-box">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
      <input type="text" name="search" placeholder="Search by model or brand..." value="<?= e($search) ?>">
    </div>

    <select name="category" class="form-control" style="width: auto; padding: 9px 14px;" onchange="this.form.submit()">
      <option value="0">All Categories</option>
      <?php foreach ($categories as $cat): ?>
        <option value="<?= $cat['id'] ?>" <?= $categoryFilter === (int)$cat['id'] ? 'selected' : '' ?>>
          <?= e($cat['category_name']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <?php if (!empty($search) || $categoryFilter > 0): ?>
      <a href="<?= SITE_URL ?>/admin/bikes.php" class="btn btn-sm btn-outline" style="background:#fff;">Clear Filters</a>
    <?php endif; ?>
  </form>

  <div>
    <a href="<?= SITE_URL ?>/admin/bike_add.php" class="btn btn-primary" style="gap:8px;">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
      Add Motorcycle
    </a>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">Motorcycles in Showroom (<?= count($bikes) ?>)</div>
  </div>

  <div class="admin-table-responsive">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Photo</th>
          <th>Model & Engine</th>
          <th>Brand</th>
          <th>Category</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Featured</th>
          <th style="text-align:right;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($bikes)): ?>
          <tr>
            <td colspan="8" style="text-align:center; padding:40px; color:var(--text-muted);">
              No motorcycles matched your search or filters.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($bikes as $bike): ?>
            <tr>
              <td>
                <img src="<?= getBikeImage($bike['image']) ?>" alt="<?= e($bike['bike_name']) ?>" class="admin-table-thumb">
              </td>
              <td>
                <div style="font-weight:700; color:var(--text-main); font-size:0.95rem;">
                  <?= e($bike['bike_name']) ?>
                </div>
                <div style="font-size:0.75rem; color:var(--text-muted); font-family:var(--font-mono);">
                  <?= e($bike['engine']) ?>
                </div>
              </td>
              <td>
                <span class="brand-badge" style="display:inline-block; font-size:0.72rem; padding:2px 8px;">
                  <?= e($bike['brand']) ?>
                </span>
              </td>
              <td><?= e($bike['category_name']) ?></td>
              <td style="font-weight:700; color:var(--text-main);">
                <?= formatPrice($bike['price']) ?>
              </td>
              <td>
                <?= getStockBadge((int)$bike['stock']) ?>
              </td>
              <td>
                <?php if ($bike['is_featured']): ?>
                  <span class="status-pill completed">Featured</span>
                <?php else: ?>
                  <span class="status-pill" style="background:#F1F5F9; color:#64748B;">Standard</span>
                <?php endif; ?>
              </td>
              <td style="text-align:right;">
                <div class="admin-btn-group" style="justify-content:flex-end;">
                  <a href="<?= SITE_URL ?>/bike_details.php?id=<?= $bike['id'] ?>" class="btn-icon" target="_blank" title="View Public Page">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                  </a>
                  <a href="<?= SITE_URL ?>/admin/bike_edit.php?id=<?= $bike['id'] ?>" class="btn-icon" title="Edit Bike">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                  </a>
                  <form action="<?= SITE_URL ?>/admin/bike_delete.php" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to remove <?= addslashes(e($bike['bike_name'])) ?> from catalog?');">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    <input type="hidden" name="id" value="<?= $bike['id'] ?>">
                    <button type="submit" class="btn-icon danger" title="Delete Motorcycle">
                      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>


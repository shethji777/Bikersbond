<?php
$pageTitle = 'Dashboard';
$pageHeading = 'Showroom Management Console';
require_once __DIR__ . '/header.php';

// Fetch KPIs
$totalRevenue = 0;
$totalOrders = 0;
$totalBikes = 0;
$totalCustomers = 0;
$lowStockBikesCount = 0;
$newInquiriesCount = 0;

try {
    // Total Revenue (excluding cancelled)
    $revStmt = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE order_status != 'Cancelled'");
    $totalRevenue = (float)($revStmt->fetchColumn() ?: 0);

    // Total Orders
    $totalOrders = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();

    // Active Bikes
    $totalBikes = (int)$pdo->query("SELECT COUNT(*) FROM bikes")->fetchColumn();

    // Total Customers
    $totalCustomers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();

    // Low stock count
    $lowStockBikesCount = (int)$pdo->query("SELECT COUNT(*) FROM bikes WHERE stock <= 3")->fetchColumn();

    // New Inquiries
    $newInquiriesCount = (int)$pdo->query("SELECT COUNT(*) FROM inquiries WHERE status = 'New'")->fetchColumn();

    // Recent 6 Orders
    $recentOrdersStmt = $pdo->query("
        SELECT o.*, u.name as customer_name, u.email as customer_email 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC 
        LIMIT 6
    ");
    $recentOrders = $recentOrdersStmt->fetchAll();

    // Low stock bikes list
    $lowStockStmt = $pdo->query("
        SELECT id, bike_name, brand, price, stock, image 
        FROM bikes 
        WHERE stock <= 3 
        ORDER BY stock ASC 
        LIMIT 5
    ");
    $lowStockBikes = $lowStockStmt->fetchAll();

} catch (Exception $e) {
    echo '<div class="alert alert-danger">Error querying dashboard data: ' . e($e->getMessage()) . '</div>';
    $recentOrders = [];
    $lowStockBikes = [];
}
?>

<!-- KPI Metric Cards -->
<div class="admin-kpi-grid">
  <!-- Revenue Card -->
  <div class="admin-kpi-card">
    <div>
      <div class="admin-kpi-title">Total Bookings Value</div>
      <div class="admin-kpi-value text-primary"><?= formatPrice($totalRevenue) ?></div>
      <div class="admin-kpi-hint">Across all confirmed & active orders</div>
    </div>
    <div class="admin-kpi-icon blue">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
    </div>
  </div>

  <!-- Total Orders Card -->
  <div class="admin-kpi-card">
    <div>
      <div class="admin-kpi-title">Total Orders Placed</div>
      <div class="admin-kpi-value"><?= $totalOrders ?></div>
      <div class="admin-kpi-hint"><?= $pendingOrdersCount ?> pending fulfillment</div>
    </div>
    <div class="admin-kpi-icon amber">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
    </div>
  </div>

  <!-- Active Bikes Card -->
  <div class="admin-kpi-card">
    <div>
      <div class="admin-kpi-title">Catalog Inventory</div>
      <div class="admin-kpi-value"><?= $totalBikes ?></div>
      <div class="admin-kpi-hint">Motorcycles live in showroom</div>
    </div>
    <div class="admin-kpi-icon purple">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="18.5" cy="17.5" r="3.5"/><path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-3 11.5L9 9l3-3 4 3 2 8.5"/></svg>
    </div>
  </div>

  <!-- Registered Customers Card -->
  <div class="admin-kpi-card">
    <div>
      <div class="admin-kpi-title">Active Customers</div>
      <div class="admin-kpi-value"><?= $totalCustomers ?></div>
      <div class="admin-kpi-hint">Registered rider accounts</div>
    </div>
    <div class="admin-kpi-icon green">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
    </div>
  </div>
</div>

<!-- Quick Action Strip -->
<div style="display:flex; gap:12px; margin-bottom:28px; flex-wrap:wrap;">
  <a href="<?= SITE_URL ?>/admin/bike_add.php" class="btn btn-primary" style="gap:8px;">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
    Add New Motorcycle
  </a>
  <a href="<?= SITE_URL ?>/admin/orders.php" class="btn btn-outline" style="background:#fff;">
    Manage All Bookings (<?= $totalOrders ?>)
  </a>
  <a href="<?= SITE_URL ?>/admin/inquiries.php" class="btn btn-outline" style="background:#fff;">
    Customer Inquiries <?= $newInquiriesCount > 0 ? "($newInquiriesCount New)" : '' ?>
  </a>
  <a href="<?= SITE_URL ?>/admin/categories.php" class="btn btn-outline" style="background:#fff;">
    Manage Categories
  </a>
</div>

<div style="display:grid; grid-template-columns: 2fr 1fr; gap:24px;">
  <!-- Recent Bookings Table -->
  <div class="admin-card">
    <div class="admin-card-header">
      <div class="admin-card-title">Recent Showroom Bookings</div>
      <a href="<?= SITE_URL ?>/admin/orders.php" style="color:var(--color-primary); font-size:0.85rem; font-weight:600;">View All &rarr;</a>
    </div>

    <div class="admin-table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Order Ref</th>
            <th>Customer</th>
            <th>Date</th>
            <th>Amount</th>
            <th>Payment</th>
            <th>Fulfillment</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentOrders)): ?>
            <tr>
              <td colspan="7" style="text-align:center; padding:32px; color:var(--text-muted);">
                No customer bookings recorded yet.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($recentOrders as $ord): 
              $ordStatusClass = match(strtolower($ord['order_status'])) {
                'confirmed' => 'confirmed',
                'completed' => 'completed',
                'cancelled' => 'cancelled',
                'ready for pickup' => 'pickup',
                default => 'pending'
              };
              $payStatusClass = match(strtolower($ord['payment_status'])) {
                'paid' => 'paid',
                'failed' => 'failed',
                default => 'pending'
              };
            ?>
              <tr>
                <td>
                  <span style="font-family:var(--font-mono); font-weight:700; color:var(--color-primary);">
                    <?= e($ord['order_number']) ?>
                  </span>
                </td>
                <td>
                  <div style="font-weight:600;"><?= e($ord['customer_name']) ?></div>
                  <div style="font-size:0.75rem; color:var(--text-muted);"><?= e($ord['phone']) ?></div>
                </td>
                <td style="font-size:0.8rem; color:var(--text-secondary); white-space:nowrap;">
                  <?= date('M d, Y', strtotime($ord['created_at'])) ?>
                </td>
                <td style="font-weight:700;"><?= formatPrice($ord['total_amount']) ?></td>
                <td>
                  <span class="status-pill <?= $payStatusClass ?>">
                    <?= e($ord['payment_status']) ?>
                  </span>
                </td>
                <td>
                  <span class="status-pill <?= $ordStatusClass ?>">
                    <?= e($ord['order_status']) ?>
                  </span>
                </td>
                <td>
                  <a href="<?= SITE_URL ?>/admin/order_details.php?id=<?= $ord['id'] ?>" class="btn-icon" title="View Order Details">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Low Stock Alert Card -->
  <div class="admin-card">
    <div class="admin-card-header">
      <div class="admin-card-title" style="display:flex; align-items:center; gap:8px;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2.5"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
        <span>Stock Attention Needed</span>
      </div>
      <a href="<?= SITE_URL ?>/admin/bikes.php" style="color:var(--color-primary); font-size:0.85rem; font-weight:600;">Inventory &rarr;</a>
    </div>

    <div class="admin-card-body" style="padding: 0;">
      <?php if (empty($lowStockBikes)): ?>
        <div style="padding: 24px; text-align: center; color: var(--text-muted); font-size: 0.88rem;">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2" style="margin-bottom:8px;"><circle cx="12" cy="12" r="10"></circle><polyline points="9 11 12 14 22 4"></polyline></svg>
          <div>All motorcycles have healthy stock levels.</div>
        </div>
      <?php else: ?>
        <table class="admin-table">
          <thead>
            <tr>
              <th>Motorcycle</th>
              <th>Units</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($lowStockBikes as $bike): ?>
              <tr>
                <td>
                  <div style="font-weight:600;"><?= e($bike['bike_name']) ?></div>
                  <div style="font-size:0.75rem; color:var(--text-muted);"><?= e($bike['brand']) ?></div>
                </td>
                <td>
                  <span class="status-pill <?= $bike['stock'] <= 0 ? 'cancelled' : 'pending' ?>">
                    <?= $bike['stock'] ?> left
                  </span>
                </td>
                <td>
                  <a href="<?= SITE_URL ?>/admin/bike_edit.php?id=<?= $bike['id'] ?>" class="btn-icon" title="Edit Stock">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>


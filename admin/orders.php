<?php
$pageTitle = 'Orders & Bookings';
$pageHeading = 'Motorcycle Orders & Fulfillment';
require_once __DIR__ . '/header.php';

$statusFilter = trim($_GET['status'] ?? 'all');
$search = trim($_GET['search'] ?? '');

$sql = "
    SELECT o.*, u.name as customer_name, u.email as customer_email,
           (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) as item_count
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE 1=1
";
$params = [];

if ($statusFilter !== 'all' && !empty($statusFilter)) {
    $sql .= " AND o.order_status = :status";
    $params[':status'] = $statusFilter;
}

if (!empty($search)) {
    $sql .= " AND (o.order_number LIKE :s1 OR u.name LIKE :s2 OR o.phone LIKE :s3 OR u.email LIKE :s4)";
    $params[':s1'] = "%$search%";
    $params[':s2'] = "%$search%";
    $params[':s3'] = "%$search%";
    $params[':s4'] = "%$search%";
}

$sql .= " ORDER BY o.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Count per status for tab counters
$counts = [
    'all'       => (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
    'Pending'   => (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'Pending'")->fetchColumn(),
    'Confirmed' => (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'Confirmed'")->fetchColumn(),
    'Ready for Pickup' => (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'Ready for Pickup'")->fetchColumn(),
    'Completed' => (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'Completed'")->fetchColumn(),
    'Cancelled' => (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'Cancelled'")->fetchColumn(),
];
?>

<!-- Status Filter Tabs -->
<div style="display:flex; gap:8px; margin-bottom:20px; overflow-x:auto; padding-bottom:6px;">
  <a href="<?= SITE_URL ?>/admin/orders.php?status=all<?= !empty($search) ? '&search=' . urlencode($search) : '' ?>" 
     class="btn btn-sm <?= $statusFilter === 'all' ? 'btn-primary' : 'btn-outline' ?>" style="<?= $statusFilter !== 'all' ? 'background:#fff;' : '' ?>">
    All Bookings (<?= $counts['all'] ?>)
  </a>
  <a href="<?= SITE_URL ?>/admin/orders.php?status=Pending<?= !empty($search) ? '&search=' . urlencode($search) : '' ?>" 
     class="btn btn-sm <?= $statusFilter === 'Pending' ? 'btn-primary' : 'btn-outline' ?>" style="<?= $statusFilter !== 'Pending' ? 'background:#fff;' : '' ?>">
    Pending (<?= $counts['Pending'] ?>)
  </a>
  <a href="<?= SITE_URL ?>/admin/orders.php?status=Confirmed<?= !empty($search) ? '&search=' . urlencode($search) : '' ?>" 
     class="btn btn-sm <?= $statusFilter === 'Confirmed' ? 'btn-primary' : 'btn-outline' ?>" style="<?= $statusFilter !== 'Confirmed' ? 'background:#fff;' : '' ?>">
    Confirmed (<?= $counts['Confirmed'] ?>)
  </a>
  <a href="<?= SITE_URL ?>/admin/orders.php?status=Ready+for+Pickup<?= !empty($search) ? '&search=' . urlencode($search) : '' ?>" 
     class="btn btn-sm <?= $statusFilter === 'Ready for Pickup' ? 'btn-primary' : 'btn-outline' ?>" style="<?= $statusFilter !== 'Ready for Pickup' ? 'background:#fff;' : '' ?>">
    Ready for Pickup (<?= $counts['Ready for Pickup'] ?>)
  </a>
  <a href="<?= SITE_URL ?>/admin/orders.php?status=Completed<?= !empty($search) ? '&search=' . urlencode($search) : '' ?>" 
     class="btn btn-sm <?= $statusFilter === 'Completed' ? 'btn-primary' : 'btn-outline' ?>" style="<?= $statusFilter !== 'Completed' ? 'background:#fff;' : '' ?>">
    Completed (<?= $counts['Completed'] ?>)
  </a>
  <a href="<?= SITE_URL ?>/admin/orders.php?status=Cancelled<?= !empty($search) ? '&search=' . urlencode($search) : '' ?>" 
     class="btn btn-sm <?= $statusFilter === 'Cancelled' ? 'btn-primary' : 'btn-outline' ?>" style="<?= $statusFilter !== 'Cancelled' ? 'background:#fff;' : '' ?>">
    Cancelled (<?= $counts['Cancelled'] ?>)
  </a>
</div>

<!-- Search Bar Toolbar -->
<div class="admin-toolbar">
  <form action="<?= SITE_URL ?>/admin/orders.php" method="GET" style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
    <?php if ($statusFilter !== 'all'): ?>
      <input type="hidden" name="status" value="<?= e($statusFilter) ?>">
    <?php endif; ?>
    <div class="admin-search-box">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
      <input type="text" name="search" placeholder="Search order #, customer, phone..." value="<?= e($search) ?>">
    </div>
    <button type="submit" class="btn btn-sm btn-secondary">Search</button>
    <?php if (!empty($search)): ?>
      <a href="<?= SITE_URL ?>/admin/orders.php?status=<?= urlencode($statusFilter) ?>" class="btn btn-sm btn-outline" style="background:#fff;">Clear</a>
    <?php endif; ?>
  </form>
</div>

<!-- Orders Table -->
<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">Bookings (<?= count($orders) ?>)</div>
  </div>

  <div class="admin-table-responsive">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Order Number</th>
          <th>Customer Details</th>
          <th>Delivery Mode</th>
          <th>Date</th>
          <th>Total Amount</th>
          <th>Payment</th>
          <th>Fulfillment Status</th>
          <th style="text-align:right;">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($orders)): ?>
          <tr>
            <td colspan="8" style="text-align:center; padding:40px; color:var(--text-muted);">
              No customer bookings found matching the selected filter.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($orders as $ord): 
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
                <a href="<?= SITE_URL ?>/admin/order_details.php?id=<?= $ord['id'] ?>" style="font-family:var(--font-mono); font-weight:700; color:var(--color-primary);">
                  <?= e($ord['order_number']) ?>
                </a>
              </td>
              <td>
                <div style="font-weight:600;"><?= e($ord['customer_name']) ?></div>
                <div style="font-size:0.75rem; color:var(--text-muted);"><?= e($ord['phone']) ?> &bull; <?= e($ord['customer_email']) ?></div>
              </td>
              <td>
                <span style="font-size:0.8rem; color:var(--text-secondary);">
                  <?= e($ord['delivery_type']) ?>
                </span>
                <div style="font-size:0.75rem; color:var(--text-muted);"><?= e($ord['city']) ?></div>
              </td>
              <td style="font-size:0.8rem; color:var(--text-secondary); white-space:nowrap;">
                <?= date('M d, Y', strtotime($ord['created_at'])) ?>
              </td>
              <td style="font-weight:700; color:var(--text-main);">
                <?= formatPrice($ord['total_amount']) ?>
              </td>
              <td>
                <span class="status-pill <?= $payStatusClass ?>">
                  <?= e($ord['payment_status']) ?>
                </span>
                <div style="font-size:0.72rem; color:var(--text-muted); margin-top:2px;">
                  <?= e($ord['payment_method']) ?>
                </div>
              </td>
              <td>
                <span class="status-pill <?= $ordStatusClass ?>">
                  <?= e($ord['order_status']) ?>
                </span>
              </td>
              <td style="text-align:right;">
                <a href="<?= SITE_URL ?>/admin/order_details.php?id=<?= $ord['id'] ?>" class="btn btn-sm btn-outline" style="background:#fff; padding:6px 14px;">
                  Manage
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>


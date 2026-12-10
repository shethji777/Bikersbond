<?php
$pageTitle = 'My Motorcycle Bookings & Orders';
require_once __DIR__ . '/includes/functions.php';

if (!isLoggedIn()) {
    setFlash('warning', 'Please sign in to view your bookings and orders.');
    redirect('auth/login.php?redirect=my_orders.php');
}

$pdo = getDB();
$userId = $_SESSION['user_id'];

// Fetch all orders for this user
$ordersStmt = $pdo->prepare("
    SELECT * FROM orders 
    WHERE user_id = :uid 
    ORDER BY created_at DESC
");
$ordersStmt->execute([':uid' => $userId]);
$orders = $ordersStmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="margin-top: 30px; margin-bottom: 80px;">
  <!-- Breadcrumbs -->
  <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 12px;">
    <a href="<?= SITE_URL ?>/index.php" style="color: var(--text-secondary);">Home</a> &nbsp;/&nbsp; 
    <span style="color: var(--color-primary);">My Bookings</span>
  </div>

  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 30px; flex-wrap:wrap; gap:16px;">
    <div>
      <h1 style="font-size: 2.2rem; font-weight: 800;">My Motorcycle Bookings</h1>
      <p style="color: var(--text-secondary); font-size: 0.95rem;">Track real-time showroom allocation, booking status, and printable invoices.</p>
    </div>
    <a href="<?= SITE_URL ?>/bikes.php" class="btn btn-primary">Browse New Motorcycles</a>
  </div>

  <?php if (!empty($orders)): ?>
    <div style="display: flex; flex-direction: column; gap: 24px;">
      <?php foreach ($orders as $ord): 
        // Fetch items for this order
        $itemsStmt = $pdo->prepare("
            SELECT oi.*, b.bike_name, b.brand, b.image, b.color 
            FROM order_items oi 
            JOIN bikes b ON oi.bike_id = b.id 
            WHERE oi.order_id = :oid
        ");
        $itemsStmt->execute([':oid' => $ord['id']]);
        $items = $itemsStmt->fetchAll();
      ?>
        <div style="background: var(--bg-surface); border: 1px solid var(--border-card); border-radius: var(--radius-lg); padding: 24px; box-shadow: var(--shadow-sm);">
          <!-- Order Card Header -->
          <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-subtle); padding-bottom: 16px; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
            <div>
              <span style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Booking Reference</span>
              <div style="font-family: var(--font-mono); font-weight: 700; font-size: 1.15rem; color: var(--color-primary);">
                <?= e($ord['order_number']) ?>
              </div>
              <div style="font-size: 0.8rem; color: var(--text-muted);">
                Reserved on: <?= date('d M Y, h:i A', strtotime($ord['created_at'])) ?>
              </div>
            </div>

            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
              <?php
                $statusColor = match($ord['order_status']) {
                    'Confirmed' => 'var(--status-success)',
                    'Ready for Pickup' => 'var(--color-accent)',
                    'Completed' => 'var(--status-success)',
                    'Cancelled' => 'var(--status-danger)',
                    default => 'var(--status-warning)'
                };
              ?>
              <span class="badge" style="background: rgba(255,255,255,0.05); border: 1px solid <?= $statusColor ?>; color: <?= $statusColor ?>;">
                <?= e($ord['order_status']) ?>
              </span>
              <span class="badge" style="background: rgba(255,255,255,0.05); color: var(--text-secondary);">
                <?= e($ord['delivery_type']) ?>
              </span>
            </div>
          </div>

          <!-- Items Row -->
          <div style="display: flex; flex-direction: column; gap: 14px; margin-bottom: 20px;">
            <?php foreach ($items as $item): ?>
              <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <div style="display: flex; align-items: center; gap: 14px;">
                  <img src="<?= getBikeImage($item['image']) ?>" alt="<?= e($item['bike_name']) ?>" style="width: 65px; height: 45px; border-radius: 6px; object-fit: cover; background: #0B0E14;">
                  <div>
                    <strong style="color: #FFFFFF; font-size: 0.95rem;"><?= e($item['bike_name']) ?></strong>
                    <div style="font-size: 0.78rem; color: var(--text-muted);">Color: <?= e($item['color']) ?> | Qty: <?= (int)$item['quantity'] ?></div>
                  </div>
                </div>
                <div style="font-family: var(--font-mono); font-weight: 700; color: #FFFFFF;">
                  <?= formatPrice((float)$item['price'] * (int)$item['quantity']) ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <!-- Footer & Action -->
          <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-subtle); padding-top: 16px; flex-wrap: wrap; gap: 12px;">
            <div>
              <span style="font-size: 0.8rem; color: var(--text-muted);">Total Value:</span>
              <span style="font-family: var(--font-mono); font-size: 1.25rem; font-weight: 800; color: var(--color-primary); margin-left: 8px;">
                <?= formatPrice($ord['total_amount']) ?>
              </span>
              <span style="font-size: 0.8rem; color: var(--text-muted); margin-left: 10px;">(<?= e($ord['payment_method']) ?>)</span>
            </div>

            <div>
              <a href="<?= SITE_URL ?>/order_confirmation.php?id=<?= $ord['id'] ?>" class="btn btn-sm btn-outline">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                <span>View & Print Invoice</span>
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <!-- No Orders State -->
    <div style="background: var(--bg-surface); border: 1px solid var(--border-card); border-radius: var(--radius-lg); padding: 70px 30px; text-align: center;">
      <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(255, 85, 0, 0.12); color: var(--color-primary); display: flex; align-items: center; justify-content: center; margin: 0 auto 24px;">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
      </div>
      <h2 style="font-size: 1.8rem; margin-bottom: 10px;">No Bookings Yet</h2>
      <p style="color: var(--text-secondary); max-width: 480px; margin: 0 auto 28px; font-size: 1rem;">
        You haven't reserved any bikes under this account. Explore our multi-brand digital showroom and reserve your ride today!
      </p>
      <a href="<?= SITE_URL ?>/bikes.php" class="btn btn-primary btn-lg">Explore All Motorcycles</a>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

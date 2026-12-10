<?php
$pageTitle = 'Booking Confirmed — Official Receipt';
require_once __DIR__ . '/includes/functions.php';

if (!isLoggedIn()) {
    setFlash('warning', 'Please sign in to view your orders.');
    redirect('auth/login.php');
}

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pdo = getDB();

// Fetch order
$stmt = $pdo->prepare("
    SELECT o.*, u.name as customer_name, u.email as customer_email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = :id AND (o.user_id = :uid OR :is_admin = 1)
");
$stmt->execute([
    ':id'       => $orderId,
    ':uid'      => $_SESSION['user_id'],
    ':is_admin' => isAdmin() ? 1 : 0
]);
$order = $stmt->fetch();

if (!$order) {
    setFlash('danger', 'Order not found or unauthorized access.');
    redirect('index.php');
}

// Fetch order items
$itemsStmt = $pdo->prepare("
    SELECT oi.*, b.bike_name, b.brand, b.image, b.color, c.category_name 
    FROM order_items oi 
    JOIN bikes b ON oi.bike_id = b.id 
    JOIN categories c ON b.category_id = c.id 
    WHERE oi.order_id = :oid
");
$itemsStmt->execute([':oid' => $orderId]);
$orderItems = $itemsStmt->fetchAll();

// Fetch payment details
$payStmt = $pdo->prepare("SELECT * FROM payments WHERE order_id = :oid LIMIT 1");
$payStmt->execute([':oid' => $orderId]);
$payment = $payStmt->fetch();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
  <div class="invoice-card" id="printableReceipt">
    <!-- Success Banner -->
    <div style="text-align: center; margin-bottom: 30px;">
      <div style="width: 72px; height: 72px; border-radius: 50%; background: rgba(16, 185, 129, 0.15); color: var(--status-success); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; border: 2px solid var(--status-success);">
        <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="20 6 9 17 4 12"></polyline>
        </svg>
      </div>
      <h1 style="font-size: 2.2rem; font-weight: 800; color: #FFFFFF; margin-bottom: 6px;">Booking Confirmed!</h1>
      <p style="color: var(--text-secondary); font-size: 1.05rem;">
        Your official motorcycle reservation has been securely logged with BikersBond Hub.
      </p>
    </div>

    <!-- Invoice Header -->
    <div class="invoice-header">
      <div>
        <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase;">Official Booking Reference</span>
        <div style="font-family: var(--font-mono); font-size: 1.5rem; font-weight: 800; color: var(--color-primary);">
          <?= e($order['order_number']) ?>
        </div>
        <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 4px;">
          Booked on: <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?>
        </div>
      </div>

      <div style="text-align: right;">
        <span class="badge badge-success" style="font-size: 0.85rem; padding: 6px 14px; margin-bottom: 6px;">
          Status: <?= e($order['order_status']) ?>
        </span>
        <div style="font-size: 0.82rem; color: var(--text-secondary);">
          Payment: <strong style="color: <?= $order['payment_status'] === 'Paid' ? 'var(--status-success)' : 'var(--status-warning)' ?>"><?= e($order['payment_status']) ?></strong>
        </div>
      </div>
    </div>

    <!-- Customer & Delivery Meta Grid -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; background: var(--bg-surface-elevated); padding: 20px; border-radius: var(--radius-md); margin-bottom: 30px;">
      <div>
        <h4 style="font-size: 0.85rem; text-transform: uppercase; color: var(--text-muted); margin-bottom: 6px;">Rider Details</h4>
        <div style="font-weight: 700; color: #FFFFFF;"><?= e($order['customer_name']) ?></div>
        <div style="font-size: 0.85rem; color: var(--text-secondary);"><?= e($order['customer_email']) ?></div>
        <div style="font-size: 0.85rem; color: var(--text-secondary);">Phone: <?= e($order['phone']) ?></div>
      </div>

      <div>
        <h4 style="font-size: 0.85rem; text-transform: uppercase; color: var(--text-muted); margin-bottom: 6px;">Handover Logistics</h4>
        <div style="font-weight: 700; color: var(--color-accent);"><?= e($order['delivery_type']) ?></div>
        <div style="font-size: 0.85rem; color: var(--text-secondary);"><?= e($order['shipping_address']) ?></div>
        <div style="font-size: 0.85rem; color: var(--text-secondary);"><?= e($order['city']) ?>, <?= e($order['pincode']) ?></div>
      </div>
    </div>

    <!-- Items Table -->
    <table class="cart-table" style="margin-bottom: 24px;">
      <thead>
        <tr>
          <th>Motorcycle Model</th>
          <th>Unit Price</th>
          <th>Qty</th>
          <th style="text-align: right;">Amount</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orderItems as $item): ?>
          <tr>
            <td>
              <div class="cart-item-preview">
                <img src="<?= getBikeImage($item['image']) ?>" alt="<?= e($item['bike_name']) ?>" class="cart-item-thumb">
                <div>
                  <div style="font-weight: 700; color: #FFFFFF;"><?= e($item['bike_name']) ?></div>
                  <div style="font-size: 0.8rem; color: var(--text-muted);"><?= e($item['brand']) ?> • <?= e($item['color']) ?></div>
                </div>
              </div>
            </td>
            <td style="font-family: var(--font-mono); font-weight: 600;"><?= formatPrice($item['price']) ?></td>
            <td style="font-family: var(--font-mono); font-weight: 700;"><?= (int)$item['quantity'] ?></td>
            <td style="font-family: var(--font-mono); font-weight: 800; color: #FFFFFF; text-align: right;">
              <?= formatPrice((float)$item['price'] * (int)$item['quantity']) ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <!-- Totals & Payment Audit -->
    <div style="border-top: 1px solid var(--border-subtle); padding-top: 20px; display: flex; justify-content: space-between; align-items: flex-end;">
      <div>
        <div style="font-size: 0.82rem; color: var(--text-muted);">Payment Method:</div>
        <div style="font-weight: 600; color: #FFFFFF; font-size: 0.95rem;"><?= e($order['payment_method']) ?></div>
        <?php if ($payment): ?>
          <div style="font-family: var(--font-mono); font-size: 0.78rem; color: var(--text-muted); margin-top: 2px;">
            Audit Ref: <?= e($payment['transaction_id']) ?>
          </div>
        <?php endif; ?>
      </div>

      <div style="text-align: right;">
        <span style="font-size: 0.85rem; color: var(--text-muted); display: block;">Total Booking Value:</span>
        <span style="font-family: var(--font-mono); font-size: 1.8rem; font-weight: 900; color: var(--color-primary);">
          <?= formatPrice($order['total_amount']) ?>
        </span>
      </div>
    </div>

    <!-- Actions (Print, Back) -->
    <div style="display: flex; gap: 16px; justify-content: center; margin-top: 36px; border-top: 1px solid var(--border-subtle); padding-top: 28px;" class="no-print">
      <button type="button" onclick="window.print();" class="btn btn-primary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
        <span>Print Booking Receipt</span>
      </button>
      <a href="<?= SITE_URL ?>/my_orders.php" class="btn btn-outline">
        View All My Bookings
      </a>
      <a href="<?= SITE_URL ?>/bikes.php" class="btn btn-ghost">
        Return to Showroom
      </a>
    </div>
  </div>
</div>

<style>
@media print {
  body { background: #fff !important; color: #000 !important; }
  .site-header, .site-footer, .top-bar, .no-print { display: none !important; }
  .invoice-card { box-shadow: none !important; border: 1px solid #ccc !important; background: #fff !important; color: #000 !important; }
  .invoice-card * { color: #000 !important; }
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

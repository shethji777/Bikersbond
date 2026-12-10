<?php
$pageTitle = 'Order Fulfillment';
$pageHeading = 'Booking Details & Fulfillment';
require_once __DIR__ . '/header.php';

$orderId = (int)($_GET['id'] ?? 0);
if ($orderId <= 0) {
    setFlash('danger', 'Invalid order specified.');
    redirect('admin/orders.php');
}

// Handle Status Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token.');
        redirect('admin/order_details.php?id=' . $orderId);
    }

    $newOrderStatus   = trim($_POST['order_status'] ?? '');
    $newPaymentStatus = trim($_POST['payment_status'] ?? '');

    $validOrderStatuses = ['Pending', 'Confirmed', 'Ready for Pickup', 'Completed', 'Cancelled'];
    $validPayStatuses   = ['Pending', 'Paid', 'Failed'];

    if (in_array($newOrderStatus, $validOrderStatuses) && in_array($newPaymentStatus, $validPayStatuses)) {
        try {
            $pdo->beginTransaction();

            // Fetch current status before updating
            $curStmt = $pdo->prepare("SELECT order_status FROM orders WHERE id = :id");
            $curStmt->execute([':id' => $orderId]);
            $currentStatus = $curStmt->fetchColumn();

            // If order transitioned to Cancelled from another state, restore stock!
            if ($newOrderStatus === 'Cancelled' && $currentStatus !== 'Cancelled') {
                $items = $pdo->prepare("SELECT bike_id, quantity FROM order_items WHERE order_id = :id");
                $items->execute([':id' => $orderId]);
                $orderItems = $items->fetchAll();

                foreach ($orderItems as $item) {
                    $restock = $pdo->prepare("UPDATE bikes SET stock = stock + :qty WHERE id = :bid");
                    $restock->execute([':qty' => $item['quantity'], ':bid' => $item['bike_id']]);
                }
            }

            // Update order record
            $upOrd = $pdo->prepare("UPDATE orders SET order_status = :os, payment_status = :ps WHERE id = :id");
            $upOrd->execute([':os' => $newOrderStatus, ':ps' => $newPaymentStatus, ':id' => $orderId]);

            // Update payments table record
            $upPay = $pdo->prepare("UPDATE payments SET payment_status = :ps WHERE order_id = :id");
            $upPay->execute([':ps' => $newPaymentStatus, ':id' => $orderId]);

            $pdo->commit();
            setFlash('success', 'Order status updated to "' . $newOrderStatus . '" and payment to "' . $newPaymentStatus . '"!');
        } catch (Exception $e) {
            $pdo->rollBack();
            setFlash('danger', 'Error updating order: ' . $e->getMessage());
        }
    } else {
        setFlash('danger', 'Invalid status options provided.');
    }

    redirect('admin/order_details.php?id=' . $orderId);
}

// Fetch order details
$stmt = $pdo->prepare("
    SELECT o.*, u.name as customer_name, u.email as customer_email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = :id
");
$stmt->execute([':id' => $orderId]);
$order = $stmt->fetch();

if (!$order) {
    setFlash('danger', 'Order not found.');
    redirect('admin/orders.php');
}

// Fetch order items
$itemStmt = $pdo->prepare("
    SELECT oi.*, b.bike_name, b.brand, b.image, b.engine, b.color 
    FROM order_items oi 
    JOIN bikes b ON oi.bike_id = b.id 
    WHERE oi.order_id = :id
");
$itemStmt->execute([':id' => $orderId]);
$items = $itemStmt->fetchAll();

// Fetch payment transaction
$payStmt = $pdo->prepare("SELECT * FROM payments WHERE order_id = :id LIMIT 1");
$payStmt->execute([':id' => $orderId]);
$payment = $payStmt->fetch();

$ordStatusClass = match(strtolower($order['order_status'])) {
  'confirmed' => 'confirmed',
  'completed' => 'completed',
  'cancelled' => 'cancelled',
  'ready for pickup' => 'pickup',
  default => 'pending'
};
$payStatusClass = match(strtolower($order['payment_status'])) {
  'paid' => 'paid',
  'failed' => 'failed',
  default => 'pending'
};
?>

<div style="margin-bottom: 20px;">
  <a href="<?= SITE_URL ?>/admin/orders.php" style="color:var(--text-secondary); font-size:0.88rem; display:inline-flex; align-items:center; gap:6px;">
    &larr; Back to Orders List
  </a>
</div>

<div style="display:grid; grid-template-columns: 2fr 1fr; gap:24px;">
  <!-- Left Column: Items & Details -->
  <div>
    <!-- Order Card -->
    <div class="admin-card">
      <div class="admin-card-header">
        <div>
          <div style="font-size:0.8rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.5px;">Booking Reference</div>
          <div style="font-family:var(--font-mono); font-size:1.4rem; font-weight:800; color:var(--color-primary);">
            <?= e($order['order_number']) ?>
          </div>
        </div>
        <div>
          <span class="status-pill <?= $ordStatusClass ?>" style="font-size:0.85rem; padding:6px 14px;">
            <?= e($order['order_status']) ?>
          </span>
        </div>
      </div>

      <div class="admin-table-responsive">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Motorcycle</th>
              <th>Unit Price</th>
              <th>Quantity</th>
              <th style="text-align:right;">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $item): ?>
              <tr>
                <td>
                  <div style="display:flex; align-items:center; gap:12px;">
                    <img src="<?= getBikeImage($item['image']) ?>" alt="<?= e($item['bike_name']) ?>" class="admin-table-thumb">
                    <div>
                      <div style="font-weight:700; color:var(--text-main);"><?= e($item['bike_name']) ?></div>
                      <div style="font-size:0.75rem; color:var(--text-muted);"><?= e($item['brand']) ?> &bull; <?= e($item['color']) ?></div>
                    </div>
                  </div>
                </td>
                <td><?= formatPrice($item['price']) ?></td>
                <td><span style="font-weight:700;"><?= $item['quantity'] ?></span></td>
                <td style="text-align:right; font-weight:700;">
                  <?= formatPrice($item['price'] * $item['quantity']) ?>
                </td>
              </tr>
            <?php endforeach; ?>
            <tr>
              <td colspan="3" style="text-align:right; font-weight:700; font-size:1rem; padding-top:20px;">
                Grand Total Amount:
              </td>
              <td style="text-align:right; font-weight:900; font-size:1.2rem; color:var(--color-primary); padding-top:20px;">
                <?= formatPrice($order['total_amount']) ?>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Customer & Delivery Address Card -->
    <div class="admin-card">
      <div class="admin-card-header">
        <div class="admin-card-title">Customer & Fulfillment Details</div>
      </div>

      <div class="admin-card-body">
        <div class="admin-form-grid-2">
          <div>
            <div style="font-size:0.75rem; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Customer Name</div>
            <div style="font-weight:600;"><?= e($order['customer_name']) ?></div>
            <div style="font-size:0.85rem; color:var(--text-secondary);"><?= e($order['customer_email']) ?></div>
            <div style="font-size:0.85rem; color:var(--text-secondary);"><?= e($order['phone']) ?></div>
          </div>

          <div>
            <div style="font-size:0.75rem; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Fulfillment Mode</div>
            <div style="font-weight:700; color:var(--color-primary);"><?= e($order['delivery_type']) ?></div>
            <div style="font-size:0.85rem; color:var(--text-secondary); margin-top:4px;">
              <?= nl2br(e($order['shipping_address'])) ?><br>
              <?= e($order['city']) ?>, Pincode: <?= e($order['pincode']) ?>
            </div>
          </div>
        </div>

        <?php if (!empty($order['notes'])): ?>
          <div style="margin-top:18px; padding-top:14px; border-top:1px solid var(--admin-border);">
            <div style="font-size:0.75rem; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Customer Special Instructions</div>
            <p style="font-size:0.88rem; color:var(--text-main); font-style:italic;"><?= e($order['notes']) ?></p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Right Column: Status Update & Payment Card -->
  <div>
    <!-- Status Control Card -->
    <div class="admin-card">
      <div class="admin-card-header">
        <div class="admin-card-title">Update Fulfillment Status</div>
      </div>

      <div class="admin-card-body">
        <form action="<?= SITE_URL ?>/admin/order_details.php?id=<?= $order['id'] ?>" method="POST">
          <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

          <div class="form-group">
            <label class="form-label" for="order_status">Order Fulfillment Status</label>
            <select name="order_status" id="order_status" class="form-control" style="font-weight:600;">
              <?php foreach (['Pending', 'Confirmed', 'Ready for Pickup', 'Completed', 'Cancelled'] as $st): ?>
                <option value="<?= $st ?>" <?= $order['order_status'] === $st ? 'selected' : '' ?>>
                  <?= $st ?>
                </option>
              <?php endforeach; ?>
            </select>
            <small style="color:var(--text-muted); display:block; margin-top:4px;">
              Setting to "Cancelled" automatically restores the bike unit count to stock inventory.
            </small>
          </div>

          <div class="form-group">
            <label class="form-label" for="payment_status">Payment Audit Status</label>
            <select name="payment_status" id="payment_status" class="form-control" style="font-weight:600;">
              <?php foreach (['Pending', 'Paid', 'Failed'] as $pst): ?>
                <option value="<?= $pst ?>" <?= $order['payment_status'] === $pst ? 'selected' : '' ?>>
                  <?= $pst ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <button type="submit" class="btn btn-primary" style="width:100%; margin-top:10px;">
            Save Status Changes
          </button>
        </form>
      </div>
    </div>

    <!-- Payment Transaction Log -->
    <div class="admin-card">
      <div class="admin-card-header">
        <div class="admin-card-title">Payment Record</div>
        <span class="status-pill <?= $payStatusClass ?>"><?= e($order['payment_status']) ?></span>
      </div>

      <div class="admin-card-body">
        <div style="font-size:0.85rem; line-height:1.7;">
          <div><span style="color:var(--text-muted);">Method:</span> <strong><?= e($order['payment_method']) ?></strong></div>
          <?php if ($payment): ?>
            <div><span style="color:var(--text-muted);">Transaction ID:</span> <code style="font-size:0.78rem;"><?= e($payment['transaction_id']) ?></code></div>
            <div><span style="color:var(--text-muted);">Logged Amount:</span> <?= formatPrice($payment['amount']) ?></div>
            <div><span style="color:var(--text-muted);">Logged Date:</span> <?= date('M d, Y H:i', strtotime($payment['paid_at'])) ?></div>
          <?php else: ?>
            <div style="color:var(--text-muted); margin-top:6px;">No linked transaction record found.</div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>


<?php
$pageTitle = 'Checkout & Booking Confirmation';
require_once __DIR__ . '/includes/functions.php';

// Route Guard: Authentication Required
if (!isLoggedIn()) {
    setFlash('warning', 'Please sign in or create an account to proceed with motorcycle booking.');
    redirect('auth/login.php?redirect=checkout.php');
}

$pdo = getDB();
$userId = $_SESSION['user_id'];

// Fetch current user details
$userStmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$userStmt->execute([':id' => $userId]);
$user = $userStmt->fetch();

// Fetch Cart Items
$cartStmt = $pdo->prepare("
    SELECT c.id as cart_id, c.quantity, b.id as bike_id, b.bike_name, b.brand, b.price, b.stock, b.image, b.color 
    FROM cart c 
    JOIN bikes b ON c.bike_id = b.id 
    WHERE c.user_id = :uid
");
$cartStmt->execute([':uid' => $userId]);
$cartItems = $cartStmt->fetchAll();

if (empty($cartItems)) {
    setFlash('warning', 'Your booking cart is currently empty.');
    redirect('bikes.php');
}

// Calculate Totals
$subtotal = 0.0;
foreach ($cartItems as $item) {
    $subtotal += ((float)$item['price'] * (int)$item['quantity']);
}

// ---------------------------------------------------
// Handle Checkout POST Submission
// ---------------------------------------------------
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please refresh the page.';
    }

    $fullName = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $shippingAddress = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $pincode = trim($_POST['pincode'] ?? '');
    $deliveryType = in_array($_POST['delivery_type'] ?? '', ['Showroom Pickup', 'Home Delivery']) ? $_POST['delivery_type'] : 'Showroom Pickup';
    $paymentMethod = trim($_POST['payment_method'] ?? 'Showroom Booking Deposit');
    $notes = trim($_POST['notes'] ?? '');

    // Validation
    if (empty($fullName)) $errors[] = 'Full Name is required.';
    if (empty($phone) || strlen($phone) < 10) $errors[] = 'A valid 10-digit mobile number is required.';
    if (empty($shippingAddress)) $errors[] = 'Delivery address or location is required.';
    if (empty($city)) $errors[] = 'City is required.';
    if (empty($pincode)) $errors[] = 'Pincode is required.';

    // Check inventory stock availability before finalizing
    foreach ($cartItems as $ci) {
        $stockCheck = $pdo->prepare("SELECT stock, bike_name FROM bikes WHERE id = :id");
        $stockCheck->execute([':id' => $ci['bike_id']]);
        $currentBike = $stockCheck->fetch();
        if ($currentBike && $currentBike['stock'] < $ci['quantity']) {
            $errors[] = 'Insufficient stock for ' . $currentBike['bike_name'] . '. Only ' . $currentBike['stock'] . ' available.';
        }
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // 1. Generate Order Number
            $orderNumber = 'BB-ORD-' . strtoupper(bin2hex(random_bytes(4)));

            // Determine payment status based on simulated method
            $paymentStatus = ($paymentMethod === 'Showroom Booking Deposit') ? 'Pending' : 'Paid';

            // 2. Insert into orders table
            $orderStmt = $pdo->prepare("
                INSERT INTO orders (
                    order_number, user_id, total_amount, order_status, payment_status,
                    payment_method, delivery_type, shipping_address, city, pincode, phone, notes
                ) VALUES (
                    :order_number, :user_id, :total_amount, 'Confirmed', :payment_status,
                    :payment_method, :delivery_type, :shipping_address, :city, :pincode, :phone, :notes
                )
            ");
            $orderStmt->execute([
                ':order_number'    => $orderNumber,
                ':user_id'         => $userId,
                ':total_amount'    => $subtotal,
                ':payment_status'  => $paymentStatus,
                ':payment_method'  => $paymentMethod,
                ':delivery_type'   => $deliveryType,
                ':shipping_address'=> $shippingAddress,
                ':city'            => $city,
                ':pincode'         => $pincode,
                ':phone'           => $phone,
                ':notes'           => $notes
            ]);
            $orderId = (int)$pdo->lastInsertId();

            // 3. Insert order items & reduce stock
            $itemStmt = $pdo->prepare("
                INSERT INTO order_items (order_id, bike_id, quantity, price) 
                VALUES (:order_id, :bike_id, :quantity, :price)
            ");
            $stockUpdateStmt = $pdo->prepare("
                UPDATE bikes SET stock = stock - :quantity WHERE id = :bike_id
            ");

            foreach ($cartItems as $item) {
                $itemStmt->execute([
                    ':order_id'  => $orderId,
                    ':bike_id'   => $item['bike_id'],
                    ':quantity'  => $item['quantity'],
                    ':price'     => $item['price']
                ]);

                $stockUpdateStmt->execute([
                    ':quantity' => $item['quantity'],
                    ':bike_id'  => $item['bike_id']
                ]);
            }

            // 4. Record Payment Audit Entry
            $txnId = 'TXN-' . strtoupper(bin2hex(random_bytes(6)));
            $payStmt = $pdo->prepare("
                INSERT INTO payments (order_id, payment_method, transaction_id, amount, payment_status)
                VALUES (:order_id, :payment_method, :txn_id, :amount, :status)
            ");
            $payStmt->execute([
                ':order_id'       => $orderId,
                ':payment_method' => $paymentMethod,
                ':txn_id'         => $txnId,
                ':amount'         => $subtotal,
                ':status'         => $paymentStatus
            ]);

            // 5. Clear User's Cart
            $clearStmt = $pdo->prepare("DELETE FROM cart WHERE user_id = :uid");
            $clearStmt->execute([':uid' => $userId]);

            // Commit Transaction
            $pdo->commit();

            setFlash('success', 'Your motorcycle booking ' . $orderNumber . ' was successfully confirmed!');
            redirect('order_confirmation.php?id=' . $orderId);

        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'A system error occurred while securing your booking: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
  <div style="margin: 24px 0 10px; font-size: 0.85rem; color: var(--text-muted);">
    <a href="<?= SITE_URL ?>/index.php" style="color: var(--text-secondary);">Home</a> &nbsp;/&nbsp; 
    <a href="<?= SITE_URL ?>/cart.php" style="color: var(--text-secondary);">Cart</a> &nbsp;/&nbsp; 
    <span style="color: var(--color-primary);">Booking Checkout</span>
  </div>

  <h1 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 24px;">Reserve Your Motorcycle</h1>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul style="margin-left: 20px;">
        <?php foreach ($errors as $err): ?>
          <li><?= e($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form action="<?= SITE_URL ?>/checkout.php" method="POST" class="checkout-layout">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

    <!-- Left: Customer Details & Handover Mode -->
    <div class="checkout-card">
      <h3 style="font-size: 1.3rem; margin-bottom: 20px; border-bottom: 1px solid var(--border-subtle); padding-bottom: 12px;">
        1. Rider Contact & Delivery Details
      </h3>

      <div class="form-grid-2">
        <div class="form-group">
          <label class="form-label" for="custName">Full Name *</label>
          <input type="text" id="custName" name="name" class="form-control" value="<?= e($_POST['name'] ?? $user['name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="custPhone">Mobile Contact *</label>
          <input type="tel" id="custPhone" name="phone" class="form-control" placeholder="+91 98765 43210" value="<?= e($_POST['phone'] ?? $user['phone'] ?? '') ?>" required>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Vehicle Handover Preference *</label>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
          <label class="payment-method-card">
            <input type="radio" name="delivery_type" value="Showroom Pickup" checked>
            <div>
              <strong style="color: #FFFFFF; font-size: 0.95rem;">Showroom VIP Handover</strong>
              <div style="font-size: 0.78rem; color: var(--text-muted);">Pick up at BikersBond Experience Hub</div>
            </div>
          </label>
          <label class="payment-method-card">
            <input type="radio" name="delivery_type" value="Home Delivery" <?= (($_POST['delivery_type'] ?? '') === 'Home Delivery') ? 'checked' : '' ?>>
            <div>
              <strong style="color: #FFFFFF; font-size: 0.95rem;">Enclosed Home Carrier</strong>
              <div style="font-size: 0.78rem; color: var(--text-muted);">Direct doorstep delivery in protected trailer</div>
            </div>
          </label>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="custAddress">Delivery Address / Showroom Preference *</label>
        <textarea id="custAddress" name="address" rows="3" class="form-control" placeholder="Complete street address or specific showroom hub" required><?= e($_POST['address'] ?? $user['address'] ?? '') ?></textarea>
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label class="form-label" for="custCity">City *</label>
          <input type="text" id="custCity" name="city" class="form-control" value="<?= e($_POST['city'] ?? $user['city'] ?? 'Mumbai') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="custPincode">Postal Pincode *</label>
          <input type="text" id="custPincode" name="pincode" class="form-control" value="<?= e($_POST['pincode'] ?? $user['pincode'] ?? '400001') ?>" required>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="custNotes">Special Instructions or Customization Requests</label>
        <input type="text" id="custNotes" name="notes" class="form-control" placeholder="e.g. Helmet combo request, morning delivery..." value="<?= e($_POST['notes'] ?? '') ?>">
      </div>

      <h3 style="font-size: 1.3rem; margin: 30px 0 16px; border-top: 1px solid var(--border-subtle); padding-top: 24px;">
        2. Payment & Reservation Mode
      </h3>

      <div class="payment-methods-grid">
        <label class="payment-method-card">
          <input type="radio" name="payment_method" value="Showroom Booking Deposit" checked>
          <div>
            <strong style="color: #FFFFFF;">Showroom Booking Deposit (Pay on Handover)</strong>
            <div style="font-size: 0.8rem; color: var(--text-muted);">Zero upfront deduction. Reserve motorcycle and pay full amount or finance at dealership.</div>
          </div>
        </label>

        <label class="payment-method-card">
          <input type="radio" name="payment_method" value="Mock Net Banking / UPI" <?= (($_POST['payment_method'] ?? '') === 'Mock Net Banking / UPI') ? 'checked' : '' ?>>
          <div>
            <strong style="color: #FFFFFF;">Instant Mock UPI / Net Banking (Simulated)</strong>
            <div style="font-size: 0.8rem; color: var(--text-muted);">Instant simulated digital transaction receipt generated immediately.</div>
          </div>
        </label>

        <label class="payment-method-card">
          <input type="radio" name="payment_method" value="Mock Credit Card" <?= (($_POST['payment_method'] ?? '') === 'Mock Credit Card') ? 'checked' : '' ?>>
          <div>
            <strong style="color: #FFFFFF;">Mock Credit / Debit Card (Simulated)</strong>
            <div style="font-size: 0.8rem; color: var(--text-muted);">Simulated card payment verification for academic demonstration.</div>
          </div>
        </label>
      </div>
    </div>

    <!-- Right: Order Summary Sidebar -->
    <aside class="summary-card">
      <h3 class="summary-title">Booking Summary</h3>

      <div style="margin-bottom: 20px;">
        <?php foreach ($cartItems as $item): ?>
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; font-size:0.9rem;">
            <div>
              <div style="font-weight:700; color:#FFFFFF;"><?= e($item['bike_name']) ?></div>
              <div style="font-size:0.78rem; color:var(--text-muted);"><?= (int)$item['quantity'] ?> × <?= formatPrice($item['price']) ?></div>
            </div>
            <div style="font-family:var(--font-mono); font-weight:700; color:var(--color-primary);">
              <?= formatPrice((float)$item['price'] * (int)$item['quantity']) ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="summary-row" style="border-top:1px solid var(--border-subtle); padding-top:14px;">
        <span>Ex-Showroom Subtotal</span>
        <span style="font-family:var(--font-mono); font-weight:700; color:#FFFFFF;"><?= formatPrice($subtotal) ?></span>
      </div>
      <div class="summary-row">
        <span>Delivery / Handover Fee</span>
        <span style="color:var(--status-success); font-weight:600;">FREE</span>
      </div>
      <div class="summary-row">
        <span>Booking Allocation Token</span>
        <span style="color:var(--status-success); font-weight:600;">GUARANTEED</span>
      </div>

      <div class="summary-row total-row">
        <span>Total Payable</span>
        <span><?= formatPrice($subtotal) ?></span>
      </div>

      <div style="margin-top: 24px;">
        <button type="submit" class="btn btn-primary btn-block btn-lg" id="confirmOrderBtn">
          <span>Confirm & Lock Booking</span>
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
        </button>
      </div>

      <div style="margin-top: 20px; font-size: 0.78rem; color: var(--text-muted); text-align: center;">
        🔒 All reservations protected by BikersBond Dealer Protocol.
      </div>
    </aside>
  </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

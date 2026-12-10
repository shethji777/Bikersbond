<?php
$pageTitle = 'Booking Cart — Review Your Motorcycles';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDB();

// ---------------------------------------------------
// Handle POST Actions (Add, Update, Remove, Clear)
// ---------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Verify CSRF token
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token. Please try again.');
        redirect('cart.php');
    }

    // 1. Add to Cart
    if ($action === 'add') {
        $bikeId = (int)($_POST['bike_id'] ?? 0);
        $qty = max(1, (int)($_POST['quantity'] ?? 1));

        // Verify bike exists and has stock
        $stmt = $pdo->prepare("SELECT id, bike_name, stock FROM bikes WHERE id = :id");
        $stmt->execute([':id' => $bikeId]);
        $bike = $stmt->fetch();

        if (!$bike) {
            setFlash('danger', 'Motorcycle not found.');
            redirect('bikes.php');
        }

        if ($bike['stock'] <= 0) {
            setFlash('warning', 'Sorry, ' . $bike['bike_name'] . ' is currently out of stock.');
            redirect('bike_details.php?id=' . $bikeId);
        }

        if (isLoggedIn()) {
            $userId = $_SESSION['user_id'];
            // Check if already in DB cart
            $cartCheck = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = :uid AND bike_id = :bid");
            $cartCheck->execute([':uid' => $userId, ':bid' => $bikeId]);
            $existing = $cartCheck->fetch();

            if ($existing) {
                $newQty = min((int)$bike['stock'], $existing['quantity'] + $qty);
                $updateStmt = $pdo->prepare("UPDATE cart SET quantity = :qty WHERE id = :cid");
                $updateStmt->execute([':qty' => $newQty, ':cid' => $existing['id']]);
            } else {
                $insertStmt = $pdo->prepare("INSERT INTO cart (user_id, bike_id, quantity) VALUES (:uid, :bid, :qty)");
                $insertStmt->execute([':uid' => $userId, ':bid' => $bikeId, ':qty' => min((int)$bike['stock'], $qty)]);
            }
        } else {
            // Guest Session Cart
            if (!isset($_SESSION['guest_cart'])) {
                $_SESSION['guest_cart'] = [];
            }
            $currentQty = $_SESSION['guest_cart'][$bikeId] ?? 0;
            $_SESSION['guest_cart'][$bikeId] = min((int)$bike['stock'], $currentQty + $qty);
        }

        setFlash('success', 'Added ' . $bike['bike_name'] . ' to your booking cart.');
        redirect('cart.php');
    }

    // 2. Update Quantity
    if ($action === 'update') {
        $bikeId = (int)($_POST['bike_id'] ?? 0);
        $newQty = max(1, (int)($_POST['quantity'] ?? 1));

        $stmt = $pdo->prepare("SELECT stock, bike_name FROM bikes WHERE id = :id");
        $stmt->execute([':id' => $bikeId]);
        $bike = $stmt->fetch();

        if ($bike) {
            $allowedQty = min((int)$bike['stock'], $newQty);

            if (isLoggedIn()) {
                $updateStmt = $pdo->prepare("UPDATE cart SET quantity = :qty WHERE user_id = :uid AND bike_id = :bid");
                $updateStmt->execute([':qty' => $allowedQty, ':uid' => $_SESSION['user_id'], ':bid' => $bikeId]);
            } else {
                $_SESSION['guest_cart'][$bikeId] = $allowedQty;
            }
            setFlash('info', 'Updated quantity for ' . $bike['bike_name'] . '.');
        }
        redirect('cart.php');
    }

    // 3. Remove Item
    if ($action === 'remove') {
        $bikeId = (int)($_POST['bike_id'] ?? 0);

        if (isLoggedIn()) {
            $delStmt = $pdo->prepare("DELETE FROM cart WHERE user_id = :uid AND bike_id = :bid");
            $delStmt->execute([':uid' => $_SESSION['user_id'], ':bid' => $bikeId]);
        } else {
            unset($_SESSION['guest_cart'][$bikeId]);
        }

        setFlash('warning', 'Removed motorcycle from your booking cart.');
        redirect('cart.php');
    }

    // 4. Clear Cart
    if ($action === 'clear') {
        if (isLoggedIn()) {
            $delStmt = $pdo->prepare("DELETE FROM cart WHERE user_id = :uid");
            $delStmt->execute([':uid' => $_SESSION['user_id']]);
        } else {
            unset($_SESSION['guest_cart']);
        }

        setFlash('info', 'Your booking cart has been cleared.');
        redirect('cart.php');
    }
}

// ---------------------------------------------------
// Fetch Cart Contents for Display
// ---------------------------------------------------
$cartItems = [];
$totalAmount = 0.0;

if (isLoggedIn()) {
    $stmt = $pdo->prepare("
        SELECT c.id as cart_id, c.quantity, b.id as bike_id, b.bike_name, b.brand, b.price, b.stock, b.image, b.color, cat.category_name
        FROM cart c
        JOIN bikes b ON c.bike_id = b.id
        JOIN categories cat ON b.category_id = cat.id
        WHERE c.user_id = :uid
        ORDER BY c.added_at DESC
    ");
    $stmt->execute([':uid' => $_SESSION['user_id']]);
    $cartItems = $stmt->fetchAll();
} else {
    // Read from session guest_cart
    $guestCart = $_SESSION['guest_cart'] ?? [];
    if (!empty($guestCart)) {
        $bikeIds = array_keys($guestCart);
        $placeholders = implode(',', array_fill(0, count($bikeIds), '?'));
        $stmt = $pdo->prepare("
            SELECT b.id as bike_id, b.bike_name, b.brand, b.price, b.stock, b.image, b.color, cat.category_name
            FROM bikes b
            JOIN categories cat ON b.category_id = cat.id
            WHERE b.id IN ($placeholders)
        ");
        $stmt->execute($bikeIds);
        $rawBikes = $stmt->fetchAll();

        foreach ($rawBikes as $rb) {
            $rb['quantity'] = $guestCart[$rb['bike_id']];
            $cartItems[] = $rb;
        }
    }
}

// Compute total
foreach ($cartItems as $item) {
    $totalAmount += ((float)$item['price'] * (int)$item['quantity']);
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
  <div style="margin: 24px 0 10px; font-size: 0.85rem; color: var(--text-muted);">
    <a href="<?= SITE_URL ?>/index.php" style="color: var(--text-secondary);">Home</a> &nbsp;/&nbsp; 
    <span style="color: var(--color-primary);">Booking Cart</span>
  </div>

  <h1 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 24px;">Your Motorcycle Booking Cart</h1>

  <?php if (!empty($cartItems)): ?>
    <div class="cart-layout">
      <!-- Items Table Card -->
      <div class="cart-table-card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
          <span style="font-weight:700; font-size:1.1rem;"><?= count($cartItems) ?> Machine<?= count($cartItems) === 1 ? '' : 's' ?> Selected</span>
          <form action="<?= SITE_URL ?>/cart.php" method="POST" onsubmit="return confirm('Clear all items from your booking cart?');">
            <input type="hidden" name="action" value="clear">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <button type="submit" class="btn btn-sm btn-ghost" style="color:var(--status-danger);">Empty Cart</button>
          </form>
        </div>

        <table class="cart-table">
          <thead>
            <tr>
              <th>Motorcycle</th>
              <th>Unit Price</th>
              <th>Quantity</th>
              <th>Subtotal</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($cartItems as $item): 
              $lineTotal = (float)$item['price'] * (int)$item['quantity'];
            ?>
              <tr>
                <td>
                  <div class="cart-item-preview">
                    <img src="<?= getBikeImage($item['image']) ?>" alt="<?= e($item['bike_name']) ?>" class="cart-item-thumb">
                    <div>
                      <a href="<?= SITE_URL ?>/bike_details.php?id=<?= $item['bike_id'] ?>" class="cart-item-name">
                        <?= e($item['bike_name']) ?>
                      </a>
                      <div class="cart-item-color"><?= e($item['brand']) ?> • <?= e($item['color']) ?></div>
                    </div>
                  </div>
                </td>

                <td style="font-family: var(--font-mono); font-weight: 600;">
                  <?= formatPrice($item['price']) ?>
                </td>

                <td>
                  <form action="<?= SITE_URL ?>/cart.php" method="POST" style="display:inline-flex;">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="bike_id" value="<?= $item['bike_id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    <div class="qty-control">
                      <input 
                        type="number" 
                        name="quantity" 
                        value="<?= (int)$item['quantity'] ?>" 
                        min="1" 
                        max="<?= min(5, (int)$item['stock']) ?>" 
                        class="form-control qty-val" 
                        style="width: 50px; padding: 6px;"
                        onchange="this.form.submit()"
                      >
                    </div>
                  </form>
                </td>

                <td style="font-family: var(--font-mono); font-weight: 800; color: var(--color-primary);">
                  <?= formatPrice($lineTotal) ?>
                </td>

                <td style="text-align: right;">
                  <form action="<?= SITE_URL ?>/cart.php" method="POST" style="display:inline;">
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="bike_id" value="<?= $item['bike_id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    <button type="submit" class="btn btn-sm btn-ghost" style="color:var(--text-muted);" title="Remove motorcycle">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div style="margin-top: 24px;">
          <a href="<?= SITE_URL ?>/bikes.php" class="btn btn-outline">
            ← Continue Browsing Motorcycles
          </a>
        </div>
      </div>

      <!-- Order Summary Card -->
      <aside class="summary-card">
        <h3 class="summary-title">Booking Summary</h3>

        <div class="summary-row">
          <span>Ex-Showroom Subtotal</span>
          <span style="font-family:var(--font-mono); font-weight:600; color:#FFFFFF;"><?= formatPrice($totalAmount) ?></span>
        </div>
        <div class="summary-row">
          <span>Showroom Handling & Pre-Delivery Inspection</span>
          <span style="color:var(--status-success); font-weight:600;">FREE</span>
        </div>
        <div class="summary-row">
          <span>Online Booking Priority Lock</span>
          <span style="color:var(--status-success); font-weight:600;">INCLUDED</span>
        </div>

        <div class="summary-row total-row">
          <span>Estimated Total</span>
          <span><?= formatPrice($totalAmount) ?></span>
        </div>

        <div style="margin-top: 24px;">
          <?php if (isLoggedIn()): ?>
            <a href="<?= SITE_URL ?>/checkout.php" class="btn btn-primary btn-block btn-lg" id="proceedToCheckoutBtn">
              <span>Proceed to Booking Checkout</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </a>
          <?php else: ?>
            <a href="<?= SITE_URL ?>/auth/login.php?redirect=checkout.php" class="btn btn-primary btn-block btn-lg">
              <span>Login to Complete Booking</span>
            </a>
            <p style="font-size:0.8rem; color:var(--text-muted); text-align:center; margin-top:10px;">
              Don't have an account? <a href="<?= SITE_URL ?>/auth/register.php" style="color:var(--color-primary);">Register here</a>
            </p>
          <?php endif; ?>
        </div>

        <div style="margin-top: 20px; font-size: 0.78rem; color: var(--text-muted); line-height: 1.5; border-top: 1px solid var(--border-subtle); padding-top: 16px;">
          🔒 <strong>BikersBond Guarantee</strong>: Final vehicle registration, state road tax (RTO), and comprehensive insurance will be finalized upon showroom vehicle inspection.
        </div>
      </aside>
    </div>
  <?php else: ?>
    <!-- Empty Cart State -->
    <div style="background: var(--bg-surface); border: 1px solid var(--border-card); border-radius: var(--radius-lg); padding: 70px 30px; text-align: center; margin-bottom: 80px;">
      <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(255, 85, 0, 0.12); color: var(--color-primary); display: flex; align-items: center; justify-content: center; margin: 0 auto 24px;">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
      </div>
      <h2 style="font-size: 1.8rem; margin-bottom: 10px;">Your Booking Cart is Empty</h2>
      <p style="color: var(--text-secondary); max-width: 480px; margin: 0 auto 28px; font-size: 1rem;">
        You haven't reserved any motorcycles yet. Browse our verified showroom catalog to explore sports bikes, cruisers, and commuters.
      </p>
      <a href="<?= SITE_URL ?>/bikes.php" class="btn btn-primary btn-lg">Explore All Motorcycles</a>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

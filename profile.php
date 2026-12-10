<?php
$pageTitle = 'My Rider Profile — BikersBond';
require_once __DIR__ . '/includes/functions.php';

if (!isLoggedIn()) {
    setFlash('warning', 'Please sign in to access your profile.');
    redirect('auth/login.php?redirect=profile.php');
}

$pdo = getDB();
$userId = $_SESSION['user_id'];
$errors = [];
$successMsg = '';

// Fetch fresh user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => $userId]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please try again.';
    }

    $action = $_POST['action'] ?? 'update_profile';

    if ($action === 'update_profile') {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $pincode = trim($_POST['pincode'] ?? '');

        if (strlen($name) < 2) $errors[] = 'Name must be at least 2 characters.';
        if (strlen($phone) < 10) $errors[] = 'Please provide a valid 10-digit phone number.';

        if (empty($errors)) {
            $upStmt = $pdo->prepare("
                UPDATE users 
                SET name = :name, phone = :phone, address = :address, city = :city, pincode = :pincode 
                WHERE id = :id
            ");
            $upStmt->execute([
                ':name'    => $name,
                ':phone'   => $phone,
                ':address' => $address,
                ':city'    => $city,
                ':pincode' => $pincode,
                ':id'      => $userId
            ]);

            $_SESSION['user_name'] = $name;
            setFlash('success', 'Profile details updated successfully.');
            redirect('profile.php');
        }
    }

    if ($action === 'change_password') {
        $currentPass = $_POST['current_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';

        if (!password_verify($currentPass, $user['password'])) {
            $errors[] = 'Your current password was entered incorrectly.';
        }
        if (strlen($newPass) < 6) {
            $errors[] = 'New password must be at least 6 characters.';
        }
        if ($newPass !== $confirmPass) {
            $errors[] = 'New passwords do not match.';
        }

        if (empty($errors)) {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $passStmt = $pdo->prepare("UPDATE users SET password = :pass WHERE id = :id");
            $passStmt->execute([':pass' => $hash, ':id' => $userId]);

            setFlash('success', 'Your password was successfully updated.');
            redirect('profile.php');
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="margin-top: 30px; margin-bottom: 80px;">
  <!-- Breadcrumbs -->
  <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 14px;">
    <a href="<?= SITE_URL ?>/index.php" style="color: var(--text-secondary);">Home</a> &nbsp;/&nbsp; 
    <span style="color: var(--color-primary);">Rider Profile</span>
  </div>

  <h1 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 24px;">Rider Profile & Account</h1>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul style="margin-left: 18px;">
        <?php foreach ($errors as $e): ?>
          <li><?= e($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 36px;">
    <!-- Profile Info Form -->
    <div class="checkout-card">
      <h3 style="font-size: 1.3rem; margin-bottom: 20px; border-bottom: 1px solid var(--border-subtle); padding-bottom: 12px;">
        Personal & Delivery Information
      </h3>

      <form action="<?= SITE_URL ?>/profile.php" method="POST">
        <input type="hidden" name="action" value="update_profile">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

        <div class="form-group">
          <label class="form-label" for="profName">Full Name</label>
          <input type="text" id="profName" name="name" class="form-control" value="<?= e($user['name']) ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label">Email Address (Login ID)</label>
          <input type="text" class="form-control" value="<?= e($user['email']) ?>" disabled style="opacity: 0.7; cursor: not-allowed;">
          <small style="color: var(--text-muted); font-size: 0.78rem;">Email cannot be modified.</small>
        </div>

        <div class="form-group">
          <label class="form-label" for="profPhone">Mobile Number</label>
          <input type="tel" id="profPhone" name="phone" class="form-control" value="<?= e($user['phone']) ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label" for="profAddress">Default Delivery / Street Address</label>
          <textarea id="profAddress" name="address" rows="3" class="form-control"><?= e($user['address']) ?></textarea>
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label class="form-label" for="profCity">City</label>
            <input type="text" id="profCity" name="city" class="form-control" value="<?= e($user['city']) ?>">
          </div>
          <div class="form-group">
            <label class="form-label" for="profPincode">Pincode</label>
            <input type="text" id="profPincode" name="pincode" class="form-control" value="<?= e($user['pincode']) ?>">
          </div>
        </div>

        <button type="submit" class="btn btn-primary" style="margin-top: 10px;">Save Profile Changes</button>
      </form>
    </div>

    <!-- Security & Account Info -->
    <div>
      <!-- Change Password Card -->
      <div class="checkout-card" style="margin-bottom: 24px;">
        <h3 style="font-size: 1.3rem; margin-bottom: 20px; border-bottom: 1px solid var(--border-subtle); padding-bottom: 12px;">
          Update Account Password
        </h3>

        <form action="<?= SITE_URL ?>/profile.php" method="POST">
          <input type="hidden" name="action" value="change_password">
          <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

          <div class="form-group">
            <label class="form-label" for="currPass">Current Password</label>
            <input type="password" id="currPass" name="current_password" class="form-control" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="newPass">New Password</label>
            <input type="password" id="newPass" name="new_password" class="form-control" placeholder="Min 6 characters" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="confPass">Confirm New Password</label>
            <input type="password" id="confPass" name="confirm_password" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-outline" style="margin-top: 10px;">Update Password</button>
        </form>
      </div>

      <!-- Quick Summary Card -->
      <div style="background: var(--bg-surface-elevated); border: 1px solid var(--border-card); border-radius: var(--radius-lg); padding: 24px;">
        <h4 style="font-size: 1.05rem; margin-bottom: 12px; color: #FFFFFF;">Account Privileges</h4>
        <div style="font-size: 0.88rem; color: var(--text-secondary); margin-bottom: 8px;">
          Account Role: <strong style="color: var(--color-primary); text-transform: uppercase;"><?= e($user['role']) ?></strong>
        </div>
        <div style="font-size: 0.88rem; color: var(--text-secondary); margin-bottom: 16px;">
          Member Since: <strong><?= date('d M Y', strtotime($user['created_at'])) ?></strong>
        </div>
        <a href="<?= SITE_URL ?>/my_orders.php" class="btn btn-sm btn-primary">
          View My Bookings & Receipts
        </a>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

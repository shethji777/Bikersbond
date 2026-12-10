<?php
$pageTitle = 'Join BikersBond — Register Rider Account';
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$pdo = getDB();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please try again.';
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Validation
    if (strlen($name) < 2) {
        $errors[] = 'Full Name must be at least 2 characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please provide a valid email address.';
    }
    if (strlen($phone) < 10) {
        $errors[] = 'Please provide a valid 10-digit mobile number.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    // Check unique email
    if (empty($errors)) {
        $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $checkStmt->execute([':email' => $email]);
        if ($checkStmt->fetch()) {
            $errors[] = 'An account with this email address already exists. Please log in.';
        }
    }

    // Create user
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $insertStmt = $pdo->prepare("
            INSERT INTO users (name, email, password, phone, role) 
            VALUES (:name, :email, :password, :phone, 'customer')
        ");
        $insertStmt->execute([
            ':name'     => $name,
            ':email'    => $email,
            ':password' => $hashed,
            ':phone'    => $phone
        ]);
        $newId = (int)$pdo->lastInsertId();

        // Regenerate session and log in
        session_regenerate_id(true);
        $_SESSION['user_id'] = $newId;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = 'customer';

        setFlash('success', 'Welcome to BikersBond, ' . $name . '! Your rider account has been created.');
        redirect('index.php');
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
  <div class="auth-wrapper" style="max-width: 520px;">
    <div class="auth-card">
      <div class="auth-header">
        <div class="brand-icon" style="margin: 0 auto 16px; width: 48px; height: 48px;">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="8.5" cy="7" r="4"></circle>
            <line x1="20" y1="8" x2="20" y2="14"></line>
            <line x1="23" y1="11" x2="17" y2="11"></line>
          </svg>
        </div>
        <h1 class="auth-title">Create Rider Account</h1>
        <p style="color: var(--text-secondary); font-size: 0.9rem;">Join India's dedicated motorcycle community</p>
      </div>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul style="margin-left: 18px;">
            <?php foreach ($errors as $e): ?>
              <li><?= e($e) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form action="<?= SITE_URL ?>/auth/register.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

        <div class="form-group">
          <label class="form-label" for="regName">Full Name *</label>
          <input type="text" id="regName" name="name" class="form-control" placeholder="e.g. Aryan Sharma" value="<?= e($_POST['name'] ?? '') ?>" required>
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label class="form-label" for="regEmail">Email Address *</label>
            <input type="email" id="regEmail" name="email" class="form-control" placeholder="rider@example.com" value="<?= e($_POST['email'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="regPhone">Mobile Number *</label>
            <input type="tel" id="regPhone" name="phone" class="form-control" placeholder="9876543210" value="<?= e($_POST['phone'] ?? '') ?>" required>
          </div>
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label class="form-label" for="regPassword">Password *</label>
            <input type="password" id="regPassword" name="password" class="form-control" placeholder="Min 6 characters" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="regConfirmPassword">Confirm Password *</label>
            <input type="password" id="regConfirmPassword" name="confirm_password" class="form-control" placeholder="Repeat password" required>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top: 14px;" id="regSubmitBtn">
          Register Account
        </button>
      </form>

      <div style="text-align: center; margin-top: 24px; font-size: 0.9rem; color: var(--text-secondary);">
        Already have an account? <a href="<?= SITE_URL ?>/auth/login.php" style="color: var(--color-primary); font-weight: 600;">Sign in here</a>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

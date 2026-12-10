<?php
$pageTitle = 'Login — BikersBond Rider Portal';
require_once __DIR__ . '/../includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    if (isAdmin()) {
        redirect('admin/index.php');
    }
    redirect('index.php');
}

$pdo = getDB();
$errors = [];
$redirectParam = trim($_GET['redirect'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please try again.';
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $redirectParam = trim($_POST['redirect'] ?? '');

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (empty($password)) {
        $errors[] = 'Please enter your password.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Regenerate session id to prevent session fixation
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];

            // Merge guest cart if exists
            if (!empty($_SESSION['guest_cart']) && is_array($_SESSION['guest_cart'])) {
                foreach ($_SESSION['guest_cart'] as $bid => $qty) {
                    $cStmt = $pdo->prepare("
                        INSERT INTO cart (user_id, bike_id, quantity) 
                        VALUES (:uid, :bid, :qty) 
                        ON DUPLICATE KEY UPDATE quantity = quantity + :qty2
                    ");
                    $cStmt->execute([':uid' => $user['id'], ':bid' => $bid, ':qty' => $qty, ':qty2' => $qty]);
                }
                unset($_SESSION['guest_cart']);
            }

            setFlash('success', 'Welcome back, ' . $user['name'] . '!');

            // Admin Dispatch
            if ($user['role'] === 'admin') {
                redirect('admin/index.php');
            }

            // Redirect customer
            if (!empty($redirectParam) && !str_starts_with($redirectParam, 'http')) {
                redirect($redirectParam);
            }
            redirect('index.php');

        } else {
            $errors[] = 'Invalid email or password combination.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
  <div class="auth-wrapper">
    <div class="auth-card">
      <div class="auth-header">
        <div class="brand-icon" style="margin: 0 auto 16px; width: 48px; height: 48px;">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <circle cx="5.5" cy="17.5" r="3.5"/>
            <circle cx="18.5" cy="17.5" r="3.5"/>
            <path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-3 11.5L9 9l3-3 4 3 2 8.5"/>
          </svg>
        </div>
        <h1 class="auth-title">Rider Sign In</h1>
        <p style="color: var(--text-secondary); font-size: 0.9rem;">Access your motorcycle bookings & account</p>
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

      <form action="<?= SITE_URL ?>/auth/login.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <input type="hidden" name="redirect" value="<?= e($redirectParam) ?>">

        <div class="form-group">
          <label class="form-label" for="loginEmail">Email Address</label>
          <input 
            type="email" 
            id="loginEmail" 
            name="email" 
            class="form-control" 
            placeholder="rider@example.com" 
            value="<?= e($_POST['email'] ?? '') ?>" 
            required
            autocomplete="email"
          >
        </div>

        <div class="form-group">
          <label class="form-label" for="loginPassword">Password</label>
          <input 
            type="password" 
            id="loginPassword" 
            name="password" 
            class="form-control" 
            placeholder="••••••••" 
            required
            autocomplete="current-password"
          >
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top: 10px;" id="loginSubmitBtn">
          Sign In to BikersBond
        </button>
      </form>

      <div style="text-align: center; margin-top: 24px; font-size: 0.9rem; color: var(--text-secondary);">
        Don't have an account? <a href="<?= SITE_URL ?>/auth/register.php" style="color: var(--color-primary); font-weight: 600;">Register as Rider</a>
      </div>

      <!-- Demo Accounts Box for Evaluators -->
      <div class="demo-account-box">
        <strong style="color: #FFFFFF; display: block; margin-bottom: 6px;">🎓 College Demo Credentials:</strong>
        <div>• <strong>Customer:</strong> <code>rider@bikersbond.com</code> / <code>user123</code></div>
        <div>• <strong>Admin:</strong> <code>admin@bikersbond.com</code> / <code>admin123</code></div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
$pageTitle = 'Schedule a Test Ride & Contact Showroom';
require_once __DIR__ . '/includes/functions.php';

$pdo = getDB();
$errors = [];
$prefilledBike = trim($_GET['bike'] ?? '');
$defaultSubject = !empty($prefilledBike) ? 'Test Ride Request: ' . $prefilledBike : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please try again.';
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name)) $errors[] = 'Your full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email address is required.';
    if (empty($subject)) $errors[] = 'Please select a subject or test ride inquiry.';
    if (strlen($message) < 5) $errors[] = 'Please provide details for your inquiry.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO inquiries (name, email, phone, subject, message, status) 
            VALUES (:name, :email, :phone, :subject, :message, 'New')
        ");
        $stmt->execute([
            ':name'    => $name,
            ':email'   => $email,
            ':phone'   => $phone,
            ':subject' => $subject,
            ':message' => $message
        ]);

        setFlash('success', 'Thank you, ' . $name . '! Your inquiry / test ride request has been received. Our showroom manager will contact you within 24 hours.');
        redirect('contact.php');
    }
}

$currentUser = currentUser();
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="margin-top: 30px; margin-bottom: 80px;">
  <!-- Breadcrumbs -->
  <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 12px;">
    <a href="<?= SITE_URL ?>/index.php" style="color: var(--text-secondary);">Home</a> &nbsp;/&nbsp; 
    <span style="color: var(--color-primary);">Test Ride & Contact</span>
  </div>

  <div class="section-header" style="text-align: left; margin-bottom: 40px;">
    <span class="section-tag">Get in the Saddle</span>
    <h1 class="section-title">Schedule a Test Ride or Contact Us</h1>
    <p class="section-subtitle" style="margin-left: 0;">Experience the roar of the engine firsthand. Visit our Mumbai & Pune flagship experience hubs.</p>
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

  <div style="display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 40px;">
    <!-- Contact & Test Ride Form -->
    <div class="checkout-card">
      <h3 style="font-size: 1.3rem; margin-bottom: 20px; border-bottom: 1px solid var(--border-subtle); padding-bottom: 12px;">
        Send Your Inquiry
      </h3>

      <form action="<?= SITE_URL ?>/contact.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

        <div class="form-grid-2">
          <div class="form-group">
            <label class="form-label" for="contactName">Your Name *</label>
            <input type="text" id="contactName" name="name" class="form-control" placeholder="Rider Name" value="<?= e($_POST['name'] ?? $currentUser['name'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="contactEmail">Email Address *</label>
            <input type="email" id="contactEmail" name="email" class="form-control" placeholder="rider@example.com" value="<?= e($_POST['email'] ?? $currentUser['email'] ?? '') ?>" required>
          </div>
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label class="form-label" for="contactPhone">Mobile Phone *</label>
            <input type="tel" id="contactPhone" name="phone" class="form-control" placeholder="+91 98765 43210" value="<?= e($_POST['phone'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label class="form-label" for="contactSubject">Inquiry Subject *</label>
            <input type="text" id="contactSubject" name="subject" class="form-control" placeholder="e.g. Test Ride: Yamaha R15 V4" value="<?= e($_POST['subject'] ?? $defaultSubject) ?>" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="contactMsg">Message / Preferred Date & Time Slot *</label>
          <textarea id="contactMsg" name="message" rows="5" class="form-control" placeholder="Let us know which model you want to test ride or any questions regarding financing, exchange schemes, or showroom delivery." required><?= e($_POST['message'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block" style="margin-top: 10px;">
          <span>Submit Request</span>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
        </button>
      </form>
    </div>

    <!-- Showroom Information & Map Card -->
    <div>
      <div style="background: var(--bg-surface); border: 1px solid var(--border-card); border-radius: var(--radius-lg); padding: 32px; margin-bottom: 24px;">
        <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 20px; color: #FFFFFF;">
          BikersBond Flagship Hub
        </h3>

        <div style="display: flex; flex-direction: column; gap: 18px; font-size: 0.95rem;">
          <div style="display: flex; gap: 14px; align-items: flex-start;">
            <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(255, 85, 0, 0.15); color: var(--color-primary); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
              📍
            </div>
            <div>
              <strong style="color: #FFFFFF; display: block;">Mumbai Showroom</strong>
              <span style="color: var(--text-secondary);">Plot 42, Moto Boulevard, Linking Road, Bandra West, Mumbai, Maharashtra 400050</span>
            </div>
          </div>

          <div style="display: flex; gap: 14px; align-items: flex-start;">
            <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(0, 210, 255, 0.15); color: var(--color-accent); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
              📞
            </div>
            <div>
              <strong style="color: #FFFFFF; display: block;">Direct Hotlines</strong>
              <span style="color: var(--text-secondary);">+91 98765 43210 / +91 22 2654 8900</span>
            </div>
          </div>

          <div style="display: flex; gap: 14px; align-items: flex-start;">
            <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(16, 185, 129, 0.15); color: var(--status-success); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
              ⏰
            </div>
            <div>
              <strong style="color: #FFFFFF; display: block;">Working Hours</strong>
              <span style="color: var(--text-secondary);">Monday to Sunday: 09:30 AM – 08:30 PM (Showroom open on weekends)</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Interactive Map Frame Card -->
      <div style="background: var(--bg-surface); border: 1px solid var(--border-card); border-radius: var(--radius-lg); overflow: hidden; padding: 18px; text-align: center;">
        <div style="background: #0B0E14; border-radius: var(--radius-md); padding: 40px 20px; border: 1px dashed var(--border-subtle);">
          <div style="font-size: 2.2rem; margin-bottom: 8px;">🗺️</div>
          <strong style="color: #FFFFFF; display: block; font-size: 1.1rem; margin-bottom: 6px;">BikersBond Experience Hub</strong>
          <p style="color: var(--text-muted); font-size: 0.85rem; max-width: 320px; margin: 0 auto 16px;">
            Located 500m from Bandra Station with dedicated customer test-track & staging paddock.
          </p>
          <a href="https://maps.google.com" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline">
            Open in Google Maps
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

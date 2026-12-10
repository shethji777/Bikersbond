<?php
require_once __DIR__ . '/../includes/admin_guard.php';

$pdo = getDB();
$currentUser = currentUser();
$flash = getFlash();

$currentAdminPage = basename($_SERVER['PHP_SELF'], '.php');

// Live counts for badges
$pendingOrdersCount = 0;
$newInquiriesCount = 0;
$lowStockCount = 0;

try {
    $pendingOrdersCount = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'Pending'")->fetchColumn();
    $newInquiriesCount = (int)$pdo->query("SELECT COUNT(*) FROM inquiries WHERE status = 'New'")->fetchColumn();
    $lowStockCount = (int)$pdo->query("SELECT COUNT(*) FROM bikes WHERE stock <= 3")->fetchColumn();
} catch (Exception $e) {
    // Graceful fallback
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? e($pageTitle) . ' | Admin — ' . SITE_NAME : 'Admin Console — ' . SITE_NAME ?></title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="<?= SITE_URL ?>/assets/images/bikes/placeholder_bike.svg">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@500;600;700&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Core & Admin Stylesheets -->
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/components.css">
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
</head>
<body class="admin-body">

  <!-- Admin Sidebar -->
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar-brand">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#0057FF" stroke-width="2.2">
        <circle cx="5.5" cy="17.5" r="3.5"/>
        <circle cx="18.5" cy="17.5" r="3.5"/>
        <path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-3 11.5L9 9l3-3 4 3 2 8.5"/>
      </svg>
      <span>BikersBond</span>
      <span class="admin-badge-pill">Admin</span>
    </div>

    <nav class="admin-nav">
      <div class="admin-nav-section-title">Overview</div>
      <a href="<?= SITE_URL ?>/admin/index.php" class="admin-nav-link <?= $currentAdminPage === 'index' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
        <span>Dashboard</span>
      </a>

      <div class="admin-nav-section-title">Showroom Catalog</div>
      <a href="<?= SITE_URL ?>/admin/bikes.php" class="admin-nav-link <?= in_array($currentAdminPage, ['bikes', 'bike_add', 'bike_edit']) ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="18.5" cy="17.5" r="3.5"/><path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-3 11.5L9 9l3-3 4 3 2 8.5"/></svg>
        <span>Motorcycles</span>
        <?php if ($lowStockCount > 0): ?>
          <span class="admin-nav-badge" style="background:#EF4444; color:#fff;" title="Low stock alert"><?= $lowStockCount ?></span>
        <?php endif; ?>
      </a>

      <a href="<?= SITE_URL ?>/admin/categories.php" class="admin-nav-link <?= $currentAdminPage === 'categories' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
        <span>Categories</span>
      </a>

      <div class="admin-nav-section-title">Sales & Fulfillment</div>
      <a href="<?= SITE_URL ?>/admin/orders.php" class="admin-nav-link <?= in_array($currentAdminPage, ['orders', 'order_details']) ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"></line><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
        <span>Orders & Bookings</span>
        <?php if ($pendingOrdersCount > 0): ?>
          <span class="admin-nav-badge" style="background:#F59E0B; color:#fff;"><?= $pendingOrdersCount ?></span>
        <?php endif; ?>
      </a>

      <a href="<?= SITE_URL ?>/admin/customers.php" class="admin-nav-link <?= $currentAdminPage === 'customers' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        <span>Customers</span>
      </a>

      <a href="<?= SITE_URL ?>/admin/inquiries.php" class="admin-nav-link <?= $currentAdminPage === 'inquiries' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
        <span>Inquiries & Test Rides</span>
        <?php if ($newInquiriesCount > 0): ?>
          <span class="admin-nav-badge" style="background:#0057FF; color:#fff;"><?= $newInquiriesCount ?></span>
        <?php endif; ?>
      </a>

      <div class="admin-nav-section-title">Integrations & AI</div>
      <a href="<?= SITE_URL ?>/admin/settings.php" class="admin-nav-link <?= $currentAdminPage === 'settings' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
        <span>API & AI Keys</span>
      </a>

      <div class="admin-nav-section-title">Navigation</div>
      <a href="<?= SITE_URL ?>/index.php" class="admin-nav-link" target="_blank">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
        <span>Visit Showroom</span>
      </a>
    </nav>

    <div class="admin-sidebar-footer">
      <div class="admin-user-info">
        <div class="admin-avatar">
          <?= strtoupper(substr($currentUser['name'] ?? 'A', 0, 1)) ?>
        </div>
        <div class="admin-user-details">
          <div class="admin-user-name"><?= e($currentUser['name'] ?? 'Admin') ?></div>
          <div class="admin-user-role"><?= e($currentUser['email'] ?? 'admin@bikersbond.com') ?></div>
        </div>
      </div>
    </div>
  </aside>

  <!-- Main Layout -->
  <div class="admin-main">
    <!-- Topbar -->
    <header class="admin-topbar">
      <div style="display:flex; align-items:center; gap:16px;">
        <button type="button" class="btn-icon" id="adminSidebarToggle" style="display:none;" aria-label="Toggle Navigation">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
        <h1 class="admin-page-heading">
          <?= isset($pageHeading) ? e($pageHeading) : 'Administrator Dashboard' ?>
        </h1>
      </div>

      <div class="admin-topbar-actions">
        <a href="<?= SITE_URL ?>/index.php" class="btn btn-sm btn-outline" target="_blank" style="gap:6px;">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
          Live Website
        </a>
        <a href="<?= SITE_URL ?>/auth/logout.php" class="btn btn-sm btn-secondary" style="color:#EF4444; border-color:rgba(239, 68, 68, 0.3);">
          Logout
        </a>
      </div>
    </header>

    <!-- Main Content Area -->
    <main class="admin-content">
      <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] === 'danger' ? 'danger' : ($flash['type'] === 'warning' ? 'warning' : 'success') ?>" style="margin-bottom: 24px;">
          <div style="display:flex; align-items:center; gap:10px;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <span><?= e($flash['message']) ?></span>
          </div>
        </div>
      <?php endif; ?>


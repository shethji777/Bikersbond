<?php
require_once __DIR__ . '/functions.php';

$currentUser = currentUser();
$cartCount = getCartCount();
$flash = getFlash();

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? e($pageTitle) . ' | ' . SITE_NAME : SITE_NAME . ' — ' . SITE_TAGLINE ?></title>
  <meta name="description" content="Discover, compare and book premium motorcycles with BikersBond. Explore top brands like Royal Enfield, Yamaha, Kawasaki, KTM, BMW and more.">
  
  <!-- Favicon / Visual Icon -->
  <link rel="icon" type="image/svg+xml" href="<?= SITE_URL ?>/assets/images/bikes/placeholder_bike.svg">

  <!-- Core Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@500;600;700&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/components.css">
</head>
<body>

  <!-- Top Announcement Bar -->
  <div class="top-bar">
    <div class="container top-bar-inner">
      <div>
        <span>🏁 Welcome to BikersBond Showroom — Official Multi-Brand Motorcycle Hub</span>
      </div>
      <div class="top-bar-items">
        <span>📍 Mumbai & Pune Experience Centers</span>
        <a href="tel:+919876543210" class="top-bar-link">📞 +91 98765 43210</a>
      </div>
    </div>
  </div>

  <!-- Primary Site Header -->
  <header class="site-header">
    <div class="container nav-container">
      <!-- Brand Logo -->
      <a href="<?= SITE_URL ?>/index.php" class="brand-logo" id="brandLogoLink">
        <!-- Professional SVG Logo Mark -->
        <div class="brand-icon">
          <svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Shield background -->
            <path d="M22 2L6 8.5V21C6 30.5 13 38.5 22 41C31 38.5 38 30.5 38 21V8.5L22 2Z" fill="#0057FF"/>
            <!-- Inner shield highlight -->
            <path d="M22 5.5L9 11V21C9 28.5 14.5 35 22 37.5C29.5 35 35 28.5 35 21V11L22 5.5Z" fill="url(#shieldGrad)"/>
            <!-- Motorcycle wheel left -->
            <circle cx="14.5" cy="27" r="4.5" fill="none" stroke="white" stroke-width="1.8"/>
            <circle cx="14.5" cy="27" r="1.3" fill="white"/>
            <!-- Motorcycle wheel right -->
            <circle cx="30" cy="27" r="4.5" fill="none" stroke="white" stroke-width="1.8"/>
            <circle cx="30" cy="27" r="1.3" fill="white"/>
            <!-- Motorcycle body / frame -->
            <path d="M14.5 27 L17 20 L22 18 L26 20 L30 27" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
            <!-- Fuel tank -->
            <path d="M19.5 18.5 Q22 15.5 25.5 18.5" stroke="white" stroke-width="1.6" stroke-linecap="round" fill="none"/>
            <!-- Rider silhouette / handlebars -->
            <path d="M24 18 L27 16 L29 16" stroke="white" stroke-width="1.5" stroke-linecap="round" fill="none"/>
            <!-- Gradient definition -->
            <defs>
              <linearGradient id="shieldGrad" x1="22" y1="5.5" x2="22" y2="37.5" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="rgba(255,255,255,0.18)"/>
                <stop offset="100%" stop-color="rgba(255,255,255,0)"/>
              </linearGradient>
            </defs>
          </svg>
        </div>
        <!-- Wordmark -->
        <div class="brand-wordmark">
          <span class="brand-name">BikersBond</span>
          <span class="brand-tagline">Premium Motorcycle Hub</span>
        </div>
      </a>

      <!-- Main Navigation Menu -->
      <nav>
        <ul class="nav-menu" id="navMenu">
          <li><a href="<?= SITE_URL ?>/index.php" class="nav-link <?= $currentPage === 'index' ? 'active' : '' ?>">Home</a></li>
          <li><a href="<?= SITE_URL ?>/bikes.php" class="nav-link <?= $currentPage === 'bikes' ? 'active' : '' ?>">Motorcycles</a></li>
          <li><a href="<?= SITE_URL ?>/about.php" class="nav-link <?= $currentPage === 'about' ? 'active' : '' ?>">About Us</a></li>
          <li><a href="<?= SITE_URL ?>/contact.php" class="nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>">Test Ride & Contact</a></li>
          
          <?php if (isAdmin()): ?>
            <li><a href="<?= SITE_URL ?>/admin/index.php" class="nav-link text-flame" style="font-weight:700;">Admin Panel</a></li>
          <?php endif; ?>
        </ul>
      </nav>

      <!-- Action Buttons (Cart & User Auth) -->
      <div class="nav-actions">
        <!-- Cart Button -->
        <a href="<?= SITE_URL ?>/cart.php" class="cart-btn" id="headerCartBtn" title="View Booking Cart">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
          </svg>
          <span class="cart-badge" id="cartBadgeCount"><?= $cartCount ?></span>
        </a>

        <!-- User Authentication Control -->
        <?php if ($currentUser): ?>
          <div class="user-menu" id="headerUserMenu">
            <button type="button" class="user-btn" id="userMenuBtn">
              <span class="user-avatar-circle"><?= strtoupper(substr($currentUser['name'], 0, 1)) ?></span>
              <span><?= e($currentUser['name']) ?></span>
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>
            <div class="dropdown-menu">
              <div class="dropdown-header">
                <div class="dropdown-header-name"><?= e($currentUser['name']) ?></div>
                <div class="dropdown-header-email"><?= e($currentUser['email']) ?></div>
              </div>
              <a href="<?= SITE_URL ?>/my_orders.php" class="dropdown-item">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                My Bookings & Orders
              </a>
              <a href="<?= SITE_URL ?>/profile.php" class="dropdown-item">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                My Profile
              </a>
              <?php if (isAdmin()): ?>
                <div class="dropdown-divider"></div>
                <a href="<?= SITE_URL ?>/admin/index.php" class="dropdown-item text-flame">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                  Admin Dashboard
                </a>
              <?php endif; ?>
              <div class="dropdown-divider"></div>
              <a href="<?= SITE_URL ?>/auth/logout.php" class="dropdown-item" style="color:#EF4444;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                Logout
              </a>
            </div>
          </div>
        <?php else: ?>
          <a href="<?= SITE_URL ?>/auth/login.php" class="btn btn-sm btn-outline" id="navLoginBtn">Login</a>
          <a href="<?= SITE_URL ?>/auth/register.php" class="btn btn-sm btn-primary" id="navRegisterBtn">Join Us</a>
        <?php endif; ?>

        <!-- Mobile Menu Toggle Button -->
        <button type="button" class="mobile-toggle" id="mobileMenuToggle" aria-label="Toggle navigation menu">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
      </div>
    </div>
  </header>

  <!-- Flash Message Container -->
  <?php if ($flash): ?>
    <div class="container" style="margin-top: 24px;">
      <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <span><?= e($flash['message']) ?></span>
      </div>
    </div>
  <?php endif; ?>

  <!-- Main Content Wrapper -->
  <main class="main-content">

<?php
?>
  </main>

  <!-- Site Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <!-- Brand Info -->
        <div class="footer-brand">
          <a href="<?= SITE_URL ?>/index.php" class="brand-logo" style="margin-bottom: 12px; display: inline-flex;">
            <div class="brand-icon">
              <svg width="38" height="38" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M22 2L6 8.5V21C6 30.5 13 38.5 22 41C31 38.5 38 30.5 38 21V8.5L22 2Z" fill="#0057FF"/>
                <path d="M22 5.5L9 11V21C9 28.5 14.5 35 22 37.5C29.5 35 35 28.5 35 21V11L22 5.5Z" fill="url(#shieldGradF)"/>
                <circle cx="14.5" cy="27" r="4.5" fill="none" stroke="white" stroke-width="1.8"/>
                <circle cx="14.5" cy="27" r="1.3" fill="white"/>
                <circle cx="30" cy="27" r="4.5" fill="none" stroke="white" stroke-width="1.8"/>
                <circle cx="30" cy="27" r="1.3" fill="white"/>
                <path d="M14.5 27 L17 20 L22 18 L26 20 L30 27" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                <path d="M19.5 18.5 Q22 15.5 25.5 18.5" stroke="white" stroke-width="1.6" stroke-linecap="round" fill="none"/>
                <path d="M24 18 L27 16 L29 16" stroke="white" stroke-width="1.5" stroke-linecap="round" fill="none"/>
                <defs>
                  <linearGradient id="shieldGradF" x1="22" y1="5.5" x2="22" y2="37.5" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="rgba(255,255,255,0.18)"/>
                    <stop offset="100%" stop-color="rgba(255,255,255,0)"/>
                  </linearGradient>
                </defs>
              </svg>
            </div>
            <div class="brand-wordmark">
              <span class="brand-name" style="color:#FFFFFF;">BikersBond</span>
              <span class="brand-tagline">Premium Motorcycle Hub</span>
            </div>
          </a>
          <p>
            The ultimate digital motorcycle showroom and enthusiast community platform. Discover specs, compare performance, and reserve your dream machine with absolute transparency.
          </p>
        </div>

        <!-- Quick Links -->
        <div>
          <h4 class="footer-heading">Quick Links</h4>
          <ul class="footer-links">
            <li><a href="<?= SITE_URL ?>/index.php" class="footer-link">Home Showroom</a></li>
            <li><a href="<?= SITE_URL ?>/bikes.php" class="footer-link">All Motorcycles</a></li>
            <li><a href="<?= SITE_URL ?>/about.php" class="footer-link">About BikersBond</a></li>
            <li><a href="<?= SITE_URL ?>/contact.php" class="footer-link">Schedule a Test Ride</a></li>
            <li><a href="<?= SITE_URL ?>/my_orders.php" class="footer-link">Track Your Booking</a></li>
          </ul>
        </div>

        <!-- Bike Categories -->
        <div>
          <h4 class="footer-heading">Categories</h4>
          <ul class="footer-links">
            <li><a href="<?= SITE_URL ?>/bikes.php?category=sports" class="footer-link">Sports & Supersport</a></li>
            <li><a href="<?= SITE_URL ?>/bikes.php?category=cruiser" class="footer-link">Classic Cruisers</a></li>
            <li><a href="<?= SITE_URL ?>/bikes.php?category=adventure" class="footer-link">Adventure Tourers</a></li>
            <li><a href="<?= SITE_URL ?>/bikes.php?category=commuter" class="footer-link">City Commuters</a></li>
            <li><a href="<?= SITE_URL ?>/bikes.php?category=tourer" class="footer-link">Grand Tourers</a></li>
          </ul>
        </div>

        <!-- Showroom Hours & Contact -->
        <div>
          <h4 class="footer-heading">Experience Hub</h4>
          <div class="footer-contact-item">
            <span>📍</span>
            <span>42 Moto Boulevard, Bandra West, Mumbai 400050</span>
          </div>
          <div class="footer-contact-item">
            <span>📞</span>
            <span>+91 98765 43210 / +91 22 2654 8900</span>
          </div>
          <div class="footer-contact-item">
            <span>✉️</span>
            <span>rides@bikersbond.com</span>
          </div>
          <div class="footer-contact-item">
            <span>⏰</span>
            <span>Mon - Sun: 09:30 AM – 08:30 PM</span>
          </div>
        </div>
      </div>

      <!-- Bottom Bar -->
      <div class="footer-bottom">
        <div>
          &copy; <?= date('Y') ?> <strong>BikersBond</strong>. College Capstone Project — BCA Semester III (User Defined Project).
        </div>
        <div style="display:flex; gap: 20px;">
          <span>Engineered with HTML, CSS, JavaScript, PHP & MySQL</span>
          <span>XAMPP Local Deployment</span>
        </div>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="<?= SITE_URL ?>/assets/js/main.js"></script>
  <?php if (isset($extraScript) && !empty($extraScript)): ?>
    <script src="<?= SITE_URL ?>/assets/js/<?= e($extraScript) ?>"></script>
  <?php endif; ?>
</body>
</html>

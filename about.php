<?php
$pageTitle = 'About BikersBond — Passion, Performance & Community';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="margin-top: 30px; margin-bottom: 80px;">
  <!-- Breadcrumbs -->
  <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 14px;">
    <a href="<?= SITE_URL ?>/index.php" style="color: var(--text-secondary);">Home</a> &nbsp;/&nbsp; 
    <span style="color: var(--color-primary);">About Us</span>
  </div>

  <!-- Hero Header -->
  <div class="section-header" style="text-align: left; margin-bottom: 40px;">
    <span class="section-tag">Born for Two Wheels</span>
    <h1 class="section-title">The BikersBond Story</h1>
    <p class="section-subtitle" style="margin-left: 0; max-width: 750px;">
      BikersBond was created out of a simple observation: buying a motorcycle should feel as exhilarating as riding one. We replaced showroom paperwork and scattered listings with a unified digital experience.
    </p>
  </div>

  <!-- Grid of Mission Cards -->
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 28px; margin-bottom: 60px;">
    <div style="background: var(--bg-surface); border: 1px solid var(--border-card); border-radius: var(--radius-lg); padding: 32px;">
      <div style="font-size: 2rem; margin-bottom: 14px;">⚡</div>
      <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 10px;">Our Mission</h3>
      <p style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.7;">
        To empower every rider — from college students purchasing their first commuter to seasoned tourers picking up an adventure machine — with authentic technical specifications, transparent pricing, and instant booking reservation.
      </p>
    </div>

    <div style="background: var(--bg-surface); border: 1px solid var(--border-card); border-radius: var(--radius-lg); padding: 32px;">
      <div style="font-size: 2rem; margin-bottom: 14px;">🛡️</div>
      <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 10px;">Zero-Guesswork Specs</h3>
      <p style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.7;">
        Every motorcycle in our system is cataloged with certified horsepower, torque curves, displacement, mileage figures, fuel capacity, braking hardware, and color options straight from authorized manufacturer specifications.
      </p>
    </div>

    <div style="background: var(--bg-surface); border: 1px solid var(--border-card); border-radius: var(--radius-lg); padding: 32px;">
      <div style="font-size: 2rem; margin-bottom: 14px;">🤝</div>
      <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 10px;">The Rider's Bond</h3>
      <p style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.7;">
        Motorcycling is more than transport; it's a brotherhood. BikersBond bridges riders with certified dealership networks, scheduled test rides, and seamless digital handovers.
      </p>
    </div>
  </div>

  <!-- Academic / College Project Profile -->
  <div style="background: linear-gradient(135deg, #161B26 0%, #11141D 100%); border: 1px solid var(--border-glow); border-radius: var(--radius-lg); padding: 40px; margin-bottom: 60px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
      <div>
        <span class="badge badge-primary">Academic Capstone Overview</span>
        <h2 style="font-size: 1.75rem; font-weight: 800; margin-top: 8px;">BCA Semester III — User Defined Project (UDP)</h2>
      </div>
      <span class="badge badge-accent">XAMPP Full-Stack Architecture</span>
    </div>

    <p style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.7; margin-bottom: 24px;">
      This project demonstrates enterprise-grade relational database management, secure authentication routines, session state management, atomicity in e-commerce transactions, and modern CSS aesthetic design without external framework bloat.
    </p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px;">
      <div style="background: rgba(255, 255, 255, 0.03); padding: 16px; border-radius: var(--radius-md); border: 1px solid var(--border-subtle);">
        <strong style="color: var(--color-primary); display: block; font-size: 0.85rem; text-transform: uppercase;">Frontend Tier</strong>
        <span style="color: #FFFFFF; font-size: 0.95rem;">HTML5, Modern CSS3 & Vanilla JavaScript</span>
      </div>
      <div style="background: rgba(255, 255, 255, 0.03); padding: 16px; border-radius: var(--radius-md); border: 1px solid var(--border-subtle);">
        <strong style="color: var(--color-accent); display: block; font-size: 0.85rem; text-transform: uppercase;">Backend Engine</strong>
        <span style="color: #FFFFFF; font-size: 0.95rem;">PHP 8.x (Procedural / MVC-Lite)</span>
      </div>
      <div style="background: rgba(255, 255, 255, 0.03); padding: 16px; border-radius: var(--radius-md); border: 1px solid var(--border-subtle);">
        <strong style="color: var(--status-success); display: block; font-size: 0.85rem; text-transform: uppercase;">Database Tier</strong>
        <span style="color: #FFFFFF; font-size: 0.95rem;">MySQL (InnoDB, 3NF, Prepared Statements)</span>
      </div>
      <div style="background: rgba(255, 255, 255, 0.03); padding: 16px; border-radius: var(--radius-md); border: 1px solid var(--border-subtle);">
        <strong style="color: var(--color-gold); display: block; font-size: 0.85rem; text-transform: uppercase;">Runtime Server</strong>
        <span style="color: #FFFFFF; font-size: 0.95rem;">Apache 2.4 via XAMPP Localhost</span>
      </div>
    </div>
  </div>

  <!-- Bottom CTA -->
  <div style="text-align: center;">
    <h3 style="font-size: 1.6rem; margin-bottom: 12px;">Ready to Explore the Showroom?</h3>
    <p style="color: var(--text-secondary); margin-bottom: 24px;">Discover verified models and reserve your next motorcycle with ease.</p>
    <a href="<?= SITE_URL ?>/bikes.php" class="btn btn-primary btn-lg">Browse All Motorcycles</a>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

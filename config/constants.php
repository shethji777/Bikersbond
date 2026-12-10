<?php
// ===================================================
// BikersBond Global Constants & Environment Config
// ===================================================

if (!defined('APP_INIT')) {
    define('APP_INIT', true);
}

// Site Details
define('SITE_NAME', 'BikersBond');
define('SITE_TAGLINE', 'Find Your Ride. Feel The Bond.');
define('SITE_URL', 'http://localhost/BikersBond');
define('CURRENCY_SYMBOL', '₹');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'bikers_bond_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// System Paths
define('BASE_PATH', dirname(__DIR__));
define('UPLOAD_DIR', BASE_PATH . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'bikes' . DIRECTORY_SEPARATOR);

// Session Security Configuration
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    session_start();
}

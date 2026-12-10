<?php
// ===================================================
// BikersBond — Admin Route Guard Middleware
// ===================================================

require_once __DIR__ . '/functions.php';

if (!isLoggedIn()) {
    setFlash('warning', 'Please sign in with your administrator account to access the Admin Panel.');
    redirect('auth/login.php?redirect=admin/index.php');
}

if (!isAdmin()) {
    setFlash('danger', 'Access denied. You do not have administrator permissions to access this area.');
    redirect('index.php');
}


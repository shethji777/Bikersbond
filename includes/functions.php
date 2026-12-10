<?php
// ===================================================
// BikersBond Global Helper Functions
// ===================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/api.php';

/**
 * Sanitize output string to prevent XSS attacks
 */
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Format currency in Indian numbering format (e.g. ₹ 1,74,655)
 */
function formatPrice($amount): string {
    $num = (float)$amount;
    return CURRENCY_SYMBOL . ' ' . number_format($num, 2, '.', ',');
}

/**
 * Redirect to URL and terminate script
 */
function redirect(string $url): void {
    if (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://')) {
        $url = SITE_URL . '/' . ltrim($url, '/');
    }
    header("Location: " . $url);
    exit;
}

/**
 * Set flash alert message in session
 */
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = [
        'type'    => $type, // 'success', 'danger', 'warning', 'info'
        'message' => $message
    ];
}

/**
 * Retrieve and clear flash alert message
 */
function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Check if a user is currently logged in
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if the currently logged-in user is an administrator
 */
function isAdmin(): bool {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Get current authenticated user details
 */
function currentUser(): ?array {
    if (!isLoggedIn()) {
        return null;
    }
    return [
        'id'    => $_SESSION['user_id'] ?? null,
        'name'  => $_SESSION['user_name'] ?? 'Rider',
        'email' => $_SESSION['user_email'] ?? '',
        'role'  => $_SESSION['user_role'] ?? 'customer'
    ];
}

/**
 * Get real-time cart item count for current user
 */
function getCartCount(): int {
    if (!isLoggedIn()) {
        // Fallback to session cart if guest
        if (isset($_SESSION['guest_cart']) && is_array($_SESSION['guest_cart'])) {
            return array_sum($_SESSION['guest_cart']);
        }
        return 0;
    }

    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = :uid");
        $stmt->execute([':uid' => $_SESSION['user_id']]);
        return (int)($stmt->fetchColumn() ?: 0);
    } catch (Exception $e) {
        return 0;
    }
}

/**
 * Generate stock availability badge HTML
 */
function getStockBadge(int $stock): string {
    if ($stock <= 0) {
        return '<span class="badge badge-danger">Out of Stock</span>';
    } elseif ($stock <= 3) {
        return '<span class="badge badge-warning">Only ' . $stock . ' Left</span>';
    } else {
        return '<span class="badge badge-success">In Stock (' . $stock . ')</span>';
    }
}

/**
 * Generate CSRF token
 */
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCsrfToken(?string $token): bool {
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token ?? '');
}

/**
 * Generate motorcycle placeholder or fallback image path
 */
function getBikeImage(?string $imagePath): string {
    if (!empty($imagePath)) {
        $cleanPath = ltrim($imagePath, '/');
        if (file_exists(BASE_PATH . '/' . $cleanPath)) {
            return SITE_URL . '/' . $cleanPath;
        }
        // Check if an SVG equivalent exists
        $svgPath = preg_replace('/\.(jpg|jpeg|png)$/i', '.svg', $cleanPath);
        if (file_exists(BASE_PATH . '/' . $svgPath)) {
            return SITE_URL . '/' . $svgPath;
        }
    }
    // Return stylish default SVG graphic
    return SITE_URL . '/assets/images/bikes/placeholder_bike.svg';
}

/**
 * Generate category card graphic path
 */
function getCategoryGraphic(?string $imagePath): string {
    if (!empty($imagePath)) {
        $cleanPath = ltrim($imagePath, '/');
        if (file_exists(BASE_PATH . '/' . $cleanPath)) {
            return SITE_URL . '/' . $cleanPath;
        }
        $svgPath = preg_replace('/\.(jpg|jpeg|png)$/i', '.svg', $cleanPath);
        if (file_exists(BASE_PATH . '/' . $svgPath)) {
            return SITE_URL . '/' . $svgPath;
        }
    }
    return SITE_URL . '/assets/images/ui/cat_cruiser.svg';
}

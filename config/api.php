<?php
// ===================================================
// BikersBond External API Configuration
// Google Gemini AI & OLX Marketplace Integration
// ===================================================

require_once __DIR__ . '/database.php';

/**
 * Fetch a system setting from the database with fallback
 */
function getSetting(string $key, string $default = ''): string {
    static $settingsCache = null;

    if ($settingsCache === null) {
        $settingsCache = [];
        try {
            $pdo = getDB();
            $rows = $pdo->query("SELECT setting_key, setting_value FROM settings")->fetchAll();
            foreach ($rows as $r) {
                $settingsCache[$r['setting_key']] = $r['setting_value'] ?? '';
            }
        } catch (Exception $e) {
            // DB not yet created or migration pending
        }
    }

    return $settingsCache[$key] ?? $default;
}

/**
 * Update or insert a system setting in the database
 */
function setSetting(string $key, ?string $value): bool {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("
            INSERT INTO settings (setting_key, setting_value) 
            VALUES (:k, :v) 
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
        ");
        return $stmt->execute([':k' => $key, ':v' => $value ?? '']);
    } catch (Exception $e) {
        return false;
    }
}

// ── Google Gemini AI Configuration ──────────────────
// Free key from: https://aistudio.google.com/app/apikey
define('GEMINI_API_KEY', getSetting('gemini_api_key', ''));
define('GEMINI_API_MODEL', 'gemini-1.5-flash');

// ── OLX Marketplace API Configuration ───────────────
// OLX developer token or RapidAPI OLX integration key
define('OLX_API_KEY', getSetting('olx_api_key', ''));
define('OLX_API_ENDPOINT', getSetting('olx_api_endpoint', 'https://www.olx.in/api/relevance/v2/search'));


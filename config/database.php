<?php
// ===================================================
// BikersBond Database Connection (PDO)
// ===================================================

require_once __DIR__ . '/constants.php';

class Database {
    private static ?PDO $instance = null;

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST,
                DB_NAME,
                DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // In production / college demo, show a clean message without exposing credentials
                die('<div style="font-family:sans-serif;padding:30px;background:#141822;color:#fff;border-radius:12px;max-width:600px;margin:50px auto;border:1px solid #FF5500;">
                    <h2 style="color:#FF5500;margin-top:0;">Database Connection Error</h2>
                    <p>Unable to connect to MySQL database <strong>' . htmlspecialchars(DB_NAME) . '</strong>.</p>
                    <p style="color:#A0AEC0;font-size:14px;">Please ensure Apache and MySQL are running in your XAMPP Control Panel.</p>
                    <code style="background:#0B0E14;padding:8px 12px;display:block;border-radius:6px;color:#EF4444;margin-top:10px;">' . htmlspecialchars($e->getMessage()) . '</code>
                </div>');
            }
        }

        return self::$instance;
    }
}

// Global convenience accessor for controllers
function getDB(): PDO {
    return Database::getConnection();
}

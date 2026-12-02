<?php
/**
 * PDO connection helper.  A single shared connection is created on first use.
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function db(): ?PDO
{
    static $pdo = null;
    static $failed = false;

    if ($pdo instanceof PDO) {
        return $pdo;
    }
    if ($failed) {
        return null;
    }

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        $failed = true;
        if (APP_ENV === 'local') {
            http_response_code(500);
            exit('<h2>Database connection failed</h2><p>' . htmlspecialchars($e->getMessage()) . '</p>');
        }
        error_log('DB connection failed: ' . $e->getMessage());
        return null;
    }

    return $pdo;
}

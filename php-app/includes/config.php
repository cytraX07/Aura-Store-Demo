<?php
/**
 * PM SHRI Atal Utkrisht Government Inter College, Guptakashi
 * Application configuration.
 *
 * Edit the DB_* constants and SITE_URL after uploading to the hosting server.
 */

declare(strict_types=1);

/* -------------------------------------------------------------------------
 | 1. Environment
 |------------------------------------------------------------------------- */
define('APP_ENV', 'production');          // local | production
ini_set('display_errors', APP_ENV === 'local' ? '1' : '0');
error_reporting(APP_ENV === 'local' ? E_ALL : 0);

/* -------------------------------------------------------------------------
 | 2. Database  (cPanel / MySQL)
 |------------------------------------------------------------------------- */
define('DB_HOST', 'localhost');
define('DB_NAME', 'pmshri_school');
define('DB_USER', 'pmshri_user');
define('DB_PASS', 'ChangeThisPassword!');
define('DB_CHARSET', 'utf8mb4');

/* -------------------------------------------------------------------------
 | 3. Site
 |------------------------------------------------------------------------- */
define('SITE_URL', 'https://example.com');   // no trailing slash
define('SITE_NAME', 'PM SHRI Atal Utkrisht Government Inter College');
define('SITE_SHORT', 'PM SHRI GIC Guptakashi');
define('SITE_TIMEZONE', 'Asia/Kolkata');
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', 'assets/uploads/');
define('MAX_UPLOAD_BYTES', 3 * 1024 * 1024);  // 3 MB per image
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);

date_default_timezone_set(SITE_TIMEZONE);

/* -------------------------------------------------------------------------
 | 4. Session
 |------------------------------------------------------------------------- */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

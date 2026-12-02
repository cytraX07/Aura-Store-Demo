<?php
/**
 * Shared helper functions: escaping, queries, dates, CSRF, uploads, flash messages.
 */

declare(strict_types=1);

require_once __DIR__ . '/db.php';

/* -------------------------------------------------------------------------
 | Output escaping
 |------------------------------------------------------------------------- */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function excerpt(?string $text, int $words = 26): string
{
    $clean = trim(strip_tags((string) $text));
    $parts = preg_split('/\s+/', $clean) ?: [];
    if (count($parts) <= $words) {
        return $clean;
    }
    return implode(' ', array_slice($parts, 0, $words)) . '…';
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?: '';
    return trim($text, '-');
}

/* -------------------------------------------------------------------------
 | Query helpers — all fail soft so the site survives a DB outage
 |------------------------------------------------------------------------- */
function db_all(string $sql, array $params = []): array
{
    $pdo = db();
    if (!$pdo) {
        return [];
    }
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log('Query failed: ' . $e->getMessage());
        return [];
    }
}

function db_one(string $sql, array $params = []): ?array
{
    $rows = db_all($sql, $params);
    return $rows[0] ?? null;
}

function db_scalar(string $sql, array $params = []): int
{
    $row = db_one($sql, $params);
    return $row ? (int) array_values($row)[0] : 0;
}

function db_exec(string $sql, array $params = []): bool
{
    $pdo = db();
    if (!$pdo) {
        return false;
    }
    try {
        $stmt = $pdo->prepare($sql);
        return $stmt->execute($params);
    } catch (PDOException $e) {
        error_log('Exec failed: ' . $e->getMessage());
        return false;
    }
}

/* -------------------------------------------------------------------------
 | Settings (key → value, cached per request)
 |------------------------------------------------------------------------- */
function setting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (db_all('SELECT skey, svalue FROM settings') as $row) {
            $cache[$row['skey']] = $row['svalue'];
        }
    }
    return $cache[$key] ?? $default;
}

/* -------------------------------------------------------------------------
 | Content getters
 |------------------------------------------------------------------------- */
function get_notices(int $limit = 6): array
{
    return db_all(
        'SELECT * FROM notices WHERE is_active = 1 ORDER BY publish_date DESC, id DESC LIMIT ' . $limit
    );
}

function get_news(int $limit = 6, int $offset = 0): array
{
    return db_all(
        "SELECT * FROM news WHERE status = 'published' ORDER BY published_at DESC, id DESC LIMIT " . $limit . ' OFFSET ' . $offset
    );
}

function count_news(): int
{
    return db_scalar("SELECT COUNT(*) FROM news WHERE status = 'published'");
}

function get_news_by_slug(string $slug): ?array
{
    return db_one("SELECT * FROM news WHERE slug = ? AND status = 'published' LIMIT 1", [$slug]);
}

function get_events(int $limit = 10): array
{
    return db_all(
        'SELECT * FROM events WHERE is_active = 1 ORDER BY event_date ASC LIMIT ' . $limit
    );
}

function get_achievements(int $limit = 10): array
{
    return db_all(
        'SELECT * FROM achievements WHERE is_active = 1 ORDER BY year DESC, id DESC LIMIT ' . $limit
    );
}

function get_facilities(): array
{
    return db_all('SELECT * FROM facilities WHERE is_active = 1 ORDER BY sort_order ASC, id ASC');
}

function get_gallery(int $limit = 30): array
{
    return db_all('SELECT * FROM gallery WHERE is_active = 1 ORDER BY sort_order ASC, id DESC LIMIT ' . $limit);
}

function get_downloads(): array
{
    return db_all('SELECT * FROM downloads WHERE is_active = 1 ORDER BY sort_order ASC, id ASC');
}

/* -------------------------------------------------------------------------
 | Dates
 |------------------------------------------------------------------------- */
function nice_date(?string $iso, string $format = 'j F Y'): string
{
    if (!$iso) {
        return '';
    }
    $ts = strtotime($iso);
    return $ts ? date($format, $ts) : '';
}

function day_num(?string $iso): string
{
    $ts = $iso ? strtotime($iso) : false;
    return $ts ? date('d', $ts) : '';
}

function month_short(?string $iso): string
{
    $ts = $iso ? strtotime($iso) : false;
    return $ts ? strtoupper(date('M', $ts)) : '';
}

/* -------------------------------------------------------------------------
 | Navigation state
 |------------------------------------------------------------------------- */
function nav_items(): array
{
    return [
        'index.php'       => 'Home',
        'about.php'       => 'About Us',
        'facilities.php'  => 'Facilities',
        'academics.php'   => 'Academics',
        'admissions.php'  => 'Admissions',
        'achievements.php' => 'Achievements',
        'events.php'      => 'Events',
        'news.php'        => 'News & Notices',
        'gallery.php'     => 'Gallery',
        'contact.php'     => 'Contact',
    ];
}

function is_current(string $file): bool
{
    return basename($_SERVER['SCRIPT_NAME'] ?? '') === $file;
}

/* -------------------------------------------------------------------------
 | Flash messages
 |------------------------------------------------------------------------- */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flash(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

/* -------------------------------------------------------------------------
 | CSRF
 |------------------------------------------------------------------------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_ok(?string $token): bool
{
    return !empty($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}

/* -------------------------------------------------------------------------
 | Redirect
 |------------------------------------------------------------------------- */
function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/* -------------------------------------------------------------------------
 | Image upload (admin panel)
 |------------------------------------------------------------------------- */
function upload_image(array $file, ?string &$error = null): ?string
{
    $error = null;

    if (!isset($file['tmp_name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Upload failed (error code ' . $file['error'] . ').';
        return null;
    }
    if ($file['size'] > MAX_UPLOAD_BYTES) {
        $error = 'Image is larger than 3 MB.';
        return null;
    }

    $info = @getimagesize($file['tmp_name']);
    if ($info === false || !in_array($info['mime'], ALLOWED_IMAGE_TYPES, true)) {
        $error = 'Only JPG, PNG or WebP images are allowed.';
        return null;
    }

    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$info['mime']];
    $name = date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;

    if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0755, true)) {
        $error = 'Upload folder is not writable.';
        return null;
    }
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $name)) {
        $error = 'Could not save the uploaded file.';
        return null;
    }

    return UPLOAD_URL . $name;
}

function delete_upload(?string $path): void
{
    if (!$path) {
        return;
    }
    $full = __DIR__ . '/../' . ltrim($path, '/');
    if (is_file($full) && strpos(realpath($full) ?: '', realpath(UPLOAD_DIR) ?: 'x') === 0) {
        @unlink($full);
    }
}

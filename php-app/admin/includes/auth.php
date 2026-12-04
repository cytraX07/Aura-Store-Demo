<?php
/**
 * Admin authentication helpers.
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/icons.php';

function admin_user(): ?array
{
    return $_SESSION['admin'] ?? null;
}

function require_admin(): void
{
    if (!admin_user()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? 'index.php';
        redirect('login.php');
    }
}

/**
 * Returns true on success. Uses a simple session-based throttle
 * to slow down repeated failed attempts.
 */
function attempt_login(string $username, string $password, ?string &$error = null): bool
{
    $error = null;

    if (($_SESSION['login_attempts'] ?? 0) >= 6 && (time() - (int) ($_SESSION['login_lock'] ?? 0)) < 300) {
        $error = 'Too many attempts. Please wait 5 minutes and try again.';
        return false;
    }

    $row = db_one('SELECT * FROM admins WHERE username = ? OR email = ? LIMIT 1', [$username, $username]);

    if (!$row || !password_verify($password, $row['password_hash'])) {
        $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
        $_SESSION['login_lock']     = time();
        $error = 'Invalid username or password.';
        return false;
    }

    if ((int) $row['is_active'] !== 1) {
        $error = 'This account has been disabled.';
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['admin'] = [
        'id'   => (int) $row['id'],
        'name' => $row['name'],
        'role' => $row['role'],
    ];
    unset($_SESSION['login_attempts'], $_SESSION['login_lock']);
    db_exec('UPDATE admins SET last_login = NOW() WHERE id = ?', [(int) $row['id']]);

    return true;
}

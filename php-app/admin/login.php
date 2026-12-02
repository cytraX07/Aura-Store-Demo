<?php
require_once __DIR__ . '/includes/auth.php';

if (admin_user()) {
    redirect('index.php');
}

$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_ok($_POST['csrf'] ?? null)) {
        $error = 'Session expired. Please try again.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if (attempt_login($username, $password, $error)) {
            $target = $_SESSION['redirect_after_login'] ?? 'index.php';
            unset($_SESSION['redirect_after_login']);
            redirect('index.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin sign in · <?= e(SITE_SHORT) ?></title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="../assets/img/favicon.svg" type="image/svg+xml">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="assets/admin.css">
</head>
<body class="admin admin--login">
  <div class="login-card">
    <span class="brand-emblem" style="margin:0 auto 18px">PM<br>SHRI<span>भारत</span></span>
    <h1>School admin panel</h1>
    <p>Sign in with the credentials provided by the developer. Contact the office if you have forgotten your password.</p>

    <?php if ($error): ?><div class="alert alert--err"><?= e($error) ?></div><?php endif; ?>

    <form method="post" action="login.php">
      <?= csrf_field() ?>
      <div class="field">
        <label for="username">Username or email</label>
        <input id="username" name="username" type="text" required autofocus autocomplete="username">
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required autocomplete="current-password">
      </div>
      <button class="btn btn--primary" style="width:100%" type="submit">Sign in</button>
    </form>

    <p class="login-back"><a href="../index.php">&larr; Back to website</a></p>
  </div>
</body>
</html>

<?php
/**
 * Admin layout header.  Expects $admin_title and optional $admin_sub.
 */
require_once __DIR__ . '/auth.php';
require_admin();

$user       = admin_user();
$admin_title = $admin_title ?? 'Dashboard';
$admin_sub   = $admin_sub ?? '';
$admin_file  = basename($_SERVER['SCRIPT_NAME'] ?? '');
$admin_nav   = [
    'index.php'      => ['Dashboard', 'grid'],
    'news.php'       => ['News', 'edit'],
    'notices.php'    => ['Notices', 'inbox'],
    'events.php'     => ['Events', 'calendar'],
    'achievements.php' => ['Achievements', 'award'],
    'gallery.php'    => ['Gallery', 'image'],
    'messages.php'   => ['Enquiries', 'mail'],
];
$unread = db_scalar('SELECT COUNT(*) FROM messages WHERE is_read = 0');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($admin_title) ?> · Admin · <?= e(SITE_SHORT) ?></title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="../assets/img/favicon.svg" type="image/svg+xml">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="assets/admin.css">
</head>
<body class="admin">
<aside class="admin-sidebar">
  <a class="admin-brand" href="index.php">
    <span class="brand-emblem">PM<br>SHRI<span>भारत</span></span>
    <span><b>Admin Panel</b><small><?= e(SITE_SHORT) ?></small></span>
  </a>
  <nav class="admin-nav">
    <?php foreach ($admin_nav as $file => $item): ?>
      <a href="<?= e($file) ?>" class="<?= $admin_file === $file ? 'active' : '' ?>">
        <?= icon($item[1]) ?> <span><?= e($item[0]) ?></span>
        <?php if ($file === 'messages.php' && $unread > 0): ?><em class="count"><?= $unread ?></em><?php endif; ?>
      </a>
    <?php endforeach; ?>
  </nav>
  <div class="admin-sidebar-foot">
    <a href="../index.php" target="_blank" rel="noopener"><?= icon('eye') ?> View website</a>
    <a href="logout.php"><?= icon('logout') ?> Sign out</a>
  </div>
</aside>

<div class="admin-main">
  <header class="admin-topbar">
    <div>
      <h1><?= e($admin_title) ?></h1>
      <?php if ($admin_sub): ?><p><?= e($admin_sub) ?></p><?php endif; ?>
    </div>
    <div class="admin-user">
      <span><?= icon('users') ?> <?= e($user['name']) ?> <small><?= e($user['role']) ?></small></span>
    </div>
  </header>

  <div class="admin-content">
    <?php foreach (take_flash() as $f): ?>
      <div class="alert <?= $f['type'] === 'ok' ? 'alert--ok' : 'alert--err' ?>"><?= e($f['message']) ?></div>
    <?php endforeach; ?>

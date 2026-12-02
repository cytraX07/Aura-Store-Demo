<?php
/**
 * Shared page header: <head>, top bar, masthead, navigation and notice ticker.
 * Set $page_title, $page_desc and $active before including this file.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/icons.php';

$page_title = $page_title ?? SITE_SHORT;
$page_desc  = $page_desc  ?? 'Official website of ' . SITE_NAME . ', Guptakashi, Uttarakhand.';
$active     = $active     ?? basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$ticker     = get_notices(6);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">
<meta property="og:title" content="<?= e($page_title) ?>">
<meta property="og:description" content="<?= e($page_desc) ?>">
<meta property="og:type" content="website">
<link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Noto+Sans+Devanagari:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<noscript><style>.reveal{opacity:1 !important;transform:none !important}</style></noscript>
</head>
<body>
<a class="skip-link" href="#main">Skip to main content</a>

<div class="topbar">
  <div class="container">
    <div class="topbar-info">
      <span><?= icon('pin') ?> <?= e(setting('address', 'Guptakashi, Rudraprayag, Uttarakhand — 246439')) ?></span>
      <span><?= icon('phone') ?> <a href="tel:<?= e(str_replace(' ', '', setting('phone', '+91 1364 234 567'))) ?>"><?= e(setting('phone', '+91 1364 234 567')) ?></a></span>
      <span><?= icon('mail') ?> <a href="mailto:<?= e(setting('email', 'office@pmshriguptakashi.edu.in')) ?>"><?= e(setting('email', 'office@pmshriguptakashi.edu.in')) ?></a></span>
    </div>
    <div class="topbar-right">
      <span class="scheme-chip">PM SHRI Scheme · Uttarakhand</span>
    </div>
  </div>
</div>

<header class="masthead">
  <div class="container">
    <a class="brand" href="index.php" aria-label="<?= e(SITE_NAME) ?> — home">
      <span class="brand-emblem" aria-hidden="true">PM<br>SHRI<span>भारत</span></span>
      <span class="brand-text">
        <span class="brand-hi">पी.एम. श्री अटल उत्कृष्ट राजकीय इंटर कॉलेज</span>
        <span class="brand-en"><?= e(SITE_NAME) ?></span>
        <span class="brand-meta">Guptakashi, Rudraprayag · Uttarakhand · Estd. 1962</span>
      </span>
    </a>
    <div class="masthead-cta">
      <a class="btn btn--outline btn--sm" href="contact.php"><?= icon('phone') ?> Contact Office</a>
      <a class="btn btn--primary btn--sm" href="admissions.php"><?= icon('download') ?> Admission 2026–27</a>
    </div>
  </div>
</header>

<nav class="navbar" aria-label="Main navigation">
  <div class="container">
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
      <?= icon('menu') ?> Menu
    </button>
    <ul class="nav-list" id="primary-nav">
      <?php foreach (nav_items() as $file => $label): ?>
        <li><a href="<?= e($file) ?>"<?= $active === $file ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</nav>

<?php if ($ticker): ?>
<div class="ticker" aria-label="Latest notices">
  <div class="ticker-label">Latest</div>
  <div class="ticker-track">
    <div class="ticker-move">
      <?php foreach ($ticker as $notice): ?>
        <span class="ticker-item"><b><?= e($notice['category']) ?>:</b><?= e($notice['title']) ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>

<main id="main">

<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

http_response_code(404);
$page_title = 'Page not found | ' . SITE_SHORT;
$page_desc  = 'The page you requested could not be found.';
$active     = '';

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <h1>Page not found</h1>
    <p>The page you are looking for has moved or no longer exists.</p>
    <p style="margin-top:18px"><a class="btn btn--primary" href="index.php"><?= icon('home') ?> Back to home</a></p>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

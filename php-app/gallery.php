<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Photo Gallery | ' . SITE_SHORT;
$page_desc  = 'Photographs of classrooms, playground and campus life.';
$active     = 'gallery.php';
$items      = get_gallery(60);

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="index.php">Home</a><span></span><a href="gallery.php">Gallery</a></nav>
    <h1>Photo gallery</h1>
    <p>Moments from classrooms, the playground and campus life.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (!$items): ?>
      <p class="note">Photos will appear here once the school office uploads them from the admin panel.</p>
    <?php else: ?>
      <div class="gallery-grid">
        <?php foreach ($items as $g): ?>
          <figure class="gallery-item reveal" role="button" tabindex="0" aria-label="View image: <?= e($g['title']) ?>">
            <img src="<?= e($g['image']) ?>" alt="<?= e($g['title']) ?>" loading="lazy">
            <figcaption><?= e($g['title']) ?></figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
$item = $slug !== '' ? get_news_by_slug($slug) : null;

if (!$item) {
    http_response_code(404);
    $page_title = 'Update not found | ' . SITE_SHORT;
    $page_desc  = 'The requested update could not be found.';
    $active     = 'news.php';
    require __DIR__ . '/includes/header.php';
    ?>
    <section class="page-hero">
      <div class="container">
        <h1>Update not found</h1>
        <p>This news item may have been removed or the link is incorrect.</p>
        <p style="margin-top:18px"><a class="btn btn--primary" href="news.php"><?= icon('arrow') ?> Back to news</a></p>
      </div>
    </section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$page_title = $item['title'] . ' | ' . SITE_SHORT;
$page_desc  = excerpt($item['excerpt'] ?: $item['body'], 30);
$active     = 'news.php';
$more       = db_all("SELECT * FROM news WHERE status = 'published' AND slug <> ? ORDER BY published_at DESC LIMIT 2", [$slug]);

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="index.php">Home</a><span></span><a href="news.php">News</a></nav>
    <h1><?= e($item['title']) ?></h1>
    <p><?= e($item['category']) ?> · <?= e(nice_date($item['published_at'])) ?></p>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:900px">
    <div class="reveal" style="border-radius:16px;overflow:hidden;box-shadow:var(--shadow);margin-bottom:34px">
      <img src="<?= e($item['image'] ?: 'assets/img/hero-campus.jpg') ?>" alt="<?= e($item['title']) ?>" style="width:100%;aspect-ratio:16/9;object-fit:cover">
    </div>
    <div class="reveal">
      <span class="badge badge--saffron"><?= e($item['category']) ?></span>
      <?php if ($item['excerpt']): ?>
        <p class="lead" style="margin:16px 0 24px"><?= e($item['excerpt']) ?></p>
      <?php endif; ?>
      <?php foreach (preg_split('/\n\s*\n/', (string) $item['body']) as $para): ?>
        <p><?= nl2br(e(trim($para))) ?></p>
      <?php endforeach; ?>
      <hr class="hr">
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a class="btn btn--outline btn--sm" href="news.php"><?= icon('arrow') ?> Back to all updates</a>
        <a class="btn btn--primary btn--sm" href="contact.php">Contact the office</a>
      </div>
    </div>
  </div>
</section>

<?php if ($more): ?>
<section class="section section--soft">
  <div class="container">
    <div class="section-head reveal"><span class="eyebrow">More updates</span><h2>You may also like</h2></div>
    <div class="grid grid--2">
      <?php foreach ($more as $n): ?>
        <article class="card news-card reveal">
          <div class="news-card-media">
            <img src="<?= e($n['image'] ?: 'assets/img/hero-campus.jpg') ?>" alt="<?= e($n['title']) ?>" loading="lazy">
            <span class="badge"><?= e($n['category']) ?></span>
          </div>
          <div class="news-card-body">
            <div class="news-meta"><time><?= icon('calendar') ?> <?= e(nice_date($n['published_at'])) ?></time></div>
            <h3><a href="news-single.php?slug=<?= urlencode($n['slug']) ?>"><?= e($n['title']) ?></a></h3>
            <p><?= e(excerpt($n['excerpt'] ?: $n['body'])) ?></p>
            <a class="more" href="news-single.php?slug=<?= urlencode($n['slug']) ?>">Read full update <?= icon('arrow') ?></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'News & Notices | ' . SITE_SHORT;
$page_desc  = 'Latest news, announcements and the active notice board of the school.';
$active     = 'news.php';

$perPage = 6;
$page    = max(1, (int) ($_GET['page'] ?? 1));
$total   = count_news();
$pages   = max(1, (int) ceil($total / $perPage));
$page    = min($page, $pages);
$news    = get_news($perPage, ($page - 1) * $perPage);
$notices = get_notices(20);

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="index.php">Home</a><span></span><a href="news.php">News &amp; Notices</a></nav>
    <h1>News &amp; notices</h1>
    <p>Official announcements, examination updates and campus news from the school office.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (!$news): ?>
      <p class="note">No news has been published yet. Please check back soon.</p>
    <?php endif; ?>
    <div class="grid grid--2">
      <?php foreach ($news as $n): ?>
        <article class="card news-card reveal">
          <div class="news-card-media">
            <img src="<?= e($n['image'] ?: 'assets/img/hero-campus.jpg') ?>" alt="<?= e($n['title']) ?>" loading="lazy">
            <span class="badge"><?= e($n['category']) ?></span>
          </div>
          <div class="news-card-body">
            <div class="news-meta"><time datetime="<?= e($n['published_at']) ?>"><?= icon('calendar') ?> <?= e(nice_date($n['published_at'])) ?></time></div>
            <h3><a href="news-single.php?slug=<?= urlencode($n['slug']) ?>"><?= e($n['title']) ?></a></h3>
            <p><?= e(excerpt($n['excerpt'] ?: $n['body'])) ?></p>
            <a class="more" href="news-single.php?slug=<?= urlencode($n['slug']) ?>">Read full update <?= icon('arrow') ?></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <?php if ($pages > 1): ?>
      <div style="display:flex;gap:12px;justify-content:center;margin-top:36px">
        <?php if ($page > 1): ?>
          <a class="btn btn--outline btn--sm" href="news.php?page=<?= $page - 1 ?>">Newer updates</a>
        <?php endif; ?>
        <span class="btn btn--outline btn--sm" style="pointer-events:none">Page <?= $page ?> of <?= $pages ?></span>
        <?php if ($page < $pages): ?>
          <a class="btn btn--outline btn--sm" href="news.php?page=<?= $page + 1 ?>">Older updates</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    <div class="section-head reveal"><span class="eyebrow">Notice board</span><h2>All active notices</h2></div>
    <div class="table-wrap reveal">
      <table>
        <thead><tr><th>Date</th><th>Category</th><th>Notice</th></tr></thead>
        <tbody>
          <?php foreach ($notices as $nt): ?>
            <tr>
              <td style="white-space:nowrap"><?= e(nice_date($nt['publish_date'])) ?></td>
              <td><span class="badge"><?= e($nt['category']) ?></span></td>
              <td><?= e($nt['title']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

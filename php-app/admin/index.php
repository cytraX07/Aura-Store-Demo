<?php
$admin_title = 'Dashboard';
$admin_sub   = 'An overview of the website content and recent enquiries.';
require __DIR__ . '/includes/header.php';

$counts = [
    'News posts'   => db_scalar('SELECT COUNT(*) FROM news'),
    'Notices'      => db_scalar('SELECT COUNT(*) FROM notices WHERE is_active = 1'),
    'Events'       => db_scalar('SELECT COUNT(*) FROM events WHERE is_active = 1'),
    'Gallery photos' => db_scalar('SELECT COUNT(*) FROM gallery WHERE is_active = 1'),
    'Enquiries'    => db_scalar('SELECT COUNT(*) FROM messages'),
];
$unread   = db_scalar('SELECT COUNT(*) FROM messages WHERE is_read = 0');
$recent   = db_all('SELECT * FROM messages ORDER BY created_at DESC LIMIT 5');
$latest   = db_all('SELECT title, category, published_at FROM news ORDER BY published_at DESC LIMIT 5');
?>
<div class="tiles">
  <?php foreach ($counts as $label => $value): ?>
    <div class="tile">
      <b><?= (int) $value ?></b>
      <span><?= e($label) ?></span>
    </div>
  <?php endforeach; ?>
</div>

<?php if ($unread > 0): ?>
  <div class="alert alert--ok">You have <?= $unread ?> unread <?= $unread === 1 ? 'enquiry' : 'enquiries' ?>. <a href="messages.php">Open inbox</a></div>
<?php endif; ?>

<div class="admin-cols">
  <section class="panel">
    <header class="panel-head">
      <h2>Recent enquiries</h2>
      <a class="btn btn--outline btn--sm" href="messages.php">View all</a>
    </header>
    <?php if (!$recent): ?>
      <p class="empty">No enquiries yet.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Name</th><th>Subject</th><th>Received</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($recent as $m): ?>
              <tr>
                <td><?= e($m['name']) ?><?= (int) $m['is_read'] === 0 ? ' <span class="dot" title="Unread"></span>' : '' ?></td>
                <td><?= e($m['subject']) ?></td>
                <td><?= e(nice_date($m['created_at'], 'j M Y, g:i a')) ?></td>
                <td><a href="messages.php?id=<?= (int) $m['id'] ?>">Open</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <section class="panel">
    <header class="panel-head">
      <h2>Latest news</h2>
      <a class="btn btn--outline btn--sm" href="news.php">Manage</a>
    </header>
    <?php if (!$latest): ?>
      <p class="empty">No news published yet.</p>
    <?php else: ?>
      <ul class="plain-list">
        <?php foreach ($latest as $n): ?>
          <li>
            <span><strong><?= e($n['title']) ?></strong><small><?= e($n['category']) ?></small></span>
            <time><?= e(nice_date($n['published_at'], 'j M Y')) ?></time>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
</div>

<section class="panel">
  <header class="panel-head"><h2>Quick actions</h2></header>
  <div class="quick-actions">
    <a class="qa" href="news.php?action=new"><?= icon('plus') ?> Add news</a>
    <a class="qa" href="notices.php?action=new"><?= icon('inbox') ?> Add notice</a>
    <a class="qa" href="events.php?action=new"><?= icon('calendar') ?> Add event</a>
    <a class="qa" href="gallery.php"><?= icon('image') ?> Upload photos</a>
    <a class="qa" href="achievements.php?action=new"><?= icon('award') ?> Add achievement</a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

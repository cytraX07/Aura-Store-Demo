<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_ok($_POST['csrf'] ?? null)) {
        flash('err', 'Session expired. Please try again.');
        redirect('messages.php');
    }
    $mid = (int) ($_POST['id'] ?? 0);
    if (($_POST['do'] ?? '') === 'delete') {
        db_exec('DELETE FROM messages WHERE id = ?', [$mid]);
        flash('ok', 'Enquiry deleted.');
    } else {
        db_exec('UPDATE messages SET is_read = 1 WHERE id = ?', [$mid]);
        flash('ok', 'Enquiry marked as read.');
    }
    redirect('messages.php');
}

$openId = (int) ($_GET['id'] ?? 0);
$open   = null;
if ($openId) {
    $open = db_one('SELECT * FROM messages WHERE id = ?', [$openId]);
    if ($open && !(int) $open['is_read']) {
        db_exec('UPDATE messages SET is_read = 1 WHERE id = ?', [$openId]);
        $open['is_read'] = 1;
    }
}
$rows = db_all('SELECT * FROM messages ORDER BY created_at DESC');

$admin_title = 'Enquiries';
$admin_sub   = 'Messages submitted through the contact form.';
require __DIR__ . '/includes/header.php';
?>
<?php if ($open): ?>
  <section class="panel">
    <header class="panel-head">
      <h2><?= e($open['subject']) ?></h2>
      <a class="btn btn--outline btn--sm" href="messages.php">Back to inbox</a>
    </header>
    <div class="message-meta">
      <span><strong><?= e($open['name']) ?></strong></span>
      <span><?= icon('phone') ?> <a href="tel:<?= e($open['phone']) ?>"><?= e($open['phone']) ?></a></span>
      <?php if ($open['email']): ?><span><?= icon('mail') ?> <a href="mailto:<?= e($open['email']) ?>"><?= e($open['email']) ?></a></span><?php endif; ?>
      <span><?= icon('clock') ?> <?= e(nice_date($open['created_at'], 'j M Y, g:i a')) ?></span>
    </div>
    <div class="message-body"><?= nl2br(e($open['message'])) ?></div>
    <form method="post" action="messages.php">
      <?= csrf_field() ?>
      <input type="hidden" name="do" value="delete">
      <input type="hidden" name="id" value="<?= (int) $open['id'] ?>">
      <button class="btn btn--danger btn--sm" type="submit" data-confirm="Delete this enquiry permanently?"><?= icon('trash') ?> Delete enquiry</button>
    </form>
  </section>
<?php endif; ?>

<section class="panel">
  <header class="panel-head"><h2>Inbox (<?= count($rows) ?>)</h2></header>
  <?php if (!$rows): ?>
    <p class="empty">No enquiries yet. Messages from the contact form will appear here.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>From</th><th>Subject</th><th>Received</th><th class="right">Actions</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
            <tr class="<?= (int) $r['is_read'] === 0 ? 'unread' : '' ?>">
              <td><strong><?= e($r['name']) ?></strong><br><small><?= e($r['phone']) ?></small></td>
              <td><?= e($r['subject']) ?><br><small><?= e(excerpt($r['message'], 12)) ?></small></td>
              <td style="white-space:nowrap"><?= e(nice_date($r['created_at'], 'j M Y, g:i a')) ?></td>
              <td class="right">
                <a class="btn btn--outline btn--sm" href="messages.php?id=<?= (int) $r['id'] ?>"><?= icon('eye') ?> Open</a>
                <form method="post" action="messages.php" style="display:inline">
                  <?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                  <button class="btn btn--danger btn--sm" type="submit" data-confirm="Delete this enquiry?"><?= icon('trash') ?></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

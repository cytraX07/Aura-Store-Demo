<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

$action = $_GET['action'] ?? 'list';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_ok($_POST['csrf'] ?? null)) {
        flash('err', 'Session expired. Please try again.');
        redirect('notices.php');
    }

    if (($_POST['do'] ?? '') === 'delete') {
        db_exec('DELETE FROM notices WHERE id = ?', [(int) ($_POST['id'] ?? 0)]);
        flash('ok', 'Notice removed.');
        redirect('notices.php');
    }

    if (($_POST['do'] ?? '') === 'toggle') {
        db_exec('UPDATE notices SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?', [(int) ($_POST['id'] ?? 0)]);
        flash('ok', 'Notice status updated.');
        redirect('notices.php');
    }

    $title    = trim((string) ($_POST['title'] ?? ''));
    $category = trim((string) ($_POST['category'] ?? 'Notice'));
    $date     = trim((string) ($_POST['publish_date'] ?? date('Y-m-d')));
    $editId   = (int) ($_POST['id'] ?? 0);

    if ($title === '') {
        flash('err', 'The notice text cannot be empty.');
        redirect('notices.php');
    }

    if ($editId) {
        db_exec('UPDATE notices SET title = ?, category = ?, publish_date = ? WHERE id = ?', [$title, $category, $date, $editId]);
        flash('ok', 'Notice updated.');
    } else {
        db_exec('INSERT INTO notices (title, category, publish_date, is_active) VALUES (?, ?, ?, 1)', [$title, $category, $date]);
        flash('ok', 'Notice published to the ticker.');
    }
    redirect('notices.php');
}

$editing = null;
if ($action === 'edit' && !empty($_GET['id'])) {
    $editing = db_one('SELECT * FROM notices WHERE id = ?', [(int) $_GET['id']]);
}
$rows = db_all('SELECT * FROM notices ORDER BY publish_date DESC, id DESC');

$admin_title = 'Notices';
$admin_sub   = 'Short announcements that scroll across the top of every page.';
require __DIR__ . '/includes/header.php';
?>
<div class="admin-cols">
  <section class="panel">
    <header class="panel-head"><h2><?= $editing ? 'Edit notice' : 'Add notice' ?></h2></header>
    <form method="post" action="notices.php">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">
      <div class="field">
        <label for="title">Notice text *</label>
        <textarea id="title" name="title" rows="3" required maxlength="240" placeholder="e.g. Half-yearly examination begins 15 December 2026."><?= e($editing['title'] ?? '') ?></textarea>
      </div>
      <div class="grid-form">
        <div class="field">
          <label for="category">Category</label>
          <select id="category" name="category">
            <?php foreach (['Notice', 'Admission', 'Examination', 'Event', 'Facility', 'Result'] as $c): ?>
              <option<?= ($editing['category'] ?? '') === $c ? ' selected' : '' ?>><?= e($c) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="publish_date">Date</label>
          <input id="publish_date" name="publish_date" type="date" value="<?= e($editing['publish_date'] ?? date('Y-m-d')) ?>">
        </div>
      </div>
      <button class="btn btn--primary" type="submit"><?= $editing ? 'Save notice' : 'Publish notice' ?></button>
      <?php if ($editing): ?><a class="btn btn--outline" href="notices.php">Cancel</a><?php endif; ?>
    </form>
  </section>

  <section class="panel">
    <header class="panel-head"><h2>All notices (<?= count($rows) ?>)</h2></header>
    <?php if (!$rows): ?>
      <p class="empty">No notices yet.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Notice</th><th>Date</th><th>State</th><th class="right">Actions</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?= e($r['title']) ?><br><small><?= e($r['category']) ?></small></td>
                <td style="white-space:nowrap"><?= e(nice_date($r['publish_date'], 'j M Y')) ?></td>
                <td>
                  <form method="post" action="notices.php" style="display:inline">
                    <?= csrf_field() ?><input type="hidden" name="do" value="toggle"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                    <button class="badge <?= (int) $r['is_active'] ? 'badge--green' : 'badge--saffron' ?>" type="submit" title="Toggle visibility">
                      <?= (int) $r['is_active'] ? 'Live' : 'Hidden' ?>
                    </button>
                  </form>
                </td>
                <td class="right">
                  <a class="btn btn--outline btn--sm" href="notices.php?action=edit&id=<?= (int) $r['id'] ?>"><?= icon('edit') ?></a>
                  <form method="post" action="notices.php" style="display:inline">
                    <?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                    <button class="btn btn--danger btn--sm" type="submit" data-confirm="Delete this notice?"><?= icon('trash') ?></button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

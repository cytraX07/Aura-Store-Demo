<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

$action = $_GET['action'] ?? 'list';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_ok($_POST['csrf'] ?? null)) {
        flash('err', 'Session expired. Please try again.');
        redirect('achievements.php');
    }

    if (($_POST['do'] ?? '') === 'delete') {
        db_exec('DELETE FROM achievements WHERE id = ?', [(int) ($_POST['id'] ?? 0)]);
        flash('ok', 'Achievement deleted.');
        redirect('achievements.php');
    }

    $id    = (int) ($_POST['id'] ?? 0);
    $year  = (int) ($_POST['year'] ?? date('Y'));
    $title = trim((string) ($_POST['title'] ?? ''));
    $desc  = trim((string) ($_POST['description'] ?? ''));

    if ($title === '') {
        flash('err', 'Achievement title is required.');
        redirect('achievements.php');
    }

    if ($id) {
        db_exec('UPDATE achievements SET year=?, title=?, description=? WHERE id=?', [$year, $title, $desc, $id]);
        flash('ok', 'Achievement updated.');
    } else {
        db_exec('INSERT INTO achievements (year, title, description, is_active) VALUES (?, ?, ?, 1)', [$year, $title, $desc]);
        flash('ok', 'Achievement added.');
    }
    redirect('achievements.php');
}

$editing = null;
if ($action === 'edit' && !empty($_GET['id'])) {
    $editing = db_one('SELECT * FROM achievements WHERE id = ?', [(int) $_GET['id']]);
}
$rows = db_all('SELECT * FROM achievements ORDER BY year DESC, id DESC');

$admin_title = 'Achievements';
$admin_sub   = 'Awards, results and recognitions shown on the achievements page.';
require __DIR__ . '/includes/header.php';
?>
<div class="admin-cols">
  <section class="panel">
    <header class="panel-head"><h2><?= $editing ? 'Edit achievement' : 'Add achievement' ?></h2></header>
    <form method="post" action="achievements.php">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">
      <div class="field">
        <label for="year">Year</label>
        <input id="year" name="year" type="number" min="1990" max="2100" value="<?= (int) ($editing['year'] ?? date('Y')) ?>">
      </div>
      <div class="field">
        <label for="title">Title *</label>
        <input id="title" name="title" type="text" required value="<?= e($editing['title'] ?? '') ?>">
      </div>
      <div class="field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= e($editing['description'] ?? '') ?></textarea>
      </div>
      <button class="btn btn--primary" type="submit"><?= $editing ? 'Save' : 'Add achievement' ?></button>
      <?php if ($editing): ?><a class="btn btn--outline" href="achievements.php">Cancel</a><?php endif; ?>
    </form>
  </section>

  <section class="panel">
    <header class="panel-head"><h2>All achievements (<?= count($rows) ?>)</h2></header>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Year</th><th>Achievement</th><th class="right">Actions</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><?= (int) $r['year'] ?></td>
              <td><strong><?= e($r['title']) ?></strong><br><small><?= e(excerpt($r['description'], 16)) ?></small></td>
              <td class="right">
                <a class="btn btn--outline btn--sm" href="achievements.php?action=edit&id=<?= (int) $r['id'] ?>"><?= icon('edit') ?></a>
                <form method="post" action="achievements.php" style="display:inline">
                  <?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                  <button class="btn btn--danger btn--sm" type="submit" data-confirm="Delete this achievement?"><?= icon('trash') ?></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

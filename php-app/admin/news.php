<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

$action = $_GET['action'] ?? 'list';
$id     = (int) ($_GET['id'] ?? 0);

/* ---------- handle POST ---------- */
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_ok($_POST['csrf'] ?? null)) {
        flash('err', 'Session expired. Please try again.');
        redirect('news.php');
    }

    if (($_POST['do'] ?? '') === 'delete') {
        $row = db_one('SELECT image FROM news WHERE id = ?', [(int) ($_POST['id'] ?? 0)]);
        if ($row && strpos((string) $row['image'], 'assets/uploads/') === 0) {
            delete_upload($row['image']);
        }
        db_exec('DELETE FROM news WHERE id = ?', [(int) ($_POST['id'] ?? 0)]);
        flash('ok', 'News post deleted.');
        redirect('news.php');
    }

    $title    = trim((string) ($_POST['title'] ?? ''));
    $category = trim((string) ($_POST['category'] ?? 'Notice'));
    $excerpt  = trim((string) ($_POST['excerpt'] ?? ''));
    $body     = trim((string) ($_POST['body'] ?? ''));
    $date     = trim((string) ($_POST['published_at'] ?? date('Y-m-d')));
    $status   = ($_POST['status'] ?? 'published') === 'published' ? 'published' : 'draft';
    $image    = trim((string) ($_POST['current_image'] ?? ''));
    $editId   = (int) ($_POST['id'] ?? 0);

    if ($title === '' || $body === '') {
        flash('err', 'Title and body are required.');
        redirect('news.php?action=' . ($editId ? 'edit&id=' . $editId : 'new'));
    }

    $err = null;
    $uploaded = upload_image($_FILES['image'] ?? [], $err);
    if ($err) {
        flash('err', $err);
    }
    if ($uploaded) {
        if (strpos($image, 'assets/uploads/') === 0) {
            delete_upload($image);
        }
        $image = $uploaded;
    }

    $slug = slugify($title);
    $dupe = db_one('SELECT id FROM news WHERE slug = ? AND id <> ?', [$slug, $editId]);
    if ($dupe) {
        $slug .= '-' . date('Ymd');
    }

    if ($editId) {
        db_exec(
            'UPDATE news SET title=?, slug=?, category=?, excerpt=?, body=?, image=?, status=?, published_at=? WHERE id=?',
            [$title, $slug, $category, $excerpt, $body, $image, $status, $date, $editId]
        );
        flash('ok', 'News post updated.');
    } else {
        db_exec(
            'INSERT INTO news (title, slug, category, excerpt, body, image, status, published_at, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())',
            [$title, $slug, $category, $excerpt, $body, $image, $status, $date]
        );
        flash('ok', 'News post published.');
    }
    redirect('news.php');
}

/* ---------- data ---------- */
$editing = null;
if ($action === 'edit' && $id) {
    $editing = db_one('SELECT * FROM news WHERE id = ?', [$id]);
}
$rows = db_all('SELECT * FROM news ORDER BY published_at DESC, id DESC');

$admin_title = 'News';
$admin_sub   = 'Publish announcements, results and campus updates.';
require __DIR__ . '/includes/header.php';
?>

<?php if ($action === 'new' || $editing): $n = $editing ?: []; ?>
  <section class="panel">
    <header class="panel-head">
      <h2><?= $editing ? 'Edit news post' : 'New news post' ?></h2>
      <a class="btn btn--outline btn--sm" href="news.php">Back to list</a>
    </header>
    <form method="post" enctype="multipart/form-data" action="news.php">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) ($n['id'] ?? 0) ?>">
      <input type="hidden" name="current_image" value="<?= e($n['image'] ?? '') ?>">
      <div class="grid-form">
        <div class="field">
          <label for="title">Title *</label>
          <input id="title" name="title" type="text" required value="<?= e($n['title'] ?? '') ?>">
        </div>
        <div class="field">
          <label for="category">Category</label>
          <select id="category" name="category">
            <?php foreach (['Notice', 'Admission', 'Examination', 'Result', 'Events', 'Achievement', 'Facilities', 'Sports'] as $c): ?>
              <option<?= ($n['category'] ?? '') === $c ? ' selected' : '' ?>><?= e($c) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="published_at">Publish date</label>
          <input id="published_at" name="published_at" type="date" value="<?= e($n['published_at'] ?? date('Y-m-d')) ?>">
        </div>
        <div class="field">
          <label for="status">Status</label>
          <select id="status" name="status">
            <option value="published"<?= ($n['status'] ?? '') === 'published' ? ' selected' : '' ?>>Published</option>
            <option value="draft"<?= ($n['status'] ?? '') === 'draft' ? ' selected' : '' ?>>Draft</option>
          </select>
        </div>
      </div>
      <div class="field">
        <label for="excerpt">Short summary</label>
        <textarea id="excerpt" name="excerpt" rows="2" maxlength="300"><?= e($n['excerpt'] ?? '') ?></textarea>
      </div>
      <div class="field">
        <label for="body">Full text *</label>
        <textarea id="body" name="body" rows="9" required><?= e($n['body'] ?? '') ?></textarea>
      </div>
      <div class="field">
        <label for="image">Featured image (JPG/PNG/WebP, max 3 MB)</label>
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
        <?php if (!empty($n['image'])): ?>
          <p class="hint">Current: <img src="../<?= e($n['image']) ?>" alt="" class="thumb"></p>
        <?php endif; ?>
      </div>
      <button class="btn btn--primary" type="submit"><?= $editing ? 'Save changes' : 'Publish post' ?></button>
    </form>
  </section>
<?php endif; ?>

<section class="panel">
  <header class="panel-head">
    <h2>All news (<?= count($rows) ?>)</h2>
    <a class="btn btn--primary btn--sm" href="news.php?action=new"><?= icon('plus') ?> New post</a>
  </header>
  <?php if (!$rows): ?>
    <p class="empty">No news posts yet. Use “New post” to publish the first update.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Title</th><th>Category</th><th>Date</th><th>Status</th><th class="right">Actions</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><strong><?= e($r['title']) ?></strong><br><small>/news-single.php?slug=<?= e($r['slug']) ?></small></td>
              <td><?= e($r['category']) ?></td>
              <td style="white-space:nowrap"><?= e(nice_date($r['published_at'], 'j M Y')) ?></td>
              <td><span class="badge <?= $r['status'] === 'published' ? 'badge--green' : 'badge--saffron' ?>"><?= e($r['status']) ?></span></td>
              <td class="right">
                <a class="btn btn--outline btn--sm" href="news.php?action=edit&id=<?= (int) $r['id'] ?>"><?= icon('edit') ?> Edit</a>
                <form method="post" action="news.php" style="display:inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="do" value="delete">
                  <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                  <button class="btn btn--danger btn--sm" type="submit" data-confirm="Delete this news post?"><?= icon('trash') ?> Delete</button>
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

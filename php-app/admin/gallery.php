<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_ok($_POST['csrf'] ?? null)) {
        flash('err', 'Session expired. Please try again.');
        redirect('gallery.php');
    }

    if (($_POST['do'] ?? '') === 'delete') {
        $row = db_one('SELECT image FROM gallery WHERE id = ?', [(int) ($_POST['id'] ?? 0)]);
        if ($row && strpos((string) $row['image'], 'assets/uploads/') === 0) {
            delete_upload($row['image']);
        }
        db_exec('DELETE FROM gallery WHERE id = ?', [(int) ($_POST['id'] ?? 0)]);
        flash('ok', 'Photo removed.');
        redirect('gallery.php');
    }

    $caption = trim((string) ($_POST['title'] ?? 'School photograph'));
    $err = null;
    $path = upload_image($_FILES['image'] ?? [], $err);

    if ($err) {
        flash('err', $err);
    } elseif ($path === null) {
        flash('err', 'Please choose an image to upload.');
    } else {
        db_exec('INSERT INTO gallery (title, image, sort_order, is_active) VALUES (?, ?, 0, 1)', [$caption, $path]);
        flash('ok', 'Photo uploaded to the gallery.');
    }
    redirect('gallery.php');
}

$rows = db_all('SELECT * FROM gallery ORDER BY sort_order ASC, id DESC');

$admin_title = 'Gallery';
$admin_sub   = 'Upload and caption photographs shown on the public gallery.';
require __DIR__ . '/includes/header.php';
?>
<section class="panel">
  <header class="panel-head"><h2>Upload a photo</h2></header>
  <form method="post" enctype="multipart/form-data" action="gallery.php">
    <?= csrf_field() ?>
    <div class="grid-form">
      <div class="field">
        <label for="title">Caption</label>
        <input id="title" name="title" type="text" placeholder="Smart classroom session, Class IX">
      </div>
      <div class="field">
        <label for="image">Image file *</label>
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" required>
      </div>
    </div>
    <p class="hint">JPG, PNG or WebP · maximum 3 MB per image. Images are stored in <code>assets/uploads/</code>.</p>
    <button class="btn btn--primary" type="submit"><?= icon('plus') ?> Upload photo</button>
  </form>
</section>

<section class="panel">
  <header class="panel-head"><h2>Gallery (<?= count($rows) ?> photos)</h2></header>
  <?php if (!$rows): ?>
    <p class="empty">No photos uploaded yet.</p>
  <?php else: ?>
    <div class="photo-grid">
      <?php foreach ($rows as $r): ?>
        <figure class="photo">
          <img src="../<?= e($r['image']) ?>" alt="<?= e($r['title']) ?>">
          <figcaption><?= e($r['title']) ?></figcaption>
          <form method="post" action="gallery.php">
            <?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
            <button class="btn btn--danger btn--sm" type="submit" data-confirm="Delete this photo?"><?= icon('trash') ?> Remove</button>
          </form>
        </figure>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

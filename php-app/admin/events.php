<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

$action = $_GET['action'] ?? 'list';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_ok($_POST['csrf'] ?? null)) {
        flash('err', 'Session expired. Please try again.');
        redirect('events.php');
    }

    if (($_POST['do'] ?? '') === 'delete') {
        db_exec('DELETE FROM events WHERE id = ?', [(int) ($_POST['id'] ?? 0)]);
        flash('ok', 'Event deleted.');
        redirect('events.php');
    }

    $id    = (int) ($_POST['id'] ?? 0);
    $data  = [
        trim((string) ($_POST['title'] ?? '')),
        trim((string) ($_POST['event_date'] ?? date('Y-m-d'))),
        trim((string) ($_POST['event_time'] ?? '')),
        trim((string) ($_POST['venue'] ?? '')),
        trim((string) ($_POST['description'] ?? '')),
        isset($_POST['is_active']) ? 1 : 0,
    ];

    if ($data[0] === '') {
        flash('err', 'Event title is required.');
        redirect('events.php');
    }

    if ($id) {
        db_exec('UPDATE events SET title=?, event_date=?, event_time=?, venue=?, description=?, is_active=? WHERE id=?',
            array_merge($data, [$id]));
        flash('ok', 'Event updated.');
    } else {
        db_exec('INSERT INTO events (title, event_date, event_time, venue, description, is_active) VALUES (?,?,?,?,?,?)', $data);
        flash('ok', 'Event added to the calendar.');
    }
    redirect('events.php');
}

$editing = null;
if ($action === 'edit' && !empty($_GET['id'])) {
    $editing = db_one('SELECT * FROM events WHERE id = ?', [(int) $_GET['id']]);
}
$rows = db_all('SELECT * FROM events ORDER BY event_date ASC');

$admin_title = 'Events';
$admin_sub   = 'Programmes shown on the events page and the home page calendar.';
require __DIR__ . '/includes/header.php';
?>
<div class="admin-cols">
  <section class="panel">
    <header class="panel-head"><h2><?= $editing ? 'Edit event' : 'Add event' ?></h2></header>
    <form method="post" action="events.php">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">
      <div class="field">
        <label for="title">Event title *</label>
        <input id="title" name="title" type="text" required value="<?= e($editing['title'] ?? '') ?>">
      </div>
      <div class="grid-form">
        <div class="field">
          <label for="event_date">Date</label>
          <input id="event_date" name="event_date" type="date" value="<?= e($editing['event_date'] ?? date('Y-m-d')) ?>">
        </div>
        <div class="field">
          <label for="event_time">Time</label>
          <input id="event_time" name="event_time" type="text" placeholder="9:00 AM onwards" value="<?= e($editing['event_time'] ?? '') ?>">
        </div>
      </div>
      <div class="field">
        <label for="venue">Venue</label>
        <input id="venue" name="venue" type="text" placeholder="School Playground" value="<?= e($editing['venue'] ?? '') ?>">
      </div>
      <div class="field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= e($editing['description'] ?? '') ?></textarea>
      </div>
      <label class="check"><input type="checkbox" name="is_active" value="1"<?= ($editing['is_active'] ?? 1) ? ' checked' : '' ?>> Show on the website</label>
      <button class="btn btn--primary" type="submit"><?= $editing ? 'Save event' : 'Add event' ?></button>
      <?php if ($editing): ?><a class="btn btn--outline" href="events.php">Cancel</a><?php endif; ?>
    </form>
  </section>

  <section class="panel">
    <header class="panel-head"><h2>All events (<?= count($rows) ?>)</h2></header>
    <?php if (!$rows): ?>
      <p class="empty">No events yet.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Event</th><th>Date</th><th>Venue</th><th class="right">Actions</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><strong><?= e($r['title']) ?></strong><?= (int) $r['is_active'] ? '' : ' <span class="badge badge--saffron">hidden</span>' ?></td>
                <td style="white-space:nowrap"><?= e(nice_date($r['event_date'], 'j M Y')) ?></td>
                <td><?= e($r['venue']) ?></td>
                <td class="right">
                  <a class="btn btn--outline btn--sm" href="events.php?action=edit&id=<?= (int) $r['id'] ?>"><?= icon('edit') ?></a>
                  <form method="post" action="events.php" style="display:inline">
                    <?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                    <button class="btn btn--danger btn--sm" type="submit" data-confirm="Delete this event?"><?= icon('trash') ?></button>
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

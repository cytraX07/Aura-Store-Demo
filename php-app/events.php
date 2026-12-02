<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Events | ' . SITE_SHORT;
$page_desc  = 'Upcoming sports meet, annual function, science exhibition and the school calendar.';
$active     = 'events.php';
$events     = get_events(12);

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="index.php">Home</a><span></span><a href="events.php">Events</a></nav>
    <h1>Events &amp; calendar</h1>
    <p>Sports meets, cultural evenings, exhibitions and national days observed through the year.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head reveal"><span class="eyebrow">Coming up</span><h2>Upcoming programmes</h2></div>
    <div class="grid" style="gap:16px">
      <?php foreach ($events as $ev): ?>
        <article class="event-item reveal">
          <div class="event-date"><b><?= e(day_num($ev['event_date'])) ?></b><span><?= e(month_short($ev['event_date'])) ?></span></div>
          <div>
            <h3><?= e($ev['title']) ?></h3>
            <p><?= e($ev['description']) ?></p>
            <div class="event-meta">
              <span><?= icon('clock') ?> <?= e($ev['event_time']) ?></span>
              <span><?= icon('pin') ?> <?= e($ev['venue']) ?></span>
            </div>
          </div>
          <a class="btn btn--outline btn--sm" href="contact.php">Enquire</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    <div class="section-head reveal"><span class="eyebrow">Annual plan</span><h2>School calendar 2026–27</h2></div>
    <div class="table-wrap reveal">
      <table>
        <thead><tr><th>Month</th><th>Programme</th><th>Classes involved</th></tr></thead>
        <tbody>
          <tr><td>December 2026</td><td>Annual Sports Meet; Annual Function</td><td>All classes</td></tr>
          <tr><td>January 2027</td><td>Republic Day celebration; pre-board examinations</td><td>All classes / X &amp; XII</td></tr>
          <tr><td>February 2027</td><td>Science exhibition; career guidance workshop</td><td>VIII – XII</td></tr>
          <tr><td>March 2027</td><td>UBSE board examinations begin</td><td>X &amp; XII</td></tr>
          <tr><td>April 2027</td><td>Result declaration and prize distribution</td><td>All classes</td></tr>
          <tr><td>June 2027</td><td>Yoga Day; Van Mahotsav plantation drive</td><td>All classes</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

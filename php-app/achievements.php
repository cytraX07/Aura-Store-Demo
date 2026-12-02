<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Achievements | ' . SITE_SHORT;
$page_desc  = 'Board results, sports titles and recognitions earned by students of the school.';
$active     = 'achievements.php';
$achievements = get_achievements(20);

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="index.php">Home</a><span></span><a href="achievements.php">Achievements</a></nav>
    <h1>Achievements</h1>
    <p>Results, sport and recognition earned by our students and teachers.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head reveal"><span class="eyebrow">Recognition</span><h2>Highlights across the years</h2></div>
    <div class="grid grid--2">
      <?php foreach ($achievements as $a): ?>
        <article class="card ach-card reveal">
          <div class="trophy-row"><?= icon('award') ?> <?= e($a['year']) ?></div>
          <h3><?= e($a['title']) ?></h3>
          <p><?= e($a['description']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    <div class="section-head reveal"><span class="eyebrow">Board results</span><h2>UBSE results at a glance</h2></div>
    <div class="table-wrap reveal">
      <table>
        <thead><tr><th>Session</th><th>Class X pass %</th><th>Class XII pass %</th><th>Students above 90%</th></tr></thead>
        <tbody>
          <tr><td>2025–26</td><td>98%</td><td>97%</td><td>14</td></tr>
          <tr><td>2024–25</td><td>95%</td><td>94%</td><td>11</td></tr>
          <tr><td>2023–24</td><td>92%</td><td>93%</td><td>9</td></tr>
          <tr><td>2022–23</td><td>90%</td><td>91%</td><td>7</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Facilities | ' . SITE_SHORT;
$page_desc  = 'Smart classrooms, science laboratories, ICT lab, library, sports ground, safe drinking water and other campus facilities.';
$active     = 'facilities.php';
$facilities = get_facilities();

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="index.php">Home</a><span></span><a href="facilities.php">Facilities</a></nav>
    <h1>Facilities &amp; campus</h1>
    <p>Smart classrooms, laboratories, a library, safe water and a playground — maintained under the PM SHRI improvement plan.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head reveal"><span class="eyebrow">Infrastructure</span><h2>What the campus offers</h2></div>
    <div class="grid grid--3">
      <?php foreach ($facilities as $f): ?>
        <article class="card icon-card reveal">
          <span class="icon-badge"><?= icon($f['icon'] ?: 'monitor') ?></span>
          <h3><?= e($f['title']) ?></h3>
          <p><?= e($f['description']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container split">
    <div class="split-media reveal"><img src="assets/img/smart-class.jpg" alt="Interactive panel in a smart classroom" loading="lazy"></div>
    <div class="reveal">
      <span class="eyebrow">PM SHRI upgrade</span>
      <h2>Digital learning, done properly</h2>
      <p>The PM SHRI scheme funds more than hardware. Every interactive panel comes with a content library mapped to the Uttarakhand Board syllabus, and teachers were trained on lesson planning with digital resources.</p>
      <ul class="check-list">
        <li><?= icon('check') ?><span>Six interactive flat panels across the academic block</span></li>
        <li><?= icon('check') ?><span>Twenty-four working computer stations in the ICT lab</span></li>
        <li><?= icon('check') ?><span>Broadband connectivity with a filtered, supervised network</span></li>
        <li><?= icon('check') ?><span>Digital attendance and a school management information system</span></li>
      </ul>
      <a class="btn btn--navy" href="contact.php">Plan a campus visit <?= icon('arrow') ?></a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

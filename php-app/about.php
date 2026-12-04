<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'About Us | ' . SITE_SHORT;
$page_desc  = 'History, vision, mission, faculty and school profile of the PM SHRI Government Inter College, Guptakashi.';
$active     = 'about.php';

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="index.php">Home</a><span></span><a href="about.php">About Us</a></nav>
    <h1>About the school</h1>
    <p>Six decades of schooling in the Kedarnath valley — now a PM SHRI institution.</p>
  </div>
</section>

<section class="section">
  <div class="container split">
    <div class="reveal">
      <span class="eyebrow">Our story</span>
      <h2>A government school with a modern learning culture</h2>
      <p>PM SHRI Atal Utkrisht Government Inter College, Guptakashi began as a small higher secondary school for the children of the Kedarnath valley. Over the decades it has grown into a full inter college with science and arts streams, serving more than 640 students from neighbouring villages.</p>
      <p>Under the PM SHRI (PM Schools for Rising India) scheme, the campus has been strengthened with smart classrooms, an upgraded ICT laboratory, better sanitation and a renewed focus on activity-based learning. The school remains an inclusive, fee-free government institution.</p>
      <div class="grid grid--2" style="gap:16px;margin-top:24px">
        <div class="card"><h3><?= icon('target', 'icon-inline') ?> Our vision</h3><p>To give every child of this valley the confidence, knowledge and skills to shape their own future — without having to leave home for a decent school.</p></div>
        <div class="card"><h3><?= icon('heart', 'icon-inline') ?> Our mission</h3><p>Strong classroom teaching, digital resources, sport and culture, and a safe, caring campus where no child is left behind.</p></div>
      </div>
    </div>
    <div class="split-media reveal">
      <img src="assets/img/activity.jpg" alt="Students playing kabaddi on the school playground" loading="lazy">
      <div class="float-card"><b>30+</b><span>villages served by the school bus route</span></div>
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    <div class="section-head reveal"><span class="eyebrow">At a glance</span><h2>School profile</h2></div>
    <div class="table-wrap reveal">
      <table>
        <tbody>
          <tr><th scope="row">Name of institution</th><td><?= e(SITE_NAME) ?> (पी.एम. श्री अटल उत्कृष्ट राजकीय इंटर कॉलेज)</td></tr>
          <tr><th scope="row">Scheme</th><td>A PM SHRI (PM Schools for Rising India) institution</td></tr>
          <tr><th scope="row">Established</th><td>1962</td></tr>
          <tr><th scope="row">Board</th><td>Uttarakhand Board of School Education (UBSE), Ramnagar</td></tr>
          <tr><th scope="row">Classes</th><td>Class VI to XII — Science &amp; Arts streams</td></tr>
          <tr><th scope="row">Medium of instruction</th><td>Hindi and English</td></tr>
          <tr><th scope="row">Location</th><td><?= e(setting('address', 'Guptakashi, Rudraprayag, Uttarakhand — 246439')) ?></td></tr>
          <tr><th scope="row">School hours</th><td><?= e(setting('hours', 'Monday – Saturday, 8:00 AM – 2:30 PM')) ?></td></tr>
          <tr><th scope="row">Student strength</th><td>640+ students, 28 teaching faculty members</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid grid--2" style="gap:34px;align-items:start">
      <div class="card reveal" style="padding:34px">
        <div class="trophy-row"><?= icon('quote') ?> Principal's message</div>
        <p style="margin-top:14px">“Our students come from villages where the nearest city is hours away. That is exactly why this school has to be excellent — not as a favour, but as a standard. PM SHRI has given us the classrooms and tools; our teachers bring the discipline and care.”</p>
        <p class="mb-0"><strong>Dr. R. S. Negi</strong><br><span style="color:var(--muted)">Principal, PM SHRI GIC Guptakashi</span></p>
      </div>
      <div class="reveal">
        <div class="section-head"><span class="eyebrow">Our values</span><h2>What we stand for</h2></div>
        <ul class="check-list">
          <li><?= icon('check') ?><span><strong>Equity</strong> — a free, inclusive education for every child of the valley, regardless of background.</span></li>
          <li><?= icon('check') ?><span><strong>Curiosity</strong> — laboratories, library periods and projects that reward asking questions.</span></li>
          <li><?= icon('check') ?><span><strong>Discipline</strong> — punctuality, uniform, and respect for teachers and classmates.</span></li>
          <li><?= icon('check') ?><span><strong>Service</strong> — eco-club, scout and guide activities and community clean-up drives.</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    <div class="section-head center reveal"><span class="eyebrow">Our people</span><h2>Leadership &amp; faculty</h2><p class="lead">A team of 28 teachers across science, mathematics, languages and social science.</p></div>
    <div class="grid grid--4">
      <?php
      $faculty = [
          ['Dr. R. S. Negi', 'Principal', 'Physics'],
          ['Smt. Meena Rawat', 'Vice Principal', 'Hindi'],
          ['Shri D. C. Semwal', 'PGT', 'Mathematics'],
          ['Smt. Kavita Bisht', 'PGT', 'Biology'],
      ];
      foreach ($faculty as $f): ?>
        <article class="card text-center reveal">
          <div class="brand-emblem" style="margin:0 auto 14px"><?= e(strtoupper(substr($f[0], -2))) ?></div>
          <h3 style="font-size:1rem"><?= e($f[0]) ?></h3>
          <p class="mb-0" style="font-size:.86rem;color:var(--muted)"><?= e($f[1]) ?> · <?= e($f[2]) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta-band">
  <div class="container">
    <div><h2>Admissions open for session 2026–27</h2><p>Class VI entry forms are available at the school office and on this website. Last date: 20 December 2026.</p></div>
    <div style="display:flex;gap:12px;flex-wrap:wrap">
      <a class="btn btn--primary" href="admissions.php">Admission details <?= icon('arrow') ?></a>
      <a class="btn btn--ghost" href="contact.php">Talk to the office</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Academics | ' . SITE_SHORT;
$page_desc  = 'Classes VI to XII under the Uttarakhand Board — subject matrix, assessment pattern and learning support.';
$active     = 'academics.php';

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="index.php">Home</a><span></span><a href="academics.php">Academics</a></nav>
    <h1>Academics</h1>
    <p>UBSE syllabus, activity-based learning and continuous assessment from Class VI to XII.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head reveal"><span class="eyebrow">Programme structure</span><h2>Three stages, one curriculum</h2></div>
    <div class="grid grid--3">
      <article class="card reveal">
        <span class="badge">Classes VI – VIII</span>
        <h3 style="margin-top:12px">Middle school</h3>
        <p>A broad foundation across languages, mathematics, science, social science, art and physical education, with weekly library and computer periods.</p>
        <p class="mb-0"><strong>Assessment:</strong> term exams plus project and activity marks.</p>
      </article>
      <article class="card reveal">
        <span class="badge badge--saffron">Classes IX – X</span>
        <h3 style="margin-top:12px">Secondary</h3>
        <p>Board-oriented preparation in Hindi, English, mathematics, science and social science, with practical work in the science laboratories.</p>
        <p class="mb-0"><strong>Assessment:</strong> half-yearly, pre-board and UBSE board examination.</p>
      </article>
      <article class="card reveal">
        <span class="badge badge--green">Classes XI – XII</span>
        <h3 style="margin-top:12px">Senior secondary</h3>
        <p>Science stream (physics, chemistry, biology, mathematics) and arts stream (history, political science, geography, Hindi, English).</p>
        <p class="mb-0"><strong>Assessment:</strong> unit tests, half-yearly, practicals and UBSE board examination.</p>
      </article>
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    <div class="section-head reveal"><span class="eyebrow">Subjects offered</span><h2>Subject matrix</h2></div>
    <div class="table-wrap reveal">
      <table>
        <thead><tr><th>Stage</th><th>Core subjects</th><th>Practicals / activity</th></tr></thead>
        <tbody>
          <tr><td>VI – VIII</td><td>Hindi, English, Mathematics, Science, Social Science</td><td>Computer literacy, art, work education, physical education</td></tr>
          <tr><td>IX – X</td><td>Hindi, English, Mathematics, Science, Social Science</td><td>Science practicals, IT (NSQF), health &amp; physical education</td></tr>
          <tr><td>XI – XII (Science)</td><td>Physics, Chemistry, Biology / Mathematics, English, Hindi</td><td>Laboratory practicals in all three sciences</td></tr>
          <tr><td>XI – XII (Arts)</td><td>History, Political Science, Geography, Hindi, English</td><td>Map work, field survey, project file</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="section">
  <div class="container grid grid--2" style="gap:34px">
    <div class="reveal">
      <div class="section-head"><span class="eyebrow">Examinations</span><h2>How students are assessed</h2></div>
      <p>Assessment is continuous. Teachers record weekly class work and maintain a progress register that parents can review at the monthly parent-teacher meeting.</p>
      <ul class="check-list">
        <li><?= icon('check') ?><span><strong>Unit tests</strong> — every six weeks, 20 marks each.</span></li>
        <li><?= icon('check') ?><span><strong>Half-yearly examination</strong> — September, full syllabus of the term.</span></li>
        <li><?= icon('check') ?><span><strong>Pre-board</strong> — December, for Classes X and XII.</span></li>
        <li><?= icon('check') ?><span><strong>Board examination</strong> — February–March, conducted by UBSE.</span></li>
      </ul>
    </div>
    <div class="reveal">
      <div class="section-head"><span class="eyebrow">Support</span><h2>Learning support &amp; remediation</h2></div>
      <ul class="check-list">
        <li><?= icon('check') ?><span><strong>Remedial classes</strong> for students who need extra help in mathematics and science.</span></li>
        <li><?= icon('check') ?><span><strong>Doubt-clearing sessions</strong> after school hours for board classes.</span></li>
        <li><?= icon('check') ?><span><strong>Career guidance</strong> workshops on competitive examinations and scholarships.</span></li>
        <li><?= icon('check') ?><span><strong>Peer mentoring</strong> pairing senior students with juniors in the library programme.</span></li>
      </ul>
      <a class="btn btn--outline" href="admissions.php#downloads">Download syllabus <?= icon('download') ?></a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

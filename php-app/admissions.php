<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Admissions 2026-27 | ' . SITE_SHORT;
$page_desc  = 'Admission process, required documents, fee structure, downloadable forms and FAQs for session 2026-27.';
$active     = 'admissions.php';
$downloads  = get_downloads();

$docs = [
    'Birth certificate (municipal or panchayat record)',
    'Transfer certificate from the previous school',
    'Report card of the last class passed',
    'Aadhaar card copy of the student and one guardian',
    'Caste and income certificates, if applicable',
    'Two recent passport-size photographs',
    'Bank passbook copy for scholarship / DBT linkage',
];
$steps = [
    ['01', 'Collect or download the form', 'Forms are available at the school office from 9:00 AM to 1:00 PM, or download the PDF from this website.'],
    ['02', 'Submit documents', 'Attach the birth certificate, transfer certificate, previous report card, Aadhaar copy and two photographs.'],
    ['03', 'Verification & interaction', 'The office verifies documents and schedules a short interaction with the child and guardian.'],
    ['04', 'Confirmation of seat', 'Selected candidates are informed by SMS and the list is displayed on the school notice board.'],
];
$faqs = [
    ['Who can apply for Class VI?', 'Any student who has completed Class V from a recognised school and resides in the Guptakashi block or nearby pattis. There is no entrance test for Class VI.'],
    ['Is there any tuition fee?', 'No. As a government institution the school charges no tuition or admission fee. Only UBSE examination fees for board classes and optional transport charges apply.'],
    ['Can students from other districts apply?', 'Yes, subject to seat availability and submission of a transfer certificate from the previous school.'],
    ['How will we know if the seat is confirmed?', 'The selection list is displayed on the school notice board and communicated by SMS to the guardian’s registered mobile number.'],
    ['Is the school bus available for nearby villages?', 'The bus covers the main route along the Guptakashi–Ukhimath road. Contact the office for the current stop list and monthly charge.'],
];

require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="index.php">Home</a><span></span><a href="admissions.php">Admissions</a></nav>
    <h1>Admissions 2026–27</h1>
    <p>Admission to Class VI is open. Forms are available at the school office and on this page.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="alert alert--ok reveal"><?= icon('calendar') ?> <strong>Admission open:</strong> Class VI (session 2026–27). Last date for submission — 20 December 2026. For Classes VII to XII, seats are offered against vacancies.</div>
    <div class="section-head reveal"><span class="eyebrow">Process</span><h2>Four simple steps</h2></div>
    <div class="steps">
      <?php foreach ($steps as $s): ?>
        <div class="step reveal">
          <b class="step-no"><?= e($s[0]) ?></b>
          <div><h3><?= e($s[1]) ?></h3><p><?= e($s[2]) ?></p></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container grid grid--2" style="gap:34px;align-items:start">
    <div class="reveal">
      <div class="section-head"><span class="eyebrow">Checklist</span><h2>Documents required</h2></div>
      <ul class="check-list">
        <?php foreach ($docs as $d): ?>
          <li><?= icon('check') ?><span><?= e($d) ?></span></li>
        <?php endforeach; ?>
      </ul>
      <p class="note">Carry original documents for verification. The school retains photocopies only.</p>
    </div>
    <div class="reveal">
      <div class="section-head"><span class="eyebrow">Fees</span><h2>No tuition fee</h2></div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Particulars</th><th>Amount</th></tr></thead>
          <tbody>
            <tr><td>Tuition fee (Classes VI – XII)</td><td>Nil — government school</td></tr>
            <tr><td>Admission / registration</td><td>Nil</td></tr>
            <tr><td>Examination fee (board classes)</td><td>As prescribed by UBSE</td></tr>
            <tr><td>Optional transport (school bus)</td><td>Nominal monthly charge</td></tr>
            <tr><td>Uniform, books, stationery</td><td>Purchased by the parent</td></tr>
          </tbody>
        </table>
      </div>
      <p style="margin-top:14px;font-size:.9rem;color:var(--muted)">Scholarships and DBT benefits for SC/ST/OBC and eligible girl students are processed through the school office.</p>
    </div>
  </div>
</section>

<section class="section" id="downloads">
  <div class="container">
    <div class="section-head reveal"><span class="eyebrow">Downloads</span><h2>Forms &amp; documents</h2><p class="lead">Downloadable files are also available at the school office.</p></div>
    <div class="grid grid--2">
      <?php foreach ($downloads as $d): ?>
        <article class="card reveal" style="display:flex;align-items:center;gap:16px">
          <span class="icon-badge" style="margin:0"><?= icon('download') ?></span>
          <div style="flex:1">
            <h3 style="font-size:.98rem;margin-bottom:2px"><?= e($d['title']) ?></h3>
            <p class="mb-0" style="font-size:.8rem;color:var(--muted)"><?= e($d['filetype']) ?> · <?= e($d['filesize']) ?></p>
          </div>
          <a class="btn btn--outline btn--sm" href="<?= e($d['filepath']) ?>" download>Download</a>
        </article>
      <?php endforeach; ?>
    </div>
    <p class="note" style="margin-top:20px">Files are served from <code>assets/downloads/</code> and managed from the admin panel.</p>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    <div class="section-head reveal"><span class="eyebrow">Questions</span><h2>Admission FAQs</h2></div>
    <div style="max-width:860px">
      <?php foreach ($faqs as $f): ?>
        <details class="faq"><summary><?= e($f[0]) ?></summary><p><?= e($f[1]) ?></p></details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

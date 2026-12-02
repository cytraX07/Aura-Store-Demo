<?php
/**
 * Contact page — handles the enquiry form (PRG pattern, CSRF protected).
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Contact Us | ' . SITE_SHORT;
$page_desc  = 'Address, telephone, email, office hours, map and enquiry form of the school at Guptakashi.';
$active     = 'contact.php';

$errors = [];
$old    = ['name' => '', 'phone' => '', 'email' => '', 'subject' => '', 'message' => ''];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $old = [
        'name'    => trim((string) ($_POST['name'] ?? '')),
        'phone'   => trim((string) ($_POST['phone'] ?? '')),
        'email'   => trim((string) ($_POST['email'] ?? '')),
        'subject' => trim((string) ($_POST['subject'] ?? '')),
        'message' => trim((string) ($_POST['message'] ?? '')),
    ];

    if (!csrf_ok($_POST['csrf'] ?? null)) {
        $errors[] = 'Your session expired. Please submit the form again.';
    }
    if (mb_strlen($old['name']) < 3) {
        $errors[] = 'Please enter your full name.';
    }
    if (!preg_match('/^[0-9+\-\s]{10,15}$/', $old['phone'])) {
        $errors[] = 'Please enter a valid mobile number.';
    }
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($old['subject'] === '') {
        $errors[] = 'Please choose a subject.';
    }
    if (mb_strlen($old['message']) < 10) {
        $errors[] = 'Please write a message of at least 10 characters.';
    }

    if (!$errors) {
        $saved = db_exec(
            'INSERT INTO messages (name, phone, email, subject, message, is_read, created_at)
             VALUES (?, ?, ?, ?, ?, 0, NOW())',
            [$old['name'], $old['phone'], $old['email'], $old['subject'], $old['message']]
        );

        if ($saved) {
            flash('ok', 'Thank you, ' . $old['name'] . '. Your enquiry has been sent to the school office. We reply within two working days.');
            redirect('contact.php#form');
        }
        $errors[] = 'Your message could not be saved right now. Please call the office instead.';
    }
}

$flash = take_flash();
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="index.php">Home</a><span></span><a href="contact.php">Contact</a></nav>
    <h1>Contact the school</h1>
    <p>Visit us at Guptakashi, call the office, or send an enquiry from this page.</p>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">
    <div>
      <span class="eyebrow">School office</span>
      <h2>We are here to help</h2>
      <p class="lead" style="margin-bottom:26px">For admission queries, transfer certificates, documents or any other request, reach the office during working hours.</p>
      <ul class="info-list">
        <li><span class="ico"><?= icon('pin') ?></span><div><b>Address</b><span><?= e(setting('address', 'Guptakashi, Rudraprayag, Uttarakhand — 246439')) ?></span></div></li>
        <li><span class="ico"><?= icon('phone') ?></span><div><b>Telephone</b><a href="tel:<?= e(str_replace(' ', '', setting('phone', '+91 1364 234 567'))) ?>"><?= e(setting('phone', '+91 1364 234 567')) ?></a></div></li>
        <li><span class="ico"><?= icon('mail') ?></span><div><b>Email</b><a href="mailto:<?= e(setting('email', 'office@pmshriguptakashi.edu.in')) ?>"><?= e(setting('email', 'office@pmshriguptakashi.edu.in')) ?></a></div></li>
        <li><span class="ico"><?= icon('clock') ?></span><div><b>Office hours</b><span><?= e(setting('hours', 'Monday – Saturday, 8:00 AM – 2:30 PM')) ?></span></div></li>
      </ul>
      <div class="map-embed">
        <iframe title="School location on Google Maps" src="https://www.google.com/maps?q=Guptakashi,+Rudraprayag,+Uttarakhand+246439&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>

    <div class="form-card reveal" id="form">
      <h2 style="font-size:1.35rem">Send an enquiry</h2>
      <p style="font-size:.9rem;color:var(--muted)">All fields marked * are required. The office replies within two working days.</p>

      <?php foreach ($flash as $f): ?>
        <div class="alert <?= $f['type'] === 'ok' ? 'alert--ok' : 'alert--err' ?>"><?= e($f['message']) ?></div>
      <?php endforeach; ?>
      <?php foreach ($errors as $err): ?>
        <div class="alert alert--err"><?= e($err) ?></div>
      <?php endforeach; ?>

      <form method="post" action="contact.php" novalidate>
        <?= csrf_field() ?>
        <div class="field-row">
          <div class="field">
            <label for="name">Full name *</label>
            <input id="name" name="name" type="text" required autocomplete="name" placeholder="Your name" value="<?= e($old['name']) ?>">
          </div>
          <div class="field">
            <label for="phone">Mobile number *</label>
            <input id="phone" name="phone" type="tel" required autocomplete="tel" placeholder="10-digit mobile" value="<?= e($old['phone']) ?>">
          </div>
        </div>
        <div class="field">
          <label for="email">Email address</label>
          <input id="email" name="email" type="email" autocomplete="email" placeholder="you@example.com" value="<?= e($old['email']) ?>">
        </div>
        <div class="field">
          <label for="subject">Subject *</label>
          <select id="subject" name="subject" required>
            <option value="">Select a subject</option>
            <?php foreach (['Admission enquiry', 'Transfer certificate', 'Documents / certificates', 'Transport & bus route', 'Scholarship', 'Other'] as $s): ?>
              <option<?= $old['subject'] === $s ? ' selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="message">Message *</label>
          <textarea id="message" name="message" required placeholder="Write your message here…"><?= e($old['message']) ?></textarea>
        </div>
        <button class="btn btn--primary" type="submit">Send enquiry <?= icon('arrow') ?></button>
        <p class="form-note">Your details are stored in the school database and are visible only to authorised office staff.</p>
      </form>
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    <div class="section-head reveal"><span class="eyebrow">Departments</span><h2>Who to contact</h2></div>
    <div class="table-wrap reveal">
      <table>
        <thead><tr><th>Purpose</th><th>Contact person</th><th>When</th></tr></thead>
        <tbody>
          <tr><td>Admission &amp; registration</td><td>Head clerk, front office</td><td>9:00 AM – 1:00 PM</td></tr>
          <tr><td>Academic records / certificates</td><td>Office superintendent</td><td>10:00 AM – 1:00 PM</td></tr>
          <tr><td>Fees, scholarship &amp; DBT</td><td>Accounts assistant</td><td>10:00 AM – 1:00 PM</td></tr>
          <tr><td>Grievance &amp; counselling</td><td>Vice Principal</td><td>11:00 AM – 1:00 PM</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
/**
 * Home page.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = SITE_SHORT . ' | Official website';
$page_desc  = 'Official website of ' . SITE_NAME . ', Guptakashi, Uttarakhand — admissions, facilities, academics, news, events and contact information.';
$active     = 'index.php';

$facilities   = get_facilities();
$news         = get_news(3);
$events       = get_events(3);
$achievements = get_achievements(3);
$gallery      = get_gallery(3);

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="hero-bg"><img src="assets/img/hero-campus.jpg" alt="The main academic block of the school with the Himalayan range behind it"></div>
  <div class="container">
    <div class="hero-inner">
      <span class="kicker"><i>PM SHRI</i> Uttarakhand · Rudraprayag</span>
      <h1>
        <em>पी.एम. श्री अटल उत्कृष्ट राजकीय इंटर कॉलेज</em>
        PM SHRI Atal Utkrisht Government Inter College, Guptakashi
      </h1>
      <p>A government inter college in the Kedarnath valley where students from Class VI to XII learn in smart classrooms, science laboratories and a campus that sits beneath the Garhwal Himalaya.</p>
      <div class="hero-actions">
        <a class="btn btn--primary" href="admissions.php">Apply for admission <?= icon('arrow') ?></a>
        <a class="btn btn--ghost" href="about.php">Discover the school</a>
      </div>
      <div class="hero-facts">
        <div><b>1962</b><span>Established</span></div>
        <div><b>VI – XII</b><span>Classes taught</span></div>
        <div><b>UBSE</b><span>Board affiliated</span></div>
      </div>
    </div>
  </div>
</section>

<div class="container stat-strip">
  <div class="stat-grid reveal">
    <div class="stat"><b>640+</b><span>Students Enrolled</span></div>
    <div class="stat"><b>28</b><span>Teaching Faculty</span></div>
    <div class="stat"><b>6–12</b><span>Classes Offered</span></div>
    <div class="stat"><b>98%</b><span>Board Pass Rate 2025</span></div>
  </div>
</div>

<section class="section">
  <div class="container split">
    <div class="split-media reveal">
      <img src="assets/img/smart-class.jpg" alt="Students in a smart classroom watching a lesson on an interactive panel" loading="lazy">
      <div class="float-card">
        <b>640+</b>
        <span>students from over 30 villages of the Kedarnath valley</span>
      </div>
    </div>
    <div class="reveal">
      <span class="eyebrow">About the institution</span>
      <h2>A hill school preparing students for the future</h2>
      <p>Established in 1962 and upgraded under the PM SHRI scheme, the college serves families across Guptakashi and the surrounding pattis. Our academic programme follows the Uttarakhand Board syllabus, supported by digital classrooms, laboratories, a library and a strong co-curricular calendar.</p>
      <ul class="check-list">
        <li><?= icon('check') ?><span><strong>Smart classrooms</strong> in every section, with content mapped to the UBSE syllabus.</span></li>
        <li><?= icon('check') ?><span><strong>Science stream</strong> in Classes XI–XII with physics, chemistry, biology and mathematics laboratories.</span></li>
        <li><?= icon('check') ?><span><strong>Scholarships and DBT support</strong> for eligible students, guided by the school office.</span></li>
        <li><?= icon('check') ?><span><strong>Safe campus</strong> with CCTV coverage, separate sanitation blocks and a girls’ common room.</span></li>
      </ul>
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a class="btn btn--navy" href="about.php">About us <?= icon('arrow') ?></a>
        <a class="btn btn--outline" href="facilities.php">See facilities</a>
      </div>
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Campus &amp; facilities</span>
      <h2>Everything a hill student needs, on one campus</h2>
      <p class="lead">From smart classrooms and science laboratories to safe drinking water and a mid-day meal kitchen — maintained under the PM SHRI improvement plan.</p>
    </div>
    <div class="grid grid--3">
      <?php foreach (array_slice($facilities, 0, 6) as $f): ?>
        <article class="card icon-card reveal">
          <span class="icon-badge"><?= icon($f['icon'] ?: 'monitor') ?></span>
          <h3><?= e($f['title']) ?></h3>
          <p><?= e($f['description']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
    <div style="margin-top:32px" class="reveal">
      <a class="btn btn--navy" href="facilities.php">View all facilities <?= icon('arrow') ?></a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:20px;flex-wrap:wrap;margin-bottom:34px">
      <div class="section-head" style="margin-bottom:0">
        <span class="eyebrow">News &amp; notices</span>
        <h2>Latest from the school</h2>
        <p class="lead">Announcements, results and campus updates published by the school office.</p>
      </div>
      <a class="btn btn--outline btn--sm" href="news.php">All updates <?= icon('arrow') ?></a>
    </div>
    <div class="grid grid--3">
      <?php foreach ($news as $n): ?>
        <article class="card news-card reveal">
          <div class="news-card-media">
            <img src="<?= e($n['image'] ?: 'assets/img/hero-campus.jpg') ?>" alt="<?= e($n['title']) ?>" loading="lazy">
            <span class="badge"><?= e($n['category']) ?></span>
          </div>
          <div class="news-card-body">
            <div class="news-meta"><time datetime="<?= e($n['published_at']) ?>"><?= icon('calendar') ?> <?= e(nice_date($n['published_at'])) ?></time></div>
            <h3><a href="news-single.php?slug=<?= urlencode($n['slug']) ?>"><?= e($n['title']) ?></a></h3>
            <p><?= e(excerpt($n['excerpt'] ?: $n['body'])) ?></p>
            <a class="more" href="news-single.php?slug=<?= urlencode($n['slug']) ?>">Read full update <?= icon('arrow') ?></a>
          </div>
        </article>
      <?php endforeach; ?>
      <article class="card news-card reveal">
        <div class="news-card-media"><img src="assets/img/activity.jpg" alt="Students on the playground" loading="lazy"><span class="badge">Sports</span></div>
        <div class="news-card-body">
          <div class="news-meta"><time>Annual calendar</time></div>
          <h3><a href="events.php">Sports meet, annual function and the 2027 calendar</a></h3>
          <p>What is happening on campus this term — dates, venues and who to contact.</p>
          <a class="more" href="events.php">See events <?= icon('arrow') ?></a>
        </div>
      </article>
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    <div class="grid grid--2" style="gap:44px;align-items:start">
      <div>
        <div class="section-head reveal">
          <span class="eyebrow">School calendar</span>
          <h2>Upcoming events</h2>
          <p class="lead">Parents and students are welcome to attend these programmes.</p>
        </div>
        <div class="grid" style="gap:16px">
          <?php foreach ($events as $ev): ?>
            <article class="event-item reveal">
              <div class="event-date"><b><?= e(day_num($ev['event_date'])) ?></b><span><?= e(month_short($ev['event_date'])) ?></span></div>
              <div>
                <h3><?= e($ev['title']) ?></h3>
                <p><?= e(excerpt($ev['description'], 18)) ?></p>
                <div class="event-meta">
                  <span><?= icon('clock') ?> <?= e($ev['event_time']) ?></span>
                  <span><?= icon('pin') ?> <?= e($ev['venue']) ?></span>
                </div>
              </div>
              <a class="btn btn--outline btn--sm" href="contact.php">Enquire</a>
            </article>
          <?php endforeach; ?>
        </div>
        <a class="btn btn--outline btn--sm" style="margin-top:22px" href="events.php">Full event calendar <?= icon('arrow') ?></a>
      </div>
      <div>
        <div class="section-head reveal">
          <span class="eyebrow">Recognition</span>
          <h2>Recent achievements</h2>
          <p class="lead">Our students continue to make the valley proud at district and state level.</p>
        </div>
        <div class="grid" style="gap:16px">
          <?php foreach ($achievements as $a): ?>
            <article class="card ach-card reveal">
              <div class="trophy-row"><?= icon('award') ?> <?= e($a['year']) ?></div>
              <h3><?= e($a['title']) ?></h3>
              <p><?= e($a['description']) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
        <a class="btn btn--outline btn--sm" style="margin-top:22px" href="achievements.php">All achievements <?= icon('arrow') ?></a>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow">Campus life</span>
      <h2>A day at the college</h2>
      <p class="lead">Classrooms, playgrounds and the everyday rhythm of a mountain school.</p>
    </div>
    <div class="gallery-grid">
      <?php foreach ($gallery as $g): ?>
        <figure class="gallery-item reveal" role="button" tabindex="0" aria-label="View image: <?= e($g['title']) ?>">
          <img src="<?= e($g['image']) ?>" alt="<?= e($g['title']) ?>" loading="lazy">
          <figcaption><?= e($g['title']) ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
    <div class="text-center" style="margin-top:30px">
      <a class="btn btn--navy" href="gallery.php">Open photo gallery <?= icon('arrow') ?></a>
    </div>
  </div>
</section>

<section class="cta-band">
  <div class="container">
    <div>
      <h2>Admissions open for session 2026–27</h2>
      <p>Class VI entry forms are available at the school office and on this website. Last date: 20 December 2026.</p>
    </div>
    <div style="display:flex;gap:12px;flex-wrap:wrap">
      <a class="btn btn--primary" href="admissions.php">Admission details <?= icon('arrow') ?></a>
      <a class="btn btn--ghost" href="contact.php">Talk to the office</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

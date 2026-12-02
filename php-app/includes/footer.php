<?php
/**
 * Shared page footer.
 */
require_once __DIR__ . '/icons.php';
?>
</main>

<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="footer-brand">
          <span class="brand-emblem" aria-hidden="true">PM<br>SHRI<span>भारत</span></span>
          <span>
            <b><?= e(SITE_NAME) ?></b>
            <span>A PM SHRI (PM Schools for Rising India) institution</span>
          </span>
        </div>
        <p>A government inter college in the Kedarnath valley offering quality secondary and senior secondary education to students from Guptakashi and nearby villages.</p>
        <ul class="pill-list" style="margin-top:16px">
          <li>UBSE Affiliated</li>
          <li>Class VI – XII</li>
          <li>Hindi &amp; English Medium</li>
        </ul>
      </div>

      <div>
        <h4>Quick Links</h4>
        <ul class="footer-links">
          <li><a href="about.php">About the School</a></li>
          <li><a href="facilities.php">Facilities</a></li>
          <li><a href="academics.php">Academics</a></li>
          <li><a href="admissions.php">Admissions</a></li>
          <li><a href="achievements.php">Achievements</a></li>
        </ul>
      </div>

      <div>
        <h4>Information</h4>
        <ul class="footer-links">
          <li><a href="news.php">News &amp; Notices</a></li>
          <li><a href="events.php">Events</a></li>
          <li><a href="gallery.php">Photo Gallery</a></li>
          <li><a href="contact.php">Contact Us</a></li>
          <li><a href="admissions.php#downloads">Downloads</a></li>
        </ul>
      </div>

      <div>
        <h4>Reach Us</h4>
        <ul class="footer-contact">
          <li><?= icon('pin') ?><span><?= e(setting('address', 'Guptakashi, Rudraprayag, Uttarakhand — 246439')) ?></span></li>
          <li><?= icon('phone') ?><a href="tel:<?= e(str_replace(' ', '', setting('phone', '+91 1364 234 567'))) ?>"><?= e(setting('phone', '+91 1364 234 567')) ?></a></li>
          <li><?= icon('mail') ?><a href="mailto:<?= e(setting('email', 'office@pmshriguptakashi.edu.in')) ?>"><?= e(setting('email', 'office@pmshriguptakashi.edu.in')) ?></a></li>
          <li><?= icon('clock') ?><span><?= e(setting('hours', 'Monday – Saturday, 8:00 AM – 2:30 PM')) ?></span></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>, Guptakashi. All rights reserved. &nbsp;&middot;&nbsp; Demo website — content is representative sample data.</span>
      <div class="social">
        <a href="<?= e(setting('facebook', 'https://www.facebook.com/')) ?>" aria-label="Facebook" rel="noopener"><?= icon('facebook') ?></a>
        <a href="<?= e(setting('youtube', 'https://www.youtube.com/')) ?>" aria-label="YouTube" rel="noopener"><?= icon('youtube') ?></a>
        <a href="#" aria-label="Instagram" rel="noopener"><?= icon('instagram') ?></a>
      </div>
    </div>
  </div>
</footer>

<button class="to-top" type="button" aria-label="Back to top"><?= icon('arrowUp') ?></button>
<script src="assets/js/main.js"></script>
</body>
</html>

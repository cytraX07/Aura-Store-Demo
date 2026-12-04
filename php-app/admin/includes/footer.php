  </div>
  <footer class="admin-foot">
    <span>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?> · Admin panel</span>
    <span>PHP <?= e(PHP_VERSION) ?> · MySQL</span>
  </footer>
</div>
<script>
  // Confirm destructive actions
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (ev) {
      if (!confirm(el.getAttribute('data-confirm'))) ev.preventDefault();
    });
  });
</script>
</body>
</html>

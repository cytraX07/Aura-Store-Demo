/* ==========================================================================
   PM SHRI GIC Guptakashi — front-end interactions
   Vanilla JavaScript, no build step, no external dependency.
   ========================================================================== */
(function () {
  'use strict';

  var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };

  /* ---------- Mobile navigation ---------- */
  function initNav() {
    var navbar = $('.navbar');
    var toggle = $('.nav-toggle');
    if (!navbar || !toggle) return;

    toggle.addEventListener('click', function () {
      var open = navbar.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    $$('.nav-list a').forEach(function (link) {
      link.addEventListener('click', function () {
        navbar.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') navbar.classList.remove('open');
    });
  }

  /* ---------- Notice ticker: duplicate content for a seamless loop ---------- */
  function initTicker() {
    var track = $('.ticker-move');
    if (!track) return;
    track.innerHTML += track.innerHTML;
    // Pause when the user prefers reduced motion
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      track.style.animation = 'none';
      var wrap = $('.ticker-track');
      if (wrap) wrap.style.overflowX = 'auto';
    }
  }

  /* ---------- Scroll reveal ---------- */
  function initReveal() {
    var items = $$('.reveal');
    if (!items.length) return;
    if (!('IntersectionObserver' in window)) {
      items.forEach(function (el) { el.classList.add('in'); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          io.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    items.forEach(function (el) { io.observe(el); });
  }

  /* ---------- Back to top ---------- */
  function initToTop() {
    var btn = $('.to-top');
    if (!btn) return;
    var onScroll = function () {
      btn.classList.toggle('show', window.scrollY > 420);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    btn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* ---------- Gallery lightbox ---------- */
  function initLightbox() {
    var items = $$('.gallery-item');
    if (!items.length) return;

    var box = document.createElement('div');
    box.className = 'lightbox';
    box.setAttribute('role', 'dialog');
    box.setAttribute('aria-modal', 'true');
    box.setAttribute('aria-label', 'Image preview');
    box.innerHTML = '<button class="lightbox-close" aria-label="Close preview">&times;</button><img alt="">';
    document.body.appendChild(box);

    var img = $('img', box);
    var lastFocus = null;

    function open(src, alt) {
      lastFocus = document.activeElement;
      img.src = src;
      img.alt = alt || '';
      box.classList.add('open');
      $('.lightbox-close', box).focus();
    }
    function close() {
      box.classList.remove('open');
      img.removeAttribute('src');
      if (lastFocus) lastFocus.focus();
    }

    items.forEach(function (item) {
      function activate() {
        open(item.getAttribute('data-full') || $('img', item).src, $('img', item).alt);
      }
      item.addEventListener('click', activate);
      item.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); activate(); }
      });
    });

    box.addEventListener('click', function (e) {
      if (e.target === box || e.target.classList.contains('lightbox-close')) close();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && box.classList.contains('open')) close();
    });
  }

  /* ---------- Contact / enquiry form (demo mode) ---------- */
  function initForms() {
    $$('form[data-demo-form]').forEach(function (form) {
      var status = $('.form-status', form);
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var required = $$('[required]', form);
        var missing = required.filter(function (f) { return !f.value.trim(); });
        if (missing.length) {
          if (status) {
            status.className = 'alert alert--err form-status';
            status.textContent = 'Please fill all required fields.';
            status.hidden = false;
          }
          missing[0].focus();
          return;
        }
        if (status) {
          status.className = 'alert alert--ok form-status';
          status.textContent = 'Thank you! Your message has been captured. The school office will respond within 2 working days. (Static demo — connect the PHP application to store enquiries in MySQL.)';
          status.hidden = false;
        }
        form.reset();
      });
    });
  }

  /* ---------- Current year in footer ---------- */
  function initYear() {
    $$('[data-year]').forEach(function (el) {
      el.textContent = String(new Date().getFullYear());
    });
  }

  /* ---------- Counters in the stat strip ---------- */
  function initCounters() {
    var nodes = $$('[data-count]');
    if (!nodes.length || !('IntersectionObserver' in window)) return;
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        var el = entry.target;
        var target = parseFloat(el.getAttribute('data-count'));
        var suffix = el.getAttribute('data-suffix') || '';
        var start = performance.now();
        var dur = 1100;

        function tick(now) {
          var p = Math.min((now - start) / dur, 1);
          var eased = 1 - Math.pow(1 - p, 3);
          el.textContent = Math.round(target * eased) + suffix;
          if (p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
        io.unobserve(el);
      });
    }, { threshold: 0.6 });
    nodes.forEach(function (n) { io.observe(n); });
  }

  /* ---------- Boot ---------- */
  function boot() {
    initNav();
    initTicker();
    initReveal();
    initToTop();
    initLightbox();
    initForms();
    initYear();
    initCounters();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();

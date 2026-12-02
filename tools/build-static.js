#!/usr/bin/env node
/* ==========================================================================
   Static site builder
   Generates the GitHub Pages demo in /docs from tools/site-data.js
   Run:  node tools/build-static.js
   ========================================================================== */
'use strict';

const fs = require('fs');
const path = require('path');
const D = require('./site-data');

const OUT = path.join(__dirname, '..', 'docs');

/* ---------- icon set (inline SVG, stroke style) ---------- */
const P = {
  phone: '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2Z"/>',
  mail: '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 7 10 6 10-6"/>',
  pin: '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
  clock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
  menu: '<path d="M3 6h18M3 12h18M3 18h18"/>',
  check: '<path d="M20 6 9 17l-5-5"/>',
  arrow: '<path d="M5 12h14M13 6l6 6-6 6"/>',
  calendar: '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
  trophy: '<path d="M6 4h12v5a6 6 0 0 1-12 0V4Z"/><path d="M6 6H3v2a4 4 0 0 0 4 4M18 6h3v2a4 4 0 0 1-4 4M9 20h6M12 15v5"/>',
  monitor: '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/>',
  flask: '<path d="M9 2h6M10 2v7L5 19a2 2 0 0 0 1.8 3h10.4A2 2 0 0 0 19 19l-5-10V2"/><path d="M7 15h10"/>',
  laptop: '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 20h20"/>',
  book: '<path d="M4 4a2 2 0 0 1 2-2h13v18H6a2 2 0 0 0-2 2V4Z"/><path d="M4 20a2 2 0 0 1 2-2h13"/>',
  droplet: '<path d="M12 2s7 7.6 7 12a7 7 0 0 1-14 0c0-4.4 7-12 7-12Z"/>',
  shield: '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>',
  utensils: '<path d="M4 3v7a3 3 0 0 0 6 0V3M7 10v11M18 3c-2 2-2 5-2 7v3h3V3h-1ZM19 13v8"/>',
  bus: '<rect x="3" y="4" width="18" height="13" rx="2"/><path d="M3 11h18M8 21v-2M16 21v-2M7 8h.01M17 8h.01"/>',
  users: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
  bulb: '<path d="M9 18h6M10 22h4M12 2a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2Z"/>',
  camera: '<path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2Z"/><circle cx="12" cy="13" r="4"/>',
  facebook: '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3Z"/>',
  youtube: '<rect x="2" y="5" width="20" height="14" rx="4"/><path d="m10 9 5 3-5 3V9Z"/>',
  instagram: '<rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
  download: '<path d="M12 3v12M7 11l5 5 5-5M4 21h16"/>',
  quote: '<path d="M7 7h4v6a4 4 0 0 1-4 4V7ZM17 7h-4v6a4 4 0 0 0 4 4V7Z"/>',
  arrowUp: '<path d="M12 19V5M6 11l6-6 6 6"/>',
  home: '<path d="m3 10 9-7 9 7v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V10Z"/>',
  award: '<circle cx="12" cy="9" r="6"/><path d="m8.5 14-1.5 8 5-3 5 3-1.5-8"/>',
  target: '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
  heart: '<path d="M20.8 5.6a5 5 0 0 0-7.1 0L12 7.3l-1.7-1.7a5 5 0 1 0-7.1 7.1L12 21.5l8.8-8.8a5 5 0 0 0 0-7.1Z"/>'
};

function icon(name, cls) {
  const p = P[name] || P.arrow;
  return `<svg${cls ? ` class="${cls}"` : ''} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${p}</svg>`;
}

/* ---------- helpers ---------- */
const MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
const SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

function longDate(iso) {
  const d = new Date(iso + 'T00:00:00Z');
  return `${d.getUTCDate()} ${MONTHS[d.getUTCMonth()]} ${d.getUTCFullYear()}`;
}
function dayOf(iso) { return String(new Date(iso + 'T00:00:00Z').getUTCDate()).padStart(2, '0'); }
function monthOf(iso) { return SHORT[new Date(iso + 'T00:00:00Z').getUTCMonth()]; }

function sectionHead({ eyebrow, title, text, center }) {
  return `<div class="section-head ${center ? 'center' : ''} reveal">
    ${eyebrow ? `<span class="eyebrow">${eyebrow}</span>` : ''}
    <h2>${title}</h2>
    ${text ? `<p class="lead">${text}</p>` : ''}
  </div>`;
}

/* ---------- shared chrome ---------- */
function header(active) {
  const navItems = D.nav.map((n) =>
    `<li><a href="${n.href}"${active === n.href ? ' class="active" aria-current="page"' : ''}>${n.label}</a></li>`
  ).join('');

  return `
<a class="skip-link" href="#main">Skip to main content</a>

<div class="topbar">
  <div class="container">
    <div class="topbar-info">
      <span>${icon('pin')} ${D.school.address}</span>
      <span>${icon('phone')} <a href="tel:${D.school.phone.replace(/\s/g, '')}">${D.school.phone}</a></span>
      <span>${icon('mail')} <a href="mailto:${D.school.email}">${D.school.email}</a></span>
    </div>
    <div class="topbar-right">
      <span class="scheme-chip">PM SHRI Scheme · Uttarakhand</span>
    </div>
  </div>
</div>

<header class="masthead">
  <div class="container">
    <a class="brand" href="index.html" aria-label="${D.school.name} — home">
      <span class="brand-emblem" aria-hidden="true">PM<br>SHRI<span>भारत</span></span>
      <span class="brand-text">
        <span class="brand-hi">${D.school.nameHi}</span>
        <span class="brand-en">${D.school.name}</span>
        <span class="brand-meta">Guptakashi, Rudraprayag · Uttarakhand · Estd. ${D.school.established}</span>
      </span>
    </a>
    <div class="masthead-cta">
      <a class="btn btn--outline btn--sm" href="contact.html">${icon('phone')} Contact Office</a>
      <a class="btn btn--primary btn--sm" href="admissions.html">${icon('download')} Admission 2026–27</a>
    </div>
  </div>
</header>

<nav class="navbar" aria-label="Main navigation">
  <div class="container">
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
      ${icon('menu')} Menu
    </button>
    <ul class="nav-list" id="primary-nav">${navItems}</ul>
  </div>
</nav>

<div class="ticker" aria-label="Latest notices">
  <div class="ticker-label">Latest</div>
  <div class="ticker-track">
    <div class="ticker-move">
      ${D.notices.map((n) => `<span class="ticker-item"><b>${n.tag}:</b>${n.text}</span>`).join('')}
    </div>
  </div>
</div>`;
}

function footer() {
  return `
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="footer-brand">
          <span class="brand-emblem" aria-hidden="true">PM<br>SHRI<span>भारत</span></span>
          <span>
            <b>${D.school.name}</b>
            <span>${D.school.scheme}</span>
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
          <li><a href="about.html">About the School</a></li>
          <li><a href="facilities.html">Facilities</a></li>
          <li><a href="academics.html">Academics</a></li>
          <li><a href="admissions.html">Admissions</a></li>
          <li><a href="achievements.html">Achievements</a></li>
        </ul>
      </div>

      <div>
        <h4>Information</h4>
        <ul class="footer-links">
          <li><a href="news.html">News &amp; Notices</a></li>
          <li><a href="events.html">Events</a></li>
          <li><a href="gallery.html">Photo Gallery</a></li>
          <li><a href="contact.html">Contact Us</a></li>
          <li><a href="admissions.html#downloads">Downloads</a></li>
        </ul>
      </div>

      <div>
        <h4>Reach Us</h4>
        <ul class="footer-contact">
          <li>${icon('pin')}<span>${D.school.address}</span></li>
          <li>${icon('phone')}<a href="tel:${D.school.phone.replace(/\s/g, '')}">${D.school.phone}</a></li>
          <li>${icon('mail')}<a href="mailto:${D.school.email}">${D.school.email}</a></li>
          <li>${icon('clock')}<span>${D.school.hours}</span></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <span>© <span data-year>2026</span> ${D.school.name}, Guptakashi. All rights reserved. &nbsp;·&nbsp; Demo website — content is representative sample data.</span>
      <div class="social">
        <a href="${D.school.facebook}" aria-label="Facebook" rel="noopener">${icon('facebook')}</a>
        <a href="${D.school.youtube}" aria-label="YouTube" rel="noopener">${icon('youtube')}</a>
        <a href="#" aria-label="Instagram" rel="noopener">${icon('instagram')}</a>
      </div>
    </div>
  </div>
</footer>

<button class="to-top" type="button" aria-label="Back to top">${icon('arrowUp')}</button>`;
}

function shell({ title, desc, active, body, extraHead = '' }) {
  return `<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>${title}</title>
<meta name="description" content="${desc}">
<meta name="author" content="Affan Raza">
<meta property="og:title" content="${title}">
<meta property="og:description" content="${desc}">
<meta property="og:type" content="website">
<link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Noto+Sans+Devanagari:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<noscript><style>.reveal{opacity:1 !important;transform:none !important}</style></noscript>
${extraHead}
</head>
<body>
${header(active)}
${body}
${footer()}
<script src="assets/js/main.js"></script>
</body>
</html>`;
}

function pageHero({ title, subtitle, crumb, crumbHref }) {
  return `
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb">
      <a href="index.html">Home</a><span></span><a href="${crumbHref || '#'}">${crumb || title}</a>
    </nav>
    <h1>${title}</h1>
    ${subtitle ? `<p>${subtitle}</p>` : ''}
  </div>
</section>`;
}

function ctaBand() {
  return `
<section class="cta-band">
  <div class="container">
    <div>
      <h2>Admissions open for session 2026–27</h2>
      <p>Class VI entry forms are available at the school office and on this website. Last date: 20 December 2026.</p>
    </div>
    <div style="display:flex;gap:12px;flex-wrap:wrap">
      <a class="btn btn--primary" href="admissions.html">Admission details ${icon('arrow')}</a>
      <a class="btn btn--ghost" href="contact.html">Talk to the office</a>
    </div>
  </div>
</section>`;
}

/* ---------- content blocks ---------- */
function statStrip() {
  return `
<div class="container stat-strip">
  <div class="stat-grid reveal">
    ${D.stats.map((s) => `<div class="stat"><b>${s.value}</b><span>${s.label}</span></div>`).join('')}
  </div>
</div>`;
}

function facilityCards(limit) {
  return D.facilities.slice(0, limit || D.facilities.length).map((f) => `
    <article class="card icon-card reveal">
      <span class="icon-badge">${icon(f.icon)}</span>
      <h3>${f.title}</h3>
      <p>${f.text}</p>
    </article>`).join('');
}

function newsCard(n) {
  return `
    <article class="card news-card reveal">
      <div class="news-card-media">
        <img src="${n.image}" alt="${n.title}" loading="lazy" width="640" height="360">
        <span class="badge">${n.category}</span>
      </div>
      <div class="news-card-body">
        <div class="news-meta">
          <time datetime="${n.date}">${icon('calendar')} ${longDate(n.date)}</time>
        </div>
        <h3><a href="news-${n.slug}.html">${n.title}</a></h3>
        <p>${n.excerpt}</p>
        <a class="more" href="news-${n.slug}.html">Read full update ${icon('arrow')}</a>
      </div>
    </article>`;
}

function eventItem(e) {
  return `
    <article class="event-item reveal">
      <div class="event-date"><b>${dayOf(e.date)}</b><span>${monthOf(e.date)}</span></div>
      <div>
        <h3>${e.title}</h3>
        <p>${e.description}</p>
        <div class="event-meta">
          <span>${icon('clock')} ${e.time}</span>
          <span>${icon('pin')} ${e.venue}</span>
        </div>
      </div>
      <a class="btn btn--outline btn--sm" href="contact.html">Enquire</a>
    </article>`;
}

function achievementCard(a) {
  return `
    <article class="card ach-card reveal">
      <div class="trophy-row">${icon('award')} ${a.year}</div>
      <h3>${a.title}</h3>
      <p>${a.text}</p>
    </article>`;
}

function galleryGrid(limit) {
  return D.gallery.slice(0, limit || D.gallery.length).map((g) => `
    <figure class="gallery-item reveal" role="button" tabindex="0" aria-label="View image: ${g.caption}">
      <img src="${g.img}" alt="${g.caption}" loading="lazy" width="640" height="480">
      <figcaption>${g.caption}</figcaption>
    </figure>`).join('');
}

/* ==========================================================================
   PAGES
   ========================================================================== */

/* ----- Home ----- */
const homeBody = `
<section class="hero">
  <div class="hero-bg"><img src="assets/img/hero-campus.jpg" alt="The main academic block of the school with the Himalayan range behind it"></div>
  <div class="container">
    <div class="hero-inner">
      <span class="kicker"><i>PM SHRI</i> Uttarakhand · Rudraprayag</span>
      <h1>
        <em>${D.school.nameHi}</em>
        PM SHRI Atal Utkrisht Government Inter College, Guptakashi
      </h1>
      <p>A government inter college in the Kedarnath valley where students from Class VI to XII learn in smart classrooms, science laboratories and a campus that sits beneath the Garhwal Himalaya.</p>
      <div class="hero-actions">
        <a class="btn btn--primary" href="admissions.html">Apply for admission ${icon('arrow')}</a>
        <a class="btn btn--ghost" href="about.html">Discover the school</a>
      </div>
      <div class="hero-facts">
        <div><b>${D.school.established}</b><span>Established</span></div>
        <div><b>VI – XII</b><span>Classes taught</span></div>
        <div><b>UBSE</b><span>Board affiliated</span></div>
      </div>
    </div>
  </div>
</section>

${statStrip()}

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
      <p>Established in ${D.school.established} and upgraded under the PM SHRI scheme, the college serves families across Guptakashi and the surrounding pattis. Our academic programme follows the Uttarakhand Board syllabus, supported by digital classrooms, laboratories, a library and a strong co-curricular calendar.</p>
      <ul class="check-list">
        <li>${icon('check')}<span><strong>Smart classrooms</strong> in every section, with content mapped to the UBSE syllabus.</span></li>
        <li>${icon('check')}<span><strong>Science stream</strong> in Classes XI–XII with physics, chemistry, biology and mathematics laboratories.</span></li>
        <li>${icon('check')}<span><strong>Scholarships and DBT support</strong> for eligible students, guided by the school office.</span></li>
        <li>${icon('check')}<span><strong>Safe campus</strong> with CCTV coverage, separate sanitation blocks and a girls’ common room.</span></li>
      </ul>
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a class="btn btn--navy" href="about.html">About us ${icon('arrow')}</a>
        <a class="btn btn--outline" href="facilities.html">See facilities</a>
      </div>
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    ${sectionHead({
      eyebrow: 'Campus & facilities',
      title: 'Everything a hill student needs, on one campus',
      text: 'From smart classrooms and science laboratories to safe drinking water and a mid-day meal kitchen — the facilities below are maintained under the PM SHRI improvement plan.'
    })}
    <div class="grid grid--3">${facilityCards(6)}</div>
    <div style="margin-top:32px" class="reveal">
      <a class="btn btn--navy" href="facilities.html">View all facilities ${icon('arrow')}</a>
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
      <a class="btn btn--outline btn--sm" href="news.html">All updates ${icon('arrow')}</a>
    </div>
    <div class="grid grid--3">${D.news.slice(0, 3).map(newsCard).join('')}</div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    <div class="grid grid--2" style="gap:44px;align-items:start">
      <div>
        ${sectionHead({ eyebrow: 'School calendar', title: 'Upcoming events', text: 'Parents and students are welcome to attend these programmes.' })}
        <div class="grid" style="gap:16px">${D.events.slice(0, 3).map(eventItem).join('')}</div>
        <a class="btn btn--outline btn--sm" style="margin-top:22px" href="events.html">Full event calendar ${icon('arrow')}</a>
      </div>
      <div>
        ${sectionHead({ eyebrow: 'Recognition', title: 'Recent achievements', text: 'Our students continue to make the valley proud at district and state level.' })}
        <div class="grid" style="gap:16px">${D.achievements.slice(0, 3).map(achievementCard).join('')}</div>
        <a class="btn btn--outline btn--sm" style="margin-top:22px" href="achievements.html">All achievements ${icon('arrow')}</a>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    ${sectionHead({ eyebrow: 'Campus life', title: 'A day at the college', text: 'Classrooms, playgrounds and the everyday rhythm of a mountain school.', center: true })}
    <div class="gallery-grid">${galleryGrid(3)}</div>
    <div class="text-center" style="margin-top:30px">
      <a class="btn btn--navy" href="gallery.html">Open photo gallery ${icon('arrow')}</a>
    </div>
  </div>
</section>

${ctaBand()}`;

/* ----- About ----- */
const aboutBody = `
${pageHero({
  title: 'About the school',
  subtitle: 'Six decades of schooling in the Kedarnath valley — now a PM SHRI institution.',
  crumb: 'About Us',
  crumbHref: 'about.html'
})}

<section class="section">
  <div class="container split">
    <div class="reveal">
      <span class="eyebrow">Our story</span>
      <h2>A government school with a modern learning culture</h2>
      <p>PM SHRI Atal Utkrisht Government Inter College, Guptakashi began as a small higher secondary school for the children of the Kedarnath valley. Over the decades it has grown into a full inter college with science and arts streams, serving more than 640 students from neighbouring villages.</p>
      <p>Under the PM SHRI (PM Schools for Rising India) scheme, the campus has been strengthened with smart classrooms, an upgraded ICT laboratory, better sanitation and a renewed focus on activity-based learning. The school remains an inclusive, fee-free government institution.</p>
      <div class="grid grid--2" style="gap:16px;margin-top:24px">
        <div class="card"><h3>${icon('target', 'icon-inline')} Our vision</h3><p>To give every child of this valley the confidence, knowledge and skills to shape their own future — without having to leave home for a decent school.</p></div>
        <div class="card"><h3>${icon('heart', 'icon-inline')} Our mission</h3><p>Strong classroom teaching, digital resources, sport and culture, and a safe, caring campus where no child is left behind.</p></div>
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
    ${sectionHead({ eyebrow: 'At a glance', title: 'School profile' })}
    <div class="table-wrap reveal">
      <table>
        <caption class="visually-hidden">School profile details</caption>
        <tbody>
          <tr><th scope="row">Name of institution</th><td>${D.school.name} (${D.school.nameHi})</td></tr>
          <tr><th scope="row">Scheme</th><td>${D.school.scheme}</td></tr>
          <tr><th scope="row">Established</th><td>${D.school.established}</td></tr>
          <tr><th scope="row">Board</th><td>${D.school.board}</td></tr>
          <tr><th scope="row">Classes</th><td>${D.school.classes}</td></tr>
          <tr><th scope="row">Medium of instruction</th><td>Hindi and English</td></tr>
          <tr><th scope="row">Location</th><td>${D.school.address}</td></tr>
          <tr><th scope="row">School hours</th><td>${D.school.hours}</td></tr>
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
        <div class="trophy-row">${icon('quote')} Principal's message</div>
        <p style="margin-top:14px">“Our students come from villages where the nearest city is hours away. That is exactly why this school has to be excellent — not as a favour, but as a standard. PM SHRI has given us the classrooms and tools; our teachers bring the discipline and care.”</p>
        <p class="mb-0"><strong>Dr. R. S. Negi</strong><br><span style="color:var(--muted)">Principal, PM SHRI GIC Guptakashi</span></p>
      </div>
      <div class="reveal">
        ${sectionHead({ eyebrow: 'Our values', title: 'What we stand for' })}
        <ul class="check-list">
          <li>${icon('check')}<span><strong>Equity</strong> — a free, inclusive education for every child of the valley, regardless of background.</span></li>
          <li>${icon('check')}<span><strong>Curiosity</strong> — laboratories, library periods and projects that reward asking questions.</span></li>
          <li>${icon('check')}<span><strong>Discipline</strong> — punctuality, uniform, and respect for teachers and classmates.</span></li>
          <li>${icon('check')}<span><strong>Service</strong> — eco-club, scout and guide activities and community clean-up drives.</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    ${sectionHead({ eyebrow: 'Our people', title: 'Leadership & faculty', text: 'A team of 28 teachers across science, mathematics, languages and social science.', center: true })}
    <div class="grid grid--4">
      ${D.faculty.map((f) => `
        <article class="card text-center reveal">
          <div class="brand-emblem" style="margin:0 auto 14px">${f.name.split(' ').slice(-1)[0].slice(0, 2).toUpperCase()}</div>
          <h3 style="font-size:1rem">${f.name}</h3>
          <p class="mb-0" style="font-size:.86rem;color:var(--muted)">${f.role} · ${f.subject}</p>
        </article>`).join('')}
    </div>
  </div>
</section>

${ctaBand()}`;

/* ----- Facilities ----- */
const facilitiesBody = `
${pageHero({
  title: 'Facilities & campus',
  subtitle: 'Smart classrooms, laboratories, a library, safe water and a playground — maintained under the PM SHRI improvement plan.',
  crumb: 'Facilities',
  crumbHref: 'facilities.html'
})}

<section class="section">
  <div class="container">
    ${sectionHead({ eyebrow: 'Infrastructure', title: 'What the campus offers' })}
    <div class="grid grid--3">${facilityCards()}</div>
  </div>
</section>

<section class="section section--soft">
  <div class="container split">
    <div class="split-media reveal">
      <img src="assets/img/smart-class.jpg" alt="Interactive panel in a smart classroom" loading="lazy">
    </div>
    <div class="reveal">
      <span class="eyebrow">PM SHRI upgrade</span>
      <h2>Digital learning, done properly</h2>
      <p>The PM SHRI scheme funds more than hardware. Every interactive panel comes with a content library mapped to the Uttarakhand Board syllabus, and teachers were trained on lesson planning with digital resources.</p>
      <ul class="check-list">
        <li>${icon('check')}<span>Six interactive flat panels across the academic block</span></li>
        <li>${icon('check')}<span>Twenty-four working computer stations in the ICT lab</span></li>
        <li>${icon('check')}<span>Broadband connectivity with a filtered, supervised network</span></li>
        <li>${icon('check')}<span>Digital attendance and a school management information system</span></li>
      </ul>
      <a class="btn btn--navy" href="contact.html">Plan a campus visit ${icon('arrow')}</a>
    </div>
  </div>
</section>

${ctaBand()}`;

/* ----- Academics ----- */
const academicsBody = `
${pageHero({
  title: 'Academics',
  subtitle: 'UBSE syllabus, activity-based learning and continuous assessment from Class VI to XII.',
  crumb: 'Academics',
  crumbHref: 'academics.html'
})}

<section class="section">
  <div class="container">
    ${sectionHead({ eyebrow: 'Programme structure', title: 'Three stages, one curriculum' })}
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
    ${sectionHead({ eyebrow: 'Subjects offered', title: 'Subject matrix' })}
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
      ${sectionHead({ eyebrow: 'Examinations', title: 'How students are assessed' })}
      <p>Assessment is continuous. Teachers record weekly class work and maintain a progress register that parents can review at the monthly parent-teacher meeting.</p>
      <ul class="check-list">
        <li>${icon('check')}<span><strong>Unit tests</strong> — every six weeks, 20 marks each.</span></li>
        <li>${icon('check')}<span><strong>Half-yearly examination</strong> — September, full syllabus of the term.</span></li>
        <li>${icon('check')}<span><strong>Pre-board</strong> — December, for Classes X and XII.</span></li>
        <li>${icon('check')}<span><strong>Board examination</strong> — February–March, conducted by UBSE.</span></li>
      </ul>
    </div>
    <div class="reveal">
      ${sectionHead({ eyebrow: 'Support', title: 'Learning support & remediation' })}
      <ul class="check-list">
        <li>${icon('check')}<span><strong>Remedial classes</strong> for students who need extra help in mathematics and science.</span></li>
        <li>${icon('check')}<span><strong>Doubt-clearing sessions</strong> after school hours for board classes.</span></li>
        <li>${icon('check')}<span><strong>Career guidance</strong> workshops on competitive examinations and scholarships.</span></li>
        <li>${icon('check')}<span><strong>Peer mentoring</strong> pairing senior students with juniors in the library programme.</span></li>
      </ul>
      <a class="btn btn--outline" href="admissions.html#downloads">Download syllabus ${icon('download')}</a>
    </div>
  </div>
</section>

${ctaBand()}`;

/* ----- Admissions ----- */
const admissionsBody = `
${pageHero({
  title: 'Admissions 2026–27',
  subtitle: 'Admission to Class VI is open. Forms are available at the school office and on this page.',
  crumb: 'Admissions',
  crumbHref: 'admissions.html'
})}

<section class="section">
  <div class="container">
    <div class="alert alert--ok reveal">${icon('calendar')} <strong>Admission open:</strong> Class VI (session 2026–27). Last date for submission — 20 December 2026. For Classes VII to XII, seats are offered against vacancies.</div>
    ${sectionHead({ eyebrow: 'Process', title: 'Four simple steps' })}
    <div class="steps">
      ${D.admissionSteps.map((s) => `
        <div class="step reveal">
          <b class="step-no">${s.step}</b>
          <div><h3>${s.title}</h3><p>${s.text}</p></div>
        </div>`).join('')}
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container grid grid--2" style="gap:34px;align-items:start">
    <div class="reveal">
      ${sectionHead({ eyebrow: 'Checklist', title: 'Documents required' })}
      <ul class="check-list">
        ${D.admissionDocs.map((d) => `<li>${icon('check')}<span>${d}</span></li>`).join('')}
      </ul>
      <p class="note">Carry original documents for verification. The school retains photocopies only.</p>
    </div>
    <div class="reveal">
      ${sectionHead({ eyebrow: 'Fees', title: 'No tuition fee' })}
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
    ${sectionHead({ eyebrow: 'Downloads', title: 'Forms & documents', text: 'Downloadable files are also available at the school office.' })}
    <div class="grid grid--2">
      ${D.downloads.map((d) => `
        <article class="card reveal" style="display:flex;align-items:center;gap:16px">
          <span class="icon-badge" style="margin:0">${icon('download')}</span>
          <div style="flex:1">
            <h3 style="font-size:.98rem;margin-bottom:2px">${d.title}</h3>
            <p class="mb-0" style="font-size:.8rem;color:var(--muted)">${d.type} · ${d.size}</p>
          </div>
          <a class="btn btn--outline btn--sm" href="#" aria-label="Download ${d.title}">Download</a>
        </article>`).join('')}
    </div>
    <p class="note" style="margin-top:20px">Links are placeholders in this demo. In the live PHP application each file is served from <code>assets/downloads/</code> and tracked in the database.</p>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    ${sectionHead({ eyebrow: 'Questions', title: 'Admission FAQs' })}
    <div style="max-width:860px">
      <details class="faq"><summary>Who can apply for Class VI?</summary><p>Any student who has completed Class V from a recognised school and resides in the Guptakashi block or nearby pattis. There is no entrance test for Class VI.</p></details>
      <details class="faq"><summary>Is there any tuition fee?</summary><p>No. As a government institution the school charges no tuition or admission fee. Only UBSE examination fees for board classes and optional transport charges apply.</p></details>
      <details class="faq"><summary>Can students from other districts apply?</summary><p>Yes, subject to seat availability and submission of a transfer certificate from the previous school.</p></details>
      <details class="faq"><summary>How will we know if the seat is confirmed?</summary><p>The selection list is displayed on the school notice board and communicated by SMS to the guardian’s registered mobile number.</p></details>
      <details class="faq"><summary>Is the school bus available for nearby villages?</summary><p>The bus covers the main route along the Guptakashi–Ukhimath road. Contact the office for the current stop list and monthly charge.</p></details>
    </div>
  </div>
</section>

${ctaBand()}`;

/* ----- Achievements ----- */
const achievementsBody = `
${pageHero({
  title: 'Achievements',
  subtitle: 'Results, sport and recognition earned by our students and teachers.',
  crumb: 'Achievements',
  crumbHref: 'achievements.html'
})}

<section class="section">
  <div class="container">
    ${sectionHead({ eyebrow: 'Recognition', title: 'Highlights across the years' })}
    <div class="grid grid--2">${D.achievements.map(achievementCard).join('')}</div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    ${sectionHead({ eyebrow: 'Board results', title: 'UBSE results at a glance' })}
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
    <p style="margin-top:16px;font-size:.88rem;color:var(--muted)">Figures are representative sample data for this demo website.</p>
  </div>
</section>

${ctaBand()}`;

/* ----- Events ----- */
const eventsBody = `
${pageHero({
  title: 'Events & calendar',
  subtitle: 'Sports meets, cultural evenings, exhibitions and national days observed through the year.',
  crumb: 'Events',
  crumbHref: 'events.html'
})}

<section class="section">
  <div class="container">
    ${sectionHead({ eyebrow: 'Coming up', title: 'Upcoming programmes' })}
    <div class="grid" style="gap:16px">${D.events.map(eventItem).join('')}</div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    ${sectionHead({ eyebrow: 'Annual plan', title: 'School calendar 2026–27' })}
    <div class="table-wrap reveal">
      <table>
        <thead><tr><th>Month</th><th>Programme</th><th>Classes involved</th></tr></thead>
        <tbody>
          <tr><td>December 2026</td><td>Annual Sports Meet; Annual Function</td><td>All classes</td></tr>
          <tr><td>January 2027</td><td>Republic Day celebration; pre-board examinations</td><td>All classes / X &amp; XII</td></tr>
          <tr><td>February 2027</td><td>Science exhibition; career guidance workshop</td><td>VIII – XII</td></tr>
          <tr><td>March 2027</td><td>UBSE board examinations begin</td><td>X &amp; XII</td></tr>
          <tr><td>April 2027</td><td>Result declaration and prize distribution</td><td>All classes</td></tr>
          <tr><td>June 2027</td><td>Yoga Day; Van Mahotsav plantation drive</td><td>All classes</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

${ctaBand()}`;

/* ----- News ----- */
const newsBody = `
${pageHero({
  title: 'News & notices',
  subtitle: 'Official announcements, examination updates and campus news from the school office.',
  crumb: 'News & Notices',
  crumbHref: 'news.html'
})}

<section class="section">
  <div class="container">
    <div class="grid grid--2">${D.news.map(newsCard).join('')}</div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    ${sectionHead({ eyebrow: 'Notice board', title: 'All active notices' })}
    <div class="table-wrap reveal">
      <table>
        <thead><tr><th>Date</th><th>Category</th><th>Notice</th></tr></thead>
        <tbody>
          ${D.notices.map((n) => `<tr><td style="white-space:nowrap">${longDate(n.date)}</td><td><span class="badge">${n.tag}</span></td><td>${n.text}</td></tr>`).join('')}
        </tbody>
      </table>
    </div>
  </div>
</section>

${ctaBand()}`;

/* ----- News detail ----- */
function newsDetail(n) {
  const others = D.news.filter((x) => x.slug !== n.slug).slice(0, 2);
  return `
${pageHero({ title: n.title, subtitle: `${n.category} · ${longDate(n.date)}`, crumb: 'News', crumbHref: 'news.html' })}

<section class="section">
  <div class="container" style="max-width:900px">
    <div class="reveal" style="border-radius:16px;overflow:hidden;box-shadow:var(--shadow);margin-bottom:34px">
      <img src="${n.image}" alt="${n.title}" style="width:100%;aspect-ratio:16/9;object-fit:cover">
    </div>
    <div class="reveal">
      <span class="badge badge--saffron">${n.category}</span>
      <p class="lead" style="margin:16px 0 24px">${n.excerpt}</p>
      ${n.body.map((p) => `<p>${p}</p>`).join('')}
      <hr class="hr">
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a class="btn btn--outline btn--sm" href="news.html">${icon('arrow')} Back to all updates</a>
        <a class="btn btn--primary btn--sm" href="contact.html">Contact the office</a>
      </div>
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    ${sectionHead({ eyebrow: 'More updates', title: 'You may also like' })}
    <div class="grid grid--2">${others.map(newsCard).join('')}</div>
  </div>
</section>`;
}

/* ----- Gallery ----- */
const galleryBody = `
${pageHero({
  title: 'Photo gallery',
  subtitle: 'Moments from classrooms, the playground and campus life.',
  crumb: 'Gallery',
  crumbHref: 'gallery.html'
})}

<section class="section">
  <div class="container">
    <div class="gallery-grid">${galleryGrid()}</div>
    <p class="note" style="margin-top:24px;max-width:760px">The gallery is managed from the admin panel in the PHP application — school staff can upload, caption and delete photographs without touching code. Images shown here are representative.</p>
  </div>
</section>

${ctaBand()}`;

/* ----- Contact ----- */
const contactBody = `
${pageHero({
  title: 'Contact the school',
  subtitle: 'Visit us at Guptakashi, call the office, or send an enquiry from this page.',
  crumb: 'Contact',
  crumbHref: 'contact.html'
})}

<section class="section">
  <div class="container contact-grid">
    <div>
      <span class="eyebrow">School office</span>
      <h2>We are here to help</h2>
      <p class="lead" style="margin-bottom:26px">For admission queries, transfer certificates, documents or any other request, reach the office during working hours.</p>
      <ul class="info-list">
        <li><span class="ico">${icon('pin')}</span><div><b>Address</b><span>${D.school.address}</span></div></li>
        <li><span class="ico">${icon('phone')}</span><div><b>Telephone</b><a href="tel:${D.school.phone.replace(/\s/g, '')}">${D.school.phone}</a></div></li>
        <li><span class="ico">${icon('mail')}</span><div><b>Email</b><a href="mailto:${D.school.email}">${D.school.email}</a></div></li>
        <li><span class="ico">${icon('clock')}</span><div><b>Office hours</b><span>${D.school.hours}</span></div></li>
      </ul>
      <div class="map-embed">
        <iframe title="School location on Google Maps" src="https://www.google.com/maps?q=${D.school.mapQuery}&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>

    <div class="form-card reveal">
      <h2 style="font-size:1.35rem">Send an enquiry</h2>
      <p style="font-size:.9rem;color:var(--muted)">All fields marked * are required. The office replies within two working days.</p>
      <form data-demo-form novalidate>
        <div class="alert form-status" hidden></div>
        <div class="field-row">
          <div class="field">
            <label for="name">Full name *</label>
            <input id="name" name="name" type="text" required autocomplete="name" placeholder="Your name">
          </div>
          <div class="field">
            <label for="phone">Mobile number *</label>
            <input id="phone" name="phone" type="tel" required autocomplete="tel" placeholder="10-digit mobile">
          </div>
        </div>
        <div class="field">
          <label for="email">Email address</label>
          <input id="email" name="email" type="email" autocomplete="email" placeholder="you@example.com">
        </div>
        <div class="field">
          <label for="subject">Subject *</label>
          <select id="subject" name="subject" required>
            <option value="">Select a subject</option>
            <option>Admission enquiry</option>
            <option>Transfer certificate</option>
            <option>Documents / certificates</option>
            <option>Transport &amp; bus route</option>
            <option>Scholarship</option>
            <option>Other</option>
          </select>
        </div>
        <div class="field">
          <label for="message">Message *</label>
          <textarea id="message" name="message" required placeholder="Write your message here…"></textarea>
        </div>
        <button class="btn btn--primary" type="submit">Send enquiry ${icon('arrow')}</button>
        <p class="form-note">This is the static demo. In the deployed PHP application the enquiry is stored in MySQL and the office can read it from the admin panel.</p>
      </form>
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    ${sectionHead({ eyebrow: 'Departments', title: 'Who to contact' })}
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
</section>`;

/* ----- 404 ----- */
const notFoundBody = `
<section class="page-hero">
  <div class="container">
    <h1>Page not found</h1>
    <p>The page you are looking for has moved or no longer exists.</p>
    <p style="margin-top:18px"><a class="btn btn--primary" href="index.html">${icon('home')} Back to home</a></p>
  </div>
</section>`;

/* ---------- write ---------- */
const pages = [
  { file: 'index.html', active: 'index.html', title: `${D.school.shortName} | Official website`, desc: 'Official website of PM SHRI Atal Utkrisht Government Inter College, Guptakashi, Uttarakhand — admissions, facilities, academics, news, events and contact information.', body: homeBody },
  { file: 'about.html', active: 'about.html', title: `About Us | ${D.school.shortName}`, desc: 'History, vision, mission, faculty and school profile of the PM SHRI Government Inter College, Guptakashi.', body: aboutBody },
  { file: 'facilities.html', active: 'facilities.html', title: `Facilities | ${D.school.shortName}`, desc: 'Smart classrooms, science laboratories, ICT lab, library, sports ground, safe drinking water and other campus facilities.', body: facilitiesBody },
  { file: 'academics.html', active: 'academics.html', title: `Academics | ${D.school.shortName}`, desc: 'Classes VI to XII under the Uttarakhand Board — subject matrix, assessment pattern and learning support.', body: academicsBody },
  { file: 'admissions.html', active: 'admissions.html', title: `Admissions 2026-27 | ${D.school.shortName}`, desc: 'Admission process, required documents, fee structure, downloadable forms and FAQs for session 2026-27.', body: admissionsBody },
  { file: 'achievements.html', active: 'achievements.html', title: `Achievements | ${D.school.shortName}`, desc: 'Board results, sports titles and recognitions earned by students of the school.', body: achievementsBody },
  { file: 'events.html', active: 'events.html', title: `Events | ${D.school.shortName}`, desc: 'Upcoming sports meet, annual function, science exhibition and the school calendar.', body: eventsBody },
  { file: 'news.html', active: 'news.html', title: `News & Notices | ${D.school.shortName}`, desc: 'Latest news, announcements and the active notice board of the school.', body: newsBody },
  { file: 'gallery.html', active: 'gallery.html', title: `Photo Gallery | ${D.school.shortName}`, desc: 'Photographs of classrooms, playground and campus life.', body: galleryBody },
  { file: 'contact.html', active: 'contact.html', title: `Contact Us | ${D.school.shortName}`, desc: 'Address, telephone, email, office hours, map and enquiry form of the school at Guptakashi.', body: contactBody }
];

fs.mkdirSync(OUT, { recursive: true });

pages.forEach((p) => {
  fs.writeFileSync(path.join(OUT, p.file), shell(p));
});

D.news.forEach((n) => {
  fs.writeFileSync(
    path.join(OUT, `news-${n.slug}.html`),
    shell({
      title: `${n.title} | ${D.school.shortName}`,
      desc: n.excerpt,
      active: 'news.html',
      body: newsDetail(n)
    })
  );
});

fs.writeFileSync(path.join(OUT, '404.html'), shell({
  title: `Page not found | ${D.school.shortName}`,
  desc: 'Page not found.',
  active: '',
  body: notFoundBody
}));

/* robots + sitemap */
fs.writeFileSync(path.join(OUT, 'robots.txt'), 'User-agent: *\nAllow: /\n');
const urls = pages.map((p) => p.file).concat(D.news.map((n) => `news-${n.slug}.html`));
fs.writeFileSync(path.join(OUT, 'sitemap.xml'), `<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
${urls.map((u) => `  <url><loc>${u}</loc></url>`).join('\n')}
</urlset>
`);

/* favicon */
fs.writeFileSync(path.join(OUT, 'assets', 'img', 'favicon.svg'), `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">
  <rect width="64" height="64" rx="14" fill="#0b2f66"/>
  <path d="M32 10 54 22 32 34 10 22Z" fill="#ff9933"/>
  <path d="M18 27v11c0 5 6 9 14 9s14-4 14-9V27L32 37Z" fill="#fff"/>
</svg>`);

console.log(`Built ${pages.length + D.news.length + 1} pages into ${OUT}`);

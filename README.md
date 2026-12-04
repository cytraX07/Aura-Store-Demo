# PM SHRI Atal Utkrisht Government Inter College, Guptakashi — Official Website

A complete, production-ready school website built for **PM SHRI Atal Utkrisht Government Inter College,
Guptakashi, Rudraprayag, Uttarakhand** — responsive front-end for students, parents and visitors,
plus a PHP/MySQL admin panel so school staff can publish news, notices, events, achievements and photos
without touching code.

> **Live demo:** https://cytrax07.github.io/pmshri-guptakashi-school-website/
> **Pages deployment:** `.github/workflows/deploy-pages.yml` publishes `docs/` on every push.
> If the site still shows an older build, set **Settings → Pages → Build and deployment → Source = GitHub Actions**
> once, then re-run the workflow (Actions → *Deploy website to GitHub Pages* → Re-run).
> **Stack:** PHP 8 · MySQL · HTML5 · CSS3 · JavaScript (vanilla) · Bootstrap-style responsive grid

---

## 1. What is in this repository

| Path | Contents |
| --- | --- |
| `docs/` | Static demo of the website (GitHub Pages). Same design as the PHP app, no server required. |
| `php-app/` | The deployable website: PHP pages + MySQL schema + admin panel. |
| `php-app/database/schema.sql` | Full database schema with sample content and a seeded admin user. |
| `proposal/` | Client proposal document (Markdown + printable HTML/PDF-ready). |
| `tools/` | Build scripts: static site generator (`build-static.js`) and asset sync (`sync-assets.js`). |

The static demo and the PHP application share one stylesheet and one JavaScript file, so the two
versions look and behave identically. `docs/` is the canonical source for `assets/`; run
`node tools/sync-assets.js` after editing CSS or JS.

---

## 2. Site map

**Public pages:** Home · About Us · Facilities · Academics · Admissions · Achievements · Events ·
News & Notices (with individual news pages) · Photo Gallery · Contact · 404

**Admin panel:** Dashboard · News · Notices (ticker) · Events · Achievements · Gallery uploads ·
Contact enquiries inbox

---

## 3. Key features

**For visitors**

- Fully responsive layout (desktop, tablet and mobile) with an accessible mobile menu.
- Sticky navigation, scrolling notice ticker, animated statistics and scroll-reveal sections.
- News listing with individual article pages and "related updates".
- Photo gallery with keyboard-accessible lightbox.
- Contact form with server-side validation, CSRF protection and stored enquiries.
- Admission page with process steps, document checklist, fee table, downloadable PDFs and FAQs.
- Google Maps embed, office hours, department contact table.
- SEO basics: per-page titles/descriptions, Open Graph tags, `sitemap.xml`, `robots.txt`, favicon.
- Accessible: skip link, ARIA labels, visible focus rings, `prefers-reduced-motion` support.

**For the school (admin panel)**

- Secure login (bcrypt password hashing, session regeneration, failed-attempt throttling).
- Create / edit / delete news posts with image upload (max 3 MB, MIME validated).
- Add or hide notices that appear instantly in the ticker.
- Manage events, achievements, gallery photos and the downloads list.
- Read, open and delete enquiries from the contact form; unread counter in the sidebar.
- All destructive actions require confirmation; every form is CSRF-protected.

---

## 4. Running the static demo locally

```bash
# any static file server works
npx serve docs          # or: python3 -m http.server --directory docs 8000
```

Rebuild the static pages after editing `tools/site-data.js`:

```bash
node tools/build-static.js
```

---

## 5. Deploying the PHP application

Full step-by-step instructions (cPanel, phpMyAdmin, database import, permissions, hardening) are in
[`php-app/README.md`](php-app/README.md).

Short version:

1. Upload the contents of `php-app/` to `public_html/`.
2. Create a MySQL database and import `database/schema.sql`.
3. Edit `includes/config.php` with the database credentials and the site URL.
4. Make `assets/uploads/` writable (755/775).
5. Sign in at `/admin/login.php` with `admin` / `Admin@123` and **change the password immediately**.

---

## 6. Browser support

Chrome, Edge, Firefox and Safari (last two versions), plus Android and iOS browsers.
No jQuery, no build step, no external CSS framework — the pages load with a single CSS and JS file.

---

## 7. Credits

Designed and developed by **Affan Raza** as a fixed-scope project for the school website requirement
posted on a freelance marketplace (Budget ₹15,000 · 1–2 weeks · PHP / MySQL / HTML / CSS / Bootstrap / JavaScript).

Content on the demo is representative sample data; school management can replace it from the admin panel.

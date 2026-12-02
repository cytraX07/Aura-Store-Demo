# Website Development Proposal
## PM SHRI Atal Utkrisht Government Inter College, Guptakashi (Uttarakhand)

**Prepared for:** Anshu Tiwari — Project Owner

**Prepared by:** Affan Raza — Web Developer

**Project reference:** Tech & Development / Web Development · Fixed price · Entry level

**Budget agreed:** ₹15,000 (Indian Rupees Fifteen Thousand only)

**Timeline:** 1–2 weeks (10 working days)

**Proposal date:** 2 December 2026

**Validity:** 15 days from the proposal date

---

## 1. Executive summary

This proposal covers the design and development of an official, mobile-friendly website for PM SHRI
Atal Utkrisht Government Inter College, Guptakashi, Rudraprayag, Uttarakhand.

The website gives the school a single, reliable online address where students, parents, guardians and
visitors can find admission information, facilities, academic details, achievements, events, notices
and contact information — on any device, at any time.

The build includes two parts: a responsive public website (PHP + MySQL) and a password-protected
admin panel that lets school staff publish news, notices, events, achievements and photographs
themselves, without depending on a developer for every update.

A complete working demo is already online and can be reviewed before any payment is made:
**Live preview:** https://cytrax07.github.io/pmshri-guptakashi-school-website/

---

## 2. Live demo — review the website before you pay

A complete working version of the website is already online. Nothing needs to be installed and no
login is required: open the link below on a phone or a laptop and judge the design, the navigation
and the content yourself.

**Demo link:** https://cytrax07.github.io/pmshri-guptakashi-school-website/

![Scan to open the demo on a phone](https://raw.githubusercontent.com/cytraX07/Aura-Store-Demo/412c2387e4724a26e1fbe33313677d401ac2d874/proposal/assets/demo-qr.png)

**What to look at (five minutes):**

- Open the home page on a phone — the menu button, the notice ticker and the admission band.
- Visit **Admissions** — process steps, document checklist, fee table and downloadable forms.
- Open **News & Notices**, then any article — the full update page and related news.
- Try **Facilities**, **Achievements** and **Events** — every card and table is live content.
- Open **Gallery** and tap a photograph — the lightbox viewer.
- Send a message from **Contact** — the enquiry form validates the input before submitting.

**What the demo contains.** Real photographs, text and notices are supplied by the school. Until then
the demo runs on representative sample content, so the design can be reviewed and approved without
waiting. After approval the same design is filled with the school's own material — nothing about the
layout changes.

**Two notes.** The demo reflects the front-end of the website; the admin panel is not published
publicly for security reasons and is demonstrated during the training session. If the school network
blocks the link, the same site opens offline from `Static-Demo/index.html` inside the project archive.

**Preview of the visual treatment used across the site:**

![Home page hero — the campus under the Garhwal Himalaya](https://raw.githubusercontent.com/cytraX07/Aura-Store-Demo/412c2387e4724a26e1fbe33313677d401ac2d874/docs/assets/img/hero-campus.jpg)

![Facilities and smart-classroom section](https://raw.githubusercontent.com/cytraX07/Aura-Store-Demo/412c2387e4724a26e1fbe33313677d401ac2d874/docs/assets/img/smart-class.jpg)

![Sports and campus-life gallery imagery](https://raw.githubusercontent.com/cytraX07/Aura-Store-Demo/412c2387e4724a26e1fbe33313677d401ac2d874/docs/assets/img/activity.jpg)

---

## 3. Understanding of the requirement

The brief asks for a responsive and user-friendly official website that provides information about
the school, its facilities, educational activities, announcements, achievements, events and latest
news, with contact information and important links.

Reading between the lines of that brief, a school website has to solve three practical problems:

**For parents and students — clarity.** What is the school, what does it offer, how does admission
work, what documents are needed, when is the last date, who do I call? These answers must be
reachable in two taps on a phone.

**For visitors and the district administration — credibility.** The school has real achievements,
results, facilities and photographs. They need a professional presentation that reflects the
institution, not a template with placeholder text.

**For the school office — independence.** News, notices, results and photographs change every month.
If every change requires a developer, the website goes stale within a quarter. The site therefore
needs a simple admin panel that a clerk can operate after a short training session.

The following are treated as requirements for delivery:

- Responsive design for desktop, tablet and mobile devices.
- School information and introduction, including establishment, board affiliation and location.
- Facilities and educational activities sections.
- Admission announcements and admission information, with downloadable forms.
- Achievements and events showcase.
- Latest news and updates, with individual article pages.
- Contact information, enquiry form, map and important links.
- A scalable foundation on PHP and MySQL so the site can grow without a rebuild.

---

## 4. Proposed solution

A ten-page public website with a dynamic content layer and a five-module admin panel.

### 4.1 Site map

| Page | Purpose | Content managed from admin |
| --- | --- | --- |
| Home | First impression: hero image, school introduction, key statistics, facilities preview, latest news, upcoming events, achievements, gallery | News, notices, events, achievements, gallery, facilities |
| About Us | History, vision, mission, values, principal's message, school profile table, faculty | Static content |
| Facilities | All campus facilities — smart classrooms, laboratories, ICT lab, library, sports, water, sanitation, mid-day meal, transport, safety | Facility list |
| Academics | Programme structure (VI–VIII, IX–X, XI–XII), subject matrix, assessment pattern, learning support | Static content |
| Admissions | Admission process in four steps, document checklist, fee table, downloadable forms, FAQs | Downloads list |
| Achievements | Awards, district and state recognition, board result table | Achievement list |
| Events | Upcoming programmes with date, time and venue, annual calendar | Event list |
| News & Notices | News listing with article pages, notice board table, pagination | News + notices |
| Photo Gallery | Campus photographs with lightbox viewer | Gallery photos |
| Contact | Address, phone, email, office hours, Google Map, enquiry form, department contact table | Enquiries inbox |
| 404 | Friendly "page not found" page with a route back to the home page | — |

### 4.2 Admin panel (content management)

Reached at `/admin/login.php`, protected by username and password.

| Module | What the school can do |
| --- | --- |
| Dashboard | See content counts, unread enquiries and quick actions |
| News | Create, edit, publish or unpublish, and delete news posts with a featured image |
| Notices | Add, edit, hide or delete the one-line notices that scroll across the top of every page |
| Events | Add functions with date, time, venue and description; hide past events |
| Achievements | Record year-wise awards and results |
| Gallery | Upload, caption and delete photographs |
| Enquiries | Read contact-form messages, mark as read and delete them |

### 4.3 How each requirement in the brief is met

| Requirement in the brief | How this proposal delivers it |
| --- | --- |
| Responsive and user-friendly website | Fluid grid with dedicated breakpoints at 1080 px, 900 px and 620 px; tested on Chrome, Firefox, Safari, Edge and Android/iOS browsers; one CSS file, no heavy framework |
| School information and introduction | Dedicated About page with history, vision, mission, values, principal's message and a school profile table |
| Facilities and educational activities | Facilities page with twelve documented facilities; Academics page with streams, subject matrix and assessment pattern |
| Admission announcements and information | Home-page ticker and admission band, a full Admissions page with process, documents, fees, downloads and FAQs |
| Achievements and events showcase | Achievements page with year-wise cards and a board-result table; Events page with upcoming programmes and an annual calendar |
| Latest news and updates | News module with listing, pagination, individual article pages, related updates and an RSS-ready data model |
| Contact information and important links | Contact page with phone, email, address, hours, Google Map embed, department table, footer quick links and social icons |
| Robust technical foundation | PHP 8 + MySQL, PDO prepared statements, CSRF protection, bcrypt passwords, validated image uploads |

---

## 5. Design approach

**Visual identity.** The palette is drawn from the school and the scheme it belongs to: deep navy for
authority, saffron as the accent, green for positive actions and neutral greys for body text. The
layout is clean and editorial rather than decorative — large photographs, generous white space and
clear typographic hierarchy.

**Typography.** Inter for the interface, Noto Sans Devanagari for Hindi headings so the school name is
rendered correctly. System fonts are used as a fallback, so the site remains fast on slow hill-network
connections.

**Mobile first.** More than 80% of visitors to a school website arrive on a phone. Navigation collapses
into a single button, tables become horizontally scrollable instead of breaking the layout, touch
targets are at least 44 px, and images are compressed and lazy-loaded.

**Accessibility.** Skip-to-content link, semantic headings, ARIA labels on navigation and icon buttons,
visible focus rings, colour contrast above WCAG AA for body text, and support for
`prefers-reduced-motion`.

**Speed.** No jQuery, no CSS framework, no page builder. One stylesheet, one small JavaScript file,
compressed images and long-lived caching headers — the home page should load in under two seconds on
a 4G connection.

**Search engine basics.** Unique title and description per page, Open Graph tags for WhatsApp and
Facebook sharing, descriptive `alt` text, `sitemap.xml`, `robots.txt` and HTTPS throughout.

---

## 6. Technology stack

| Layer | Technology | Why |
| --- | --- | --- |
| Server-side | PHP 8.0+ (PDO) | Runs on any shared hosting the school already pays for; no licensing cost |
| Database | MySQL 5.7+ / MariaDB 10.3+ | Standard on cPanel hosting; easy backups through phpMyAdmin |
| Mark-up | HTML5 | Semantic, accessible structure |
| Styling | CSS3 with a responsive grid (Bootstrap-compatible utility patterns) | Complete control over the visual identity without framework bloat |
| Interactivity | Vanilla JavaScript (ES5-safe) | No dependency upgrades to maintain; works on older Android browsers |
| Icons | Inline SVG sprite | No icon-font requests, crisp on all screens |
| Maps | Google Maps embed | Free, no API key required for the school's use case |
| Hosting | Any Linux shared hosting with PHP + MySQL (e.g. Hostinger, cPanel) | Lowest possible running cost for a government school |

No paid subscription, no proprietary page builder and no lock-in: the school owns the source code
and can host it anywhere.

---

## 7. Deliverables

1. Complete website source code (PHP, HTML, CSS, JavaScript) — ready to upload.
2. MySQL database schema with sample content (`schema.sql`), importable through phpMyAdmin.
3. Admin panel with a seeded administrator account.
4. Downloadable PDFs: admission form, examination time table, school calendar, syllabus summary.
5. This proposal, a deployment guide and a short user manual for the office staff.
6. Live demo link and the complete project archive (ZIP) for handover.
7. One online training session (45–60 minutes) for up to three staff members.
8. 30 days of post-launch support for bug fixes.

---

## 8. Project timeline (10 working days)

| Day | Phase | Activity | Output |
| --- | --- | --- | --- |
| 1 | Discovery | Requirement confirmation, content checklist handed to the school, sitemap sign-off | Approved sitemap |
| 2–3 | Design | Home page and inner-page design in the browser, colour and type system, mobile layout | Design preview link |
| 4–6 | Development I | Public pages: home, about, facilities, academics, admissions, achievements, events | Working pages |
| 6–7 | Development II | News module, gallery, contact form, database integration | Dynamic pages |
| 8 | Admin panel | Login, news, notices, events, achievements, gallery, enquiries inbox | Working admin panel |
| 9 | Content & QA | Sample content entry, responsive testing on real devices, cross-browser checks, form testing, speed and accessibility pass | QA report |
| 10 | Launch & handover | Upload to hosting, database import, HTTPS, final checks, training session, handover of credentials and source archive | Live website |

Milestones: **design approval on day 3**, **development preview on day 6**, **final acceptance on day 10**.
The timeline assumes the school's content and hosting credentials are available by day 1 (see §11).

---

## 9. Commercials

### 9.1 Project cost

| Item | Amount |
| --- | --- |
| Website design and development (10 pages + admin panel) | ₹12,000 |
| Database design, content entry and PDF forms | ₹1,500 |
| Deployment, HTTPS, testing and staff training | ₹1,500 |
| **Total project cost (fixed)** | **₹15,000** |

GST is not applicable on this invoice. No hidden charges: the quoted amount covers everything listed
in §7.

### 9.2 Payment schedule

| Milestone | Share | Amount | When |
| --- | --- | --- | --- |
| Booking | 40% | ₹6,000 | On proposal acceptance, to schedule the work |
| Design & development preview | 30% | ₹4,500 | On delivery of the working preview link (day 6) |
| Final handover | 30% | ₹4,500 | After the website is live and accepted |

Payment by UPI or bank transfer. An invoice with the payment reference is issued at every milestone.

### 9.3 Optional services (not included in the fixed price)

| Service | Price |
| --- | --- |
| Domain registration (.in ≈ ₹500–₹800/yr, .org/.com ≈ ₹900–₹1,500/yr) | At actual cost + ₹200 handling |
| Hosting for one year (1 GB SSD, PHP + MySQL, SSL, daily backup) | ≈ ₹1,500–₹2,500/year, billed at actual |
| Additional pages beyond the ten listed (each) | ₹750 per page |
| Additional Indian language version of the site | ₹2,000 |
| Annual maintenance after the free 30 days — updates, backups, security patches, up to 6 content changes/month | ₹2,000 per year |
| Online admission enquiry with Excel export and email alerts | ₹1,500 |

Hosting and domain are billed at actual cost; the school may also use hosting it already owns.

---

## 10. Quality assurance and acceptance

Before handover the following checks are performed and reported:

**Functionality** — every navigation link and button; contact form submission stored in the database
and visible in the admin inbox; admin login, create, edit and delete flows for each module; image
upload within the size limit; pagination and news detail pages.

**Responsive layout** — 360 px, 390 px, 768 px, 1024 px, 1280 px and 1440 px widths on Chrome,
Firefox, Edge and Safari; Android and iOS device checks.

**Accessibility** — keyboard-only navigation, focus visibility, image alt text, form labels, colour
contrast, heading order.

**Performance** — image compression, lazy loading, caching headers; target under two seconds for the
home page on 4G.

**Security** — SQL injection attempt on the contact form, XSS attempt in a news title, CSRF token
check, direct access to `includes/` and `database/` directories, and a check that admin pages redirect
to the login screen when signed out.

Acceptance is confirmed when the site is live on the school's hosting, the pages listed in §4.1 render
correctly on desktop and mobile, and the admin panel allows the office to publish a news item without
developer help.

---

## 11. What we need from the school

To hold the 10-day schedule, the following are required from the school by day 1:

1. School photographs (campus, classrooms, activities) — at least 8, preferably 15–20.
2. Final text for About, Principal's message, History, Vision and Mission (or approval to use the draft).
3. List of facilities, achievements, upcoming events and current notices.
4. Admission details: process, documents, last dates, fee position.
5. Contact details: phone, email, office hours, map location, any official social pages.
6. Hosting and domain credentials (cPanel access), or approval to arrange hosting at cost.
7. Name and contact of one staff member who will be trained as the content editor.

Until the real material arrives, the website is populated with clearly marked sample content so the
design can be reviewed and approved without delay.

---

## 12. Terms and conditions

1. **Validity** — this proposal is valid for 15 days from the date on the first page.
2. **Scope** — the price covers the pages, features and services listed in §4 and §7. Additional
   requirements are estimated separately and approved in writing before work begins.
3. **Revisions** — two rounds of design revisions are included. Further rounds or a change of
   direction after design approval are billed at ₹500 per revision round.
4. **Content** — the school is responsible for the accuracy of the information and photographs it
   supplies, and for holding the right to publish them.
5. **Timeline** — the 10-day schedule starts on the booking payment and on receipt of content and
   hosting access. Delays in content delivery shift the delivery date accordingly.
6. **Payment** — milestone payments as per §9.2. Work may be paused if a milestone payment is overdue
   by more than seven days.
7. **Support** — 30 days of free bug fixing after go-live. Content changes, new features and hosting
   issues after that period are covered by the maintenance option or quoted separately.
8. **Ownership** — full ownership of the source code, design and database transfers to the school on
   receipt of the final payment. Until then the work remains the property of the developer.
9. **Portfolio** — the developer may display the project in a portfolio and link to the live site
   unless the school requests otherwise in writing.
10. **Confidentiality** — school data, credentials and unpublished content are treated as confidential
    and are not shared with third parties.
11. **Third-party services** — domain, hosting, Google Maps and email services are governed by their
    own providers' terms; the developer is not liable for their outages.

---

## 13. Why this proposal

- **Working demo, not mock-ups.** The live preview link shows every page and the responsive behaviour
  before the first payment.
- **Built for a government school.** No paid subscriptions, no page-builder licences; the site runs on
  the cheapest shared hosting and remains maintainable by any PHP developer.
- **The office stays independent.** A trained clerk can publish a notice in under two minutes.
- **Real security, not a formality.** Prepared statements, CSRF tokens, hashed passwords and validated
  uploads are part of the base build, not an upgrade.
- **Documented handover.** Deployment guide, database schema and a support window, so the school is
  never stranded if the relationship ends.

**References:** live demo — https://cytrax07.github.io/pmshri-guptakashi-school-website/ ; source archive — provided on
handover.

---

## 14. Acceptance

I/we accept the proposal “Website Development — PM SHRI Atal Utkrisht Government Inter College,
Guptakashi” for a fixed project cost of **₹15,000**, with the payment schedule in §9.2 and the terms
in §12.

| | Client | Developer |
| --- | --- | --- |
| Name | Anshu Tiwari | Affan Raza |
| Role | Project Owner | Web Developer |
| Signature | ______________________ | ______________________ |
| Date | ______________________ | ______________________ |

---

### Annexure A — Page-by-page content checklist

| Page | Sections required |
| --- | --- |
| Home | Hero, statistics, about preview, facility highlights, latest news, events, achievements, gallery, admission call-to-action |
| About Us | Story, vision, mission, values, principal's message, profile table, faculty |
| Facilities | Twelve facility cards, PM SHRI digital-learning feature block |
| Academics | Stage cards, subject matrix table, assessment pattern, learning support |
| Admissions | Alert banner, four process steps, document checklist, fee table, downloads, FAQs |
| Achievements | Six achievement cards, board-result table |
| Events | Upcoming events, annual calendar table |
| News | News grid with pagination, notice board table |
| Gallery | Photo grid with lightbox |
| Contact | Address block, enquiry form, map, department table |

### Annexure B — Database tables

`settings`, `admins`, `news`, `notices`, `events`, `achievements`, `facilities`, `gallery`,
`downloads`, `messages`.

### Annexure C — Assumptions

- The school provides its own photographs; stock images are used only in the demo.
- Hindi content is supplied in final form; the developer does not translate school records.
- Hosting is Linux shared hosting with PHP 8 and MySQL; Windows hosting is not supported.
- Google Maps is embedded without an API key, which is sufficient for a single marker.
- Email delivery (contact-form notifications) depends on the hosting provider's mail service.

---

*Thank you for the opportunity. I am available to start on acceptance and can deliver the demo link
within three working days.*

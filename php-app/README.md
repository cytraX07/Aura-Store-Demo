# PM SHRI GIC Guptakashi — PHP / MySQL application

The deployable version of the school website. Everything runs on ordinary shared hosting
(cPanel / DirectAdmin) with PHP 8.0+ and MySQL 5.7+ / MariaDB 10.3+.

---

## 1. Requirements

| Item | Minimum |
| --- | --- |
| PHP | 8.0 (8.1–8.3 tested) with `pdo_mysql`, `mbstring`, `fileinfo` |
| MySQL / MariaDB | 5.7 / 10.3 |
| Apache | 2.4 with `mod_rewrite` (`.htaccess` included) |
| TLS | Free Let's Encrypt certificate from the hosting panel |

No Composer, no Node, no build step. Upload → import database → edit one config file.

---

## 2. Folder structure

```
php-app/
├── index.php                 Home
├── about.php                 About Us
├── facilities.php            Facilities (from DB)
├── academics.php             Academics
├── admissions.php            Admissions + downloadable forms (from DB)
├── achievements.php          Achievements (from DB)
├── events.php                Events (from DB)
├── news.php                  News listing + notice board (paginated)
├── news-single.php           Single news article by slug
├── gallery.php               Photo gallery (from DB)
├── contact.php               Contact page + enquiry form handler
├── 404.php                   Friendly error page
├── .htaccess                 Security headers, caching, compression, error page
├── includes/
│   ├── config.php            ← EDIT THIS: DB credentials, site URL
│   ├── db.php                PDO connection
│   ├── functions.php         Query helpers, CSRF, uploads, flash messages
│   ├── icons.php             Inline SVG icon set
│   ├── header.php            Shared header / navigation / ticker
│   └── footer.php            Shared footer
├── admin/                    Password-protected admin panel
│   ├── login.php  logout.php  index.php (dashboard)
│   ├── news.php  notices.php  events.php  achievements.php
│   ├── gallery.php  messages.php
│   ├── includes/  (auth.php, header.php, footer.php)
│   └── assets/admin.css
├── assets/
│   ├── css/style.css         Public stylesheet
│   ├── js/main.js            Public JavaScript
│   ├── img/                  Logo, hero and section images
│   ├── downloads/            Admission form, time table, calendar, syllabus (PDF)
│   └── uploads/              Admin-uploaded images (must be writable)
└── database/schema.sql       Schema + sample content + admin users
```

---

## 3. Installation (cPanel)

### Step 1 — Upload the files

1. Open **cPanel → File Manager** and go to `public_html/`.
2. Upload `php-app.zip` (or the whole folder) and extract it so `index.php` sits directly inside
   `public_html/`.
3. If the site must live in a sub-folder (e.g. `public_html/school`), keep the same structure.

### Step 2 — Create the database

1. **cPanel → MySQL Databases** → create a database, e.g. `pmshri_school`.
2. Create a database user with a strong password and add it to the database with **All Privileges**.
3. Note the full names, which usually carry the account prefix:
   `cpuser_pmshri_school`, `cpuser_pmshri_user`.

### Step 3 — Import the schema

1. **cPanel → phpMyAdmin** → select the database.
2. **Import** → choose `database/schema.sql` → **Go**.
3. The script creates every table and inserts the sample content, the downloads list and two admin
   accounts. It also contains `CREATE DATABASE ... pmshri_school`; if your database has a prefixed
   name, delete those two lines (`CREATE DATABASE` / `USE`) before importing.

### Step 4 — Configure the application

Open `includes/config.php` in the File Manager editor and set:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'cpuser_pmshri_school');
define('DB_USER', 'cpuser_pmshri_user');
define('DB_PASS', 'your-strong-password');
define('SITE_URL', 'https://pmshriguptakashi.edu.in');   // no trailing slash
```

Set `APP_ENV` to `local` while testing (shows PHP errors) and back to `production` before launch.

### Step 5 — Permissions

```
assets/uploads/    → 755 (or 775)  writable by the web server
assets/downloads/  → 755           read only
includes/          → 750           not browsable (also blocked by .htaccess)
database/          → 750           blocked by .htaccess
```

### Step 6 — Sign in

Open `https://your-domain/admin/login.php`.

| Username | Password | Role |
| --- | --- | --- |
| `admin` | `Admin@123` | admin |
| `editor` | `Editor@123` | editor |

**Change both passwords immediately** — the hashes in `schema.sql` are public. To generate a new hash:

```php
<?php echo password_hash('YourNewPassword', PASSWORD_DEFAULT);
```

Run it once, paste the result into the `admins.password_hash` column (phpMyAdmin), then delete the
helper file.

### Step 7 — HTTPS and email

1. Enable the hosting panel's free **AutoSSL / Let's Encrypt** certificate.
2. Force HTTPS (cPanel → Domains → *Force HTTPS Redirect*).
3. Create the mailbox `office@your-domain` and update the email in **Admin → Settings** (or the
   `settings` table) so enquiries and contact links point to a real inbox.

---

## 4. Everyday use (school office)

| Task | Where |
| --- | --- |
| Publish a circular or result | Admin → **News** → *New post* |
| Add a line to the scrolling ticker | Admin → **Notices** |
| Add a function or holiday programme | Admin → **Events** |
| Add a trophy or board result | Admin → **Achievements** |
| Upload photographs | Admin → **Gallery** |
| Read parent enquiries | Admin → **Enquiries** (unread badge in the sidebar) |

Image rules: JPG / PNG / WebP, maximum 3 MB, recommended width 1600 px.

---

## 5. Security checklist before go-live

- [ ] `APP_ENV` set to `production`.
- [ ] Admin passwords changed; editor account deleted if unused.
- [ ] `includes/config.php` permissions set to 644 (owner-only edit).
- [ ] `database/` and `includes/` return 403 (verify in a browser).
- [ ] HTTPS enabled and forced.
- [ ] Weekly automatic backups enabled in cPanel (files + database).
- [ ] Directory listing disabled (`Options -Indexes`, already in `.htaccess`).
- [ ] Contact form tested end to end; enquiry visible in the admin inbox.

---

## 6. Backups and updates

- **Database:** phpMyAdmin → Export → SQL, or the hosting panel's scheduled backup.
- **Content:** all pages are generated from the database, so a database backup preserves news,
  notices, events, achievements, gallery captions and enquiries. Uploaded images live in
  `assets/uploads/` — back that folder up separately.

---

## 7. Troubleshooting

| Symptom | Fix |
| --- | --- |
| Blank page | Set `APP_ENV` to `local` to see the error; usually wrong DB credentials. |
| “Database connection failed” | Check the prefixed DB name/user in `config.php`. |
| Image upload fails | `assets/uploads/` is not writable, or the file is larger than 3 MB. |
| Styles missing | `assets/css/style.css` not uploaded, or `.htaccess` blocking it. |
| 500 error after upload | PHP version below 8.0 — switch the version in cPanel → *MultiPHP Manager*. |
| Login loop | Cookies blocked, or `session.save_path` not writable — ask the host. |

---

## 8. Technical notes

- PDO with prepared statements everywhere; no string-concatenated user input in SQL (LIMIT values
  are cast to `int`).
- Every state-changing form is protected by a CSRF token compared with `hash_equals()`.
- Passwords use `password_hash()` / `password_verify()` (bcrypt); sessions are regenerated on login.
- All output is escaped with `htmlspecialchars()` through the `e()` helper.
- Uploads are validated by real MIME type via `getimagesize()`, renamed randomly and stored outside
  the code path.
- Queries fail soft: if the database is unreachable the public pages render their chrome instead of
  exposing a stack trace.

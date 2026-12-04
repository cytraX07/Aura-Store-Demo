# How to publish this project on GitHub

Repository you created: **`pmshri-guptakashi-school-website`**

Everything needed is inside this ZIP. There are three ways to upload it — pick whichever is easiest.
After the upload, GitHub publishes the demo automatically and gives you a live link.

---

## What is inside

| Folder / file | What it is | Needed on GitHub? |
| --- | --- | --- |
| `docs/` | The demo website (HTML/CSS/JS) that GitHub Pages publishes | Yes |
| `php-app/` | The real PHP + MySQL website with admin panel | Yes — this is the deliverable source |
| `proposal/` | Client proposal: PDF, printable HTML, Markdown, QR code | Yes (nice to keep with the project) |
| `tools/` | Build scripts (static generator, asset sync, proposal builder) | Optional |
| `.github/workflows/deploy-pages.yml` | Publishes `docs/` to GitHub Pages on every push | Yes — this is what makes the live link work |
| `README.md`, `UPLOAD-GUIDE.md` | Project documentation | Yes |

---

## Method 1 — Upload from the browser (no software needed)

1. Extract the ZIP on your computer. You will get a folder named
   `pmshri-guptakashi-school-website`.
2. Open your repository on GitHub → **Add file ▾ → Upload files**.
3. Drag **everything inside** that folder (not the folder itself) into the upload box:
   `docs`, `php-app`, `proposal`, `tools`, `README.md`, `UPLOAD-GUIDE.md`, `.gitignore`, `.github`.
   - On Windows press `Ctrl + H` / on macOS `Cmd + Shift + .` inside the folder to see the hidden
     `.github` and `.gitignore` — drag those too.
   - If the browser refuses dot-folders, use Method 3 for `.github` only, or add the workflow file
     manually: **Add file → Create new file**, path `.github/workflows/deploy-pages.yml`.
4. Commit message: `Initial commit — school website` → **Commit changes**.

## Method 2 — GitHub Desktop

1. Extract the ZIP.
2. GitHub Desktop → **File → Add local repository** → choose the extracted folder.
   It will offer **create a repository** — accept, and set the name to
   `pmshri-guptakashi-school-website`.
3. Click **Publish repository** (untick “Keep this code private” so Pages can stay public).

## Method 3 — Command line (fastest and most reliable)

```bash
cd path/to/pmshri-guptakashi-school-website
git init
git add .
git commit -m "Initial commit — PM SHRI GIC Guptakashi school website"
git branch -M main
git remote add origin https://github.com/cytraX07/pmshri-guptakashi-school-website.git
git push -u origin main
```

---

## Turn on the live link (one time, 20 seconds)

The workflow file in `.github/workflows/` deploys the demo to GitHub Pages. To switch it on:

1. Repository → **Settings** → **Pages**.
2. Under **Build and deployment → Source**, choose **GitHub Actions**.
3. Go to the **Actions** tab → *Deploy website to GitHub Pages* → if it is not running,
   press **Re-run all jobs** (or push any small change).

Your live link will be:

**https://cytrax07.github.io/pmshri-guptakashi-school-website/**

The first deployment takes about a minute. Reload the link after the green tick appears.

> The same URL is printed in the proposal (`proposal/…-Proposal.pdf`), inside the QR code, and in
> the README — so the client always receives the correct address.

---

## Important: two different “websites” in this repo

| | Where it runs | Purpose |
| --- | --- | --- |
| `docs/` (static demo) | GitHub Pages — free, no server | Client preview. Content is fixed sample data; forms do not save. |
| `php-app/` (PHP + MySQL) | Any PHP hosting (cPanel/Hostinger) | The real website: news, notices, enquiries and photos are stored in the database and edited from the admin panel. |

GitHub Pages **cannot run PHP** — that is why the demo is a static copy. To go live with the full
system, follow `php-app/README.md` (upload → import `database/schema.sql` → edit
`includes/config.php` → `admin` / `Admin@123`).

---

## Nice touches after the upload

- **About panel:** add the description and the live link (Settings → *About* → ⚙).
- **Topics:** `php`, `mysql`, `school-website`, `admin-panel`, `responsive-design`,
  `github-pages`, `uttarakhand`, `pm-shri`.
- **Website field:** paste your Pages URL so it appears at the top of the repository.

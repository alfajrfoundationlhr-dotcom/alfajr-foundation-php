# AL-FAJR Foundation — PHP Site

## Setup

- **Database**: MySQL, database `alfajr_foundation_admin`. Credentials via env vars `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` — defaults to root@127.0.0.1 with no password.
- **Schema**: Run `admin/database/schema.sql` first, then apply update scripts in the same dir if adding new features (e.g. `update_projects_table.sql`, `update_settings_table.sql`).
- **No package manager** (no `composer.json`). Front-end deps loaded from CDN (Bootstrap 5, Font Awesome, Google Fonts).
- **No build step, no tests, no CI**.

## Architecture

### Front-end (single-page)

`index.php` includes section files from `pages/` — all sections on one page, anchor-linked (`index.php#about`, etc.):

```
includes/header.php → includes/navbar.php → pages/home.php → pages/about.php → pages/institutions.php → pages/projects.php → pages/media.php → pages/contact.php → includes/footer.php
```

- `home.php` also includes the remaining section files via PHP `include`.
- CSS: per-section files in `assets/css/*.css` loaded from `includes/header.php`.
- JS: `assets/js/main.js` (deferred).

### Admin (dual-entry)

There are **two parallel admin entry points**:
- `admin/index.php` — older, inline Bootstrap 5.3.3, uses `admin/includes/db.php` and `admin/includes/functions.php`.
- `admin/dashboard.php` — newer, uses `admin/includes/auth.php` (separate session re-validation), Bootstrap 5.3.7 + Bootstrap Icons.

Both use `includes/header.php`/`sidebar.php`/`footer.php` from `admin/includes/`.

**Auth**: Session-based with CSRF tokens. 30-minute timeout. Login at `admin/login.php`. Default admin: `admin` / bcrypt password from `schema.sql`.

## Database tables

`admin`, `settings`, `projects`, `institutions`, `media`, `donations`, `messages`, `news`, `pages`

Table schemas evolve via SQL migration files in `admin/database/`. Always check update scripts — the original `schema.sql` may be stale.

## CRUD conventions

- Each entity has `{entity}.php` (list), `{entity}-add.php` (create), `{entity}-edit.php` (update), `{entity}-delete.php` (delete).
- Forms include `<?= csrf_field() ?>` from `admin/includes/db.php`.
- Deletes use a POST form with `onsubmit="return confirm(...)"`.
- Upload images to `uploads/{entity}/`, max 2 MB, allowed: jpg/jpeg/png/webp.
- `includes/settings.php` loads site settings into global `$site` array and short variables (`$foundationName`, `$facebook`, etc.).

## Important quirks

- `includes/config.php` is **empty** — do not rely on it.
- Two overlapping `includes/functions.php` and `admin/includes/functions.php` — some helpers duplicated.
- Admin sidebar links point to `donations.php` (plural), but the file is `donations.php`; the old `admin/index.php` links to `donation.php` (singular). Check which exists.
- `admin/includes/auth.php` and `admin/includes/db.php` both start sessions — avoid double-including.
- All PHP files have `declare(strict_types=1)` in some but not all files; newer files use it consistently.
- `check_tags.py` is a standalone Python script for HTML tag validation (not part of any pipeline).
- Uploaded files are gitignored (`admin/uploads/**`).

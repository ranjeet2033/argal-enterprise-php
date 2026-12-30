# Project Audit — Argal Renewable Energy & Infrastructure Development Pvt. Ltd.

**Audit Date:** 2026-12-30  
**Workspace:** `C:\xampp\htdocs\argal-enterprise-php`  
**Local Runtime URL:** `http://localhost/argal-enterprise-php/`

---

## 1. Executive Summary

The workspace contains a lightweight, custom **PHP 8.1+ (no framework)** corporate website prototype styled with **Tailwind CSS Play CDN (v3.4.17)** and a custom CSS design-token stylesheet. It has a polished, dark-navy/emerald corporate theme, a working **Three.js WebGL interactive hero** with 4 environment scenes and Dusk/Day lighting toggle, a **D3/TopoJSON vector world map**, a JSON flat-file CMS (`data/cms_store.json`), basic server-side form handling, session-based admin auth, and partial EN/HI translation.

**Startup Status:** The site starts cleanly on XAMPP Apache (`http://localhost/argal-enterprise-php/`, HTTP `200`, zero console/network errors on desktop). **One startup runtime warning was found and fixed** prior to this audit: `includes/data.php` called `file_put_contents()` on `data/cms_store.json` without creating the missing `data/` directory first (fixed in `save_cms()`).

**Overall Readiness:** Strong visual foundation and working prototype (~11 routes), but **far short of a 70-page production corporate website**. Critical gaps include: no relational database, no responsive mobile/tablet navigation menu, broken subdirectory clean-URL routing, missing CSRF/rate-limiting/hardening features, hardcoded default admin password fallback, incomplete CMS (projects add/delete only; no edit, pages, jobs, media, or enquiries management), missing SMTP library, incomplete translations, and minimal SEO metadata.

---

## 2. Inventory of Existing Source Tree

| Path | Role | Status |
|---|---|---|
| `index.php` | Front controller / router (`11` routes) | Working via `?page=`; broken for clean URLs under subdirectory |
| `config.php` | Session init, `.env` loader, constants, CSRF, math spam challenge, language switch, `h()` helper | Working (minor security gaps noted below) |
| `.htaccess` | Apache rewrite to `index.php`, basic security headers, blocks `.env` & `cms_store.json` | Working, missing `data/` folder block & HSTS/CSP |
| `.env.example` | Environment template (`APP_ENV`, `CONTACT_EMAIL`, `ADMIN_EMAIL`, `ADMIN_PASSWORD_HASH`, `SMTP_*`) | Template only; **no `.env` file present** |
| `README.md` | 10-line quick-start guide | Minimal |
| `robots.txt` | Crawler rules & sitemap URL | Present (points to `argalrenewableenergy.com`) |
| `sitemap.xml` | Static sitemap with `10` URLs | Incomplete for 70-page target |
| `includes/data.php` | `I18N` dictionary (`en`, `hi`), `t()`, default seed data, `load_cms()`, `save_cms()` | Working (`mkdir` fix applied) |
| `includes/header.php` | HTML `<head>`, fonts, Tailwind CDN, conditional Three.js/D3, JSON-LD, top navbar, lang switcher | Desktop OK; **tablet/mobile nav broken** |
| `includes/footer.php` | 4-column corporate footer & conditional `hero3d.js` script | Working |
| `assets/css/style.css` | CSS variables (`--navy-primary`, `--emerald`, etc.), font rules, hero scrim, `.placeholder-pill`, dropdown hover | Working (minimal, 20 lines) |
| `assets/js/hero3d.js` | Three.js orthographic shader cross-fade hero with parallax, Dusk/Day mode & reduced-motion fallback | Working cleanly |
| `assets/images/*.jpg` | 5 raster images (`campus.jpg`, `solar_wind.jpg`, `bess.jpg`, `bridge.jpg`, `substation.jpg`) — all **1280×720 (16:9)**, 173–252 KB | Intact & loaded cleanly |
| `api/submit_form.php` | POST endpoint for forms + PDF/DOC/DOCX upload + JSON persistence + `@mail()` | Working prototype; no PHPMailer/SMTP auth |
| `data/cms_store.json` | Flat-file JSON store (created automatically by `load_cms()` fix) | Working prototype |
| `uploads/.htaccess` | Disables PHP execution in `uploads/` | Present (`uploads/` otherwise empty) |
| `pages/home.php` | WebGL hero, Corporate Overview, Proposed 250 MW card, 4 vertical cards | Complete visual baseline |
| `pages/about.php` | Banner + 2 placeholder cards (CMD message, Governance) | Placeholder / stub |
| `pages/renewable-energy.php` | Banner + 2 vertical cards | Minimal stub |
| `pages/power-grid.php` | Banner + 1 image (6 lines) | Minimal stub |
| `pages/infrastructure.php` | Banner + 1 image (6 lines) | Minimal stub |
| `pages/epc-engineering.php` | Banner + 6 lifecycle step tiles (14 lines) | Minimal stub |
| `pages/projects.php` | Filterable 5-project portfolio + single-project detail view | Working baseline |
| `pages/global-presence.php` | Banner + D3/TopoJSON world map (`177` paths, India + 10 target ISO codes) | Working visual |
| `pages/investors-partners.php` | Enquiry/registration form (`6` dropdown types) | Working form prototype |
| `pages/contact-careers.php` | Contact/Project/Career form with resume upload | Working form prototype (no job listings displayed!) |
| `pages/admin.php` | Admin login, project add/delete, read-only enquiry list | Prototype only |

---

## 3. Existing Environment & Runtime

- **PHP:** `8.2.12` (ZTS Visual C++ 2019 x64) via XAMPP
- **Loaded Extensions (relevant):** `curl`, `fileinfo`, `gd`, `intl`, `json`, `mbstring`, `mysqli`, `mysqlnd`, `openssl`, `PDO`, `pdo_mysql`, `pdo_sqlite`, `zip`
- **Web Server / DB running:** Apache (`httpd`) and MySQL (`mysqld`) active
- **Other tools available:** `node.exe`, `npm.ps1`, `composer.bat`
- **Syntax Check:** All `17` PHP files passed `php -l` with zero errors.
- **Git Status:** Workspace is **not** currently a Git repository. No `package.json` or `composer.json` exists.

---

## 4. Existing Design System & Theme Tokens (Preserve)

Defined in `assets/css/style.css` and `includes/header.php`:

- **Brand Palette:**
  - `--navy-primary: #071321` (header, footer, hero background, dark section headers)
  - `--navy-secondary: #0C1B2A` (dropdown panel, map backdrop)
  - `--deep-blue: #142B40` (logo badge, hover states)
  - `--emerald: #13B98D` (primary accent, CTAs, active nav, India map highlight)
  - `--cyan: #25BCD0` (secondary accent)
  - `--white: #F7F9FC` (page background)
  - `--muted: #A5B2BF` (secondary light-on-dark text)
  - `--light-bg: #F3F6F8` (alternating light section background)
- **Typography:** `Plus Jakarta Sans` (display/headings, weights 600–800) + `Inter` (body, weights 400–700) via Google Fonts.
- **Brand Mark:** Stylized `A` monogram square (`#142B40` bg, `#13B98D` border/text) paired with `ARGAL` / `RENEWABLE ENERGY & INFRASTRUCTURE`. No SVG/PNG logo file exists yet.
- **Signature Visual Pattern:** Interactive WebGL shader hero (`16:9` cover, dusk/day grading, mouse parallax, 4 environment switchers) with dark scrim and subtle `.placeholder-pill` amber badges for unverified/proposed content.

---

## 5. Browser Visual Audit Summary

Inspected via live browser at `http://localhost/argal-enterprise-php/`:

| Viewport | Status | Key Findings |
|---|---|---|
| **Desktop (`1440×900`)** | Good | Clean single-row header, WebGL hero & switchers work, 2-col overview + 4-col verticals + 4-col footer balanced. `0` console errors, `0` failed requests (`17` HTTP 200). Clicking outside the `Business Verticals` dropdown does not auto-close it. |
| **Tablet (`768×1024`)** | Issue | Primary `<nav>` is hidden (`hidden lg:flex`) with **no hamburger/mobile menu**, leaving tablet users with no header nav to core pages. Hero, cards (`2×2`), and footer stack cleanly with no horizontal overflow. |
| **Mobile (`375×812`)** | Issue | Header logo (`286px` wide) pushes `EN` and `हिन्दी` past the right edge (`388px` vs `360px` container), **visibly clipping `हिन्दी`**. Primary nav, `CMS`, and `Contact & Careers` are hidden with **no hamburger menu**. Hero/cards/footer stack cleanly in 1 column. |
| **`?page=projects`** | Good | 5 cards, 3-column grid on desktop, category filter pills, all 5 images loaded. |
| **`?page=global-presence`** | Good | D3/TopoJSON vector world map renders `177` `<path>` elements with India and target corridors highlighted. |
| **`/argal-enterprise-php/about`** | Broken | Returns HTTP `200` but **silently falls back to Home** because `index.php` compares the full path `argal-enterprise-php/about` against route key `about`. |

---

## 6. Feature-by-Feature Capability Matrix

| Capability | Current State | Assessment |
|---|---|---|
| **Routing** | Front controller (`11` routes) | Works with `?page=`; broken for clean URLs in subdirectory; no 404 page; no nested routes for 70 pages |
| **CMS** | Flat JSON file + basic `/admin` | Incomplete: projects add/delete only; no edit, no jobs CRUD (even though `jobs` exist in JSON), no pages/sections editor, no media library, no enquiry status/export |
| **Database** | None (JSON file only) | Needs migration to MySQL/MariaDB via PDO (XAMPP already running `mysqld` + `pdo_mysql`) |
| **Forms** | 2 pages posting to `api/submit_form.php` | Working prototype; CSRF + math spam check + PDF/DOC/DOCX upload; missing SMTP library (uses `@mail()`), rate limiting, MIME validation via `finfo`, download UI in admin |
| **Authentication** | Single hardcoded admin check | **Risk:** falls back to `'argal-setup-change-me'` when `ADMIN_PASSWORD_HASH` is empty; no session regeneration on login, no lockout/rate limiting, no RBAC, no password reset |
| **SEO** | Basic `<title>`, static `<meta name="description">`, minimal Organization JSON-LD, `robots.txt`, 10-URL `sitemap.xml` | Incomplete: no canonical tags, no Open Graph/Twitter cards, no per-page meta description, no dynamic sitemap, no BreadcrumbList/FAQ/Project schema, no hreflang |
| **Multilingual (i18n)** | Partial EN / HI (`22` keys) | Incomplete: only header nav, hero headline/sub/CTAs, overview, and 250 MW card are translated; rest of site is hardcoded English; AR (RTL), FR, SW are mentioned in footer only |
| **Responsive UX** | Tailwind utility classes | Desktop good; **missing mobile/tablet drawer menu**, header clips language switcher at 375px |
| **Accessibility** | Basic `aria-label` on `<nav>`, reduced-motion fallback in `hero3d.js` | Missing skip link, focus trapping/keyboard nav in dropdown & menus, `aria-expanded`, form `<label>` associations (placeholders used instead of labels) |
| **Legal / Governance** | Footer text mention only | Privacy Policy, Terms, Cookie Notice, Disclaimer, HSE/ESG/CSR pages do not exist yet |
| **Careers** | `jobs` array seeded in `data.php` | **Unused** — never rendered on `pages/contact-careers.php` |
| **Content Honesty** | Good baseline | Existing placeholders (`[Editable Placeholder ...]`, `PROPOSED`) are properly marked with `.placeholder-pill` |
| **Assets** | 5 high-res 16:9 JPGs | No official vector logo, favicon, OG image, or per-vertical gallery assets |

---

## 7. Security & Bug Findings to Address Early

1. **Default Admin Password Fallback** (`pages/admin.php` line 8): If `ADMIN_PASSWORD_HASH` is empty in `.env`, anyone can log in with `'argal-setup-change-me'`. Must fail closed in production.
2. **Subdirectory Clean URL Bug** (`index.php` line 9): `/argal-enterprise-php/about` serves Home with HTTP `200`. Must strip base path dynamically and return HTTP `404` for unknown routes.
3. **Missing `.htaccess` Protection on `data/`**: Root `.htaccess` blocks `cms_store.json` directly by filename, and `robots.txt` disallows `/data/`, but adding a `data/.htaccess` (`Require all denied`) provides defense-in-depth.
4. **File Upload Hardening** (`api/submit_form.php`): Checks extension and size only. Needs MIME check via `finfo_file()`, safe filename sanitization, `is_uploaded_file()`, and storage outside public web root (or authenticated download script).
5. **Session Fixation & Brute Force** (`pages/admin.php`): Add `session_regenerate_id(true)` on login, session timeout, and login attempt throttling.
6. **Admin Deletion CSRF / Input Validation** (`pages/admin.php`): Add validation for `add_project` fields (e.g., enum allowlists for `category`/`status`), flash feedback, and confirmation before deleting.
7. **Tailwind Play CDN in Production**: `cdn.tailwindcss.com` is great for prototyping but adds runtime JS overhead, prevents purging, and violates strict CSP. Should be compiled via Tailwind CLI into a static minified CSS file.

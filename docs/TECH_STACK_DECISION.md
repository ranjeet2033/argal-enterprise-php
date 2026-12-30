# Technical Stack Decision — Argal Corporate Website

**Date:** 2026-12-30  
**Decision Status:** Proposed (Pending Client Confirmation)

---

## 1. Current Stack (Verified in Workspace)

- **Backend / Templating:** Vanilla PHP `8.2.12` (no framework, `declare(strict_types=1)`)
- **Frontend Styling:** Tailwind CSS `3.4.17` (Play CDN) + custom CSS variables (`assets/css/style.css`)
- **Interactivity:** Vanilla JS + Three.js `r128` (hero shader) + D3 `7.9.0` & TopoJSON `3.1.0` (world map)
- **Persistence:** Flat JSON file (`data/cms_store.json`)
- **Email:** Native PHP `@mail()` (no SMTP authentication)
- **Server / Local Env:** XAMPP Apache (`httpd`), MySQL (`mysqld`), `pdo_mysql`, `pdo_sqlite`, `composer`, `node`/`npm`

---

## 2. Recommended Target Stack (Evolution, Not Rewrite)

**Decision:** Keep **PHP 8.2+** as the core server-rendered architecture and **incrementally upgrade** the supporting layers instead of rewriting in Next.js/React/WordPress.

### Why keep & evolve PHP 8.2+ here?
1. **Preserves 100% of the prepared theme, hero3d.js, D3 map, and assets** with zero migration risk.
2. **Matches the hosting reality** documented in `README.md` (cPanel / Apache / LAMP / XAMPP shared or VPS hosting).
3. **Ideal for a 70-page SEO-heavy corporate site** — native server-side rendering (SSR), clean URLs, instant TTFB, minimal JS footprint, straightforward hreflang & dynamic XML sitemaps.
4. **All required tooling is already installed locally** (PHP 8.2, MySQL, `pdo_mysql`, Composer, Node/npm).

### Component-by-Component Decisions

| Layer | Current | Target | Rationale |
|---|---|---|---|
| **Language & Runtime** | PHP 8.2 (vanilla) | **PHP 8.2+** structured MVC-lite (`src/` + `views/` + `config/`) | Zero framework bloat, easy cPanel deployment, clean separation of routes, controllers, services, and reusable components |
| **Database** | JSON flat file (`cms_store.json`) | **MySQL / MariaDB via PDO** (with versioned SQL migrations in `database/migrations/`) | Handles 70+ CMS pages, translations, projects, jobs, enquiries, media, audit logs, users/RBAC safely with transactions & indexing |
| **Styling Build** | Tailwind Play CDN (runtime) | **Compiled Tailwind CSS v3.4.x** via npm/CLI → `assets/css/app.min.css` | Eliminates runtime CDN overhead, fixes CSP compatibility, enables custom theme tokens in `tailwind.config.js` while keeping exact visual output |
| **JS / Visuals** | Three.js r128 + D3 7.9 + TopoJSON 3.1 (CDN) | Retain `hero3d.js` & D3 map (optionally self-host vendor bundles for reliability & offline/CSP compliance) | Preserves the exact prepared visual identity and interactions |
| **Mail Delivery** | Native `@mail()` | **PHPMailer** (via Composer) with `.env` SMTP credentials + DB enquiry fallback | Reliable authenticated SMTP (Gmail/Google Workspace/SES/Zoho), proper error logging, zero lost leads |
| **Authentication & RBAC** | Single email + fallback password | **Argon2id/Bcrypt + DB `users` table + Roles** (`super_admin`, `editor`, `hr_manager`, `viewer`) + `session_regenerate_id` + rate limiting | Eliminates default password risk, supports multi-team corporate governance |
| **i18n / RTL** | Partial EN/HI PHP array | **Structured Translation System** (DB overrides + `lang/{en,hi,ar,fr,sw}.php` fallback) with `dir="rtl"` support for Arabic | Cleanly scales across 70 pages and future locales without duplicating templates |
| **SEO** | Static tags + 10-URL XML | **Centralized SEO helper** (per-page title/meta/canonical/OG/hreflang/JSON-LD) + **dynamic `sitemap.xml` route** | Covers all 70+ pages and localized URLs automatically |
| **Testing & QA** | None | `php -l` lint + **PHPUnit** (unit/service checks) + automated link/route/HTTP smoke script + browser visual QA at `1440px`, `768px`, `375px` | Ensures zero regressions across 70 pages |

---

## 3. Alternatives Considered

| Option | Pros | Cons | Verdict |
|---|---|---|---|
| **Rewrite in Next.js / React** | Modern component DX | Requires Node hosting (incompatible with standard cPanel/XAMPP README), risks redesigning existing theme, delays launch | **Rejected** |
| **Migrate to WordPress** | Off-the-shelf CMS plugins | Breaks custom WebGL hero/theme, plugin bloat/security burden, harder to enforce strict structured placeholder rules | **Rejected** |
| **Full Laravel Migration** | Batteries-included ORM/Auth | Heavy refactoring of a small codebase; overkill if clean modular PHP + PDO meets all requirements | **Optional later** (not needed for Phase 1–6) |

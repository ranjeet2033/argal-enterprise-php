# Implementation Roadmap — 70-Page Argal Corporate Website

**Goal:** Transform the existing 11-route PHP prototype into a production-ready, CMS-driven, multilingual, SEO-optimized **70-page corporate website** for **Argal Renewable Energy & Infrastructure Development Pvt. Ltd.** without redesigning the prepared theme or fabricating unverified company facts.

---

## Target 70-Page Site Architecture (Planned Inventory)

| Section | Planned Pages | Examples |
|---|---|---|
| **1. Core & Corporate (8)** | 8 | Home, About Overview, Vision/Mission/Values, CMD Message, Leadership & Board, Corporate Structure, Milestones/Roadmap, Brand & Press Kit |
| **2. Governance, HSE, QA/QC & ESG (8)** | 8 | Corporate Governance, Ethics & Compliance, Whistleblower Policy, HSE Policy & Zero-Harm Framework, QA/QC & ISO Framework, ESG Strategy, Sustainability Report Hub, CSR Initiatives |
| **3. Renewable Energy Vertical (12)** | 12 | Vertical Hub, Utility-Scale Solar, Ground-Mounted Solar EPC, Rooftop Solar (C&I), Floating Solar, Onshore Wind & Wind EPC, Solar-Wind Hybrid, Grid-Scale BESS, Standalone/Solar+BESS, RTC & FDRE Solutions, Pumped Hydro Storage, Green Hydrogen / Ammonia & Carbon Management |
| **4. Power Transmission & Grid (8)** | 8 | Vertical Hub, HV/EHV Transmission Lines, AIS Substations, GIS Substations, Switchyards & Pooling Stations, Grid Connectivity & Power Evacuation, Electrical Infrastructure, Grid Modernization & Smart SCADA |
| **5. Civil Infrastructure (10)** | 10 | Vertical Hub, Roads & Highways, Bridges & Flyovers, Railways & Metro, Dams & Barrages, Canals & Irrigation, Water Supply & Treatment, Bulk Pipelines, Industrial & Commercial Buildings, Structural Engineering & Consultancy |
| **6. EPC, Engineering & O&M (6)** | 6 | EPC & PMC Hub, Concept & Feasibility, Detailed Engineering, Strategic Procurement, Construction & Commissioning, Operations & Maintenance (O&M) |
| **7. Projects & Case Studies (5+)** | 5+ (CMS-driven) | Project Portfolio Hub + Dynamic Detail Pages (Proposed 250 MW Solar, Hybrid & BESS, EHV Substation, Civil Corridor, International Partnership + future CMS additions) |
| **8. Global Presence (4)** | 4 | Global Hub (D3 Map), India Operations, Middle East & Africa Corridors, Southeast & South Asia Corridors |
| **9. Investors, Partners & Tenders (4)** | 4 | Investors & Partners Hub, Vendor & Supplier Registration, EPC Consortium & JV Partnerships, Tenders / Expression of Interest (EOI) |
| **10. Careers, Media, Contact & Legal (5+)** | 5+ | Careers Hub & Job Listings (with Application Form), News & Press Releases, Knowledge Hub / Insights, Contact Us (Offices & Form), Legal Pages (Privacy Policy, Terms of Use, Cookie Policy, Disclaimer) |
| **Total Baseline** | **~70 pages** | All managed from unified CMS templates & reusable section components |

---

## Phased Milestones & Sequenced Task List

### Milestone 0 — Safety Backup & Project Foundation
- [ ] Initialize Git repository (or archive backup ZIP outside `htdocs`) and create working branch (`feature/foundation`).
- [ ] Create `.gitignore` (ignore `.env`, `uploads/*`, `data/cms_store.json`, `vendor/`, `node_modules/`).
- [ ] Copy `.env.example` → `.env` for local dev and generate a real `ADMIN_PASSWORD_HASH`.
- [ ] Add `data/.htaccess` (`Require all denied`) to block direct HTTP access to `data/`.

### Milestone 1 — Core Fixes, Routing & Responsive Shell
- [ ] Fix subdirectory clean-URL routing in `index.php` (detect base path dynamically, support both `/about` and `/argal-enterprise-php/about`).
- [ ] Implement real HTTP `404` page (`pages/404.php`) styled to match the theme.
- [ ] Fix **mobile (`375px`) & tablet (`768px`) header**: compact mobile brand title so `EN`/`हिन्दी` never clip, add accessible slide-over/drawer hamburger menu with keyboard/outside-click dismiss.
- [ ] Fix `Business Verticals` dropdown to close on outside click and `Escape`.
- [ ] Add `skip-to-content` link, semantic `<label>` elements on all forms, and ARIA attributes (`aria-expanded`, `aria-controls`).
- [ ] Compile Tailwind CSS locally via npm/CLI (`assets/css/app.min.css`) so the site preserves its exact theme without relying on the runtime Play CDN.
- [ ] Create a reusable **Component Library** (`includes/components/`): `page-hero.php`, `section-header.php`, `card-grid.php`, `placeholder-badge.php`, `breadcrumbs.php`, `cta-band.php`, `timeline.php`, `faq-accordion.php`.

### Milestone 2 — Database Layer & Security Hardening
- [ ] Design & commit MySQL schema migrations (`database/migrations/`):
  - `users`, `roles`, `login_attempts`
  - `pages`, `page_translations`, `page_sections`
  - `projects`, `project_translations`
  - `jobs`, `job_applications`
  - `enquiries`, `enquiry_notes`
  - `media_assets`
  - `settings` (email, phone, address, social links, analytics ID)
  - `audit_logs`
- [ ] Build PDO connection manager (`src/Database.php`) and seed script migrating existing `data/cms_store.json` data into MySQL (zero fabricated facts).
- [ ] Remove hardcoded `'argal-setup-change-me'` admin fallback; fail closed when unset.
- [ ] Add `session_regenerate_id(true)` on login, inactivity timeout, login rate limiting, and RBAC middleware.
- [ ] Harden file uploads (`finfo` MIME validation, safe randomized filename, `is_uploaded_file()`, authenticated admin download endpoint).

### Milestone 3 — Full Admin CMS & Lead Pipeline
- [ ] Upgrade `/admin` UI (preserving Argal navy/emerald styling) with sidebar navigation:
  - Dashboard overview (counts, recent enquiries, placeholder-audit status)
  - Pages & Sections CRUD (draft/published status, SEO meta fields, placeholder flags)
  - Projects CRUD (add/edit/delete, category/status filters, image picker)
  - Jobs CRUD (add/edit/close roles) + wire active jobs onto public Careers page
  - Enquiries & Registrations Inbox (status workflow, search/filter, CSV export, secure resume download)
  - Media Library (upload, optimize/check dimensions, alt text, reuse across pages)
  - Company Settings & Legal Docs editor
  - User Management & Audit Log
- [ ] Integrate **PHPMailer** via Composer for authenticated SMTP notifications + confirmation emails to submitters.

### Milestone 4 — Build Out All 70 Pages (Reusable Templates)
- [ ] **Wave A:** Core & Corporate (8 pages) + Governance/HSE/QA-QC/ESG (8 pages) — mark all unverified facts with `placeholder-badge.php`.
- [ ] **Wave B:** Renewable Energy (12 pages) + Power & Grid (8 pages).
- [ ] **Wave C:** Civil Infrastructure (10 pages) + EPC/Engineering/O&M (6 pages).
- [ ] **Wave D:** Projects Hub & Dynamic Detail Templates (5+ pages) + Global Presence regional pages (4 pages).
- [ ] **Wave E:** Investors/Partners/Vendors/Tenders (4 pages) + Careers/News/Knowledge/Contact/Legal (5+ pages).
- [ ] Update header mega-menu/dropdowns, footer sitemap links, and internal cross-linking across all verticals.

### Milestone 5 — Multilingual (i18n & RTL) & SEO
- [ ] Extract all remaining hardcoded English UI strings into structured `lang/en.php` & `lang/hi.php` dictionaries (100% EN/HI coverage).
- [ ] Add translation scaffolding & RTL stylesheet support (`dir="rtl"`) for **Arabic (`ar`)**, plus **French (`fr`)** and **Swahili (`sw`)** as target market languages.
- [ ] Build centralized SEO helper (`src/Seo.php`): unique `<title>`, `<meta name="description">`, canonical URL, Open Graph/Twitter cards, `hreflang` alternates, and JSON-LD (`Organization`, `BreadcrumbList`, `Service`, `JobPosting`, `Article`).
- [ ] Replace static `sitemap.xml` with dynamic generator covering all published CMS pages & locales.
- [ ] Update `robots.txt` rules and add security headers (`CSP`, `Referrer-Policy`, `Permissions-Policy`, `X-Content-Type-Options`, `X-Frame-Options`, production `HSTS`).

### Milestone 6 — Testing, Performance, Accessibility & Launch Readiness
- [ ] Run `php -l` across all PHP files and PHPUnit tests for routing, CSRF, validation, and repositories.
- [ ] Run automated route crawler verifying HTTP `200` on all 70+ routes, HTTP `404` on invalid routes, zero broken images, and valid canonical/meta tags.
- [ ] Visual & responsive QA in browser at Desktop (`1440×900`), Tablet (`768×1024`), and Mobile (`375×812`) across key templates + EN/HI/RTL checks.
- [ ] Optimize images (WebP/responsive `srcset`, lazy loading below the fold) and check Lighthouse scores (Performance, Accessibility, Best Practices, SEO).
- [ ] Complete pre-launch checklist: replace verified placeholders (with client sign-off), configure production `.env` + SMTP + SSL, set up automated DB backups.

# Route Acceptance Checklist — 70-Page Argal Corporate Website

Use this checklist to verify every milestone and sign off on all **70 primary routes** + dynamic CMS detail templates before launch.

---

## A. Information Architecture & Route Uniqueness
- [x] Exactly **70 primary public-facing routes** defined in `SITEMAP_70_PAGES.md` and `PAGE_CONTENT_MATRIX.csv`.
- [x] Zero duplicate slugs verified programmatically.
- [x] All client scope topics preserved (About/HSE/QA/ESG/SPV, Solar/Wind/BESS/Hybrid/RTC-FDRE/PSP/H2/NH3/Carbon, Transmission/Substations/Grid, 9 Civil Infra sub-sectors, 11 Business/Delivery Models, 7 AI/Tech Divisions, Projects, Gov/PSU/Tenders, Investors, Global, Partnerships/Vendors, Careers, News, Resources, Contact).
- [x] Dynamic detail/system routes separated from the 70 count (`/projects/[slug]`, `/news/[slug]`, `/careers/[slug]`, `/tenders/[slug]`, `/legal/[slug]`, `/search`, `/404`, `/admin/*`).

## B. Routing & HTTP Behavior (Verify After Implementation)
- [ ] All **70 primary routes** return HTTP `200` via clean URLs (both root domain and `/argal-enterprise-php/` subdirectory in XAMPP).
- [ ] Legacy `?page=<slug>` redirects (`301`) or resolves cleanly without duplicate canonical issues.
- [ ] Unknown slugs return a styled **HTTP `404`** page (never silently falling back to Home).
- [ ] Trailing slash normalization is consistent across all routes (single canonical URL per page).
- [ ] Dynamic `sitemap.xml` includes all 70 published primary routes + active detail pages (excludes `/admin`, `/search`, `/404`).
- [ ] `robots.txt` blocks `/admin`, `/data/`, `/uploads/`, `/search`.

## C. Navigation & Zero-Orphan Verification
- [ ] Every one of the 70 routes is reachable within **≤ 3 clicks** from Home via mega-menu, section nav, footer, or related links.
- [ ] Active navigation state and breadcrumb trail render accurately on every route.
- [ ] Mega-menus and dropdowns close on outside click and `Escape` key.
- [ ] Mobile (`375px`) and Tablet (`768px`) drawer menu opens smoothly and exposes all route groups with zero clipped header items.
- [ ] Global search (`/search?q=...`) returns relevant results for all 70 pages and published CMS records.

## D. Content Integrity & Placeholder Compliance
- [ ] Zero fabricated facts (no invented MW totals, completed projects, revenues, awards, ISO certs, client logos, executive bios, office addresses, or phone numbers).
- [ ] Proposed 250 MW Utility-Scale Solar Project remains strictly labelled **PROPOSED**.
- [ ] All 7 AI/Technology divisions are clearly framed as concept/framework divisions unless verified case studies are provided.
- [ ] Every unverified section displays a clear `.placeholder-pill` badge until approved by the client.

## E. SEO, Accessibility & Performance
- [ ] Unique `<title>` and `<meta name="description">` on all 70 routes.
- [ ] Self-referencing `<link rel="canonical">` and Open Graph / Twitter metadata on all public routes.
- [ ] Valid JSON-LD (`Organization`, `BreadcrumbList`, `Service`, `CollectionPage`, `NewsArticle`, `JobPosting`, `ContactPage`).
- [ ] `hreflang` tags present for all active languages (`en`, `hi`, plus future `ar`/`fr`/`sw`).
- [ ] Semantic headings (single `<h1>` per page), form `<label>` associations, image `alt` text, and keyboard focus states.
- [ ] Zero broken images, zero PHP warnings/notices, zero browser console errors across Desktop (`1440px`), Tablet (`768px`), and Mobile (`375px`).

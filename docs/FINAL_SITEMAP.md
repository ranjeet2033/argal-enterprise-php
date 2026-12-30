# Final Sitemap — Argal Renewable Energy & Infrastructure Development Pvt. Ltd.

- **Exact Primary Public Routes:** **`70`** (all seeded in MySQL `pages` table, all verified HTTP `200`)
- **Full Route & Metadata Table:** See [SITEMAP_70_PAGES.md](file:///C:/xampp/htdocs/argal-enterprise-php/docs/SITEMAP_70_PAGES.md) and [PAGE_CONTENT_MATRIX.csv](file:///C:/xampp/htdocs/argal-enterprise-php/docs/PAGE_CONTENT_MATRIX.csv)
- **Locale Subpaths:** `/en/...` and `/hi/...` active; `/ar/...`, `/fr/...`, `/sw/...` scaffolded but disabled until approved translations exist.
- **Dynamic Detail & System Routes (Excluded from the 70 Count):**
  - `/projects/[slug]` — Individual project detail pages
  - `/news/[slug]` — Individual news/press/announcement articles
  - `/careers/[slug]` — Individual job openings & application form
  - `/tenders/[slug]` — Individual tender/EOI/RFQ/RFP notices
  - `/legal/[slug]` — `privacy-policy`, `terms-conditions`, `disclaimer`, `cookie-policy`
  - `/search?q=...` — Global site search (`noindex,follow`)
  - `/404` — Styled HTTP `404` handler (`noindex,follow`)
  - `/sitemap.xml` — Dynamic published-only XML sitemap (`sitemap.php`)
  - `/admin/*` — Protected Admin CMS (`22` modules, auth + RBAC gated, `noindex`)

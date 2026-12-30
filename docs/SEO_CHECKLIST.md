# SEO Checklist — Argal Renewable Energy & Infrastructure

**Status:** Production architecture implemented; content remains in `draft` pending client approval.

- [x] **Unique SEO title & meta description** per route (all 70 routes seeded in `pages.seo_title` / `pages.seo_description` and editable in `/admin/pages`).
- [x] **Self-referencing canonical URL** on every public route (`includes/header.php`).
- [x] **Open Graph & locale metadata** (`og:title`, `og:description`, `og:type`, `og:locale`).
- [x] **Hreflang tags** (`en`, `hi`, `x-default`) on indexable routes; omitted on `/404` and `/search`.
- [x] **Dynamic `sitemap.xml` (`sitemap.php`)** serving **ONLY published** pages, non-demo projects, news, tenders, and legal pages (zero drafts or admin URLs leaked).
- [x] **`robots.txt`** blocking `/admin`, `/data/`, `/storage/`, `/database/`, `/src/`, `/tests/`, `/uploads/`, `/search`.
- [x] **Structured Data (JSON-LD)**: `Organization` (verified name + email only — zero fake phone/address), `BreadcrumbList` on subpages, and page-specific schema (`Service`, `AboutPage`, `CollectionPage`, `ContactPage`, `WebPage`).
- [x] **Clean SEO-friendly slugs**, 301/302 redirect table (`seo_redirects` + `/admin/seo`), real HTTP **`404`** handler, and `noindex,follow` on `/404`, `/search`, and `/admin/*`.
- [x] **Zero-orphan internal linking** via desktop mega-menus, mobile drawer, sibling sub-nav, related pages, and 5-column footer.
- [ ] **Pre-Launch:** Replace draft placeholders, verify `APP_URL=https://argalrenewableenergy.com` in `.env`, add official OG share image (`1200×630`), and submit `sitemap.xml` to Google Search Console after publishing approved pages.

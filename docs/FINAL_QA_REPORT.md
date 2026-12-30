# Final QA Report — Argal Corporate Website & CMS

**QA Date:** 2026-12-30  
**Environment:** Local XAMPP (`PHP 8.2.12`, `MariaDB 10.4.32`, Apache `httpd`)  
**Release Verdict:** **Engineering Foundation Complete — Pending Client Content, Credentials & Production Config (Not Yet Live/Production-Ready)**

## Automated Test Results
- **Full PHP Lint:** `0` syntax errors across all `.php` files.
- **Backend & Schema (`tests/backend_test.php`):** `21/21` passed (`33` tables, unique slug constraint, workflow transitions, RBAC publish guard, `proposed` vs `awarded` separation, audit log/revisions, fail-closed auth).
- **Admin RBAC (`tests/admin_rbac_test.php`):** `16/16` passed (all `7` admin roles enforced server-side).
- **8 Enquiry Flows (`tests/enquiry_flows_test.php`):** `13/13` passed (routing rules, consent, phone validation, unique reference IDs, MySQL persistence).
- **70-Route Crawl (`tests/routes_crawl_test.php`):** `70/70` HTTP `200` OK (zero PHP errors/warnings, every page has `<h1>`), plus `/search?q=solar` (`200`), `/projects/proj-250mw-solar` (`200`), `/careers/job-1` (`200`), `/legal/privacy-policy` (`200`), `/definitely-not-a-page` (`404`).
- **Locale Routing:** `/en/...` and `/hi/...` verified HTTP `200`, `dir="rtl"` ready for `ar`.
- **Security Checks:** `sitemap.xml` (`200`), `src/Auth.php` (`403`), `data/cms_store.json` (`403`), `storage/private_uploads/` (`403`), `database/migrate.php` (`403`), all 4 security headers active.
- **Backup Script:** `database/backup.php` generated valid SQL dump (`323 KB`).

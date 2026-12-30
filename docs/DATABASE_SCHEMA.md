# Database Schema & Data Model — Argal Corporate Website

**Engine:** MariaDB `10.4.32` / MySQL `8.0+` (`InnoDB`, `utf8mb4_unicode_ci`)  
**Driver:** PHP `PDO` (`pdo_mysql`, prepared statements, `ATTR_EMULATE_PREPARES = false`)  
**Migration File:** [001_initial_schema.sql](file:///C:/xampp/htdocs/argal-enterprise-php/database/migrations/001_initial_schema.sql)  
**Scripts:** `database/migrate.php` · `database/seed.php` · `database/backup.php`

---

## 1. Complete Table Inventory (33 Tables Covering All 23 CMS Entity Groups)

| # | Entity Group | Table(s) | Key Constraints / Notes |
|---:|---|---|---|
| 0 | Migration Tracker | `schema_migrations` | `UNIQUE(migration)` |
| 1 | Users & Roles | `roles`, `users`, `login_attempts` | RBAC JSON permissions; rate-limit lookup index |
| 2 | Public Pages & Sections | `pages`, `page_sections` | `UNIQUE(route_path, locale)`, `UNIQUE(slug, locale)`, `UNIQUE(page_id, section_key)` |
| 3 | Navigation Menus | `navigation_menus`, `navigation_items` | Self-referencing hierarchy, `column_group` for mega-menus |
| 4 | Business Verticals | `business_verticals` | `UNIQUE(slug, locale)`, groups: `renewable_energy`, `power_grid`, `infrastructure`, `business_model` |
| 5 | Technology Divisions | `technology_divisions` | `concept_status`: `concept`/`framework`/`pilot`/`active` |
| 6 | Projects & Milestones | `projects`, `project_milestones` | Strict `project_status` (`proposed`/`upcoming`/`ongoing`/`completed`/`on_hold`/`cancelled`) + optional `award_status` |
| 7 | Categories & Locations | `project_categories`, `project_locations` | `UNIQUE(slug)`, target-market flag |
| 8 | Project Galleries | `project_media` | `UNIQUE(project_id, media_id)` |
| 9 | Government / Tenders | `tenders` | `tender`/`eoi`/`rfq`/`rfp`/`prequalification` |
| 10 | Investor Enquiries | `investor_enquiry_categories`, `investor_enquiries` | `reference_code` unique, assignee FK |
| 11 | Partners & Vendors | `partners_vendors` | `partner`/`vendor`/`supplier`/`contractor`/`epc_partner`/`business_associate` |
| 12 | Careers & Jobs | `job_openings` | `UNIQUE(slug, locale)`, `is_demo` flag |
| 13 | Job Applications | `job_applications` | `resume_media_id` FK to private `media_assets` |
| 14 | General Enquiries (8 types) | `enquiries` | Supports all 8 form types via `ENUM` |
| 15 | News & Media | `news_articles` | `news`/`press_release`/`announcement`/`event`/`insight` |
| 16 | Corporate Resources | `corporate_resources` | `brochure`/`company_profile`/`presentation`/`credentials`/`policy`/`report` |
| 17 | Media Library | `media_assets` | `visibility` (`public`/`private`), dimensions, alt text, `verification_status` |
| 18 | Translations | `translations` | `UNIQUE(locale, translation_group, translation_key)` |
| 19 | SEO & Redirects | `seo_redirects` | `UNIQUE(source_path)`, `301`/`302` target & hit counter |
| 20 | Legal / Policy Pages | `legal_pages` | `UNIQUE(slug, locale)`, version label, effective date |
| 21 | Site-Wide Settings | `site_settings` | `UNIQUE(setting_key)`, `is_public` flag |
| 22 | Form Routing Rules | `form_routing_rules` | `UNIQUE(form_type)`, recipient/CC/auto-reply/webhook target |
| 23 | Audit Log & Revisions | `audit_logs`, `content_revisions` | Sensitive admin ops trail + `UNIQUE(entity_type, entity_id, version_no)` |
| + | Future Extensions | `integration_endpoints` | All `is_enabled = 0` by default (CRM, ERP, AI, Investor/Vendor Portals, DMS, Analytics) |

---

## 2. Standard Content Workflow & Project Status Rules

- **Content Status Lifecycle:** `draft` → `in_review` → `approved` → `published` → `archived`
  - Editors can create/edit `draft` and move to `in_review`.
  - Only `reviewer` or `super_admin` (`content.approve` / `content.publish`) may approve or publish.
  - Jumping directly from `draft` → `published` is blocked in `Argal\Validator::canTransitionStatus()`.
- **Project Status Separation:** `proposed` | `upcoming` | `ongoing` | `completed` | `on_hold` | `cancelled`
  - `proposed` projects **cannot** have `award_status` set to `awarded` or `contract_signed`.
  - `award_status` remains `NULL` unless confirmed evidence exists.
  - The seeded `proj-250mw-solar` record is strictly `project_status = 'proposed'`, `award_status = NULL`, `status = 'draft'`.

---

## 3. Roles & Permissions (RBAC)

| Role Slug | Permissions | Status |
|---|---|---|
| `super_admin` | `*` (all) | Active |
| `editor` | `content.read`, `content.create`, `content.edit`, `content.submit_review`, `media.manage` | Active |
| `reviewer` | `content.read`, `content.review`, `content.approve`, `content.publish`, `audit.read` | Active |
| `hr_manager` | `content.read`, `jobs.manage`, `applications.manage`, `enquiries.read` | Active |
| `viewer` | `content.read`, `audit.read` | Active |
| `investor_portal_user` | `portal.investor.read` | Reserved (Future) |
| `vendor_portal_user` | `portal.vendor.read`, `portal.vendor.submit` | Reserved (Future) |

---

## 4. Automated Backup & Restore Strategy

### Backup
```powershell
& "C:\xampp\php\php.exe" database/backup.php
```
Outputs a timestamped `.sql` dump to `database/backups/argal_corporate_YYYYMMDD_HHMMSS.sql` (git-ignored). Schedule daily via Windows Task Scheduler (local) or cPanel/Linux `cron` in production:
```cron
0 2 * * * /usr/bin/php /path/to/argal/database/backup.php >/dev/null 2>&1
```
Copy encrypted backups off-server (e.g., S3 / Backblaze B2 / Google Drive) with 30-day retention.

### Restore
```powershell
& "C:\xampp\mysql\bin\mysql.exe" -u root argal_corporate < database\backups\argal_corporate_YYYYMMDD_HHMMSS.sql
```
Always test restores on a staging database before overwriting production.

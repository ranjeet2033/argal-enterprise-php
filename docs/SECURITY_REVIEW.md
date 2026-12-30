# Security Review — Argal Corporate Website & Admin CMS

**Date:** 2026-12-30  
**Stack:** PHP 8.2.12 + MariaDB 10.4 (PDO) + Apache `.htaccess`

## Implemented Controls
- [x] **Fail-closed authentication & RBAC:** Zero hardcoded default passwords; 7 server-enforced roles (`super_admin`, `administrator`, `editor`, `publisher`, `enquiry_manager`, `hr_manager`, `vendor_partner_manager`); `403` enforced on unauthorized routes and mutations.
- [x] **Session security:** `HttpOnly`, `SameSite=Lax`, configurable `SESSION_SECURE_COOKIE` for production HTTPS, `session_regenerate_id(true)` on login/logout, inactivity timeout (`SESSION_LIFETIME_MIN`).
- [x] **Brute-force protection:** `login_attempts` table with configurable rate limit (`5` failed attempts / `15` min).
- [x] **SQL Injection protection:** Strict PDO prepared statements (`ATTR_EMULATE_PREPARES = false`) across queries.
- [x] **XSS & CSRF protection:** `h()` (`htmlspecialchars`, `ENT_QUOTES | ENT_SUBSTITUTE`) on rendered outputs; `hash_equals` CSRF token checks on all state-changing forms & admin mutations.
- [x] **Upload & private file protection:** Extension allowlist + size limit + `finfo` MIME validation + randomized filenames; resumes/confidential docs stored in `storage/private_uploads/` (`.htaccess` denied) and served only via authenticated, audit-logged `/admin/download?id=...`.
- [x] **Anti-spam & rate limiting:** Honeypot trap, math challenge, consent acknowledgement, session rate limit (`5` / `10` min), open-redirect guard on `api/submit_form.php`.
- [x] **Directory & header hardening:** Root `.htaccess` blocks `src/`, `database/`, `storage/`, `data/`, `tests/`, `docs/`, `.env`, `cms_store.json`, disables directory listings (`Options -Indexes`), and sets `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`.
- [x] **Audit logging:** Sensitive admin operations, logins/logouts, status transitions, private downloads, and CSV exports recorded in `audit_logs`.

## Pre-Production Checklist (Not Yet Active Locally)
- [ ] Set `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true` on HTTPS host.
- [ ] Create dedicated least-privilege MySQL user (not `root`).
- [ ] Add `Content-Security-Policy` header after compiling Tailwind CSS locally (removing runtime `cdn.tailwindcss.com`).
- [ ] Enable HSTS (`Strict-Transport-Security`) once SSL certificate is live.
- [ ] Configure authenticated SMTP (PHPMailer) via `.env`.

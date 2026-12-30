# Environment Variables & Domain / Email Readiness

Template file: [.env.example](file:///C:/xampp/htdocs/argal-enterprise-php/.env.example)  
**Never commit `.env` or real passwords/API keys to version control.**

---

## 1. Environment Variables Reference

| Variable | Example / Default | Required | Purpose |
|---|---|---|---|
| `APP_ENV` | `local` / `production` | Yes | Controls environment behavior |
| `APP_DEBUG` | `false` | Yes | Must stay `false` in production |
| `APP_URL` | `http://localhost/argal-enterprise-php` | Yes | Base canonical URL |
| `APP_LOCALE_DEFAULT` | `en` | Yes | Default language (`en`, `hi`) |
| `APP_TIMEZONE` | `Asia/Kolkata` | Yes | Server timezone |
| `DB_DRIVER` | `mysql` | Yes | PDO driver (`mysql`) |
| `DB_HOST` | `127.0.0.1` | Yes | MySQL/MariaDB host |
| `DB_PORT` | `3306` | Yes | MySQL/MariaDB port |
| `DB_DATABASE` | `argal_corporate` | Yes | Database name |
| `DB_USERNAME` | `root` | Yes | Database user (use least-privilege user in prod) |
| `DB_PASSWORD` | *(empty locally)* | Prod | Strong password in production |
| `DB_CHARSET` | `utf8mb4` | Yes | Full Unicode (supports Hindi, Arabic, symbols) |
| `SESSION_NAME` | `argal_sess` | Yes | Session cookie name |
| `SESSION_LIFETIME_MIN` | `60` | Yes | Session timeout minutes |
| `SESSION_SECURE_COOKIE` | `true` (prod HTTPS) | Yes | Enforce HTTPS-only cookie in prod |
| `ADMIN_RATE_LIMIT_MAX` | `5` | Yes | Max failed logins per window |
| `ADMIN_RATE_LIMIT_WINDOW_MIN` | `15` | Yes | Rate-limit window (minutes) |
| `ADMIN_EMAIL` | `argalrenewableenergy@gmail.com` | Seed | Initial bootstrap admin email |
| `ADMIN_PASSWORD_HASH` | *(bcrypt hash)* | Seed | Required to seed admin (`php -r "echo password_hash('...', PASSWORD_BCRYPT);"`) |
| `CONTACT_EMAIL` | `argalrenewableenergy@gmail.com` | Yes | Public contact fallback email |
| `MAIL_FROM_ADDRESS` | *(provider mailbox)* | Prod | Verified SMTP sender address |
| `MAIL_FROM_NAME` | `Argal Renewable Energy & Infrastructure` | Yes | Display name in outbound mail |
| `MAIL_ADMIN_NOTIFICATIONS` | `argalrenewableenergy@gmail.com` | Yes | Default notification recipient |
| `SMTP_HOST` / `PORT` / `ENCRYPTION` / `USER` / `PASSWORD` | *(blank until configured)* | Prod | Authenticated SMTP credentials for PHPMailer |
| `MAX_UPLOAD_BYTES` | `5242880` (5 MB) | Yes | Max attachment size |
| `PRIVATE_UPLOAD_DIR` | `storage/private_uploads` | Yes | Protected non-public directory for resumes/docs |
| `PUBLIC_UPLOAD_DIR` | `uploads` | Yes | Public uploads dir (PHP execution disabled) |
| `RECAPTCHA_SITE_KEY` / `SECRET_KEY` | *(optional)* | No | Future spam-check upgrade |
| `GA4_MEASUREMENT_ID` | *(optional)* | No | Future analytics ID |
| `CRM_WEBHOOK_URL` / `ERP_WEBHOOK_URL` | *(optional)* | No | Future integration endpoints |

---

## 2. Preferred Domain & 5 Official Business Email Accounts — Readiness Guide

> **Status:** `pending_provider_configuration`  
> Domain registration, mailbox creation, MX, SPF, DKIM, and DMARC have **NOT** been configured or verified yet. Do not mark complete until verified in an authorized registrar/email provider account.

### Target Domain
- **Preferred Domain:** `argalrenewableenergy.com`

### Suggested 5 Official Mailboxes (Confirm Final Names with Client)
| # | Suggested Mailbox | Primary Purpose | Form Routing Mapping |
|---:|---|---|---|
| 1 | `info@argalrenewableenergy.com` | General corporate & website enquiries | `corporate_enquiry`, `client_enquiry` |
| 2 | `projects@argalrenewableenergy.com` | Project development, EPC bids & tenders | `project_enquiry`, `epc_partnership` |
| 3 | `investors@argalrenewableenergy.com` | Investor relations & financing enquiries | `investor_enquiry` |
| 4 | `procurement@argalrenewableenergy.com` | Vendors, suppliers & contractor registration | `vendor_registration`, `supplier_registration` |
| 5 | `careers@argalrenewableenergy.com` | Recruitment & job applications | `career_application` |

### Items to Confirm With Chosen Email Provider (Google Workspace / Microsoft 365 / Zoho Mail)
- Per-mailbox storage quota (e.g., 30 GB / 50 GB) and archive/retention policy
- Annual vs monthly licensing cost and auto-renewal dates (domain + email)
- Admin ownership, 2FA/MFA enforcement, and recovery contacts
- Shared inbox / alias rules (e.g., temporary forwarding from `argalrenewableenergy@gmail.com`)

### Required DNS Records Checklist (Configure After Provider Selection)
1. **MX Records:** Point `argalrenewableenergy.com` to provider mail servers (per provider docs).
2. **SPF (`TXT` on `@`):** Authorize only the selected email provider + outbound website SMTP relay (e.g., `v=spf1 include:<provider-spf> ~all`).
3. **DKIM (`TXT` or `CNAME`):** Generate unique 2048-bit key in provider admin console and publish selector record.
4. **DMARC (`TXT` on `_dmarc`):** Start with monitoring (`v=DMARC1; p=none; rua=mailto:info@argalrenewableenergy.com`), then tighten to `p=quarantine` / `p=reject` after verifying legitimate delivery.
5. **Migration Plan:** Export any needed history from `argalrenewableenergy@gmail.com`, configure temporary forwarding/aliases, update `form_routing_rules` and `site_settings` in CMS, and update `.env` SMTP credentials. Test send/receive + SPF/DKIM/DMARC headers before cutover.

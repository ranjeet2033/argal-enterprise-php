# Production Deployment Guide — Argal Corporate Website

> **Current Status:** Running locally on XAMPP Apache (`http://localhost/argal-enterprise-php/`). **NOT deployed to a live production domain.**

## Server Requirements
- PHP `8.2+` (extensions: `pdo_mysql`, `mbstring`, `intl`, `fileinfo`, `gd`, `curl`, `openssl`, `zip`)
- MariaDB `10.4+` / MySQL `8.0+`
- Apache with `mod_rewrite` and `mod_headers` enabled + valid SSL/TLS certificate

## Deployment Steps
1. Upload project files to hosting document root (exclude `.env`, `database/backups/`, `tests/`).
2. Copy `.env.example` → `.env` and set production values (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://argalrenewableenergy.com`, `SESSION_SECURE_COOKIE=true`, least-privilege DB credentials, SMTP settings).
3. Ensure `storage/private_uploads/`, `uploads/`, `data/`, and `database/backups/` are writable by PHP.
4. Run migrations & seeders:
   ```bash
   php database/migrate.php
   php database/seed.php
   php database/seed_pages_02_29.php
   php database/seed_pages_30_51.php
   php database/seed_pages_52_60.php
   php database/seed_pages_61_70.php
   php database/seed_translations.php
   ```
5. Create the first Super Admin via CLI (`php database/create_super_admin.php <email> <strong-pass>`).
6. Enable HTTPS redirect, HSTS, daily `cron` backup (`database/backup.php`), and off-site media sync.
7. Optionally compile Tailwind CSS locally (`assets/css/app.min.css`) and add a strict CSP header.
8. Verify `robots.txt`, dynamic `sitemap.xml`, `404` handling, `403` blocks on `src/`/`data/`/`storage/`, and submit `sitemap.xml` to Google Search Console after publishing approved pages.

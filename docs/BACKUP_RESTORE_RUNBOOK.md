# Backup & Restore Runbook — Argal Corporate Website

> **Production Status:** Automated scheduled backups and off-site retention are **NOT YET ACTIVE** on a live production server. Do not mark complete until the hosting cron schedule, off-site destination, and a staging restore test pass.

## 1. Local On-Demand Backup (Verified Script)
```powershell
& "C:\xampp\php\php.exe" database/backup.php
```
Creates a timestamped SQL dump in `database/backups/argal_corporate_YYYYMMDD_HHMMSS.sql` (git-ignored, blocked from HTTP).

## 2. Recommended Production Schedule & Media Backup
- **Database Backup (Daily, 02:00 UTC):**
  ```cron
  0 2 * * * /usr/bin/php /path/to/argal/database/backup.php >/dev/null 2>&1
  ```
- **Media & Private Uploads Backup (Daily):**
  Archive `uploads/` and `storage/private_uploads/` with `tar -czf` to encrypted off-site storage (e.g., S3 / Backblaze B2 / Google Drive).
- **Retention Policy:** Keep `7` daily, `4` weekly, and `12` monthly encrypted snapshots off-server.

## 3. Restore Steps (Test on Staging First!)
1. Stop write traffic or enable maintenance notice.
2. Restore DB dump:
   ```bash
   mysql -u <db_user> -p <db_name> < database/backups/argal_corporate_YYYYMMDD_HHMMSS.sql
   ```
3. Restore `uploads/` and `storage/private_uploads/` preserving `.htaccess` files and restrictive permissions (`0770`).
4. Verify `/admin/login`, `/admin/dashboard`, and public routes (`70/70` HTTP `200`).
5. Record restore test date and duration in the operations log.

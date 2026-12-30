# Argal Renewable Energy & Infrastructure Development Pvt. Ltd. — Complete PHP Website

## Requirements
- PHP 8.1+ (Apache/cPanel/XAMPP/LAMP or `php -S localhost:8000`)

## Quick Start
1. Extract this ZIP into your `htdocs/` or `public_html/` folder.
2. Copy `.env.example` to `.env` and set `ADMIN_PASSWORD_HASH` (generate via `php -r "echo password_hash('YourPassword', PASSWORD_BCRYPT);"`), plus your SMTP settings.
3. Ensure `data/` and `uploads/` are writable by PHP.
4. Run locally with `php -S localhost:8000` or open in Apache/cPanel.

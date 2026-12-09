# Deployment Guide (cPanel Shared Hosting)

## Requirements
- PHP 8.3+ with `bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `zip`
- MySQL 8.0+ or MariaDB 10.6+
- Cron job support

## Steps
1. Upload project files outside `public_html` (e.g., `/home/user/aqua-manager`).
2. Point domain document root to `/home/user/aqua-manager/public` (or symlink `public_html` to `public`).
3. Configure `.env` with `APP_ENV=production`, `APP_DEBUG=false`, database credentials, and SMTP settings.
4. Run `php artisan migrate --force`, `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`.
5. Configure cPanel cron: `* * * * * cd /home/user/aqua-manager && php artisan schedule:run >> /dev/null 2>&1`.

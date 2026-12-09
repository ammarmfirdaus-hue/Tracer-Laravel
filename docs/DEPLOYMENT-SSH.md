# Panduan Deployment SSH ke Server (`tracersmk.polmind.ac.id`)

## 1. Prasyarat di Server
- **PHP 8.3** dengan ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `gd`, `zip` (untuk `phpoffice/phpspreadsheet`).
- **Web Server** (Nginx atau Apache) dengan **Document Root diarahkan ke folder `/public`** (bukan root project).
- **Database MySQL/MariaDB** eksisting (`u633436767_tracerstudysmk` atau sesuai kredensial server) **tidak perlu dirombak**.

## 2. Langkah Deploy via SSH
```bash
# 1. Masuk ke direktori web di server
cd /path/to/tracer-laravel

# 2. Pull kode dari branch / main
git pull origin feat/laravel-12-migration

# 3. Pasang dependensi production
composer install --no-dev --optimize-autoloader

# 4. Siapkan .env production
cp .env.example .env
php artisan key:generate
```

Pastikan konfigurasi `.env` production berisi:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tracersmk.polmind.ac.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=u633436767_tracerstudysmk
DB_USERNAME=<user_db>
DB_PASSWORD=<password_db>

SESSION_DRIVER=file
CACHE_STORE=file
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
SESSION_SECURE_COOKIE=true
```

```bash
# 5. Atur permission folder storage dan bootstrap/cache
chmod -R 775 storage bootstrap/cache

# 6. Cache konfigurasi, route, dan view
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 3. Catatan Laragon Lokal
- Pastikan di Laragon **PHP yang aktif adalah `php-8.3.30-Win32-vs16-x64`**.
- Aktifkan `extension=zip` di `C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.ini` (hapus tanda `;` pada `;extension=zip`) agar fitur **Download Template XLSX** dan **Import XLSX** berjalan tanpa fallback ke CSV.

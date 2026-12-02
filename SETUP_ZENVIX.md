# Zenvix / XAMPP Setup Guide (MySQL)

## Step 1 — Files copy karo
Poora `webcs_project` folder apne Zenvix/XAMPP ke **htdocs** (ya root folder) mein daal do:
```
Zenvix/htdocs/webcs_project/
```
> Note: app ka public folder `webcs_project/public` hai. Agar direct URL se chalana ho to
> server doc-root ko `webcs_project/public` point karo, ya simply `http://localhost/webcs_project/public/` kholo.

## Step 2 — Database banao (phpMyAdmin)
1. phpMyAdmin kholo → **New** → DB naam: `webcs` (collation: utf8mb4_general_ci)
2. **Import** tab → file chuno: `webcs_project/database/schema_mysql.sql` → Go
3. 5 tables ban jayengi + demo data + admin user auto aa jayega

## Step 3 — Config check (`webcs_project/config/database.php`)
Zenvix default settings ke saath ye as-is chalega:
```php
const DB_TYPE = 'mysql';
const MYSQL_HOST = '127.0.0.1';
const MYSQL_DB   = 'webcs';
const MYSQL_USER = 'root';
const MYSQL_PASS = '';        // agar root par password hai to yahan daalo
```
Agar Zenvix ka MySQL port/password alag hai to sirf ye 2-3 lines badlo.

## Step 4 — Chalao
Browser: `http://localhost/webcs_project/public/`
- **Login:** admin / admin123
- Docket status, complaint submit, admin dashboard, occupants list — sab working

## SQLite fallback (agar MySQL na chale)
`database.php` me `DB_TYPE = 'sqlite'` kar do — `webcs.sqlite` file ready hai, zero setup.

## Troubleshooting
| Error | Fix |
|-------|-----|
| `Access denied for user 'root'` | Zenvix ka MySQL root password `MYSQL_PASS` me daalo |
| `Unknown database 'webcs'` | Step 2 repeat karo (DB create + import) |
| 403 Forbidden | Doc-root galat hai — `/public/` wala path use karo ya index.php wali folder kholo |
| Page blank | PHP 8+ hona chahiye; Zenvix panel me PHP version switch karo |

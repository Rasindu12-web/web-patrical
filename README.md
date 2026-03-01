# Livera Service Center (PHP MVC + MySQL)

## Requirements
- PHP 8+
- MySQL / MariaDB
- Apache (XAMPP/WAMP)

## 1) Put project in your web root
Example (XAMPP):
- Copy folder `service_center/` into: `C:\xampp\htdocs\service_center`

Then open:
- http://localhost/service_center/public/

> **Important:** Our entry point is `/public/index.php`

## 2) Create DB + Import SQL
1. Open phpMyAdmin
2. Create DB (or just import, it will create): `service_center`
3. Import: `database/service_center.sql`

## 3) Configure DB credentials
Edit:
- `app/config/database.php`

Set:
- `$host` (usually `127.0.0.1`)
- `$dbname` = `service_center`
- `$user` = `root`
- `$pass` = `''` (or your MySQL password)

## 4) Folder permissions (uploads)
Ensure these are writable:
- `public/uploads/products/`
- `public/uploads/slips/`
- `public/uploads/prescriptions/`

## 5) Admin login
- URL: `/public/admin/login`
- Email: `admin@pharmacy.com`
- Password: `Admin@123`

## Common fixes
### CSS not loading
- Make sure you open the site via `/public/`:
  - ✅ `http://localhost/service_center/public/`
  - ❌ `http://localhost/service_center/`

### 404 for pages
- This project uses a front controller (`public/index.php`)
- If you must use pretty URLs without `/public/`, set Apache vhost DocumentRoot to `/public`.

### DB Connection error
- Check `app/config/database.php`
- Confirm MySQL service is running
- Confirm DB name is `service_center`

### Admin login not working
- Re-import SQL, ensure admin user exists.
- Password is **case sensitive**: `Admin@123`

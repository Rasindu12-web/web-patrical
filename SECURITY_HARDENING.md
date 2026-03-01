# Livera Service Center – Ubuntu + Apache Security Hardening

මෙම project එක PHP MVC app එකක්. **security එකට ලොකුම දෙය**: Apache **DocumentRoot** එක `/public` බවට set කරන එක. එහෙම නොකරොත් `/app`, `/storage`, `/database` වගේ sensitive folders web එකෙන් direct access වෙන්න පුළුවන්.

---

## 1) OS basics
### Updates
```bash
sudo apt update && sudo apt -y upgrade
```

### Firewall (UFW)
```bash
sudo ufw allow OpenSSH
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
sudo ufw status
```

### SSH hardening (recommended)
- SSH keys use කරන්න
- password login disable කරන්න
- root login disable කරන්න

---

## 2) Install stack
```bash
sudo apt -y install apache2 mysql-server php php-mysql php-xml php-mbstring php-curl php-gd php-zip
sudo a2enmod rewrite headers ssl
sudo systemctl reload apache2
```

---

## 3) MySQL – least-privileged user (root use කරන්න එපා)
```bash
sudo mysql
```

```sql
CREATE DATABASE service_center CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER 'svc_user'@'localhost' IDENTIFIED BY 'STRONG_PASSWORD_HERE';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, INDEX, ALTER ON service_center.* TO 'svc_user'@'localhost';
FLUSH PRIVILEGES;
```

SQL import (project එක server එකට upload කරලා පස්සේ):
```bash
mysql -u svc_user -p service_center < /var/www/service_center/database/service_center.sql
```

ඊට පස්සේ `app/config/database.php` එකේ:
- `$DB_USER = 'svc_user';`
- `$DB_PASS = 'STRONG_PASSWORD_HERE';`
- `$DB_NAME = 'service_center';`

---

## 4) Deploy to /var/www
```bash
sudo mkdir -p /var/www/service_center
sudo rsync -av --delete ./healthcare_pharmacy/ /var/www/service_center/
```

---

## 5) Apache VirtualHost (IMPORTANT)
`/etc/apache2/sites-available/service_center.conf` create කරන්න:

```apache
<VirtualHost *:80>
  ServerName example.com
  DocumentRoot /var/www/service_center/public

  <Directory /var/www/service_center/public>
    AllowOverride All
    Require all granted
  </Directory>

  # defense-in-depth (DocumentRoot public olsaත් තව block කරලා තියනවා)
  <Directory /var/www/service_center/app>      Require all denied </Directory>
  <Directory /var/www/service_center/storage>  Require all denied </Directory>
  <Directory /var/www/service_center/database> Require all denied </Directory>

  ErrorLog ${APACHE_LOG_DIR}/service_center_error.log
  CustomLog ${APACHE_LOG_DIR}/service_center_access.log combined
</VirtualHost>
```

Enable site:
```bash
sudo a2dissite 000-default.conf
sudo a2ensite service_center.conf
sudo systemctl reload apache2
```

---

## 6) HTTPS (Let's Encrypt)
```bash
sudo apt -y install certbot python3-certbot-apache
sudo certbot --apache -d example.com -d www.example.com
```

✅ HTTPS OK උන පස්සේ `public/index.php` ඇතුලේ තියන HSTS line එක enable කරන්න.

---

## 7) PHP production settings
Apache PHP ini:
```bash
sudo nano /etc/php/*/apache2/php.ini
```

Recommend:
- `display_errors = Off`
- `log_errors = On`
- `expose_php = Off`
- `session.cookie_httponly = 1`
- `session.cookie_secure = 1`  (HTTPS නම්)
- `upload_max_filesize = 5M`
- `post_max_size = 6M`

Reload:
```bash
sudo systemctl reload apache2
```

---

## 8) File permissions
Code read-only:
```bash
sudo chown -R root:root /var/www/service_center
sudo find /var/www/service_center -type d -exec chmod 755 {} \;
sudo find /var/www/service_center -type f -exec chmod 644 {} \;
```

Storage writable only:
```bash
sudo chown -R www-data:www-data /var/www/service_center/storage
sudo chmod -R 750 /var/www/service_center/storage
```

---

## 9) Extra protection
### fail2ban
```bash
sudo apt -y install fail2ban
sudo systemctl enable --now fail2ban
```

### Backups (recommended)
- DB dumps daily
- `/storage` backups

---

## 10) App-level protections already added in this secured build
- Secure session cookies (HttpOnly, SameSite=Lax, Secure when HTTPS)
- Session ID regeneration on login
- Login rate limiting (8 attempts / 10 minutes per IP+email) – user & admin
- Security headers (PHP + Apache)
- Safer file downloads (realpath validation)
- File upload validation using `finfo` (server-side MIME detection)

> Note: “100% hack-proof” කියලා වචනයෙන් වගකීමක් දෙන්න බැහැ. හැබැයි මේ build එකෙන් **common OWASP issues** වලින් ගොඩක්ම cover වෙනවා (session hijack, brute-force, basic header hardening, file upload issues, path traversal).


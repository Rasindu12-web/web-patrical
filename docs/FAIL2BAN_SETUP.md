# Fail2ban setup for Service Center (Apache)

This project writes failed auth attempts to:

- `storage/logs/auth.log`

Each line contains `AUTH_FAIL route=/login` or `AUTH_FAIL route=/admin/login`.

## 1) Install fail2ban
```bash
sudo apt update
sudo apt install -y fail2ban
```

## 2) Copy filter + jail files
Copy these files to your server:

- `docs/fail2ban/filter.d/service-center-auth.conf` -> `/etc/fail2ban/filter.d/service-center-auth.conf`
- `docs/fail2ban/jail.d/service-center-auth.conf` -> `/etc/fail2ban/jail.d/service-center-auth.conf`

## 3) Ensure log path exists & is readable
Project path example: `/var/www/service_center`

```bash
sudo mkdir -p /var/www/service_center/storage/logs
sudo chown -R www-data:www-data /var/www/service_center/storage
sudo chmod -R 0755 /var/www/service_center/storage
```

## 4) Restart fail2ban
```bash
sudo systemctl enable fail2ban
sudo systemctl restart fail2ban
sudo fail2ban-client status
sudo fail2ban-client status service-center-auth
```

## 5) Unban an IP (if needed)
```bash
sudo fail2ban-client set service-center-auth unbanip 1.2.3.4
```

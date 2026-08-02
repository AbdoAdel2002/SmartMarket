# SmartMarket Linux Security Checklist

## 1. Initial Server Setup

### Update System
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install curl wget git vim ufw
```

### Set Timezone
```bash
sudo timedatectl set-timezone Asia/Cairo
```

## 2. Firewall (UFW)

### Install UFW
```bash
sudo ufw default deny incoming
sudo ufw default allow outgoing
sudo ufw allow 22/tcp    # SSH
sudo ufw allow 80/tcp    # HTTP
sudo ufw allow 443/tcp    # HTTPS
sudo ufw enable
sudo ufw status verbose
```

### Rate Limit SSH
```bash
sudo ufw limit 22/tcp
```

## 3. SSH Security

### Edit SSH Config
```bash
sudo nano /etc/ssh/sshd_config
```

```
# Disable root login
PermitRootLogin no

# Disable password authentication
PasswordAuthentication no

# Use key only
PubkeyAuthentication yes

# Change default port (optional)
Port 2222
```

### Restart SSH
```bash
sudo systemctl restart sshd
```

## 4. User Management

### Create Deploy User
```bash
sudo adduser deploy
sudo usermod -aG www-data deploy
```

### Add SSH Key
```bash
mkdir ~/.ssh
chmod 700 ~/.ssh
nano ~/.ssh/authorized_keys
# Add your public key
chmod 600 ~/.ssh/authorized_keys
```

## 5. PHP Security

### Edit PHP Config
```bash
sudo nano /etc/php/8.3/fpm/php.ini
```

```ini
# Disable dangerous functions
disable_functions = exec,passthru,shell_exec,system,popen,proc_open

# Restrict file uploads
file_uploads = On
upload_max_filesize = 10M
max_file_uploads = 20

# Disable expose PHP
expose_php = Off

# Disable remote includes
allow_url_fopen = Off
allow_url_include = Off
```

## 6. File Permissions

```bash
# Application files
sudo chown -R www-data:www-data /var/www/smartmarket
sudo chmod -R 755 /var/www/smartmarket
sudo chmod -R 775 /var/www/smartmarket/storage
sudo chmod -R 775 /var/www/smartmarket/bootstrap/cache

# Hide sensitive files
sudo chmod 640 /var/www/smartmarket/shared/.env
```

## 7. Hide Server Information

### Nginx
```nginx
server_tokens off;
```

### PHP
```ini
expose_php = Off
```

## 8. SSL/TLS

### Generate Strong DH Params
```bash
sudo openssl dhparam -out /etc/ssl/certs/dhparam.pem 2048
```

### Use Strong Ciphers
```nginx
ssl_protocols TLSv1.2 TLSv1.3;
ssl_ciphers ECDHE-ECDSA-AES128-GCM-SHA256:ECDHE-RSA-AES128-GCM-SHA256;
ssl_prefer_server_ciphers on;
```

## 9. Monitoring

### Install Logwatch
```bash
sudo apt install logwatch
```

### Set Up AIDE (Intrusion Detection)
```bash
sudo apt install aide
sudo aide --init
sudo crontab -e
# Add: 0 0 * * * /usr/sbin/aide --check
```

## 10. Regular Maintenance

### Weekly Scripts
```bash
# 1. Update system
sudo apt update && sudo apt upgrade -y

# 2. Check logs
sudo journalctl -p err -since today
sudo tail -f /var/log/nginx/error.log

# 3. Check failed logins
sudo lastb

# 4. Check disk space
df -h

# 5. Check memory
free -h
```

## Security Checklist

- [ ] System updated
- [ ] UFW firewall enabled
- [ ] SSH key-only authentication
- [ ] SSH port changed/difficulty
- [ ] Deploy user created
- [ ] PHP functions disabled
- [ ] File permissions set
- [ ] Server info hidden
- [ ] SSL strong ciphers
- [ ] Fail2Ban configured
- [ ] Monitoring enabled
- [ ] Logs reviewed regularly

## Quick Security Test

```bash
# Check open ports
sudo ss -tulpn | grep LISTEN

# Check failed SSH attempts
sudo lastb | head -20

# Check current connections
ss -tn

# Check processes
ps aux | head -20
```

## Rollback Instructions

### If Locked Out:
1. Use server console/VNC
2. Comment out UFW rules: `sudo ufw disable`
3. Reset SSH config: `sudo sshd -t` and `sudo systemctl restart sshd`

### If Site Down:
1. Check Nginx: `sudo systemctl status nginx`
2. Check PHP-FPM: `sudo systemctl status php8.3-fpm`
3. Check logs: `tail -f /var/log/nginx/error.log`
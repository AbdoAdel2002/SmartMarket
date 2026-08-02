# SmartMarket Nginx Deployment

## File Structure

```
/var/www/
└── smartmarket/
    ├── backups/              # Backup storage
    ├── cache/               # Laravel cache (symbolic link to Redis)
    ├── current/             # Current release (symlink to releases/X)
    ├── releases/            # Releases directory
    │   └── 20240507120000/  # Timestamp-based release
    ├── shared/              # Shared files between releases
    │   ├── .env             # Environment file
    │   ├── storage/app/public # Public storage
    │   ├── storage/framework/cache # Framework cache
    │   ├── storage/framework/sessions # Sessions
    │   ├── storage/framework/views # Compiled views
    │   └── storage/logs      # Logs
    └── .env -> shared/.env   # Symlink
```

## Deployment Commands

### 1. Install Nginx
```bash
sudo apt update
sudo apt install nginx nginx-extras
```

### 2. Create Directories
```bash
sudo mkdir -p /var/www/smartmarket/{releases,shared/storage,backups}
sudo chown -R www-data:www-data /var/www/smartmarket
```

### 3. Upload Config
```bash
sudo cp docs/production/nginx/smartmarket.conf /etc/nginx/sites-available/smartmarket
sudo ln -s /etc/nginx/sites-available/smartmarket /etc/nginx/sites-enabled/smartmarket
sudo rm -f /etc/nginx/sites-enabled/default
```

### 4. Test Configuration
```bash
sudo nginx -t
```

### 5. Restart Nginx
```bash
sudo systemctl reload nginx
```

## SSL Certificate Generation (Self-Signed for Testing)

```bash
# Create SSL directory
sudo mkdir -p /etc/ssl/{certs,private}

# Generate self-signed certificate (for testing only)
sudo openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
    -keyout /etc/ssl/private/smartmarket.key \
    -out /etc/ssl/certs/smartmarket.crt

# For production, use Let's Encrypt:
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d smartmarket.example.com --agree-tos --email admin@example.com
```

## PHP-FPM Configuration

### /etc/php/8.3/fpm/pool.d/smartmarket.conf

```bash
[smartmarket]
user = www-data
group = www-data
listen = /var/run/php/php-fpm.sock
listen.owner = www-data
listen.group = www-data
listen.mode = 0660

pm = ondemand
pm.max_children = 10
pm.max_requests = 500
pm.process_idle_timeout = 10s

php_admin_value[error_log] = /var/log/php-fpm/smartmarket-error.log
php_admin_flag[log_errors] = on

# Security
env[PATH] = /usr/local/bin:/usr/bin:/bin
env[TMP] = /tmp
env[TMPDIR] = /tmp
env[TEMP] = /tmp
```

## Verification

```bash
# Check Nginx status
sudo systemctl status nginx

# Check if site is enabled
ls -la /etc/nginx/sites-enabled/

# View logs
tail -f /var/log/nginx/smartmarket-access.log
tail -f /var/log/nginx/smartmarket-error.log

# Test configuration syntax
sudo nginx -t

# Reload after changes
sudo systemctl reload nginx
```

## Rollback Instructions

```bash
# If deployment fails:
sudo ln -sf /etc/nginx/sites-available/smartmarket /etc/nginx/sites-enabled/smartmarket
sudo nginx -t
sudo systemctl reload nginx
```

## Production Risks

⚠️ **CRITICAL RISKS:**
1. SSL: Self-signed certs are for testing ONLY - use Let's Encrypt in production
2. Rate limiting: May need adjustment based on traffic
3. Timeout values: Adjust based on application needs
4. File permissions: Ensure www-data can write to storage

### Risk Mitigation

1. **Test in staging first** before production
2. **Monitor logs** for 24 hours after deployment
3. **Keep previous config** for quick rollback
4. **Start with permissive** settings, then tighten

## Verification Steps

```bash
# 1. Check Nginx is running
sudo systemctl status nginx

# 2. Test HTTPS redirect
curl -I http://localhost
# Should return 301 to HTTPS

# 3. Test Laravel health
curl -k https://localhost/up
# Should return OK response

# 4. Check SSL certificate
curl -kI https://localhost | grep -i https

# 5. Check rate limiting
for i in {1..130}; do curl -s -o /dev/null -w "%{http_code}\n" http://localhost/api/products; done | tail -1
# Should show 429 after 120 requests
```
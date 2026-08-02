# SmartMarket Deployment Guide

## Requirements
- PHP 8.3+
- Composer 2.x
- MySQL 8.0+ or MariaDB 10.4+
- Node.js 18+ (for assets)
- Redis 7.x (optional, for caching)

## Environment Setup

### 1. Clone and Install
```bash
git clone [repo-url] smartmarket
cd smartmarket
composer install --no-interaction --optimize-autoloader
npm ci
```

### 2. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configure .env
```env
APP_NAME=SmartMarket
APP_ENV=production
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smartmarket
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=redis
SESSION_ENCRYPT=true

QUEUE_CONNECTION=database
CACHE_STORE=redis

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

STRIPE_KEY=sk_live_xxx
STRIPE_SECRET=sk_live_xxx
STRIPE_WEBHOOK_SECRET=whsec_xxx
PAYMOB_SECRET=xxx
```

### 4. Database Setup
```bash
php artisan migrate --force
php artisan db:seed --force
```

### 5. Build Assets
```bash
npm run build
```

### 6. Clear Caches
```bash
php artisan optimize
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## Web Server Configuration

### Apache (.htaccess)
```
Options -Indexes +FollowSymLinks
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^ /index.php [L]
```

### Nginx
```nginx
server {
    listen 80;
    listen 443 ssl http2;
    server_name yourdomain.com;
    root /var/www/smartmarket/public;
    
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPTFILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## Queue Worker Setup
```bash
php artisan queue:work database --sleep=3 --tries=3 --max-time=3600
```

## Scheduler
Add to crontab:
```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

## Security Checklist
- [x] Set APP_ENV=production
- [x] Disable APP_DEBUG
- [x] Use strong SESSION_DRIVER
- [x] Configure REDIS_PASSWORD
- [x] Set STRIPE_WEBHOOK_SECRET
- [x] Enable SESSION_ENCRYPT
- [x] Use HTTPS
- [x] Configure firewall

## Backup Strategy
```bash
# Database backup
mysqldump -u root -p smartmarket > backup_$(date +%Y%m%d).sql

# Files backup
rsync -av --exclude=vendor --exclude=node_modules --exclude=storage app/ storage/ database/ backup_files/
```

## Monitoring
- Health check: `/up`
- Queue failed jobs: `php artisan queue:failed`
# SmartMarket Horizon Setup

## Installation

### 1. Install Horizon via Composer
```bash
composer require laravel/horizon
php artisan horizon:install
php artisan vendor:publish --tag=horizon-config
```

### 2. Configure Environment
Add to `.env`:
```bash
HORIZON_DOMAIN=smartmarket.example.com
HORIZON_PATH=horizon
HORIZON_BALANCE=auto
HORIZON_MAX_PROCESSES=10
```

### 3. Update Supervisor Config
Add to `/etc/supervisor/conf.d/smartmarket.conf`:
```ini
[program:smartmarket horizon]
process_name=%(program_name)s
command=php /var/www/smartmarket/current/artisan horizon
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/log/supervisor/smartmarket-horizon.log
stopwaitsecs=3600
memory_limit=512M
stopsignal=TERM
```

### 4. Start Horizon
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start smartmarket:horizon
```

## Authentication

### Secure Horizon Dashboard

The config already includes `auth:sanctum` middleware:
```php
'middleware' => ['web', 'auth:sanctum'],
```

### Additional Security (Recommended)

Edit `app/Providers/HorizonServiceProvider.php`:
```php
Horizon::auth(function ($request) {
    return $request->user() && $request->user()->isAdmin();
});
```

## Monitoring

### View Dashboard
Visit: `https://smartmarket.example.com/horizon`

### Check Status
```bash
php artisan horizon:status
```

### List Supervisors
```bash
php artisan horizon:list
```

### Terminate Workers
```bash
php artisan horizon:terminate
```

## Failed Jobs Tracking

### View Failed Jobs
```bash
php artisan horizon:failed
```

### Retry All Failed
```bash
php artisan horizon:retry all
```

### Delete Failed Job
```bash
php artisan horizon:forget 1
```

## Metrics

### View Metrics
Horizon provides real-time metrics for:
- Jobs per minute
- Queue size
- Wait time
- Processing time
- Failed jobs

## Production Optimization

### Auto-balancing
```bash
HORIZON_BALANCE=auto
```
Automatically scales workers based on queue load.

### Memory Trimming
The config includes memory limits:
```ini
memory_limit=512M
```

### Timeout Settings
```ini
maxTime=3600  # Restart worker hourly
```

## Deployment Commands

### Deploy with Horizon
```bash
# Gracefully pause
php artisan horizon:pause

# Deploy new code
git pull

# Resume
php artisan horizon:resume

# Or terminate and let Supervisor restart
php artisan horizon:terminate
```

### Restart After Deployment
```bash
sudo supervisorctl restart smartmarket:horizon
```

## Security Recommendations

1. **Protect Horizon URL** - Use subdomain:
   ```php
   // routes/horizon.php (auto-generated)
   ```

2. **Enable authentication** - Already configured with `auth:sanctum`

3. **SSL only** - Configure Nginx to redirect HTTP

4. **IP restriction** - Add in Nginx:
   ```nginx
   location /horizon {
       allow YOUR_IP;
       deny all;
   }
   ```

## Monitoring Commands

```bash
# Check workers
php artisan horizon:status

# View recent jobs
tail -f /var/log/supervisor/smartmarket-horizon.log

# Monitor queue sizes
php artisan horizon:list
```

## Rollback Instructions

### Disable Horizon
```bash
php artisan horizon:terminate
sudo supervisorctl stop smartmarket:horizon
```

### Remove Composer
```bash
composer remove laravel/horizon
```

## Production Risks

⚠️ **CRITICAL RISKS:**
1. **Memory leaks**: Long-running workers may leak memory
2. **Stalled workers**: May need manual restart
3. **Database locks**: High queue activity may cause locks

### Risk Mitigation

1. **Set memory limit** to 512MB in Supervisor
2. **Set maxTime** to 3600 (1 hour)
3. **Use auto-balancing** for load

## Verification Steps

```bash
# 1. Horizon is installed
php artisan --version | grep Horizon

# 2. Workers are running
php artisan horizon:status

# 3. Dashboard is accessible
curl -I https://localhost/horizon

# 4. Jobs are being processed
tail -f /var/log/supervisor/smartmarket-horizon.log
```

# Compatibility

✅ Works with Redis queue
✅ Works with existing jobs
✅ Works with branch isolation
✅ Works with Sanctum auth

No breaking changes to business logic.
# Safe Deployment Order

## Pre-Deployment

1. ✅ Run tests locally
2. ✅ Review changes
3. ✅ Create backup (optional)
4. ✅ Notify team

## Deployment Steps

### Phase 1: Preparation (on server)
```bash
# SSH into server
ssh user@server

# Navigate to app
cd /var/www/smartmarket

# Create backup directory
mkdir -p backups

# Test SSH key works
git remote -v
```

### Phase 2: Stop Services
```bash
# Stop queue workers (IMPORTANT - prevents jobs from running during deploy)
sudo supervisorctl stop smartmarket:*
php artisan horizon:pause 2>/dev/null || true
```

### Phase 3: Pull Code
```bash
# Pull latest changes
git pull origin main
```

### Phase 4: Install Dependencies
```bash
# Install with no dev dependencies (faster, more secure)
composer install --no-dev --optimize-autoloader --no-interaction
```

### Phase 5: Run Migrations
```bash
# Run migrations (use --force for production)
php artisan migrate --force --no-interaction
```

### Phase 6: Cache Commands
```bash
# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache 2>/dev/null || true

# Auth hashing
php artisan auth:hashing rounds 12
```

### Phase 7: Clear Cache
```bash
# Clear old caches
php artisan cache:clear
php artisan app:clear 2>/dev/null || true
```

### Phase 8: Start Services
```bash
# Start queue workers
sudo supervisorctl start smartmarket:*

# Resume Horizon
php artisan horizon:resume 2>/dev/null || true
```

### Phase 9: Health Check
```bash
# Test application
curl -I https://yourdomain.com/up

# Test queue
php artisan queue:work redis --once
```

### Phase 10: Monitor
```bash
# Watch queue logs
tail -f /var/log/supervisor/smartmarket-queue.log

# Watch nginx logs
tail -f /var/log/nginx/smartmarket-error.log
```

## Rollback Order

### If Something Goes Wrong:
```bash
# 1. Stop services immediately
sudo supervisorctl stop smartmarket:*

# 2. Revert code
git reset --hard HEAD~1

# 3. Clear cache
php artisan cache:clear

# 4. Reinstall
composer install --no-dev --optimize-autoloader

# 5. Restart services
sudo supervisorctl start smartmarket:*
```

## Quick Deploy Commands

### 1-Liner (for emergencies)
```bash
cd /var/www/smartmarket && git pull origin main && composer install --no-dev --optimize-autoloader --no-interaction && php artisan migrate --force --no-interaction && php artisan config:cache && php artisan route:cache && php artisan view:cache && sudo supervisorctl restart smartmarket:*
```

## Post-Deployment Checklist

- [ ] Application loads
- [ ] Login works
- [ ] Admin panel loads
- [ ] Products display
- [ ] Cart works
- [ ] Checkout works
- [ ] API works
- [ ] Queue workers running
- [ ] No errors in logs

## Monitoring After Deploy

### First 5 minutes:
- Check application health: `curl https://domain.com/up`
- Check queue: `supervisorctl status`
- Check error logs: `tail -f /var/log/nginx/error.log`

### First hour:
- Monitor queue jobs
- Check for failed payments
- Monitor webhooks

### First 24 hours:
- Monitor disk space
- Monitor memory
- Review logs for errors
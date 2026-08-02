# SmartMarket Deployment Order

## Pre-Deployment

1. **Run tests locally** - All tests must pass
2. **Code review** - Review changes in PR
3. **Notify team** - Let team know deployment is happening

## Deployment Steps

### Step 1: SSH to Server
```bash
ssh deploy@your-server
```

### Step 2: Navigate to Application
```bash
cd /var/www/smartmarket
```

### Step 3: Stop Queue Workers
```bash
sudo supervisorctl stop smartmarket:*
php artisan horizon:pause 2>/dev/null || true
```

### Step 4: Pull Code
```bash
git pull origin main
```

### Step 5: Install Dependencies
```bash
composer install --no-dev --optimize-autoloader --no-interaction
npm install 2>/dev/null && npm run build 2>/dev/null || true
```

### Step 6: Run Migrations
```bash
php artisan migrate --force --no-interaction
```

### Step 7: Cache Commands
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache 2>/dev/null || true
php artisan auth:hashing rounds 12
```

### Step 8: Clear Cache
```bash
php artisan cache:clear
```

### Step 9: Start Queue Workers
```bash
sudo supervisorctl start smartmarket:*
php artisan horizon:resume 2>/dev/null || true
```

### Step 10: Health Check
```bash
curl -sf https://yourdomain.com/health
curl -I https://yourdomain.com
```

### Step 11: Monitor
```bash
tail -f /var/log/supervisor/smartmarket-queue.log
tail -f /var/log/nginx/smartmarket-error.log
```

---

## Quick Deploy (1-liner)

```bash
cd /var/www/smartmarket && git pull origin main && composer install --no-dev --optimize-autoloader --no-interaction && php artisan migrate --force --no-interaction && php artisan config:cache && php artisan route:cache && php artisan view:cache && sudo supervisorctl restart smartmarket:*
```

---

## Post-Deployment Checklist

- [ ] Application loads
- [ ] Login works
- [ ] Admin panel loads
- [ ] Products display
- [ ] Cart works
- [ ] Checkout works
- [ ] API works

---

## Rollback (If Something Goes Wrong)

```bash
cd /var/www/smartmarket

# Stop workers
sudo supervisorctl stop smartmarket:*

# Revert code
git reset --hard HEAD~1

# Reinstall
composer install --no-dev --optimize-autoloader --no-interaction

# Clear cache
php artisan cache:clear

# Restart
sudo supervisorctl start smartmarket:*
```
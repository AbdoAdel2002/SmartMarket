# SmartMarket Redis Integration

## .env Production Values

```bash
# Redis Configuration
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
REDIS_PASSWORD=your_redis_password_here

# Cache Driver (Redis instead of file)
CACHE_STORE=redis

# Queue Driver (Redis instead of database)
QUEUE_CONNECTION=redis

# Session Driver (Redis instead of file)
SESSION_DRIVER=redis

# Rate Limiter Backend
CACHE_DEFAULT_TTL=86400
```

## Migration Steps

### 1. Install Redis
```bash
sudo apt update
sudo apt install redis-server
```

### 2. Configure Redis
Edit `/etc/redis/redis.conf`:
```bash
# Bind to localhost only
bind 127.0.0.1

# Require password
requirepass your_redis_password_here

# Max memory (adjust to your server RAM)
maxmemory 256mb

# Eviction policy
maxmemory-policy allkeys-lru

# Persistence
save 900 1
save 300 10
save 60 10000
```

### 3. Restart Redis
```bash
sudo systemctl restart redis-server
```

### 4. Test Redis Connection
```bash
redis-cli
auth your_redis_password_here
ping
# Should return PONG
```

### 5. Update Laravel Environment
Update `.env`:
```bash
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=your_redis_password_here
CACHE_STORE=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis
```

### 6. Clear Old Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### 7. Test Queue Connection
```bash
php artisan queue:work redis --sleep=3 --tries=1
```

## Laravel Redis Configuration

### config/cache.php
```php
'redis' => [
    'client' => env('REDIS_CLIENT', 'phpredis'),
    'default' => [
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'password' => env('REDIS_PASSWORD'),
        'port' => env('REDIS_PORT', '6379'),
        'database' => env('REDIS_DB', '0'),
    ],
    'cache' => [
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'password' => env('REDIS_PASSWORD'),
        'port' => env('REDIS_PORT', '6379'),
        'database' => env('REDIS_CACHE_DB', '1'),
    ],
    'session' => [
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'password' => env('REDIS_PASSWORD'),
        'port' => env('REDIS_PORT', '6379'),
        'database' => env('REDIS_SESSION_DB', '2'),
    ],
],
```

### config/queue.php
```php
'redis' => [
    'driver' => 'redis',
    'queue' => env('REDIS_QUEUE', 'default'),
    'connection' => 'default',
    'retry_after' => 90,
    'block_for' => null,
],
```

### config/session.php
```php
'driver' => env('SESSION_DRIVER', 'redis'),
'redis' => [
    'connection' => 'session',
],
```

## Testing Integration

### Test Cache
```bash
php artisan tinker
Cache::put('test', 'value', 60);
Cache::get('test');
// Should return 'value'
```

### Test Session
```bash
# Login and check session
redis-cli
keys session:*
```

### Test Queue
```bash
# Dispatch test job
php artisan tinker
dispatch(new \App\Jobs\ProcessOrder(1));

# Check queue
redis-cli
keys queue:*
```

## Redis Databases

| Database | Purpose |
|----------|---------|
| 0 | Default queue/jobs |
| 1 | Cache |
| 2 | Sessions |

## Monitoring Redis

### Check Memory
```bash
redis-cli
info memory
```

### Check Keys
```bash
redis-cli
keys *
dbsize
```

### Monitor Commands
```bash
redis-cli
monitor
```

## Rollback Instructions

### Revert to Database Queue
```bash
QUEUE_CONNECTION=database
SESSION_DRIVER=file
CACHE_STORE=file
```

### Clear Redis Data
```bash
redis-cli -a your_password
flushall
```

## Production Risks

⚠️ **CRITICAL RISKS:**
1. **Memory overflow**: Redis will stop accepting writes when full
2. **Data loss**: If Redis restarts, data in memory is lost
3. **Key expiration**: Ensure TTL is set properly
4. **Connection issues**: Network problems will break the app

### Risk Mitigation

1. **Monitor memory** usage with `info memory`
2. **Configure AOF** for persistence
3. **Set maxmemory-policy** to `allkeys-lru`
4. **Keep backups** of session data

## Verification Steps

```bash
# 1. Redis is running
systemctl status redis-server

# 2. Redis responds
redis-cli ping
# PONG

# 3. Connection works
php artisan tinker
Cache::put('test', 1, 60);
// No errors

# 4. Queue works
php artisan queue:work redis --once
```

# Compatibility with Existing Code

## Verified Working With

✅ BranchService cache (branches.active)
✅ CategoryCacheService (categories.all)
✅ DashboardCacheService (dashboard.stats)
✅ Sanctum authentication (tokens)
✅ Rate limiting (built-in Laravel)
✅ Queue jobs (default, high, low)

## No Breaking Changes

The Redis integration only changes storage backends:
- Cache: Redis instead of file
- Queue: Redis instead of database
- Session: Redis instead of file

All business logic remains unchanged.
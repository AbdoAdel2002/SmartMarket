# SmartMarket Production Logging

## Laravel Logging Configuration

### config/logging.php

Add these custom channels to `config/logging.php`:

```php
'channels' => [
    // ... existing channels ...

    // Production daily with 14 day retention
    'production' => [
        'driver' => 'daily',
        'path' => storage_path('logs/laravel.log'),
        'level' => 'info',
        'days' => 14,
    ],

    // Failed jobs specific log
    'failed_jobs' => [
        'driver' => 'daily',
        'path' => storage_path('logs/failed_jobs.log'),
        'level' => 'error',
        'days' => 30,
    ],

    // Webhook log
    'webhooks' => [
        'driver' => 'daily',
        'path' => storage_path('logs/webhooks.log'),
        'level' => 'info',
        'days' => 30,
    ],

    // Security events
    'security' => [
        'driver' => 'daily',
        'path' => storage_path('logs/security.log'),
        'level' => 'warning',
        'days' => 90,
    ],

    // Queue events
    'queue' => [
        'driver' => 'daily',
        'path' => storage_path('logs/queue.log'),
        'level' => 'info',
        'days' => 7,
    ],
],
```

## Log Rotation

### /etc/logrotate.d/smartmarket
```bash
/var/www/smartmarket/storage/logs/*.log {
    daily
   compress
    delaycompress
    missingok
    notifempty
    create 0640 www-data www-data
    daily
    maxsize 100M
    sharedscripts
    postrotate
        sudo -u www-data php /var/www/smartmarket/current/artisan cache:clear >/dev/null 2>&1 || true
    endscript
}
```

## Log Channels Usage

### Log Failed Jobs
```php
Log::channel('failed_jobs')->error('Job failed', [
    'job' => $job,
    'exception' => $e->getMessage(),
]);
```

### Log Webhooks
```php
Log::channel('webhooks')->info('Webhook received', [
    'provider' => 'stripe',
    'payload' => $request->all(),
]);
```

### Log Security Events
```php
Log::channel('security')->warning('Failed login attempt', [
    'email' => $request->email,
    'ip' => $request->ip(),
]);
```

## View Logs

### Application Logs
```bash
tail -f /var/www/smartmarket/storage/logs/laravel.log
```

### Failed Jobs
```bash
tail -f /var/www/smartmarket/storage/logs/failed_jobs.log
```

### Webhook Logs
```bash
tail -f /var/www/smartmarket/storage/logs/webhooks.log
```

### Security Logs
```bash
tail -f /var/www/smartmarket/storage/logs/security.log
```

## Production Log Settings

### .env
```bash
LOG_CHANNEL=production
LOG_LEVEL=info

# Optional: Slack for critical errors
LOG_SLACK_WEBHOOK_URL=https://hooks.slack.com/services/YOUR/WEBHOOK
LOG_LEVEL=critical
```

## Verification

```bash
# Test logging
php artisan tinker
Log::info('Test log message');
Log::channel('failed_jobs')->error('Test error');

// Check logs
tail -f storage/logs/laravel.log
```
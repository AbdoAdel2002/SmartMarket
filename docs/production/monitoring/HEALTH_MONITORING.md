# SmartMarket Health Monitoring

## Health Endpoints

### Simple Health Check
- **URL**: `https://yourdomain.com/health`
- **Response**: `{"status": "ok"}`
- **Use for**: Load balancer, monitoring services

### Full Health Check  
- **URL**: `https://yourdomain.com/health/full`
- **Response**: Full JSON with all checks
- **Use for**: Detailed monitoring

## Monitoring Commands

### Check Application
```bash
curl -sf https://yourdomain.com/health
```

### Check Database
```bash
php artisan tinker
DB::connection()->getPdo()
```

### Check Queue
```bash
php artisan queue:work redis --once
```

### Check Failed Jobs
```bash
php artisan queue:failed
```

### Check Disk Space
```bash
df -h /var/www/smartmarket
```

### Check Memory
```bash
free -h
```

## Monitoring Script

### Create monitoring script
```bash
nano /usr/local/bin/smartmarket-monitor
```

```bash
#!/bin/bash

SERVER="yourdomain.com"
WEBHOOK_URL=""

# Check health
HEALTH=$(curl -sf https://$SERVER/health)

if [ $? -eq 0 ]; then
    echo "✅ Health check passed"
    
    # Check database latency
    DB_LATENCY=$(curl -sf https://$SERVER/health/full | jq -r '.checks.database.latency_ms')
    echo "Database latency: ${DB_LATENCY}ms"
    
    # Check queue size
    QUEUE_SIZE=$(curl -sf https://$SERVER/health/full | jq -r '.checks.queue.queue_size')
    echo "Queue size: $QUEUE_SIZE"
    
    # If queue backed up, notify
    if [ "$QUEUE_SIZE" -gt 100 ]; then
        echo "⚠️ Queue is backed up!"
        # Send notification here
    fi
    
    exit 0
else
    echo "❌ Health check failed"
    exit 1
fi
```

### Make executable
```bash
chmod +x /usr/local/bin/smartmarket-monitor
```

## Alert Recommendations

### Set Up Alerts For:

1. **Health endpoint down** - Immediate alert
2. **Queue size > 100** - Warning after 10 minutes
3. **Disk usage > 90%** - Immediate alert
4. **Failed jobs > 0** - Warning after 1 hour
5. **Database latency > 500ms** - Warning

### Recommended Tools:

- **UptimeRobot** - Free health checks
- **Datadog** - Full monitoring
- **PagerDuty** - Incident management
- **Slack** - Team notifications

## Verification

```bash
# Test endpoint
curl -I https://yourdomain.com/health

# Should return 200 OK

# Test full endpoint
curl https://yourdomain.com/health/full | jq '.'

# Should show all checks as "ok"
```

## Integration Examples

### Nginx Health Check
Add to server block:
```nginx
location = /health {
    access_log off;
    fastcgi_pass unix:/var/run/php/php-fpm.sock;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    include fastcgi_params;
}
```

### AWS ELB Health Check
```
Path: /health
Port: 443
Protocol: HTTPS
Timeout: 5 seconds
Healthy threshold: 2
Unhealthy threshold: 5
```
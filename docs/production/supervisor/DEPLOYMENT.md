# SmartMarket Supervisor Deployment

## Installation

### 1. Install Supervisor
```bash
sudo apt update
sudo apt install supervisor
```

### 2. Create Config Directory
```bash
sudo mkdir -p /var/log/supervisor
sudo mkdir -p /etc/supervisor/conf.d
```

### 3. Upload Config
```bash
sudo cp docs/production/supervisor/smartmarket.conf /etc/supervisor/conf.d/smartmarket.conf
```

### 4. Read Config
```bash
sudo supervisorctl reread
```

### 5. Update and Start
```bash
sudo supervisorctl update
sudo supervisorctl start smartmarket:*
```

## Managing Workers

### Start All
```bash
sudo supervisorctl start all
```

### Stop All
```bash
sudo supervisorctl stop all
```

### Restart All
```bash
sudo supervisorctl restart all
```

### Status
```bash
sudo supervisorctl status
```

### View Logs
```bash
tail -f /var/log/supervisor/smartmarket-queue.log
tail -f /var/log/supervisor/smartmarket-horizon.log
```

### Individual Queue Control
```bash
# Start specific queue
sudo supervisorctl start smartmarket:queue:0

# Stop specific queue
sudo supervisorctl stop smartmarket:queue:0

# Restart specific queue
sudo supervisorctl restart smartmarket:queue:0
```

## Configuration for Each Worker

### Default Queue (2 workers)
- Handles: regular jobs
- Memory: 512MB max
- Tries: 3 attempts
- Sleep: 3 seconds between jobs

### High Priority Queue
- Handles: urgent jobs
- Memory: 256MB max
- Processed first

### Low Priority Queue
- Handles: background jobs
- Memory: 256MB max

### Schedule Runner
- Runs Laravel scheduler every minute

### Horizon (if installed)
- Monitors all queues
- Memory: 512MB max

## Failed Jobs Recovery

### View Failed Jobs
```bash
php artisan queue:failed
```

### Retry Failed Jobs
```bash
# Retry all
php artisan queue:retry all

# Retry specific ID
php artisan queue:retry 1
```

### Delete Failed Jobs
```bash
php artisan queue:forget 1
```

## Performance Tuning

### Adjust Worker Count
Edit `/etc/supervisor/conf.d/smartmarket.conf`:
```ini
numprocs=4  # Increase for high traffic
```

### Adjust Memory Limit
```ini
memory_limit=1024M  # Increase if needed
```

### Restart to Apply
```bash
sudo supervisorctl reread
sudo supervisorctl update
```

## Monitoring Commands

### Check Queue Health
```bash
# Check if workers are running
supervisorctl status | grep smartmarket

# Check for errors in logs
tail -100 /var/log/supervisor/smartmarket-queue.log | grep -i error

# Check queue size
php artisan queue:monitor
```

## Rollback Instructions

### Stop All Workers
```bash
sudo supervisorctl stop all
```

### Comment Config
```bash
sudo mv /etc/supervisor/conf.d/smartmarket.conf /etc/supervisor/conf.d/smartmarket.conf.bak
```

### Reload Supervisor
```bash
sudo supervisorctl reread
sudo supervisorctl update
```

## Production Risks

⚠️ **CRITICAL RISKS:**
1. **Memory leaks**: May need to restart workers periodically
2. **Infinite loops**: Set `--max-time=3600` to restart hourly
3. **Failed jobs**: Monitor `queue:failed` table
4. **Database connections**: Ensure connection limit handles workers

### Risk Mitigation

1. **Monitor memory** in logs
2. **Set up alerting** for failed jobs
3. **Keep retry count low** (3 tries)
4. **Log all failures**

## Verification Steps

```bash
# Check all processes are running
supervisorctl status

# Should show:
# smartmarket:queue:00     RUNNING   pid 12345
# smartmarket:queue:01     RUNNING   pid 12346
# smartmarket:horizon     RUNNING   pid 12347

# Test job processing
php artisan tinker
dispatch(new \App\Jobs\Testjob)

# Monitor in real-time
tail -f /var/log/supervisor/smartmarket-queue.log
```
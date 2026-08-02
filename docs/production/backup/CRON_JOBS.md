# SmartMarket Cron Jobs

## Crontab Configuration

### Edit Crontab
```bash
crontab -u www-data -e
```

### Add These Lines

```cron
# ===================================
# SmartMarket Production Cron Jobs
# ===================================

# Run Laravel scheduler every minute
* * * * * /usr/bin/php /var/www/smartmarket/current/artisan schedule:run >> /dev/null 2>&1

# Database backup - Daily at 2:00 AM
0 2 * * * /var/www/smartmarket/backups/backup.sh >> /var/log/smartmarket-backup.log 2>&1

# Database backup - Weekly on Sunday at 3:00 AM
0 3 * * 0 /var/www/smartmarket/backups/backup.sh >> /var/log/smartmarket-backup.log 2>&1

# Clean old logs - Daily at 4:00 AM
0 4 * * * find /var/www/smartmarket/storage/logs -name "*.log" -mtime +30 -delete

# Clear Laravel logs - Daily at 4:30 AM
0 4 * * * find /var/www/smartmarket/storage/logs/laravel.log -size +100M -exec truncate -s 0 {} \; 2>/dev/null || true

# Queue monitoring - Every 5 minutes
*/5 * * * * php /var/www/smartmarket/current/artisan queue:monitor >> /dev/null 2>&1

# Monitor disk space - Daily at 6:00 AM
0 6 * * * df -h /var/www/smartmarket | tee -a /var/log/smartmarket-disk.log

# Check failed jobs - Every hour
0 * * * * php /var/www/smartmarket/current/artisan queue:failed --clean 2>/dev/null
```

## Alternative: Systemd Timers (Recommended)

### Create systemd service
```bash
sudo nano /etc/systemd/system/smartmarket-backup.service
```

```ini
[Unit]
Description=SmartMarket Database Backup

[Service]
Type=oneshot
User=www-data
WorkingDirectory=/var/www/smartmarket
ExecStart=/var/www/smartmarket/backups/backup.sh
```

### Create systemd timer
```bash
sudo nano /etc/systemd/system/smartmarket-backup.timer
```

```ini
[Unit]
Description=SmartMarket Database Backup Timer

[Timer]
OnCalendar=*-*-* 02:00:00
Persistent=true

[Install]
WantedBy=timers.target
```

### Enable timer
```bash
sudo systemctl enable smartmarket-backup.timer
sudo systemctl start smartmarket-backup.timer
```

## Verification

### Check Cron
```bash
crontab -u www-data -l
```

### View Scheduled Jobs
```bash
sudo systemctl list-timers
```

### View Logs
```bash
tail -f /var/log/smartmarket-backup.log
```

## Backup Schedule

| Time | Task | Retention |
|------|------|-----------|
| Daily 2:00 AM | Full database backup | 30 days |
| Weekly 3:00 AM | Extra backup | 90 days |
| Daily 4:00 AM | Clean old logs | - |
| Every minute | Laravel scheduler | - |
| Every 5 min | Queue monitor | - |

## Restore from Backup

```bash
# List backups
ls -la /var/www/smartmarket/backups/

# Restore specific backup
/var/www/smartmarket/backups/backup.sh restore /var/www/smartmarket/backups/db_20240507_120000.sql.gz
```
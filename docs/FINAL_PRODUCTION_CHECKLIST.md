# SmartMarket Final Production Checklist

## Pre-Deployment

### Code & Testing
- [ ] All Phase tests passing (30/30)
- [ ] All Webhook tests passing (7/7)
- [ ] No security vulnerabilities
- [ ] Code style passes (Pint)
- [ ] Static analysis passes (PHPStan)

### Codebase
- [ ] No .env in repository
- [ ] No debug mode in production
- [ ] Application key set
- [ ] No debug routes exposed
- [ ] Cache layer implemented

## Server Setup

### Operating System
- [ ] Ubuntu 22.04 LTS or 24.04 LTS
- [ ] System updated
- [ ] Timezone set
- [ ] NTP enabled

### Web Server (Nginx)
- [ ] Installed
- [ ] Config deployed
- [ ] SSL configured (Let's Encrypt)
- [ ] PHP-FPM configured
- [ ] Gzip enabled
- [ ] Security headers added
- [ ] Rate limiting enabled

### PHP
- [ ] PHP 8.3 installed
- [ ] Required extensions enabled
- [ ] Memory limit set
- [ ] Upload limits set
- [ ] Dangerous functions disabled

### Database (MySQL)
- [ ] MySQL 8.0 installed
- [ ] Database created
- [ ] User created with privileges
- [ ] Backup user created

### Redis
- [ ] Redis installed
- [ ] Password configured
- [ ] Persistence configured
- [ ] Memory limit set
- [ ] Maxmemory policy set

### Queue Workers (Supervisor)
- [ ] Supervisor installed
- [ ] Config deployed
- [ ] Queue workers running
- [ ] Schedule runner configured
- [ ] Log rotation configured

## Deployment

### Application
- [ ] Repository cloned
- [ ] Dependencies installed
- [ ] Environment file configured
- [ ] Application key generated
- [ ] Migrations run
- [ ] Config cached
- [ ] Routes cached
- [ ] Views cached
- [ ] Events cached

### Assets
- [ ] npm dependencies installed
- [ ] Frontend built
- [ ] Assets published

## Monitoring

### Health Checks
- [ ] Health endpoint working (/health)
- [ ] Full health endpoint working (/health/full)
- [ ] Load balancer health check configured

### Monitoring
- [ ] Log monitoring set up
- [ ] Disk space monitoring set up
- [ ] Memory monitoring set up
- [ ] Queue monitoring set up

### Backups
- [ ] Database backup cron configured
- [ ] Backup rotation configured
- [ ] Backup tested
- [ ] Restore tested

## Security

### Server Security
- [ ] Firewall enabled
- [ ] SSH key-only authentication
- [ ] Root login disabled
- [ ] Fail2Ban configured
- [ ] File permissions set

### Application Security
- [ ] HTTPS enforced
- [ ] HSTS enabled
- [ ] CSRF configured
- [ ] Rate limiting configured
- [ ] Session driver: Redis
- [ ] Cache driver: Redis

### Payment Security
- [ ] Stripe webhook secret set
- [ ] Paymob secret set
- [ ] Webhook signature verification working

## Post-Deployment

### Testing
- [ ] Application loads
- [ ] Login works
- [ ] Admin panel loads
- [ ] Products display
- [ ] Cart works
- [ ] Checkout works
- [ ] API works
- [ ] Webhooks work

### Monitoring
- [ ] Workers running
- [ ] No errors in logs
- [ ] Health endpoint returns OK
- [ ] Queue processing jobs

### Team
- [ ] Team notified
- [ ] Documentation shared
- [ ] Runbook created

## Rollback Plan

- [ ] Previous commit identified
- [ ] Rollback script ready
- [ ] Database restore tested
- [ ] Contact for emergencies

---

## Quick Verification Commands

```bash
# Check Nginx
sudo systemctl status nginx

# Check PHP-FPM  
sudo systemctl status php8.3-fpm

# Check Redis
sudo systemctl status redis-server

# Check Supervisor
sudo supervisorctl status

# Check Queue
php artisan queue:work redis --once

# Check Health
curl -sf https://yourdomain.com/health
```

## Sign-Off

| Role | Name | Date | Signature |
|------|------|------|----------|
| Developer | | | |
| DevOps | | | |
| Security | | | |
| Product Owner | | |
# SmartMarket Server Requirements

## Hardware Requirements

### Minimum (Development/Staging)
| Resource | Requirement |
|----------|------------|
| CPU | 2 cores |
| RAM | 4 GB |
| Storage | 25 GB SSD |
| Bandwidth | 1 TB |

### Recommended (Production - Small Business)
| Resource | Requirement |
|----------|------------|
| CPU | 4 cores |
| RAM | 8 GB |
| Storage | 50 GB SSD |
| Bandwidth | 2 TB |

### Recommended (Production - Medium Business)
| Resource | Requirement |
|----------|------------|
| CPU | 8 cores |
| RAM | 16 GB |
| Storage | 100 GB SSD |
| Bandwidth | 5 TB |

---

## Software Requirements

### Operating System
- **Ubuntu 22.04 LTS** (Recommended)
- **Ubuntu 24.04 LTS**
- **Debian 12**

### Required Packages
```bash
# Core
- PHP 8.3
- PHP-FPM 8.3
- Composer
- Git

# Database
- MySQL 8.0+ OR
- MariaDB 10.11+

# Cache/Queue
- Redis 7.0+

# Web Server
- Nginx 1.24+

# PHP Extensions
- php8.3-fpm
- php8.3-mysql
- php8.3-xml
- php8.3-mbstring
- php8.3-curl
- php8.3-zip
- php8.3-gd
- php8.3-bcmath
- php8.3-intl
- php8.3-redis
- php8.3-sqlsrv
```

---

## Network Requirements

### Ports
| Port | Service | Protocol |
|------|--------|---------|
| 22 | SSH | TCP |
| 80 | HTTP | TCP |
| 443 | HTTPS | TCP |

### DNS Records
- **A Record**: yourdomain.com → your-server-ip
- **CNAME**: www → yourdomain.com

---

## Security Requirements

### Firewall
- UFW or equivalent
- All ports blocked except 22, 80, 443

### Fail2Ban
- SSH protection enabled
- Web protection enabled

### SSL/TLS
- Let's Encrypt (free) or
- Commercial certificate

---

## Monitoring Requirements

### Health Endpoints
- `/health` - Simple health check
- `/health/full` - Full health check

### Monitoring Tools
- UptimeRobot (free) or
- Datadog (paid) or
- Custom scripts

---

## Backup Requirements

### Database Backups
- Daily automated backups
- Weekly offsite backup
- 30-day retention

### File Backups
- Storage directory backup
- Configuration backup

---

## Optional (But Recommended)

### Queue Monitoring
- Laravel Horizon

### Error Tracking
- Sentry

### APM
- Laravel Telescope (development)
- Datadog (production)

---

## Cloud Providers (Quick Start)

### DigitalOcean ($4/mo)
- 1 CPU, 2 GB RAM, 50 GB SSD
- Ubuntu 22.04 LTS
- Add block storage for backups

### Linode ($5/mo)
- 1 CPU, 2 GB RAM, 50 GB SSD
- Ubuntu 22.04 LTS

### AWS EC2 ($10/mo)
- t3.small
- Ubuntu 22.04 LTS
- EBS GP3

### Hetzner ($4/mo)
- 1 CPU, 2 GB RAM
- Ubuntu 22.04 LTS

---

## Verification Commands

```bash
# Check PHP version
php --version

# Check MySQL version
mysql --version

# Check Redis
redis-cli ping

# Check Nginx
nginx -v

# Check server resources
free -h
df -h
nproc
```
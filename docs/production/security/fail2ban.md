# Fail2Ban Configuration for SmartMarket

## Installation

```bash
sudo apt update
sudo apt install fail2ban
```

## Configure Fail2Ban

### /etc/fail2ban/jail.local
```ini
[DEFAULT]
bantime = 3600
findtime = 600
maxretry = 5
sender = fail2ban@smartmarket.example.com
destemail = admin@smartmarket.example.com
action = %(action_mwl)s

# SSH Protection
[sshd]
enabled = true
port = ssh
filter = sshd
logpath = /var/log/auth.log
maxretry = 3

# Nginx HTTP Auth
[nginx-http-auth]
enabled = true
port = http,https
filter = nginx-http-auth
logpath = /var/log/nginx/smartmarket-error.log
maxretry = 5

# Nginx Proxy
[nginx-proxy]
enabled = true
port = http,https
filter = nginx-proxy
logpath = /var/log/nginx/smartmarket-error.log
maxretry = 10

# Laravel App
[smartmarket]
enabled = true
port = http,https
filter = smartmarket
logpath = /var/log/laravel.log
maxretry = 20
bantime = 600
findtime = 60

# Webhook Protection  
[webhook]
enabled = true
port = http,https
filter = webhook
logpath = /var/log/laravel.log
maxretry = 30
bantime = 1800
findtime = 300
```

### /etc/fail2ban/filter.d/smartmarket.conf
```ini
[Definition]
failregex = ^<HOST>\s-\s-.*\[.*\]\s"POST\s/.*"\s(403|401)\s
ignoreregex =
```

### /etc/fail2ban/filter.d/webhook.conf
```ini
[Definition]
failregex = ^<HOST>\s-.*\[.*\]\s"POST\s/webhooks.*"\s(403|401)\s
ignoreregex =
```

## Start/Enable Fail2Ban

```bash
sudo systemctl enable fail2ban
sudo systemctl start fail2ban
```

## Check Status

```bash
sudo fail2ban-client status
sudo fail2ban-client status smartmarket
```

## Unban IP

```bash
sudo fail2ban-client set smartmarket unbanip 1.2.3.4
```

## Testing

```bash
# Test by failed login attempts
for i in {1..10}; do
    curl -X POST https://yourdomain.com/login -d "email=test@example.com" -d "password=wrong"
done

# Check if banned
sudo fail2ban-client status smartmarket
```
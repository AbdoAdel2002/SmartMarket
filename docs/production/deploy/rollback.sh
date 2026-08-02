#!/bin/bash
set -euo pipefail

# SmartMarket Rollback Script
# Version: 2.0.0

# Configuration
APP_PATH="/var/www/smartmarket"
DEPLOY_USER="www-data"

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

log_warn() {
    echo -e "${YELLOW}[WARN]${NC} $1"
}

log_info() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

# Stop services
stop_services() {
    log_warn "Stopping services..."

    sudo supervisorctl stop smartmarket:* 2>/dev/null || true
    php artisan horizon:pause 2>/dev/null || true
}

# Rollback database
rollback_db() {
    log_info "Rolling back database..."

    # Get last migration
    php artisan migrate:rollback --force
}

# Rollback code
rollback_code() {
    log_info "Rolling back code..."

    cd "$APP_PATH/current"

    # Reset to previous commit
    git reset --hard HEAD~1

    # Clear cache
    php artisan cache:clear
}

# Reinstall dependencies
reinstall() {
    log_info "Reinstalling dependencies..."

    composer install --no-dev --optimize-autoloader --no-interaction
}

# Restart services
restart_services() {
    log_info "Restarting services..."

    php artisan config:cache
    php artisan route:cache
    php artisan view:cache

    sudo supervisorctl start smartmarket:* 2>/dev/null || true
}

# Health check
health_check() {
    log_info "Checking health..."

    curl -sf http://localhost/up || {
        echo "Health check failed!"
        exit 1
    }
}

# Main rollback
rollback() {
    log_warn "Starting rollback..."

    stop_services
    rollback_code
    reinstall
    restart_services
    health_check

    log_warn "Rollback completed!"
}

# Run rollback
rollback
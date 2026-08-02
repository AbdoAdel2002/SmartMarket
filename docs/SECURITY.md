# SmartMarket Security Guide

## Authentication

### Sanctum API Authentication
- Token-based via Laravel Sanctum
- Bearer token in Authorization header
- Token abilities for role-based permissions

### Token Abilities
- Admin: `['*']` - Full access
- Manager: `['read', 'write', 'orders:read', 'orders:write', 'products:read']`
- User: `['read', 'orders:read']`

### Password Requirements
- Bcrypt hashing (cost factor 12)
- Min 8 characters

## Authorization

### Roles
| Role | Access |
|------|--------|
| admin | All branches, all features |
| manager | Own branch only |
| user | Own account only |

### Middleware
- `auth:sanctum` - API authentication
- `auth` - Web session auth
- `admin` - Admin-only routes

## Data Protection

### API Security
- CSRF tokens for SPA
- Rate limiting per endpoint
- Input validation via Form Requests

### Rate Limits
| Endpoint | Limit |
|----------|-------|
| Auth | 5/min |
| Public | 30/min |
| Authenticated | 60/min |

## Payment Security

### Webhooks
- Signature verification (Stripe)
- Idempotency via webhook_logs table
- Event deduplication

### Stored Credentials
- No credentials stored in DB
- Use environment variables:
  - `STRIPE_SECRET`
  - `STRIPE_WEBHOOK_SECRET`
  - `PAYMOB_SECRET`

## Session Security
- Session driver: Redis (production)
- Session encryption: enabled
- Session lifetime: 120 minutes

## Web Security Headers
- X-Frame-Options: SAMEORIGIN
- X-Content-Type-Options: nosniff

## Security Checklist

- [x] Use HTTPS in production
- [x] Keep APP_ENV=production
- [x] Disable APP_DEBUG
- [x] Use strong session keys
- [x] Configure Redis password
- [x] Set webhooks secrets
- [x] Enable rate limiting
- [x] Use CSRF tokens
- [x] Validate all inputs
- [x] Sanitize user outputs

## Vulnerability Reporting
Report security issues to: [contact email]
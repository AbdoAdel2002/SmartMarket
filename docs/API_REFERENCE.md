# SmartMarket API Reference

## Base URL
```
http://127.0.0.1:9001/api
```

## Authentication

### Login
```bash
POST /auth/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password"
}
```

Response:
```json
{
  "token": "1|xxx...",
  "token_type": "Bearer",
  "expires_at": "2026-06-05T...",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "user@example.com",
    "role": "user"
  }
}
```

### Register
```bash
POST /auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "user@example.com",
  "password": "password"
}
```

### Logout
```bash
POST /auth/logout
Authorization: Bearer {token}
```

### Get Current User
```bash
GET /auth/me
Authorization: Bearer {token}
```

### CSRF Token (for SPA)
```bash
GET /auth/csrf
```

## Products

### List Products
```bash
GET /products
```

Query Parameters:
- `page` - Page number
- `limit` - Items per page (max: 50)
- `category_id` - Filter by category
- `search` - Search products

Response:
```json
{
  "data": [...],
  "meta": {
    "current_page": 1,
    "last_page": 5,
    "total": 100
  }
}
```

## Cart

### Get Cart
```bash
GET /cart
Authorization: Bearer {token}
```

### Add to Cart
```bash
POST /cart/items
Authorization: Bearer {token}
Content-Type: application/json

{
  "product_id": 1,
  "quantity": 2
}
```

### Update Cart Item
```bash
PUT /cart/items/{cartItem}
Authorization: Bearer {token}
Content-Type: application/json

{
  "quantity": 3
}
```

### Remove Cart Item
```bash
DELETE /cart/items/{cartItem}
Authorization: Bearer {token}
```

## Orders

### List Orders
```bash
GET /orders
Authorization: Bearer {token}
```

Query Parameters:
- `page` - Page number
- `limit` - Items per page
- `status` - Filter by status

### Create Order
```bash
POST /orders
Authorization: Bearer {token}
Content-Type: application/json

{
  "shipping_address_id": 1,
  "billing_address_id": 1,
  "payment_method": "cod",
  "notes": "Leave at door"
}
```

### Get Order
```bash
GET /orders/{order}
Authorization: Bearer {token}
```

## Categories

### List Categories
```bash
GET /categories
```

## Webhooks

### Stripe Webhook
```bash
POST /webhooks/stripe
Content-Type: application/json
Stripe-Signature: t=timestamp,v1=signature

{
  "id": "evt_...",
  "type": "checkout.session.completed",
  "data": {...}
}
```

### Paymob Webhook
```bash
POST /webhooks/paymob
Content-Type: application/x-www-form-urlencoded

id=12345&transaction_id=tx_xxx&order=1&success=true
```

## Error Responses

| Status | Description |
|--------|-------------|
| 401 | Unauthorized - Invalid or missing token |
| 403 | Forbidden - Insufficient permissions |
| 404 | Not found |
| 422 | Validation error |
| 429 | Rate limit exceeded |
| 500 | Server error |

## Rate Limits

| Endpoint Type | Limit |
|--------------|-------|
| Auth (login/register) | 5/minute |
| Public (products) | 30/minute |
| Authenticated | 60/minute |

## OpenAPI Documentation

Full OpenAPI/Swagger documentation available at:
- JSON: `/api/docs/json`
- Swagger UI: `/api/docs` (if configured)
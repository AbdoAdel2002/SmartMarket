# Postman Collection Guide

## Quick Start

### 1. Download Postman
Get from: https://www.postman.com/downloads/

### 2. Import Collection
Import from: `/api/docs/json` or create manually

## Collection Structure

### Auth
```
{{base_url}}/api/auth
├── POST /login
├── POST /register  
├── POST /logout
├── GET /me
└── GET /csrf
```

### Products
```
{{base_url}}/api/products
├── GET / (list)
```

### Cart
```
{{base_url}}/api/cart
├── GET /
├── POST /items
├── PUT /items/{id}
└── DELETE /items/{id}
```

### Orders
```
{{base_url}}/api/orders
├── GET /
├── GET /{id}
└── POST /
```

### Categories
```
{{base_url}}/api/categories
└── GET /
```

## Environment Variables
Create Postman environment:
```json
{
  "base_url": "http://127.0.0.1:9001",
  "token": "",
  "user_email": "test@example.com",
  "user_password": "password"
}
```

## Pre-request Script
```javascript
if (pm.environment.get('token')) {
    pm.request.headers.add({
        key: 'Authorization',
        value: 'Bearer ' + pm.environment.get('token')
    });
}
```

## Test Scripts
```javascript
// Save token after login
if (responseCode.code === 200) {
    var json = JSON.parse(responseBody);
    if (json.token) {
        pm.environment.set('token', json.token);
    }
}
```

## Common Flows

### 1. Login and Get Products
1. POST /auth/login
2. GET /products

### 2. Add to Cart and Create Order
1. POST /auth/login
2. POST /cart/items
3. POST /orders

### 3. Check Order Status
1. POST /auth/login
2. GET /orders

## Import OpenAPI
1. File → Import
2. Choose `/api/docs/json`
3. Accept all mappings
4. Collection created automatically
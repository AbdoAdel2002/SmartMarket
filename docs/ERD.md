# SmartMarket Entity Relationship Diagram

## Overview
SmartMarket is a multi-tenant e-commerce platform with:
- Multi-branch inventory management
- Role-based access control (admin, manager, user)
- API authentication via Laravel Sanctum

## Core Entities

### User
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| name | string | User's full name |
| email | string | Unique email |
| role | string | admin, manager, user |
| branch_id | bigint | FK to branches |
| created_at | timestamp | |
| updated_at | timestamp | |

### Branch
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| name | string | Branch name |
| location | string | Branch location |
| is_active | boolean | Active status |
| created_at | timestamp | |
| updated_at | timestamp | |

### Product
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| name | string | Product name |
| slug | string | URL slug |
| sku | string | Unique SKU |
| description | text | Product description |
| price | decimal | Sale price |
| stock_quantity | integer | Stock count |
| status | string | available, out_of_stock |
| is_active | boolean | Active status |
| branch_id | bigint | FK to branches |
| category_id | bigint | FK to categories |
| user_id | bigint | Creator FK |
| admin_id | bigint | Admin FK |
| created_at | timestamp | |
| updated_at | timestamp | |

### Inventory
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| product_id | bigint | FK to products |
| branch_id | bigint | FK to branches |
| quantity | integer | Stock quantity |
| low_stock_threshold | integer | Alert threshold |
| created_at | timestamp | |
| updated_at | timestamp | |

### Order
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| order_number | string | Unique order number |
| user_id | bigint | FK to users |
| branch_id | bigint | FK to branches |
| status | string | pending, processing, shipped, delivered, cancelled, refunded |
| subtotal | decimal | Order subtotal |
| tax_amount | decimal | Tax amount |
| shipping_amount | decimal | Shipping amount |
| discount_amount | decimal | Discount applied |
| total_amount | decimal | Final total |
| payment_status | string | pending, paid, failed |
| payment_method | string | cod, stripe, paymob |
| notes | text | Order notes |
| created_at | timestamp | |
| updated_at | timestamp | |

### OrderItem
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| order_id | bigint | FK to orders |
| product_id | bigint | FK to products |
| product_name | string | Snapshot name |
| product_sku | string | Snapshot SKU |
| quantity | integer | Item quantity |
| price | decimal | Price at order time |
| subtotal | decimal | Line total |
| created_at | timestamp | |
| updated_at | timestamp | |

### Cart / CartItem
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | FK to users (nullable) |
| session_id | string | Session key (nullable) |
| created_at | timestamp | |
| updated_at | timestamp | |

### CartItem
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| cart_id | bigint | FK to carts |
| product_id | bigint | FK to products |
| quantity | integer | Quantity |
| price | decimal | Price snapshot |
| created_at | timestamp | |
| updated_at | timestamp | |

### Wishlist
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | FK to users |
| product_id | bigint | FK to products |
| created_at | timestamp | |
| updated_at | timestamp | |

### Coupon
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| code | string | Unique code |
| type | string | fixed, percent |
| value | decimal | Discount value |
| min_order_amount | decimal | Minimum order |
| max_uses | integer | Max uses |
| used_count | integer | Current uses |
| starts_at | timestamp | Start date |
| expires_at | timestamp | Expiry date |
| branch_id | bigint | FK to branches (nullable = global) |
| is_active | boolean | Active status |
| created_at | timestamp | |
| updated_at | timestamp | |

### Address
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | FK to users |
| type | string | shipping, billing |
| name | string | Address label |
| address | text | Full address |
| city | string | City |
| state | string | State/region |
| postal_code | string | ZIP code |
| country | string | Country |
| phone | string | Contact phone |
| is_default | boolean | Default address |
| created_at | timestamp | |
| updated_at | timestamp | |

### Category
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| name | string | Category name |
| slug | string | URL slug |
| description | text | Description |
| parent_id | bigint | Self-FK for hierarchy |
| is_active | boolean | Active status |
| created_at | timestamp | |
| updated_at | timestamp | |

## Relationships Summary
- User (1:M) → Orders, Carts, Wishlists, Addresses
- Branch (1:M) → Products, Inventories, Orders
- Product (1:M) → OrderItems, CartItems, Wishlists, Inventories
- Order (1:M) → OrderItems
- Cart (1:M) → CartItems
- Category (1:M) → Products (self-hierarchy via parent_id)
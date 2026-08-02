# SmartMarket Admin Guide

## Login
1. Navigate to `/login`
2. Login with admin credentials
3. Redirected to Filament dashboard

## Dashboard
- Total Revenue统计
- Pending Orders统计  
- Low Stock Items警告

## Products Management

### Add Product
1. Products → New Record
2. Fill required fields:
   - Name, SKU, Price
   - Stock Quantity
   - Category
   - Branch
3. Set status to Active

### Import Products
1. Products → Import CSV
2. Upload CSV file with columns:
   - sku, name, description, price, stock_quantity, category_id
3. View results

## Inventory Management

### Add Inventory
1. Inventories → New Record
2. Select Product and Branch
3. Set Quantity and Low Stock Threshold

### Import Inventory
1. Inventories → Import CSV
2. Upload with columns:
   - product_id (or sku), branch_id, quantity, low_stock_threshold
3. View results

## Orders Management

### View Orders
1. Orders → Browse
2. Filter by status, search by order number

### Update Status
1. Open Order detail
2. Update Status dropdown
3. Update Payment Status
4. Save

### Export Orders
1. Orders → Export CSV
2. Download CSV

## Coupons

### Create Coupon
1. Coupons → New Record
2. Fill:
   - Code (unique)
   - Type (fixed/percent)
   - Value
   - Branch (leave empty for global)
   - Expiry Date
3. Set Active

### Import Coupons
1. Coupons → Import CSV
2. Upload with columns:
   - code, type, value, min_order_amount, branch_id, starts_at, expires_at

## Categories
- Hierarchical category management
- Drag-drop reordering

## Branches
- Multi-branch support
- Manager role scoped to branch
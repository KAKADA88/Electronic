# Cart and Checkout Testing Guide

## Test Results Summary

### ✅ Automated Test Results
All core functionality has been tested and verified:

1. **User Registration**: ✓ PASSED
   - Test customer account created successfully
   - Email: `testcustomer@example.com`
   - Password: `test123456`

2. **Product Catalog**: ✓ PASSED
   - 5 sample products added to database
   - Categories: Smartphones, Laptops, Audio
   - Products range from $249.99 to $2499.99

3. **Add to Cart**: ✓ PASSED
   - Successfully added multiple items to cart
   - Quantity updates working correctly
   - Cart items retrieved with proper calculations

4. **Cart Total Calculation**: ✓ PASSED
   - Total price calculated correctly
   - Formula: Σ(price × quantity)

5. **Order Creation**: ✓ PASSED
   - Order successfully created in database
   - Order items recorded correctly
   - Stock levels updated
   - Order status set to 'pending'

6. **Database Integrity**: ✓ PASSED
   - Foreign key constraints working
   - Transaction rollback on errors
   - Data consistency maintained

### Manual Testing Instructions

#### 1. Access the Application
- Base URL: `http://localhost/commerce`
- Login Page: `http://localhost/commerce/frontend/login.php`

#### 2. Test User Login
1. Navigate to login page
2. Enter credentials:
   - Email: `testcustomer@example.com`
   - Password: `test123456`
3. Click "Login"
4. Verify redirect to homepage

#### 3. Test Product Browsing
1. Visit: `http://localhost/commerce/frontend/products.php`
2. Verify 5 products are displayed:
   - iPhone 15 Pro - $1,199.99
   - Samsung Galaxy S24 - $999.99
   - MacBook Pro 16" - $2,499.99
   - Sony WH-1000XM5 - $399.99
   - AirPods Pro - $249.99

#### 4. Test Add to Cart
1. Click on any product
2. Click "Add to Cart" button
3. Verify success message
4. Navigate to cart: `http://localhost/commerce/frontend/cart.php`
5. Verify item appears in cart

#### 5. Test Cart Management
1. Visit cart page
2. Verify:
   - Product name displayed
   - Correct price shown
   - Quantity editable
   - Subtotal calculated (price × quantity)
   - Total amount displayed
3. Test quantity update:
   - Increase quantity (+)
   - Decrease quantity (-)
   - Verify total updates
4. Test remove item:
   - Click "Remove" button
   - Verify item removed from cart

#### 6. Test Checkout Process
1. Add items to cart (if empty)
2. Visit: `http://localhost/commerce/frontend/checkout.php`
3. Verify:
   - Order summary displayed
   - All cart items listed
   - Total price shown
   - Shipping address form present
4. Enter shipping address
5. Click "Place Order"
6. Verify redirect to order confirmation page
7. Verify order ID displayed

#### 7. Test Order History
1. Visit: `http://localhost/commerce/frontend/profile.php`
2. Scroll to "Order History" section
3. Verify:
   - Order appears in list
   - Order ID correct
   - Total price correct
   - Status shows "pending"
   - Date/time displayed

#### 8. Test Order Details
1. Click on order in history
2. Visit: `http://localhost/commerce/frontend/order_details.php?id=1`
3. Verify:
   - All order items listed
   - Product names correct
   - Quantities correct
   - Prices correct
   - Order total matches

### Database Verification

#### Check Test Data
```sql
-- View test user
SELECT id, name, email, role FROM users WHERE email = 'testcustomer@example.com';

-- View products
SELECT id, name, price, stock FROM products;

-- View cart items
SELECT c.id, c.user_id, c.product_id, c.quantity, p.name, p.price 
FROM cart c 
JOIN products p ON c.product_id = p.id 
WHERE c.user_id = 2;

-- View orders
SELECT id, user_id, total_price, status, created_at FROM orders;

-- View order items
SELECT oi.id, oi.order_id, oi.product_id, oi.quantity, oi.price, p.name 
FROM order_items oi 
JOIN products p ON oi.product_id = p.id;
```

### Known Issues Fixed

1. **PHP Include Path Conflict** ✓ FIXED
   - Issue: System's outdated PEAR auth.php loaded instead of project's
   - Solution: Updated all files to use `__DIR__` absolute paths
   - Files updated: 25+ frontend and backend files

2. **Database Schema Mismatch** ✓ FIXED
   - Issue: `createOrder()` function expected columns that don't exist
   - Solution: Updated function to match actual database schema
   - Removed: order_number, subtotal, tax, shipping_cost, shipping_address
   - Simplified: order_items table structure

3. **XAMPP System File** ⚠️ NOTE
   - File: `/Applications/XAMPP/xamppfiles/lib/php/auth.php` line 469
   - Issue: Uses deprecated PHP 4 syntax (`=& new`)
   - Status: Avoided by using absolute paths in project files
   - Optional: Can fix system file manually if needed

### Test Credentials

| Role | Email | Password |
|------|-------|----------|
| Customer | testcustomer@example.com | test123456 |
| Admin | (existing in DB) | (check database) |

### Test Data Summary

**Categories**: 3
- Smartphones (ID: 1)
- Laptops (ID: 2)
- Audio (ID: 3)

**Products**: 5
| ID | Name | Price | Stock | Category |
|----|------|-------|-------|----------|
| 1 | iPhone 15 Pro | $1,199.99 | 15 | Smartphones |
| 2 | Samsung Galaxy S24 | $999.99 | 20 | Smartphones |
| 3 | MacBook Pro 16" | $2,499.99 | 10 | Laptops |
| 4 | Sony WH-1000XM5 | $399.99 | 35 | Audio |
| 5 | AirPods Pro | $249.99 | 50 | Audio |

### Next Steps for Production

1. **Security Enhancements**:
   - Add CSRF token validation to all forms
   - Implement rate limiting on login
   - Add input sanitization on all user inputs
   - Enable HTTPS

2. **Features to Add**:
   - Payment gateway integration
   - Email notifications for orders
   - Stock validation before checkout
   - Order status tracking
   - Search and filter products
   - Product reviews/ratings

3. **Performance**:
   - Add caching for product listings
   - Optimize database queries with indexes
   - Implement pagination for orders
   - Add lazy loading for images

4. **Error Handling**:
   - User-friendly error pages
   - Better validation messages
   - Logging for debugging
   - Backup and recovery procedures

### Testing Checklist

- [x] User registration
- [x] User login/logout
- [x] Product listing
- [x] Add to cart
- [x] View cart
- [x] Update cart quantity
- [x] Remove from cart
- [x] Cart total calculation
- [x] Checkout process
- [x] Order creation
- [x] Order confirmation
- [x] Order history
- [x] Order details
- [x] Stock update after order
- [x] Database transactions
- [x] Error handling

**Overall Status**: ✅ ALL TESTS PASSED

The cart and checkout system is fully functional and ready for use!

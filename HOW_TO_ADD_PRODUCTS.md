# How to Add Products to Your E-Commerce Store

## 📋 Overview

There are **3 ways** to add products to your online store:

1. **Admin Panel** (Recommended) - Using the web interface
2. **Database Direct** - Using SQL commands
3. **PHP Script** - Using backend functions programmatically

---

## Method 1: Using Admin Panel (Recommended) ✅

### Step 1: Login as Admin
1. Go to: `http://localhost/commerce/frontend/login.php`
2. Login with **admin credentials**
   - You need an admin account to access product management

### Step 2: Navigate to Add Product
1. After login, go to: `http://localhost/commerce/frontend/admin/add_product.php`
2. Or navigate from Admin Dashboard → Products → Add Product

### Step 3: Fill in Product Details

**Required Fields:**
- **Name**: Product name (e.g., "iPhone 15 Pro")
- **Price**: Product price in dollars (e.g., 1199.99)
- **Stock**: Available quantity (e.g., 15)
- **Category**: Select from dropdown (Smartphones, Laptops, or Audio)

**Optional Fields:**
- **Description**: Detailed product description
- **Image**: Product photo (JPG, PNG, GIF, WebP - max 5MB)

### Step 4: Submit
1. Click "Add Product" button
2. You'll be redirected to the products list
3. Your new product is now live!

### Example: Adding a New Smartphone

```
Name: iPhone 15 Pro Max
Price: 1199.99
Description: Latest Apple iPhone with A17 Pro chip, 256GB storage, titanium design
Image: [Select image file from your computer]
Stock: 20
Category: Smartphones
```

---

## Method 2: Using Database Direct (SQL)

### Step 1: Access phpMyAdmin
1. Open: `http://localhost/phpmyadmin`
2. Select database: `ecommerce_db`
3. Click on `products` table
4. Go to "Insert" tab

### Step 2: Enter Product Data

**SQL Command:**
```sql
INSERT INTO products (name, price, description, image, stock, category_id) 
VALUES (
    'iPhone 15 Pro Max',
    1199.99,
    'Latest Apple iPhone with A17 Pro chip, 256GB storage',
    'iphone15.jpg',
    20,
    1
);
```

**Category IDs:**
- `1` = Smartphones
- `2` = Laptops
- `3` = Audio

### Step 3: Execute
1. Click "Go" button
2. Product is added to database

### Quick SQL Examples

**Add Smartphone:**
```sql
INSERT INTO products (name, price, description, stock, category_id) 
VALUES ('Samsung Galaxy S24 Ultra', 1299.99, 'Premium Android smartphone with S Pen', 25, 1);
```

**Add Laptop:**
```sql
INSERT INTO products (name, price, description, stock, category_id) 
VALUES ('Dell XPS 15', 1799.99, 'Premium Windows laptop with InfinityEdge display', 12, 2);
```

**Add Audio Product:**
```sql
INSERT INTO products (name, price, description, stock, category_id) 
VALUES ('Bose QuietComfort Earbuds', 299.99, 'True wireless earbuds with noise cancellation', 40, 3);
```

---

## Method 3: Using PHP Code

### In Your PHP Files:

```php
<?php
require_once 'backend/products.php';

// Add product without image
addProduct(
    'Product Name',           // $name
    999.99,                   // $price
    'Product description',    // $description
    50,                       // $stock
    1                         // $category_id
);

// Add product with image
addProduct(
    'Product Name',
    999.99,
    'Product description',
    50,
    1,
    'product_image.jpg'       // $image
);
?>
```

---

## 📸 How to Add Product Images

### Option 1: Through Admin Panel
1. In the "Add Product" form
2. Click "Choose File" next to Image field
3. Select image from your computer
4. Image will be uploaded automatically to: `assets/images/uploads/`

### Option 2: Manual Upload
1. Save image to: `commerce/assets/images/uploads/`
2. Use the filename in database (e.g., `product_123.jpg`)

### Image Requirements:
- **Format**: JPG, JPEG, PNG, GIF, or WebP
- **Size**: Maximum 5MB
- **Recommended**: 800x800 pixels or larger
- **Naming**: Use descriptive names (e.g., `iphone-15-pro.jpg`)

---

## 🏷️ Product Categories

### Current Categories:
| ID | Category Name | Description |
|----|--------------|-------------|
| 1  | Smartphones  | Mobile phones and devices |
| 2  | Laptops      | Computers and notebooks |
| 3  | Audio        | Headphones, speakers, etc. |

### Add New Category:

**Via Admin Panel:**
- Not currently available in UI
- Use SQL method below

**Via SQL:**
```sql
INSERT INTO categories (name) VALUES ('Tablets');
```

**Via PHP:**
```php
$stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
$stmt->execute(['Tablets']);
```

---

## ✏️ Edit Existing Products

### Via Admin Panel:
1. Go to: `http://localhost/commerce/frontend/admin/products.php`
2. Find the product you want to edit
3. Click "Edit" button
4. Update the details
5. Click "Update Product"

### Via SQL:
```sql
UPDATE products 
SET name = 'New Name', price = 999.99, stock = 30
WHERE id = 1;
```

### Via PHP:
```php
updateProduct(
    1,                        // $id
    'New Product Name',       // $name
    999.99,                   // $price
    'Updated description',    // $description
    30,                       // $stock
    1,                        // $category_id
    'new_image.jpg'           // $image (optional)
);
```

---

## 🗑️ Delete Products

### Via Admin Panel:
1. Go to Products page
2. Click "Delete" button next to product
3. Confirm deletion

### Via SQL:
```sql
DELETE FROM products WHERE id = 1;
```

### Via PHP:
```php
deleteProduct(1);  // Delete product with ID 1
```

---

## 📊 View Products

### Customer View:
- **All Products**: `http://localhost/commerce/frontend/products.php`
- **Single Product**: `http://localhost/commerce/frontend/product.php?id=1`

### Admin View:
- **Manage Products**: `http://localhost/commerce/frontend/admin/products.php`

### Via SQL:
```sql
-- View all products
SELECT p.*, c.name as category_name 
FROM products p 
LEFT JOIN categories c ON p.category_id = c.id;

-- View products by category
SELECT * FROM products WHERE category_id = 1;

-- View low stock products (less than 10)
SELECT * FROM products WHERE stock < 10;
```

---

## 🔧 Troubleshooting

### Product Not Showing Up?
1. Check if product was added to database
2. Verify `category_id` exists
3. Check for errors in: `commerce/logs/error.log`

### Image Not Displaying?
1. Verify image exists in: `assets/images/uploads/`
2. Check filename matches database entry
3. Verify file permissions (should be readable)

### Can't Access Admin Panel?
1. Ensure you're logged in as admin
2. Check `role` field in users table (should be 'admin')
3. Login again if session expired

---

## 💡 Best Practices

1. **Product Names**: Keep them clear and descriptive
2. **Prices**: Use 2 decimal places (e.g., 999.99)
3. **Descriptions**: Include key features and specifications
4. **Images**: Use high-quality, well-lit photos
5. **Stock**: Keep inventory updated to avoid overselling
6. **Categories**: Organize products logically
7. **SEO**: Use keywords in product names and descriptions

---

## 📝 Quick Reference

### Add Product Form Fields:
```
✅ Name (required)        - Text, max 200 characters
✅ Price (required)       - Number, decimal allowed
✅ Stock (required)       - Integer, must be ≥ 0
✅ Category (required)    - Select from dropdown
⭕ Description (optional)  - Text, any length
⭕ Image (optional)        - File upload, max 5MB
```

### File Locations:
```
📁 Add Product Form:     frontend/admin/add_product.php
📁 Add Product Handler:  backend/add_product.php
📁 Product Functions:    backend/products.php
📁 Product Images:       assets/images/uploads/
📁 Error Logs:           logs/error.log
```

### Important URLs:
```
🔗 Add Product:     http://localhost/commerce/frontend/admin/add_product.php
🔗 Manage Products: http://localhost/commerce/frontend/admin/products.php
🔗 View Products:   http://localhost/commerce/frontend/products.php
🔗 phpMyAdmin:      http://localhost/phpmyadmin
```

---

## 🎯 Example: Complete Product Addition

Let's add a complete product step-by-step:

**Product Details:**
- Name: Sony WH-1000XM5 Headphones
- Price: $399.99
- Description: Premium noise-canceling headphones with 30-hour battery life
- Stock: 35 units
- Category: Audio
- Image: [Upload photo]

**Steps:**
1. Login as admin
2. Go to Add Product page
3. Fill in the form:
   ```
   Name: Sony WH-1000XM5 Headphones
   Price: 399.99
   Description: Premium noise-canceling headphones with 30-hour battery life, 
                exceptional sound quality, and industry-leading noise cancellation
   Image: [Choose file: sony-headphones.jpg]
   Stock: 35
   Category: Audio (select from dropdown)
   ```
4. Click "Add Product"
5. Success! Product is now visible in the store

---

## 📞 Need Help?

- Check error logs: `commerce/logs/error.log`
- Verify database: `http://localhost/phpmyadmin`
- Review this guide: `HOW_TO_ADD_PRODUCTS.md`

**Happy Selling! 🛍️**

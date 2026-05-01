# 🛒 Electronic Online Shop - Setup Guide

## 📋 Table of Contents
- [Requirements](#requirements)
- [Installation](#installation)
- [Database Setup](#database-setup)
- [Configuration](#configuration)
- [Access the Application](#access-the-application)
- [Demo Credentials](#demo-credentials)
- [Troubleshooting](#troubleshooting)
- [Features](#features)

---

## ✅ Requirements

Before you begin, ensure you have the following installed:

- **XAMPP** (Apache + MySQL + PHP 7.4+)
- **Web Browser** (Chrome, Firefox, Safari, Edge)
- **Text Editor** (optional, for code modifications)

---

## 🚀 Installation

### Step 1: Start XAMPP

1. Open **XAMPP Control Panel**
2. Start **Apache** module
3. Start **MySQL** module
4. Verify both modules show green "Running" status

### Step 2: Place Project Files

The project should already be in the correct location:
```
/Applications/XAMPP/xamppfiles/htdocs/commerce/
```

If not, extract/copy the entire `commerce` folder to the `htdocs` directory.

---

## 🗄 Database Setup

### Step 1: Access phpMyAdmin

Open your browser and navigate to:
```
http://localhost/phpmyadmin
```

### Step 2: Import Database

1. Click on **"Import"** tab in the top menu
2. Click **"Choose File"** button
3. Navigate to: `/Applications/XAMPP/xamppfiles/htdocs/commerce/database/ecommerce.sql`
4. Click **"Go"** button at the bottom
5. Wait for the success message: *"Import has been successfully finished"*

### Alternative: Manual Database Creation

If import fails, you can run the SQL manually:

1. Go to **SQL** tab in phpMyAdmin
2. Copy the entire content of `ecommerce.sql`
3. Paste it in the SQL query box
4. Click **"Go"**

---

## ⚙️ Configuration

### Database Configuration (Optional)

The default database settings are:
- **Host:** `localhost`
- **Database Name:** `ecommerce_db`
- **Username:** `root`
- **Password:** *(empty)*

If your XAMPP MySQL has different credentials, edit:
```
/backend/config.php
```

Update these lines:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'ecommerce_db');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### File Permissions

Ensure the following directories are writable:

```bash
# Navigate to project directory
cd /Applications/XAMPP/xamppfiles/htdocs/commerce

# Set permissions for uploads
chmod -R 755 assets/images/uploads/

# Set permissions for logs
chmod -R 755 logs/
```

---

## 🌐 Access the Application

### Customer Frontend

**Homepage:**
```
http://localhost/commerce/frontend/index.php
```

**Products Page:**
```
http://localhost/commerce/frontend/products.php
```

**Login Page:**
```
http://localhost/commerce/frontend/login.php
```

**Registration Page:**
```
http://localhost/commerce/frontend/register.php
```

### Admin Panel

**Admin Dashboard:**
```
http://localhost/commerce/frontend/admin/dashboard.php
```

**Product Management:**
```
http://localhost/commerce/frontend/admin/products.php
```

**Order Management:**
```
http://localhost/commerce/frontend/admin/orders.php
```

**User Management:**
```
http://localhost/commerce/frontend/admin/users.php
```

---

## 🔑 Demo Credentials

### Admin Account
- **Email:** `admin@electronicshop.com`
- **Password:** `admin123`
- **Access:** Full admin panel access

### Customer Account
- **Email:** `john@example.com`
- **Password:** `customer123`
- **Access:** Shopping features only

### Alternative Customer
- **Email:** `jane@example.com`
- **Password:** `customer123`

---

## 🔧 Troubleshooting

### Issue: "Database connection failed"

**Solution:**
1. Ensure MySQL is running in XAMPP
2. Check database credentials in `/backend/config.php`
3. Verify database `ecommerce_db` exists in phpMyAdmin
4. Re-import the SQL file if needed

### Issue: "Page not found" or 404 errors

**Solution:**
1. Verify the project is in the correct path: `/Applications/XAMPP/xamppfiles/htdocs/commerce/`
2. Check that Apache is running in XAMPP
3. Access via: `http://localhost/commerce/frontend/index.php`

### Issue: Images not displaying

**Solution:**
1. Ensure upload directory exists: `/assets/images/uploads/`
2. Set correct permissions: `chmod -R 755 assets/images/`
3. Check file paths in the database

### Issue: "Access Denied" to admin panel

**Solution:**
1. Login with admin credentials
2. Clear browser cache and cookies
3. Verify user role in database is set to 'admin'

### Issue: Session errors

**Solution:**
1. Clear browser cookies
2. Restart Apache in XAMPP
3. Check PHP session settings in `php.ini`

### Issue: File upload fails

**Solution:**
1. Check `upload_max_filesize` in `php.ini` (should be at least 5M)
2. Verify `post_max_size` in `php.ini` (should be at least 8M)
3. Ensure `/assets/images/uploads/` directory is writable

---

## ✨ Features

### Customer Features
✅ User Registration & Login  
✅ Browse Products by Category  
✅ Search Products  
✅ View Product Details  
✅ Add to Cart (AJAX)  
✅ Update Cart Quantity  
✅ Remove from Cart  
✅ Checkout Process  
✅ Order History  
✅ Profile Management  

### Admin Features
✅ Secure Admin Login  
✅ Dashboard with Statistics  
✅ Add Products with Image Upload  
✅ Edit Products  
✅ Delete Products  
✅ Manage Categories  
✅ View All Orders  
✅ Update Order Status  
✅ Manage Users  
✅ Low Stock Alerts  
✅ Revenue Reports  

### Security Features
✅ Password Hashing (bcrypt)  
✅ SQL Injection Prevention (PDO)  
✅ XSS Protection  
✅ CSRF Token Validation  
✅ Session Security  
✅ Input Sanitization  
✅ Role-Based Access Control  
✅ File Upload Validation  

---

## 📁 Project Structure

```
commerce/
│
├── backend/                    # Backend logic & API handlers
│   ├── config.php             # Database & site configuration
│   ├── auth.php               # Authentication functions
│   ├── products.php           # Product management
│   ├── cart.php               # Cart operations
│   ├── orders.php             # Order processing
│   ├── admin.php              # Admin functions
│   ├── add_to_cart.php        # AJAX cart handler
│   ├── update_cart.php        # Update cart handler
│   ├── remove_from_cart.php   # Remove cart handler
│   ├── checkout.php           # Checkout processor
│   └── logout.php             # Logout handler
│
├── frontend/                   # Frontend pages
│   ├── index.php              # Homepage
│   ├── login.php              # Login page
│   ├── register.php           # Registration page
│   ├── products.php           # Product listing
│   ├── product.php            # Product details
│   ├── cart.php               # Shopping cart
│   ├── checkout.php           # Checkout page
│   ├── profile.php            # User profile & orders
│   └── admin/                 # Admin panel
│       ├── dashboard.php      # Admin dashboard
│       ├── products.php       # Product management
│       ├── add_product.php    # Add product form
│       ├── edit_product.php   # Edit product form
│       ├── orders.php         # Order management
│       └── users.php          # User management
│
├── assets/                     # Static resources
│   ├── css/
│   │   └── style.css          # Main stylesheet
│   ├── js/
│   │   └── script.js          # JavaScript functions
│   └── images/
│       └── uploads/           # Product images
│
├── database/
│   └── ecommerce.sql          # Database schema & data
│
└── logs/                      # Error logs (auto-created)
    └── error.log
```

---

## 🎯 Quick Start Guide

### For Customers:
1. Visit: `http://localhost/commerce/frontend/index.php`
2. Register a new account or login with demo credentials
3. Browse products and add items to cart
4. Proceed to checkout
5. View order history in profile

### For Admins:
1. Login at: `http://localhost/commerce/frontend/login.php`
2. Use admin credentials
3. Access admin dashboard
4. Manage products, orders, and users

---

## 📞 Support

If you encounter any issues:

1. Check the **Troubleshooting** section above
2. Review error logs in `/logs/error.log`
3. Verify all XAMPP services are running
4. Clear browser cache and cookies

---

## 📝 Notes

- This is a **development environment** setup
- For production, update security settings in `config.php`
- Disable error display in production: `ini_set('display_errors', 0);`
- Use strong passwords for database in production
- Implement HTTPS for production deployment

---

## 🎉 You're All Set!

Your Electronic Online Shop is now ready to use. Enjoy building and managing your e-commerce platform!

**Happy Coding! 🚀**

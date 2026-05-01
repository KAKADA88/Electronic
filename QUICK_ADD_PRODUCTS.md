# Quick Reference: Adding Products 🛍️

## 🚀 Fastest Way to Add a Product

### 1️⃣ Go to Add Product Page
**URL:** http://localhost/commerce/frontend/admin/add_product.php

### 2️⃣ Fill the Form
```
✅ Name: iPhone 15 Pro
✅ Price: 1199.99
✅ Stock: 15
✅ Category: Smartphones (select from dropdown)
⭕ Description: Latest Apple iPhone with A17 Pro chip
⭕ Image: [Choose file]
```

### 3️⃣ Click "Add Product"
✅ Done! Product is now live in your store.

---

## 📋 Required Fields

| Field | Type | Example |
|-------|------|---------|
| **Name** | Text | iPhone 15 Pro |
| **Price** | Number | 1199.99 |
| **Stock** | Number | 15 |
| **Category** | Select | Smartphones |

## 📝 Optional Fields

| Field | Type | Example |
|-------|------|---------|
| **Description** | Text | Latest iPhone with amazing features |
| **Image** | File | product-photo.jpg |

---

## 🏷️ Category IDs

| ID | Category |
|----|----------|
| 1 | Smartphones |
| 2 | Laptops |
| 3 | Audio |

---

## 💻 SQL Quick Add

```sql
INSERT INTO products (name, price, description, stock, category_id) 
VALUES ('Product Name', 999.99, 'Description', 10, 1);
```

---

## 🔗 Important Links

- **Add Product:** http://localhost/commerce/frontend/admin/add_product.php
- **Manage Products:** http://localhost/commerce/frontend/admin/products.php
- **View Store:** http://localhost/commerce/frontend/products.php
- **Database:** http://localhost/phpmyadmin

---

## 📸 Image Requirements

- ✅ JPG, PNG, GIF, WebP
- ✅ Max size: 5MB
- ✅ Recommended: 800x800px or larger
- 📁 Saved to: `assets/images/uploads/`

---

## 🔧 PHP Function

```php
addProduct($name, $price, $description, $stock, $category_id, $image);
```

**Example:**
```php
addProduct('iPhone 15 Pro', 1199.99, 'Latest iPhone', 15, 1, 'iphone.jpg');
```

---

## ❓ Troubleshooting

**Product not showing?**
- Check database in phpMyAdmin
- Verify category exists
- Check logs: `commerce/logs/error.log`

**Can't access admin?**
- Login as admin user
- Check user role = 'admin' in database

**Image not displaying?**
- Check file exists in `assets/images/uploads/`
- Verify filename matches database

---

## 📞 Need More Help?

📖 **Full Guide:** [HOW_TO_ADD_PRODUCTS.md](HOW_TO_ADD_PRODUCTS.md)  
🌐 **Visual Guide:** [add_product_guide.html](add_product_guide.html)

---

**Happy Selling! 🎉**

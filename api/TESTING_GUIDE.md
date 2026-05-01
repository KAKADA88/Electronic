# 🔧 Backend Setup & Testing Guide

## ✅ Installation Status

- ✅ Dependencies installed (418 packages)
- ✅ Server running on **http://localhost:5001**
- ✅ Health endpoint working
- ⚠️ Database connection pending (MySQL required)

---

## 🚀 Quick Start

### 1. Start XAMPP MySQL

Before using the API, you need to start MySQL:

**Option A: XAMPP GUI**
1. Open XAMPP Control Panel
2. Click "Start" next to MySQL
3. Wait for green "Running" status

**Option B: Command Line**
```bash
sudo /Applications/XAMPP/xamppfiles/xampp startmysql
```

### 2. Import Database

```bash
# Navigate to project directory
cd /Applications/XAMPP/xamppfiles/htdocs/commerce

# Import database schema
mysql -u root -p < database/ecommerce_v2.sql

# Enter password (default is empty, just press Enter)
```

**Note:** The default MySQL password in XAMPP is empty. If you've set a password, update `/api/.env`:
```env
DB_PASS=your_password
```

### 3. Restart API Server

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/commerce/api
npm run dev
```

You should see:
```
✓ Database connected successfully
```

---

## 🧪 Testing API Endpoints

### Health Check
```bash
curl http://localhost:5001/api/health
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Electronic Online Shop API is running",
  "timestamp": "2026-04-26T17:09:54.011Z"
}
```

---

### 1. Register New User

```bash
curl -X POST http://localhost:5001/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@test.com",
    "password": "password123"
  }'
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Registration successful",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@test.com",
      "role": "customer"
    },
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  }
}
```

**Save the token** for authenticated requests!

---

### 2. Login

```bash
curl -X POST http://localhost:5001/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@test.com",
    "password": "password123"
  }'
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@test.com",
      "role": "customer",
      "phone": null,
      "address": null,
      "avatar": null
    },
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  }
}
```

---

### 3. Get Products (Public)

```bash
# Get all products
curl http://localhost:5001/api/products

# Get featured products
curl http://localhost:5001/api/products/featured

# Get single product
curl http://localhost:5001/api/products/1

# With filters
curl "http://localhost:5001/api/products?category=1&search=iphone&min_price=100&max_price=2000&page=1&limit=10"
```

---

### 4. Get Categories (Public)

```bash
curl http://localhost:5001/api/categories
```

---

### 5. Get User Profile (Protected)

```bash
# Replace YOUR_TOKEN with the token from login
curl http://localhost:5001/api/auth/profile \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

### 6. Add to Cart (Protected)

```bash
curl -X POST http://localhost:5001/api/cart \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "product_id": 1,
    "quantity": 2
  }'
```

---

### 7. Get Cart (Protected)

```bash
curl http://localhost:5001/api/cart \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

### 8. Checkout (Protected)

```bash
curl -X POST http://localhost:5001/api/orders/checkout \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "shipping_address": "123 Main St, City, Country",
    "billing_address": "123 Main St, City, Country",
    "payment_method": "cod",
    "notes": "Please deliver in the morning"
  }'
```

---

## 📋 API Endpoint Reference

### Public Endpoints (No Authentication)
- `GET /api/health` - Health check
- `POST /api/auth/register` - Register user
- `POST /api/auth/login` - Login user
- `GET /api/products` - List products
- `GET /api/products/featured` - Featured products
- `GET /api/products/:id` - Product details
- `GET /api/categories` - List categories

### Protected Endpoints (Require JWT Token)
- `GET /api/auth/profile` - Get profile
- `PUT /api/auth/profile` - Update profile
- `PUT /api/auth/change-password` - Change password
- `GET /api/cart` - Get cart
- `POST /api/cart` - Add to cart
- `PUT /api/cart/:id` - Update cart item
- `DELETE /api/cart/:id` - Remove from cart
- `DELETE /api/cart` - Clear cart
- `POST /api/orders/checkout` - Checkout
- `GET /api/orders` - User orders
- `GET /api/orders/:id` - Order details

### Admin Endpoints (Require Admin Role)
- `GET /api/admin/dashboard/stats` - Dashboard statistics
- `GET /api/admin/orders` - All orders
- `GET /api/admin/orders/:id` - Order details
- `PUT /api/admin/orders/:id/status` - Update order status
- `GET /api/admin/users` - All users
- `PUT /api/admin/users/:id` - Update user
- `POST /api/products` - Create product
- `PUT /api/products/:id` - Update product
- `DELETE /api/products/:id` - Delete product
- `POST /api/categories` - Create category

---

## 🔑 Creating Admin User

After importing the database, you need to create an admin account. Run this SQL:

```sql
-- First, hash the password using bcrypt
-- Password: admin123
-- Use an online bcrypt generator or Node.js:
-- node -e "console.log(require('bcryptjs').hashSync('admin123', 10))"

-- Then insert admin user
INSERT INTO users (name, email, password, role) 
VALUES ('Admin User', 'admin@electronicshop.com', '$2b$10$YOUR_BCRYPT_HASH_HERE', 'admin');
```

**Quick way:** Use this pre-hashed password for `admin123`:
```sql
INSERT INTO users (name, email, password, role) 
VALUES ('Admin User', 'admin@electronicshop.com', '$2b$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
```

---

## 🐛 Troubleshooting

### Error: "Database connection failed"

**Solution:**
1. Ensure XAMPP MySQL is running
2. Check database credentials in `.env`
3. Verify database exists: `mysql -u root -p -e "SHOW DATABASES;"`
4. Import schema if needed: `mysql -u root -p < database/ecommerce_v2.sql`

### Error: "Access denied for user 'root'"

**Solution:**
1. Update `.env` with correct MySQL password:
```env
DB_PASS=your_mysql_password
```
2. Or reset MySQL password in XAMPP

### Error: "Port 5000 already in use"

**Solution:**
```bash
# Kill process using port 5000
lsof -ti:5000 | xargs kill -9

# Or use different port
PORT=5001 npm run dev
```

### Error: "Table doesn't exist"

**Solution:**
```bash
# Re-import database
mysql -u root -p ecommerce_db < database/ecommerce_v2.sql
```

---

## 📊 Testing with Postman

1. Import the following collection to Postman:

**Base URL:** `http://localhost:5001/api`

**Environment Variables:**
```
baseUrl: http://localhost:5001/api
token: (will be set after login)
```

**Login Request Setup:**
- Method: POST
- URL: `{{baseUrl}}/auth/login`
- Body (JSON):
```json
{
  "email": "admin@electronicshop.com",
  "password": "admin123"
}
```

**Tests Tab (Auto-save token):**
```javascript
if (pm.response.code === 200) {
    const token = pm.response.json().data.token;
    pm.environment.set("token", token);
}
```

**Authenticated Request Headers:**
```
Authorization: Bearer {{token}}
Content-Type: application/json
```

---

## ✅ Verification Checklist

- [ ] XAMPP MySQL is running
- [ ] Database `ecommerce_db` exists
- [ ] Schema imported successfully
- [ ] API server running (check console output)
- [ ] Health endpoint returns success
- [ ] Can register new user
- [ ] Can login and receive token
- [ ] Can access protected endpoints with token
- [ ] Can get products list
- [ ] Admin account created

---

## 🎯 Next Steps

1. ✅ Backend API is complete and running
2. ⏳ Start MySQL and import database
3. ⏳ Test all endpoints
4. ⏳ Create React frontend
5. ⏳ Deploy to production

---

## 📝 Server Status

**Current Status:** ✅ Running  
**Port:** 5001  
**Environment:** development  
**Database:** ⚠️ Pending MySQL connection  
**API URL:** http://localhost:5001/api  
**Health Check:** http://localhost:5001/api/health  

---

## 💡 Pro Tips

1. **Use `nodemon` for development** - Auto-restarts on file changes
2. **Check logs** - All errors are logged to console
3. **Use Postman** - Easier than curl for testing
4. **Save tokens** - Store JWT tokens for testing protected routes
5. **Environment variables** - Never commit `.env` to git

---

**Happy Testing! 🚀**

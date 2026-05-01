# 🚀 Your Complete API Guide

## ✅ YES! You Already Have an API!

Your e-commerce store includes a **production-ready REST API** built with **Node.js and Express**.

---

## 📋 API Overview

**Base URL:** `http://localhost:5000/api`

**Technology Stack:**
- ⚙️ **Backend:** Node.js + Express.js
- 🗄️ **Database:** MySQL
- 🔐 **Authentication:** JWT (JSON Web Tokens)
- 🔒 **Security:** Helmet, CORS, Rate Limiting
- ✅ **Validation:** Express Validator
- 📁 **File Upload:** Multer

---

## 🎯 Quick Start (3 Steps)

### **Step 1: Start the API Server**

Open your terminal and run:

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/commerce/api
npm start
```

Or for development (auto-restart on changes):

```bash
npm run dev
```

**✅ Success!** You should see:
```
🚀 Server running on port 5000
📊 Environment: development
🗄️ Database connected
```

### **Step 2: Test the API**

Open your browser or use curl:

```bash
# Health Check
curl http://localhost:5000/api/health
```

**Expected Response:**
```json
{
  "success": true,
  "message": "Electronic Online Shop API is running",
  "timestamp": "2026-04-27T15:30:00.000Z"
}
```

### **Step 3: Start Using the API!**

See examples below 👇

---

## 📚 Complete API Endpoints

### 🔐 **1. Authentication**

#### Register New User
```bash
POST http://localhost:5000/api/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "success": true,
  "message": "User registered successfully",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "customer"
  }
}
```

#### Login
```bash
POST http://localhost:5000/api/auth/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "customer"
  }
}
```

⚠️ **Save the token!** You'll need it for protected routes.

#### Get Profile (Protected)
```bash
GET http://localhost:5000/api/auth/profile
Authorization: Bearer YOUR_TOKEN_HERE
```

#### Update Profile (Protected)
```bash
PUT http://localhost:5000/api/auth/profile
Authorization: Bearer YOUR_TOKEN_HERE
Content-Type: application/json

{
  "name": "John Smith",
  "phone": "+1234567890",
  "address": "123 Main St, City"
}
```

#### Change Password (Protected)
```bash
PUT http://localhost:5000/api/auth/change-password
Authorization: Bearer YOUR_TOKEN_HERE
Content-Type: application/json

{
  "oldPassword": "password123",
  "newPassword": "newpassword456"
}
```

---

### 🛍️ **2. Products**

#### Get All Products
```bash
GET http://localhost:5000/api/products
```

**With Filters:**
```bash
# Search
GET http://localhost:5000/api/products?search=iPhone

# By Category
GET http://localhost:5000/api/products?category=1

# Pagination
GET http://localhost:5000/api/products?page=1&limit=10

# Price Range
GET http://localhost:5000/api/products?minPrice=100&maxPrice=1000
```

#### Get Featured Products
```bash
GET http://localhost:5000/api/products/featured
```

#### Get Single Product
```bash
GET http://localhost:5000/api/products/1
```

#### Create Product (Admin Only)
```bash
POST http://localhost:5000/api/products
Authorization: Bearer ADMIN_TOKEN_HERE
Content-Type: multipart/form-data

{
  "name": "iPhone 15 Pro",
  "price": 1199.99,
  "description": "Latest Apple iPhone",
  "stock": 15,
  "categoryId": 1,
  "image": [file]
}
```

#### Update Product (Admin Only)
```bash
PUT http://localhost:5000/api/products/1
Authorization: Bearer ADMIN_TOKEN_HERE
Content-Type: multipart/form-data

{
  "name": "iPhone 15 Pro Max",
  "price": 1299.99,
  "stock": 20
}
```

#### Delete Product (Admin Only)
```bash
DELETE http://localhost:5000/api/products/1
Authorization: Bearer ADMIN_TOKEN_HERE
```

---

### 🛒 **3. Shopping Cart** (Protected)

#### Get Cart Items
```bash
GET http://localhost:5000/api/cart
Authorization: Bearer YOUR_TOKEN_HERE
```

**Response:**
```json
{
  "success": true,
  "cart": [
    {
      "id": 1,
      "productId": 1,
      "name": "iPhone 15 Pro",
      "price": 1199.99,
      "quantity": 2,
      "subtotal": 2399.98
    }
  ],
  "total": 2399.98
}
```

#### Add to Cart
```bash
POST http://localhost:5000/api/cart
Authorization: Bearer YOUR_TOKEN_HERE
Content-Type: application/json

{
  "productId": 1,
  "quantity": 2
}
```

#### Update Cart Item
```bash
PUT http://localhost:5000/api/cart/1
Authorization: Bearer YOUR_TOKEN_HERE
Content-Type: application/json

{
  "quantity": 3
}
```

#### Remove from Cart
```bash
DELETE http://localhost:5000/api/cart/1
Authorization: Bearer YOUR_TOKEN_HERE
```

#### Clear Cart
```bash
DELETE http://localhost:5000/api/cart
Authorization: Bearer YOUR_TOKEN_HERE
```

---

### 📦 **4. Orders** (Protected)

#### Checkout & Create Order
```bash
POST http://localhost:5000/api/orders/checkout
Authorization: Bearer YOUR_TOKEN_HERE
Content-Type: application/json

{
  "shippingAddress": "123 Main St, City, State 12345",
  "paymentMethod": "credit_card"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Order created successfully",
  "order": {
    "id": 1,
    "orderNumber": "ORD-20260427-0001",
    "total": 2399.98,
    "status": "pending",
    "items": [...]
  }
}
```

#### Get My Orders
```bash
GET http://localhost:5000/api/orders
Authorization: Bearer YOUR_TOKEN_HERE
```

#### Get Order Details
```bash
GET http://localhost:5000/api/orders/1
Authorization: Bearer YOUR_TOKEN_HERE
```

---

### 📂 **5. Categories**

#### Get All Categories
```bash
GET http://localhost:5000/api/categories
```

#### Create Category (Admin Only)
```bash
POST http://localhost:5000/api/categories
Authorization: Bearer ADMIN_TOKEN_HERE
Content-Type: application/json

{
  "name": "Tablets",
  "description": "Tablets and e-readers"
}
```

---

### 👑 **6. Admin** (Admin Only)

#### Get Dashboard Stats
```bash
GET http://localhost:5000/api/admin/dashboard/stats
Authorization: Bearer ADMIN_TOKEN_HERE
```

**Response:**
```json
{
  "success": true,
  "stats": {
    "totalUsers": 50,
    "totalProducts": 25,
    "totalOrders": 100,
    "totalRevenue": 50000,
    "recentOrders": [...]
  }
}
```

#### Get All Orders
```bash
GET http://localhost:5000/api/admin/orders
Authorization: Bearer ADMIN_TOKEN_HERE
```

#### Update Order Status
```bash
PUT http://localhost:5000/api/admin/orders/1/status
Authorization: Bearer ADMIN_TOKEN_HERE
Content-Type: application/json

{
  "status": "shipped"
}
```

#### Get All Users
```bash
GET http://localhost:5000/api/admin/users
Authorization: Bearer ADMIN_TOKEN_HERE
```

#### Update User
```bash
PUT http://localhost:5000/api/admin/users/1
Authorization: Bearer ADMIN_TOKEN_HERE
Content-Type: application/json

{
  "role": "admin",
  "isActive": true
}
```

---

## 🔑 Authentication Guide

### How to Use JWT Token

1. **Login or Register** to get a token
2. **Include token in headers** for protected routes:

```
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
```

### Protected Routes (Require Login):
- ✅ Cart operations
- ✅ Order operations
- ✅ Profile management

### Admin Routes (Require Admin Role):
- ✅ Create/Update/Delete products
- ✅ Manage orders
- ✅ Manage users
- ✅ View dashboard stats

---

## 💻 Code Examples

### **JavaScript (Fetch API)**

```javascript
// Login
const login = async () => {
  const response = await fetch('http://localhost:5000/api/auth/login', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      email: 'john@example.com',
      password: 'password123'
    })
  });
  
  const data = await response.json();
  localStorage.setItem('token', data.token);
  return data;
};

// Get Products
const getProducts = async () => {
  const response = await fetch('http://localhost:5000/api/products');
  return await response.json();
};

// Add to Cart (Protected)
const addToCart = async (productId, quantity) => {
  const token = localStorage.getItem('token');
  
  const response = await fetch('http://localhost:5000/api/cart', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    },
    body: JSON.stringify({ productId, quantity })
  });
  
  return await response.json();
};
```

### **Python (requests)**

```python
import requests

BASE_URL = 'http://localhost:5000/api'

# Login
response = requests.post(f'{BASE_URL}/auth/login', json={
    'email': 'john@example.com',
    'password': 'password123'
})
token = response.json()['token']

# Get Products
response = requests.get(f'{BASE_URL}/products')
print(response.json())

# Add to Cart
headers = {'Authorization': f'Bearer {token}'}
response = requests.post(f'{BASE_URL}/cart', 
    headers=headers,
    json={'productId': 1, 'quantity': 2}
)
print(response.json())
```

### **cURL Examples**

```bash
# Login
curl -X POST http://localhost:5000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"john@example.com","password":"password123"}'

# Get Products
curl http://localhost:5000/api/products

# Add to Cart
curl -X POST http://localhost:5000/api/cart \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{"productId":1,"quantity":2}'
```

---

## 🧪 Testing the API

### **Option 1: Using Browser**
Simple GET requests work in browser:
- http://localhost:5000/api/health
- http://localhost:5000/api/products
- http://localhost:5000/api/categories

### **Option 2: Using Postman**
1. Download: https://www.postman.com/
2. Import endpoints
3. Test all HTTP methods

### **Option 3: Using Thunder Client (VS Code)**
1. Install VS Code extension
2. Create requests
3. Test directly in editor

### **Option 4: Create Test File**

Create `test-api.html` in your project:

```html
<!DOCTYPE html>
<html>
<head>
    <title>API Test</title>
</head>
<body>
    <h1>API Test Page</h1>
    <button onclick="testHealth()">Test Health</button>
    <button onclick="testProducts()">Test Products</button>
    <pre id="output"></pre>

    <script>
        const API_URL = 'http://localhost:5000/api';

        async function testHealth() {
            const res = await fetch(`${API_URL}/health`);
            const data = await res.json();
            document.getElementById('output').textContent = JSON.stringify(data, null, 2);
        }

        async function testProducts() {
            const res = await fetch(`${API_URL}/products`);
            const data = await res.json();
            document.getElementById('output').textContent = JSON.stringify(data, null, 2);
        }
    </script>
</body>
</html>
```

---

## 📊 Error Responses

The API returns standard error formats:

```json
{
  "success": false,
  "message": "Error description",
  "errors": [
    {
      "field": "email",
      "message": "Invalid email format"
    }
  ]
}
```

### Common Error Codes:
- **400** - Bad Request (validation error)
- **401** - Unauthorized (not logged in)
- **403** - Forbidden (insufficient permissions)
- **404** - Not Found
- **500** - Server Error

---

## 🔧 Configuration

### Environment Variables (`.env`)

```env
PORT=5000                          # Server port
NODE_ENV=development               # development or production
DB_HOST=localhost                  # Database host
DB_USER=root                       # Database user
DB_PASS=                           # Database password
DB_NAME=ecommerce_db               # Database name
JWT_SECRET=your-secret-key         # JWT signing key
JWT_EXPIRE=7d                      # Token expiration
CORS_ORIGIN=http://localhost:3000  # Allowed origin
```

---

## 🚀 Next Steps

1. **Start the API:** `npm start`
2. **Test endpoints** using examples above
3. **Integrate with frontend** (React, Vue, mobile app, etc.)
4. **Customize** endpoints as needed
5. **Deploy** to production server

---

## 📖 Additional Resources

- 📘 **Full Documentation:** [api/README.md](api/README.md)
- 🧪 **Testing Guide:** [api/TESTING_GUIDE.md](api/TESTING_GUIDE.md)
- 📋 **Backend Complete:** [api/BACKEND_COMPLETE.md](api/BACKEND_COMPLETE.md)

---

## ❓ Need Help?

**Check logs:**
```bash
# API logs will appear in terminal
# Database logs: commerce/logs/error.log
```

**Common Issues:**

1. **Port 5000 already in use?**
   - Change PORT in `.env` file
   - Or kill existing process: `lsof -ti:5000 | xargs kill`

2. **Database connection error?**
   - Ensure XAMPP MySQL is running
   - Check database credentials in `.env`

3. **CORS errors?**
   - Update CORS_ORIGIN in `.env` to match your frontend URL

---

**Your API is ready to use! 🎉**

# 🚀 Quick Start: Your API

## What You Have

✅ **Complete REST API** built with Node.js & Express  
✅ **Production-ready** with security features  
✅ **Full documentation** and testing tools  

---

## Start API in 3 Steps

### **Step 1: Open Terminal**
```bash
cd /Applications/XAMPP/xamppfiles/htdocs/commerce/api
```

### **Step 2: Start Server**
```bash
npm start
```

Or for development (auto-reload):
```bash
npm run dev
```

### **Step 3: Test It!**
Open your browser:
- **API Health:** http://localhost:5000/api/health
- **Products:** http://localhost:5000/api/products
- **Test Dashboard:** http://localhost/commerce/api_test_dashboard.html

---

## 📚 Quick Reference

### **Base URL**
```
http://localhost:5000/api
```

### **Most Used Endpoints**

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/auth/register` | POST | Create account |
| `/auth/login` | POST | Login |
| `/products` | GET | Get all products |
| `/products/:id` | GET | Get product details |
| `/cart` | GET | View cart (needs login) |
| `/cart` | POST | Add to cart (needs login) |
| `/orders/checkout` | POST | Checkout (needs login) |

---

## 🔑 Authentication

1. **Login** to get JWT token
2. **Add to headers:**
   ```
   Authorization: Bearer YOUR_TOKEN_HERE
   ```

---

## 💻 Quick Test

```bash
# Health check
curl http://localhost:5000/api/health

# Get products
curl http://localhost:5000/api/products

# Login
curl -X POST http://localhost:5000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"testcustomer@example.com","password":"test123456"}'
```

---

## 📖 Full Documentation

📘 **[API_GUIDE.md](API_GUIDE.md)** - Complete API documentation with examples

---

## 🎯 Next Steps

1. ✅ Start the API: `npm start`
2. ✅ Test endpoints: Use [api_test_dashboard.html](api_test_dashboard.html)
3. ✅ Integrate with frontend (React, Vue, mobile app)
4. ✅ Deploy to production

---

**Your API is ready! 🎉**

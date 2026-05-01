# Electronic Online Shop - REST API

Modern, production-grade REST API for the Electronic Online Shop e-commerce platform built with Node.js, Express, and MySQL.

## Features

- 🔐 JWT Authentication & Authorization
- 👥 Role-based Access Control (Admin/Customer)
- 🛍️ Complete Product Management
- 🛒 Shopping Cart System
- 📦 Order Processing & Checkout
- 📊 Admin Dashboard Analytics
- 🔒 Security (Helmet, CORS, Rate Limiting)
- 📁 File Upload Support
- ✅ Input Validation
- 🚀 Production Ready

## Tech Stack

- **Runtime**: Node.js 18+
- **Framework**: Express.js
- **Database**: MySQL 8.0+
- **Authentication**: JWT (jsonwebtoken)
- **Password Hashing**: bcryptjs
- **Validation**: express-validator
- **File Upload**: Multer
- **Security**: Helmet, CORS, Rate Limiter

## Installation

```bash
# Install dependencies
npm install

# Create .env file
cp .env.example .env

# Edit .env with your database credentials
```

## Database Setup

```bash
# Import database schema
mysql -u root -p < ../database/ecommerce_v2.sql
```

## Usage

```bash
# Development mode
npm run dev

# Production mode
npm start
```

The API will be available at `http://localhost:5000`

## API Documentation

### Authentication

```
POST   /api/auth/register          Register new user
POST   /api/auth/login             Login user
GET    /api/auth/profile           Get user profile (Protected)
PUT    /api/auth/profile           Update profile (Protected)
PUT    /api/auth/change-password   Change password (Protected)
```

### Products

```
GET    /api/products               List products (with filters)
GET    /api/products/featured      Get featured products
GET    /api/products/:id           Get product details
POST   /api/products               Create product (Admin)
PUT    /api/products/:id           Update product (Admin)
DELETE /api/products/:id           Delete product (Admin)
```

### Cart

```
GET    /api/cart                   Get cart items (Protected)
POST   /api/cart                   Add to cart (Protected)
PUT    /api/cart/:id               Update cart item (Protected)
DELETE /api/cart/:id               Remove from cart (Protected)
DELETE /api/cart                   Clear cart (Protected)
```

### Orders

```
POST   /api/orders/checkout        Checkout & create order (Protected)
GET    /api/orders                 Get user orders (Protected)
GET    /api/orders/:id             Get order details (Protected)
```

### Admin

```
GET    /api/admin/dashboard/stats  Get dashboard statistics (Admin)
GET    /api/admin/orders           Get all orders (Admin)
GET    /api/admin/orders/:id       Get order details (Admin)
PUT    /api/admin/orders/:id/status Update order status (Admin)
GET    /api/admin/users            Get all users (Admin)
PUT    /api/admin/users/:id        Update user (Admin)
```

### Categories

```
GET    /api/categories             List categories
POST   /api/categories             Create category (Admin)
```

## Environment Variables

```env
PORT=5000
NODE_ENV=development
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=ecommerce_db
JWT_SECRET=your-secret-key
JWT_EXPIRE=7d
CORS_ORIGIN=http://localhost:3000
UPLOAD_DIR=./uploads
MAX_FILE_SIZE=5242880
```

## Project Structure

```
api/
├── src/
│   ├── config/          # Database configuration
│   ├── middleware/       # Auth, validation, upload
│   ├── controllers/      # Business logic
│   ├── routes/           # API routes
│   ├── utils/            # Helper functions
│   ├── app.js           # Express app setup
│   └── server.js        # Entry point
├── uploads/             # Uploaded files
├── .env                 # Environment variables
└── package.json         # Dependencies
```

## Security Features

- Password hashing with bcrypt (10 rounds)
- JWT token authentication
- Role-based access control
- Input validation & sanitization
- SQL injection prevention (parameterized queries)
- XSS protection (Helmet)
- CORS configuration
- Rate limiting
- File upload validation

## Testing

Test the API with Postman or any HTTP client:

```bash
# Health check
GET http://localhost:5000/api/health

# Register user
POST http://localhost:5000/api/auth/register
Body: {
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123"
}

# Login
POST http://localhost:5000/api/auth/login
Body: {
  "email": "john@example.com",
  "password": "password123"
}
```

## Deployment

### Render/VPS

```bash
# Set production environment
NODE_ENV=production

# Use strong JWT secret
JWT_SECRET=super-secret-production-key

# Configure CORS for production domain
CORS_ORIGIN=https://your-frontend-domain.com
```

### Process Manager (PM2)

```bash
npm install -g pm2
pm2 start src/server.js --name ecommerce-api
pm2 save
pm2 startup
```

## License

MIT

## Support

For issues and questions, please create an issue in the repository.

const pool = require('../config/database');
const { paginate } = require('../utils/helpers');

// @desc    Get all products with filters
// @route   GET /api/products
// @access  Public
exports.getProducts = async (req, res, next) => {
  try {
    const { page, limit, offset } = paginate(req.query.page, req.query.limit);
    const { category, search, min_price, max_price, sort, featured } = req.query;
    
    let sql = 'SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_active = 1';
    let countSql = 'SELECT COUNT(*) as total FROM products p WHERE p.is_active = 1';
    const params = [];
    const countParams = [];
    
    // Filter by featured
    if (featured === 'true') {
      sql += ' AND p.is_featured = 1';
      countSql += ' AND p.is_featured = 1';
    }
    
    // Filter by category
    if (category) {
      sql += ' AND p.category_id = ?';
      countSql += ' AND p.category_id = ?';
      params.push(category);
      countParams.push(category);
    }
    
    // Search by name or description
    if (search) {
      sql += ' AND (p.name LIKE ? OR p.description LIKE ?)';
      countSql += ' AND (p.name LIKE ? OR p.description LIKE ?)';
      params.push(`%${search}%`, `%${search}%`);
      countParams.push(`%${search}%`, `%${search}%`);
    }
    
    // Filter by price range
    if (min_price) {
      sql += ' AND p.price >= ?';
      countSql += ' AND p.price >= ?';
      params.push(min_price);
      countParams.push(min_price);
    }
    if (max_price) {
      sql += ' AND p.price <= ?';
      countSql += ' AND p.price <= ?';
      params.push(max_price);
      countParams.push(max_price);
    }
    
    // Sorting
    const allowedSorts = ['price_asc', 'price_desc', 'name_asc', 'newest', 'popular'];
    const sortBy = sort && allowedSorts.includes(sort) ? sort : 'newest';
    
    switch (sortBy) {
      case 'price_asc':
        sql += ' ORDER BY p.price ASC';
        break;
      case 'price_desc':
        sql += ' ORDER BY p.price DESC';
        break;
      case 'name_asc':
        sql += ' ORDER BY p.name ASC';
        break;
      case 'popular':
        sql += ' ORDER BY p.stock DESC';
        break;
      default:
        sql += ' ORDER BY p.created_at DESC';
    }
    
    // Get total count
    const [countResult] = await pool.query(countSql, countParams);
    const total = countResult[0].total;
    
    // Paginate
    sql += ' LIMIT ? OFFSET ?';
    params.push(limit, offset);
    
    const [products] = await pool.query(sql, params);
    
    // Add full image URLs
    const baseUrl = `${req.protocol}://${req.get('host')}`;
    products.forEach(product => {
      if (product.image) {
        product.image_url = `${baseUrl}/uploads/${product.image}`;
      }
    });
    
    res.json({
      success: true,
      data: {
        products,
        pagination: {
          current_page: page,
          per_page: limit,
          total_items: total,
          total_pages: Math.ceil(total / limit)
        }
      }
    });
  } catch (error) {
    next(error);
  }
};

// @desc    Get single product
// @route   GET /api/products/:id
// @access  Public
exports.getProduct = async (req, res, next) => {
  try {
    const [products] = await pool.query(
      `SELECT p.*, c.name as category_name 
       FROM products p 
       LEFT JOIN categories c ON p.category_id = c.id 
       WHERE p.id = ?`,
      [req.params.id]
    );
    
    if (products.length === 0) {
      return res.status(404).json({
        success: false,
        error: 'Product not found'
      });
    }
    
    const product = products[0];
    const baseUrl = `${req.protocol}://${req.get('host')}`;
    
    // Add full image URL
    if (product.image) {
      product.image_url = `${baseUrl}/uploads/${product.image}`;
    }
    
    // Get related products
    const [related] = await pool.query(
      `SELECT p.*, c.name as category_name 
       FROM products p 
       LEFT JOIN categories c ON p.category_id = c.id 
       WHERE p.category_id = ? AND p.id != ? AND p.is_active = 1 AND p.stock > 0 
       ORDER BY RAND() 
       LIMIT 4`,
      [product.category_id, product.id]
    );
    
    // Add full image URLs for related products
    related.forEach(relProduct => {
      if (relProduct.image) {
        relProduct.image_url = `${baseUrl}/uploads/${relProduct.image}`;
      }
    });
    
    res.json({
      success: true,
      data: {
        product,
        related
      }
    });
  } catch (error) {
    next(error);
  }
};

// @desc    Create product (Admin only)
// @route   POST /api/products
// @access  Private/Admin
exports.createProduct = async (req, res, next) => {
  try {
    const { name, sku, price, compare_price, description, stock, category_id, is_featured } = req.body;
    
    // Validate required fields
    if (!name || !price || stock === undefined || !category_id) {
      return res.status(400).json({
        success: false,
        error: 'Missing required fields: name, price, stock, category_id'
      });
    }
    
    // Validate price and stock
    if (parseFloat(price) < 0) {
      return res.status(400).json({
        success: false,
        error: 'Price must be a non-negative number'
      });
    }
    
    if (parseInt(stock) < 0) {
      return res.status(400).json({
        success: false,
        error: 'Stock must be a non-negative number'
      });
    }
    
    const image = req.file ? req.file.filename : null;
    const baseUrl = `${req.protocol}://${req.get('host')}`;
    
    const [result] = await pool.query(
      `INSERT INTO products (name, sku, price, compare_price, description, image, stock, category_id, is_featured) 
       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)`,
      [name, sku, parseFloat(price), compare_price ? parseFloat(compare_price) : null, description, image, parseInt(stock), parseInt(category_id), is_featured || false]
    );
    
    const [newProduct] = await pool.query(
      `SELECT p.*, c.name as category_name 
       FROM products p 
       LEFT JOIN categories c ON p.category_id = c.id 
       WHERE p.id = ?`,
      [result.insertId]
    );
    
    // Add full image URL
    if (newProduct[0].image) {
      newProduct[0].image_url = `${baseUrl}/uploads/${newProduct[0].image}`;
    }
    
    res.status(201).json({
      success: true,
      message: 'Product created successfully',
      data: newProduct[0]
    });
  } catch (error) {
    // Handle duplicate SKU
    if (error.code === 'ER_DUP_ENTRY') {
      return res.status(400).json({
        success: false,
        error: 'Product with this SKU already exists'
      });
    }
    next(error);
  }
};

// @desc    Update product (Admin only)
// @route   PUT /api/products/:id
// @access  Private/Admin
exports.updateProduct = async (req, res, next) => {
  try {
    const { name, sku, price, compare_price, description, stock, category_id, is_featured, is_active } = req.body;
    
    // Check if product exists
    const [existing] = await pool.query('SELECT * FROM products WHERE id = ?', [req.params.id]);
    if (existing.length === 0) {
      return res.status(404).json({
        success: false,
        error: 'Product not found'
      });
    }
    
    // Validate price if provided
    if (price !== undefined && parseFloat(price) < 0) {
      return res.status(400).json({
        success: false,
        error: 'Price must be a non-negative number'
      });
    }
    
    // Validate stock if provided
    if (stock !== undefined && parseInt(stock) < 0) {
      return res.status(400).json({
        success: false,
        error: 'Stock must be a non-negative number'
      });
    }
    
    const image = req.file ? req.file.filename : existing[0].image;
    const baseUrl = `${req.protocol}://${req.get('host')}`;
    
    await pool.query(
      `UPDATE products SET name = ?, sku = ?, price = ?, compare_price = ?, description = ?, 
       image = ?, stock = ?, category_id = ?, is_featured = ?, is_active = ? WHERE id = ?`,
      [
        name || existing[0].name,
        sku || existing[0].sku,
        price !== undefined ? parseFloat(price) : existing[0].price,
        compare_price !== undefined ? parseFloat(compare_price) : existing[0].compare_price,
        description !== undefined ? description : existing[0].description,
        image,
        stock !== undefined ? parseInt(stock) : existing[0].stock,
        category_id || existing[0].category_id,
        is_featured !== undefined ? is_featured : existing[0].is_featured,
        is_active !== undefined ? is_active : existing[0].is_active,
        req.params.id
      ]
    );
    
    const [updated] = await pool.query(
      `SELECT p.*, c.name as category_name 
       FROM products p 
       LEFT JOIN categories c ON p.category_id = c.id 
       WHERE p.id = ?`,
      [req.params.id]
    );
    
    // Add full image URL
    if (updated[0].image) {
      updated[0].image_url = `${baseUrl}/uploads/${updated[0].image}`;
    }
    
    res.json({
      success: true,
      message: 'Product updated successfully',
      data: updated[0]
    });
  } catch (error) {
    // Handle duplicate SKU
    if (error.code === 'ER_DUP_ENTRY') {
      return res.status(400).json({
        success: false,
        error: 'Product with this SKU already exists'
      });
    }
    next(error);
  }
};

// @desc    Delete product (Admin only) - Soft delete
// @route   DELETE /api/products/:id
// @access  Private/Admin
exports.deleteProduct = async (req, res, next) => {
  try {
    // Check if product exists
    const [existing] = await pool.query('SELECT * FROM products WHERE id = ?', [req.params.id]);
    if (existing.length === 0) {
      return res.status(404).json({
        success: false,
        error: 'Product not found'
      });
    }
    
    // Soft delete - mark as inactive instead of hard delete
    await pool.query('UPDATE products SET is_active = 0 WHERE id = ?', [req.params.id]);
    
    res.json({
      success: true,
      message: 'Product deleted successfully'
    });
  } catch (error) {
    next(error);
  }
};

// @desc    Get featured products
// @route   GET /api/products/featured
// @access  Public
exports.getFeaturedProducts = async (req, res, next) => {
  try {
    const baseUrl = `${req.protocol}://${req.get('host')}`;
    
    const [products] = await pool.query(
      `SELECT p.*, c.name as category_name 
       FROM products p 
       LEFT JOIN categories c ON p.category_id = c.id 
       WHERE p.is_featured = 1 AND p.is_active = 1 AND p.stock > 0 
       ORDER BY p.created_at DESC 
       LIMIT 8`
    );
    
    // Add full image URLs
    products.forEach(product => {
      if (product.image) {
        product.image_url = `${baseUrl}/uploads/${product.image}`;
      }
    });
    
    res.json({
      success: true,
      data: products
    });
  } catch (error) {
    next(error);
  }
};

// @desc    Get product statistics (Admin only)
// @route   GET /api/products/stats
// @access  Private/Admin
exports.getProductStats = async (req, res, next) => {
  try {
    // Total products
    const [totalResult] = await pool.query(
      'SELECT COUNT(*) as total FROM products WHERE is_active = 1'
    );
    
    // Low stock products (stock < 10)
    const [lowStock] = await pool.query(
      'SELECT COUNT(*) as count FROM products WHERE stock < 10 AND stock > 0 AND is_active = 1'
    );
    
    // Out of stock products
    const [outOfStock] = await pool.query(
      'SELECT COUNT(*) as count FROM products WHERE stock = 0 AND is_active = 1'
    );
    
    // Featured products
    const [featured] = await pool.query(
      'SELECT COUNT(*) as count FROM products WHERE is_featured = 1 AND is_active = 1'
    );
    
    // Products by category
    const [byCategory] = await pool.query(
      `SELECT c.name as category, COUNT(p.id) as count 
       FROM categories c 
       LEFT JOIN products p ON c.id = p.category_id AND p.is_active = 1 
       GROUP BY c.id, c.name 
       ORDER BY count DESC`
    );
    
    res.json({
      success: true,
      data: {
        total_products: totalResult[0].total,
        low_stock: lowStock[0].count,
        out_of_stock: outOfStock[0].count,
        featured: featured[0].count,
        by_category: byCategory
      }
    });
  } catch (error) {
    next(error);
  }
};

const pool = require('./src/config/database');

async function updateProductStock() {
  console.log('\n📦 Checking and updating product stock levels...\n');
  
  try {
    // Get current products
    const [products] = await pool.query(
      'SELECT id, name, stock, price FROM products'
    );
    
    console.log('Current Products:');
    console.log('─'.repeat(60));
    products.forEach(product => {
      console.log(`  ID: ${product.id} | ${product.name} | Stock: ${product.stock} | Price: $${product.price}`);
    });
    console.log('─'.repeat(60));
    console.log('\n');

    // Update stock levels for all products
    const updates = [
      { id: 1, stock: 100, name: 'iPhone 15 Pro' },
      { id: 2, stock: 100, name: 'Samsung Galaxy S24' },
      { id: 3, stock: 100, name: 'MacBook Pro' },
      { id: 4, stock: 100, name: 'Dell XPS 13' },
      { id: 5, stock: 100, name: 'iPad Pro' },
    ];

    console.log('🔄 Updating stock levels...\n');
    
    for (const update of updates) {
      const [result] = await pool.query(
        'UPDATE products SET stock = ? WHERE id = ?',
        [update.stock, update.id]
      );
      
      if (result.affectedRows > 0) {
        console.log(`✅ ${update.name}: Stock updated to ${update.stock}`);
      } else {
        console.log(`⚠️  ${update.name}: Product not found (ID: ${update.id})`);
      }
    }

    // Verify updates
    console.log('\n\n📋 Updated Products:');
    console.log('─'.repeat(60));
    const [updatedProducts] = await pool.query(
      'SELECT id, name, stock, price FROM products'
    );
    
    updatedProducts.forEach(product => {
      console.log(`  ID: ${product.id} | ${product.name} | Stock: ${product.stock} | Price: $${product.price}`);
    });
    console.log('─'.repeat(60));

    // Add more products if needed
    const [productCount] = await pool.query('SELECT COUNT(*) as count FROM products');
    
    if (productCount[0].count < 5) {
      console.log('\n\n📦 Adding more products for testing...\n');
      
      const additionalProducts = [
        {
          name: 'AirPods Pro',
          description: 'Apple AirPods Pro with Active Noise Cancellation',
          price: 249.99,
          stock: 150,
          category_id: 1,
          sku: 'AIRPODS-PRO'
        },
        {
          name: 'Sony WH-1000XM5',
          description: 'Premium noise-canceling wireless headphones',
          price: 399.99,
          stock: 150,
          category_id: 1,
          sku: 'SONY-WH1000XM5'
        },
        {
          name: 'Apple Watch Series 9',
          description: 'Advanced health and fitness smartwatch',
          price: 429.99,
          stock: 150,
          category_id: 1,
          sku: 'APPLE-WATCH-S9'
        }
      ];

      for (const product of additionalProducts) {
        const [result] = await pool.query(
          'INSERT INTO products (name, description, price, stock, category_id, sku) VALUES (?, ?, ?, ?, ?, ?)',
          [product.name, product.description, product.price, product.stock, product.category_id, product.sku]
        );
        console.log(`✅ Added: ${product.name} (ID: ${result.insertId}, Stock: ${product.stock})`);
      }
    }

    // Final summary
    console.log('\n\n📊 Final Product Inventory:');
    console.log('═'.repeat(60));
    const [finalProducts] = await pool.query(
      'SELECT id, name, stock, price FROM products ORDER BY id'
    );
    
    finalProducts.forEach(product => {
      const stockStatus = product.stock >= 100 ? '✅' : product.stock > 0 ? '⚠️' : '❌';
      console.log(`  ${stockStatus} ${product.name} | Stock: ${product.stock} | $${product.price}`);
    });
    console.log('═'.repeat(60));
    console.log(`\nTotal Products: ${finalProducts.length}`);
    console.log('\n✅ Stock update complete! Ready for payment testing.\n');

    process.exit(0);
  } catch (error) {
    console.error('❌ Error updating stock:', error.message);
    console.error(error);
    process.exit(1);
  }
}

updateProductStock();

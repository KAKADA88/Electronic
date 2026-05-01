<?php
session_start();
require_once __DIR__ . '/../../backend/auth.php';
require_once __DIR__ . '/../../backend/products.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Get product ID
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProduct($product_id);

if (!$product) {
    header('Location: products.php');
    exit;
}

$categories = getCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Admin Panel</title>
    <link rel="icon" type="image/svg+xml" href="../../assets/images/favicon.svg">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        /* Edit Product Page Specific Styles - Premium Redesign */
        :root {
            --sidebar-width: 280px;
        }

        .admin-body {
            display: flex;
            background-color: var(--gray-50);
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: var(--white);
            border-right: 1px solid var(--gray-200);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 100;
            transition: all var(--transition-base);
        }

        .sidebar-header {
            padding: 30px 25px;
            border-bottom: 1px solid var(--gray-100);
        }

        .sidebar-header h2 {
            font-size: 1.5rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-nav {
            padding: 20px 15px;
            flex: 1;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 20px;
            color: var(--gray-600);
            text-decoration: none;
            border-radius: var(--radius-md);
            margin-bottom: 8px;
            font-weight: 500;
            transition: all var(--transition-base);
        }

        .nav-item:hover {
            background: var(--gray-50);
            color: var(--primary);
            transform: translateX(5px);
        }

        .nav-item.active {
            background: var(--gray-100);
            color: var(--primary);
            font-weight: 700;
            box-shadow: var(--shadow-sm);
        }

        .nav-item .icon {
            font-size: 1.2rem;
        }

        .nav-divider {
            height: 1px;
            background: var(--gray-100);
            margin: 20px 0;
        }

        .nav-item.logout {
            color: var(--danger);
        }

        .nav-item.logout:hover {
            background: rgba(239, 68, 68, 0.05);
        }

        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 40px;
            max-width: calc(100vw - var(--sidebar-width));
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .header-left h1 {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--gray-900);
            letter-spacing: -1px;
            margin-bottom: 5px;
        }

        .header-left .subtitle {
            color: var(--gray-500);
            font-size: 1.1rem;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 15px;
            background: white;
            padding: 8px 20px 8px 8px;
            border-radius: 50px;
            box-shadow: var(--shadow-md);
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--gradient-primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .user-info .user-name {
            font-weight: 700;
            color: var(--gray-900);
            font-size: 0.95rem;
            line-height: 1.2;
        }

        .user-info .user-role {
            font-size: 0.8rem;
            color: var(--gray-500);
        }

        /* Form Styles */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .form-section {
            background: white;
            padding: 35px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-100);
        }
        
        .form-section-header {
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--gray-100);
        }
        
        .form-section-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--gray-900);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 10px;
            font-weight: 700;
            color: var(--gray-700);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .required { color: var(--danger); }
        
        .form-input, .form-textarea, .form-select {
            width: 100%;
            padding: 15px;
            border: 2px solid var(--gray-100);
            border-radius: var(--radius-md);
            font-size: 1rem;
            background: var(--gray-50);
            transition: all var(--transition-base);
        }
        
        .form-input:focus, .form-textarea:focus, .form-select:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .current-image-box {
            margin-bottom: 25px;
            padding: 20px;
            background: var(--gray-50);
            border-radius: var(--radius-md);
            border: 2px solid var(--gray-100);
            text-align: center;
        }

        .current-image-label {
            display: block;
            margin-bottom: 15px;
            font-weight: 700;
            color: var(--gray-500);
            font-size: 0.8rem;
            text-transform: uppercase;
        }

        .current-image {
            max-width: 100%;
            max-height: 200px;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
        }
        
        .file-input-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px;
            border: 2px dashed var(--gray-200);
            border-radius: var(--radius-lg);
            cursor: pointer;
            transition: all var(--transition-base);
            background: var(--gray-50);
        }
        
        .file-input-label:hover {
            border-color: var(--primary);
            background: white;
        }
        
        .file-input-icon { font-size: 3rem; margin-bottom: 15px; }
        .file-input-text { font-weight: 700; color: var(--gray-700); }
        
        .image-preview {
            margin-top: 20px;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            border: 4px solid white;
        }
        
        .form-actions {
            display: flex;
            gap: 20px;
            margin-top: 40px;
            padding: 30px;
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-100);
        }
        
        .btn-form-primary {
            background: var(--gradient-primary);
            color: white;
            padding: 15px 40px;
            border-radius: var(--radius-md);
            font-weight: 700;
            border: none;
            cursor: pointer;
            flex: 1;
            transition: all var(--transition-base);
            box-shadow: var(--shadow-md);
        }

        .btn-form-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .btn-form-secondary {
            background: var(--white);
            color: var(--gray-700);
            padding: 15px 40px;
            border-radius: var(--radius-md);
            font-weight: 700;
            border: 2px solid var(--gray-200);
            text-decoration: none;
            text-align: center;
            flex: 1;
            transition: all var(--transition-base);
        }

        .btn-form-secondary:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        @media (max-width: 1024px) {
            .form-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-main { margin-left: 0; max-width: 100vw; }
            .form-actions { flex-direction: column; }
        }
    </style>
</head>
<body class="admin-body">
    <!-- Admin Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <h2>🛍️ Admin Panel</h2>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item">
                <span class="icon">📊</span>
                <span>Dashboard</span>
            </a>
            <a href="products.php" class="nav-item active">
                <span class="icon">📦</span>
                <span>Products</span>
            </a>
            <a href="orders.php" class="nav-item">
                <span class="icon">🛒</span>
                <span>Orders</span>
            </a>
            <a href="users.php" class="nav-item">
                <span class="icon">👥</span>
                <span>Users</span>
            </a>
            <div class="nav-divider"></div>
            <a href="../index.php" class="nav-item">
                <span class="icon">🏠</span>
                <span>View Store</span>
            </a>
            <a href="../../backend/logout.php" class="nav-item logout">
                <span class="icon">🚪</span>
                <span>Logout</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <!-- Top Header -->
        <header class="admin-header">
            <div class="header-left">
                <h1>
                    ✏️ Edit Product
                    <span class="product-id-badge">#<?php echo $product['id']; ?></span>
                </h1>
                <p class="subtitle">Update product information</p>
            </div>
            <div class="header-right">
                <div class="admin-user">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)); ?>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?></div>
                        <div class="user-role">Administrator</div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Form Content -->
        <div class="admin-content">
            <!-- Info Card -->
            <div class="info-card">
                <div class="info-card-title">
                    <span>📝</span>
                    Editing: <?php echo htmlspecialchars($product['name'] ?? 'Product'); ?>
                </div>
                <div class="info-card-text">
                    Update the product information below. Changes will be saved immediately. 
                    Leave the image field empty to keep the current image.
                </div>
            </div>
            
            <!-- Form -->
            <form action="../../backend/edit_product.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                
                <div class="form-grid">
                    <!-- Left Column: Basic Info -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <h3 class="form-section-title">
                                <span class="icon">📋</span>
                                Basic Information
                            </h3>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="name">
                                Product Name <span class="required">*</span>
                            </label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   class="form-input" 
                                   value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>"
                                   required 
                                   placeholder="e.g., iPhone 15 Pro Max"
                                   maxlength="200">
                            <small class="form-help">
                                <strong>Tip:</strong> Enter a clear, descriptive product name (max 200 characters)
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="price">
                                Price (USD) <span class="required">*</span>
                            </label>
                            <input type="number" 
                                   id="price" 
                                   name="price" 
                                   class="form-input" 
                                   step="0.01" 
                                   min="0" 
                                   value="<?php echo $product['price'] ?? 0; ?>"
                                   required 
                                   placeholder="e.g., 1199.99">
                            <small class="form-help">
                                <strong>Tip:</strong> Enter price in USD. Use decimals for cents (e.g., 999.99)
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="category_id">
                                Category <span class="required">*</span>
                            </label>
                            <select id="category_id" 
                                    name="category_id" 
                                    class="form-select" 
                                    required>
                                <option value="">-- Select Category --</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                            <?php if ($category['id'] == ($product['category_id'] ?? 0)) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="form-help">
                                <strong>Tip:</strong> Choose the most appropriate category for this product
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="stock">
                                Stock Quantity <span class="required">*</span>
                            </label>
                            <input type="number" 
                                   id="stock" 
                                   name="stock" 
                                   class="form-input" 
                                   min="0" 
                                   value="<?php echo $product['stock'] ?? 0; ?>"
                                   required 
                                   placeholder="e.g., 15">
                            <small class="form-help">
                                <strong>Tip:</strong> Number of items available in inventory
                            </small>
                        </div>
                    </div>
                    
                    <!-- Right Column: Details & Image -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <h3 class="form-section-title">
                                <span class="icon">📝</span>
                                Details & Media
                            </h3>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="description">
                                Product Description
                            </label>
                            <textarea id="description" 
                                      name="description" 
                                      class="form-textarea" 
                                      rows="6" 
                                      placeholder="Enter detailed product description..."><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                            <small class="form-help">
                                <strong>Tip:</strong> Provide detailed information about the product (optional but recommended)
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                Product Image
                            </label>
                            
                            <?php if (!empty($product['image'])): ?>
                                <div class="current-image-box">
                                    <div class="current-image-label">📷 Current Image:</div>
                                    <img src="../../assets/images/uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                                         alt="Current product image" 
                                         class="current-image">
                                </div>
                            <?php endif; ?>
                            
                            <div class="file-input-wrapper">
                                <input type="file" 
                                       id="image" 
                                       name="image" 
                                       accept="image/*">
                                <label for="image" class="file-input-label">
                                    <div class="file-input-icon">📸</div>
                                    <div class="file-input-text">
                                        <?php echo !empty($product['image']) ? 'Click to change image' : 'Click to upload image'; ?>
                                    </div>
                                    <div class="file-input-hint">JPG, PNG, GIF, WebP - Max 5MB</div>
                                </label>
                            </div>
                            <div class="image-preview" id="imagePreview">
                                <img id="previewImg" src="" alt="Preview">
                            </div>
                            <small class="form-help">
                                <strong>Tip:</strong> <?php echo !empty($product['image']) ? 'Upload a new image to replace the current one' : 'Upload a high-quality product image'; ?>
                            </small>
                        </div>
                    </div>
                </div>
                
                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn-form btn-form-primary">
                        <span>✓</span> Update Product
                    </button>
                    <a href="products.php" class="btn-form btn-form-secondary">
                        <span>←</span> Cancel
                    </a>
                </div>
            </form>
        </div>
    </main>

    <script src="../../assets/js/script.js"></script>
    <script>
        // Image preview functionality
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('imagePreview');
                    const previewImg = document.getElementById('previewImg');
                    previewImg.src = e.target.result;
                    preview.classList.add('active');
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
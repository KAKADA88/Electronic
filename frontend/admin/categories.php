<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../backend/auth.php';
require_once __DIR__ . '/../../backend/config.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Handle form submissions
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add' && !empty($_POST['name'])) {
            // Add category
            $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
            if ($stmt->execute([$_POST['name'], $_POST['description'] ?? ''])) {
                $message = 'Category added successfully!';
            } else {
                $error = 'Failed to add category';
            }
        } elseif ($_POST['action'] === 'edit' && !empty($_POST['id'])) {
            // Edit category
            $stmt = $pdo->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
            if ($stmt->execute([$_POST['name'], $_POST['description'] ?? '', $_POST['id']])) {
                $message = 'Category updated successfully!';
            } else {
                $error = 'Failed to update category';
            }
        } elseif ($_POST['action'] === 'delete' && !empty($_POST['id'])) {
            // Delete category
            $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
            if ($stmt->execute([$_POST['id']])) {
                $message = 'Category deleted successfully!';
            } else {
                $error = 'Failed to delete category';
            }
        }
    }
}

// Get all categories with product count
$stmt = $pdo->query("
    SELECT c.*, COUNT(p.id) as product_count 
    FROM categories c 
    LEFT JOIN products p ON c.id = p.category_id 
    GROUP BY c.id 
    ORDER BY c.name ASC
");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Management - Admin Panel</title>
    <link rel="icon" type="image/svg+xml" href="../../assets/images/favicon.svg">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        /* Categories Page Specific Styles - Premium Redesign */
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

        /* Categories Layout */
        .categories-grid {
            display: grid;
            grid-template-columns: 400px 1fr;
            gap: 30px;
        }

        .category-form-card {
            background: white;
            padding: 35px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            height: fit-content;
            position: sticky;
            top: 40px;
            border: 1px solid var(--gray-100);
        }

        .category-form-title {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--gray-900);
        }

        .categories-list-card {
            background: white;
            padding: 35px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-100);
        }

        .list-header {
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--gray-900);
        }

        .category-item {
            padding: 25px;
            border: 1px solid var(--gray-100);
            border-radius: var(--radius-lg);
            margin-bottom: 20px;
            transition: all var(--transition-base);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--gray-50);
        }

        .category-item:hover {
            background: white;
            border-color: var(--primary-light);
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .category-info h3 {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 5px;
        }

        .category-info p {
            font-size: 0.95rem;
            color: var(--gray-500);
            line-height: 1.5;
        }

        .category-meta {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .product-count-badge {
            background: white;
            color: var(--primary);
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 700;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-100);
        }

        .category-actions {
            display: flex;
            gap: 10px;
        }

        .btn-action {
            padding: 10px 15px;
            border-radius: var(--radius-md);
            font-size: 0.85rem;
            font-weight: 700;
            text-decoration: none;
            transition: all var(--transition-base);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }

        .btn-edit { background: rgba(99, 102, 241, 0.1); color: var(--primary); }
        .btn-edit:hover { background: var(--primary); color: white; transform: translateY(-2px); box-shadow: var(--shadow-md); }

        .btn-delete { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .btn-delete:hover { background: var(--danger); color: white; transform: translateY(-2px); box-shadow: var(--shadow-md); }

        .btn-form-primary {
            background: var(--gradient-primary);
            color: white;
            padding: 15px 30px;
            border-radius: var(--radius-md);
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: all var(--transition-base);
            box-shadow: var(--shadow-md);
        }

        .btn-form-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(4px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-content {
            background: white;
            padding: 40px;
            border-radius: var(--radius-lg);
            max-width: 550px;
            width: 100%;
            box-shadow: var(--shadow-2xl);
            animation: modalIn 0.3s ease-out;
        }

        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header {
            margin-bottom: 30px;
        }

        .modal-header h2 {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--gray-900);
        }

        @media (max-width: 1200px) {
            .categories-grid { grid-template-columns: 1fr; }
            .category-form-card { position: static; }
        }

        @media (max-width: 768px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-main { margin-left: 0; max-width: 100vw; }
            .category-item { flex-direction: column; align-items: flex-start; gap: 20px; }
            .category-meta { width: 100%; justify-content: space-between; }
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
            <a href="products.php" class="nav-item">
                <span class="icon">📦</span>
                <span>Products</span>
            </a>
            <a href="categories.php" class="nav-item active">
                <span class="icon">📁</span>
                <span>Categories</span>
            </a>
            <a href="orders.php" class="nav-item">
                <span class="icon">🛒</span>
                <span>Orders</span>
            </a>
            <a href="users.php" class="nav-item">
                <span class="icon">👥</span>
                <span>Users</span>
            </a>
            <a href="reports.php" class="nav-item">
                <span class="icon">📈</span>
                <span>Reports</span>
            </a>
            <a href="settings.php" class="nav-item">
                <span class="icon">⚙️</span>
                <span>Settings</span>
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
                <h1>📁 Category Management</h1>
                <p class="subtitle">Organize your products with categories</p>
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

        <!-- Content -->
        <div class="admin-content">
            <?php if ($message): ?>
                <div class="alert alert-success">✓ <?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">✗ <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="categories-grid">
                <!-- Add Category Form -->
                <div class="category-form-card">
                    <h2 class="category-form-title">
                        <span>➕</span>
                        Add New Category
                    </h2>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="form-group">
                            <label class="form-label" for="name">
                                Category Name <span class="required">*</span>
                            </label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   class="form-input" 
                                   required 
                                   placeholder="e.g., Electronics">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="description">
                                Description
                            </label>
                            <textarea id="description" 
                                      name="description" 
                                      class="form-textarea" 
                                      rows="4" 
                                      placeholder="Category description (optional)"></textarea>
                        </div>
                        
                        <button type="submit" class="btn-form btn-form-primary" style="width: 100%; margin-top: 20px;">
                            <span>✓</span> Add Category
                        </button>
                    </form>
                </div>
                
                <!-- Categories List -->
                <div class="categories-list-card">
                    <h2 class="list-header">
                        <span>📋</span>
                        All Categories (<?php echo count($categories); ?>)
                    </h2>
                    
                    <?php if (empty($categories)): ?>
                        <div class="empty-state-products">
                            <div class="empty-icon">📁</div>
                            <h3>No Categories Found</h3>
                            <p>Create your first category to organize products</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($categories as $category): ?>
                            <div class="category-item">
                                <div class="category-info">
                                    <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                                    <?php if (!empty($category['description'])): ?>
                                        <p><?php echo htmlspecialchars($category['description']); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="category-meta">
                                    <span class="product-count-badge">
                                        <?php echo $category['product_count']; ?> products
                                    </span>
                                    <div class="category-actions">
                                        <button class="btn-action btn-edit" onclick="editCategory(<?php echo $category['id']; ?>, '<?php echo htmlspecialchars($category['name'] ?? '', ENT_QUOTES); ?>', '<?php echo htmlspecialchars($category['description'] ?? '', ENT_QUOTES); ?>')">
                                            ✏️ Edit
                                        </button>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this category?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                                            <button type="submit" class="btn-action btn-delete">
                                                🗑️ Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <!-- Edit Category Modal -->
    <div id="editModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Category</h2>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" id="edit_id" name="id">
                
                <div class="form-group">
                    <label class="form-label" for="edit_name">Category Name *</label>
                    <input type="text" id="edit_name" name="name" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="edit_description">Description</label>
                    <textarea id="edit_description" name="description" class="form-textarea" rows="4"></textarea>
                </div>
                
                <div style="display: flex; gap: 15px; margin-top: 30px;">
                    <button type="submit" class="btn-form-primary" style="flex: 1;">Update Category</button>
                    <button type="button" class="btn btn-secondary" style="flex: 1;" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../../assets/js/script.js"></script>
    <script>
        function editCategory(id, name, description) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_description').value = description;
            document.getElementById('editModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>

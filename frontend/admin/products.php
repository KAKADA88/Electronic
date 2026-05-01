<?php
session_start();
require_once '../../backend/products.php';
require_once __DIR__ . '/../../backend/auth.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$products_data = getProducts();
$products = $products_data['products'] ?? [];
$total_products = count($products);
$in_stock = array_filter($products, function($p) { return ($p['stock'] ?? 0) > 0; });
$low_stock = array_filter($products, function($p) { return ($p['stock'] ?? 0) < 10 && ($p['stock'] ?? 0) > 0; });
$out_of_stock = array_filter($products, function($p) { return ($p['stock'] ?? 0) == 0; });

$pageTitle = 'Manage Products';
include 'includes/header.php';
?>

<!-- Stats Grid -->
<div class="row g-4 mb-5" data-aos="fade-up">
    <div class="col-md-3">
        <div class="stat-card-premium">
            <div class="stat-icon-box bg-soft-primary text-primary"><i class="fas fa-boxes"></i></div>
            <div class="fw-bold text-secondary small text-uppercase letter-spacing-1 mb-1">Total Products</div>
            <h2 class="fw-900 mb-0"><?php echo $total_products; ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-premium">
            <div class="stat-icon-box bg-soft-success text-success"><i class="fas fa-check-circle"></i></div>
            <div class="fw-bold text-secondary small text-uppercase letter-spacing-1 mb-1">In Stock</div>
            <h2 class="fw-900 mb-0"><?php echo count($in_stock); ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-premium">
            <div class="stat-icon-box bg-soft-warning text-warning"><i class="fas fa-exclamation-triangle"></i></div>
            <div class="fw-bold text-secondary small text-uppercase letter-spacing-1 mb-1">Low Stock</div>
            <h2 class="fw-900 mb-0"><?php echo count($low_stock); ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-premium">
            <div class="stat-icon-box bg-soft-danger text-danger"><i class="fas fa-times-circle"></i></div>
            <div class="fw-bold text-secondary small text-uppercase letter-spacing-1 mb-1">Out of Stock</div>
            <h2 class="fw-900 mb-0"><?php echo count($out_of_stock); ?></h2>
        </div>
    </div>
</div>

<!-- Actions & Filter -->
<div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-up">
    <div class="d-flex gap-3">
        <div class="input-group" style="width: 300px;">
            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-secondary"></i></span>
            <input type="text" class="form-control border-start-0" id="productSearch" placeholder="Search product name...">
        </div>
        <select class="form-select" id="stockFilter" style="width: 180px;">
            <option value="all">All Inventory</option>
            <option value="stock-in">In Stock</option>
            <option value="stock-low">Low Stock</option>
            <option value="stock-out">Out of Stock</option>
        </select>
    </div>
    <a href="add_product.php" class="btn btn-primary-premium">
        <i class="fas fa-plus me-2"></i> Add New Product
    </a>
</div>

<!-- Products Table -->
<div class="admin-card-premium" data-aos="fade-up">
    <div class="table-responsive">
        <table class="table premium-table mb-0">
            <thead>
                <tr>
                    <th>Product Details</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Category</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="productsTableBody">
                <?php foreach ($products as $product): 
                    $stock = $product['stock'] ?? 0;
                    $stockClass = $stock == 0 ? 'stock-out' : ($stock < 10 ? 'stock-low' : 'stock-in');
                    $stockBadgeClass = $stock == 0 ? 'bg-soft-danger text-danger' : ($stock < 10 ? 'bg-soft-warning text-warning' : 'bg-soft-success text-success');
                ?>
                    <tr class="product-row" data-stock="<?php echo $stockClass; ?>" data-name="<?php echo htmlspecialchars(strtolower($product['name'] ?? '')); ?>">
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="product-thumb shadow-sm" style="width: 60px; height: 60px; border-radius: 12px; overflow: hidden; background: #f8fafc; border: 1px solid #f1f5f9;">
                                    <?php if (!empty($product['image'])): ?>
                                        <img src="../../assets/images/uploads/<?php echo htmlspecialchars($product['image']); ?>" class="w-100 h-100 object-fit-cover">
                                    <?php else: ?>
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-light"><i class="fas fa-box fa-lg"></i></div>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <div class="fw-900 text-dark"><?php echo htmlspecialchars($product['name'] ?? 'Unnamed'); ?></div>
                                    <div class="extra-small text-secondary fw-bold">ID: #<?php echo $product['id']; ?></div>
                                </div>
                            </div>
                        </td>
                        <td><div class="fw-900 text-primary">$<?php echo number_format($product['price'] ?? 0, 2); ?></div></td>
                        <td>
                            <span class="badge-premium-admin <?php echo $stockBadgeClass; ?>">
                                <?php echo $stock; ?> in stock
                            </span>
                        </td>
                        <td><span class="text-secondary small fw-bold"><?php echo htmlspecialchars($product['category_name'] ?? 'General'); ?></span></td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn-action-admin bg-soft-primary text-primary" title="Edit Product">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="../../backend/delete_product.php?id=<?php echo $product['id']; ?>" 
                                   class="btn-action-admin bg-soft-danger text-danger" 
                                   title="Delete Product"
                                   onclick="return confirm('Permanently delete this product?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('productSearch');
        const stockFilter = document.getElementById('stockFilter');
        const rows = document.querySelectorAll('.product-row');

        function filterProducts() {
            const searchTerm = searchInput.value.toLowerCase();
            const stockValue = stockFilter.value;

            rows.forEach(row => {
                const name = row.dataset.name;
                const stock = row.dataset.stock;
                const matchesSearch = name.includes(searchTerm);
                const matchesStock = stockValue === 'all' || stock === stockValue;
                row.style.display = matchesSearch && matchesStock ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterProducts);
        stockFilter.addEventListener('change', filterProducts);
    });
</script>

<?php include 'includes/footer.php'; ?>

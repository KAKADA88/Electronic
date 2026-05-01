<?php
session_start();
require_once __DIR__ . '/../backend/auth.php';
require_once '../backend/config.php';
require_once '../backend/products.php';

// Get current user data if logged in
$user = null;
if (isLoggedIn()) {
    $user = getCurrentUserData();
}

// Get filters
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : null;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Get products with filters
$result = getProducts($category_id, $search, $page);
$products = $result['products'];
$categories = getCategories();

$pageTitle = 'Explore Products';
include 'includes/header.php';
?>

<style>
    /* Premium Store Page Redesign */
    .products-hero {
        background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.1), transparent),
                    var(--slate-900);
        padding: 120px 0;
        border-radius: 0 0 100px 100px;
        margin-bottom: 80px;
        position: relative;
        overflow: hidden;
    }

    .products-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url('../assets/images/grid.svg');
        opacity: 0.1;
    }

    .filter-card {
        background: white;
        border-radius: 40px;
        border: 1px solid rgba(0,0,0,0.03);
        box-shadow: 0 30px 60px rgba(0,0,0,0.04);
        position: sticky;
        top: 120px;
        padding: 40px;
    }

    .search-box-premium {
        background: #f8fafc;
        border-radius: 24px;
        padding: 8px;
        display: flex;
        gap: 10px;
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
    }

    .search-box-premium:focus-within {
        border-color: var(--primary);
        background: white;
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.05);
    }

    .category-link {
        display: flex;
        align-items: center;
        padding: 16px 24px;
        border-radius: 20px;
        color: var(--slate-700);
        text-decoration: none;
        font-weight: 700;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        margin-bottom: 8px;
        background: #fcfdfe;
        border: 1px solid transparent;
    }

    .category-link:hover, .category-link.active {
        background: var(--slate-900);
        color: white;
        transform: translateX(10px) scale(1.05);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .product-card-premium {
        background: white;
        border-radius: 45px;
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.2, 0.8, 0.2, 1);
        border: 1px solid rgba(0,0,0,0.03);
        height: 100%;
        padding: 15px;
    }

    .product-card-premium:hover {
        transform: translateY(-20px);
        box-shadow: 0 40px 80px rgba(0,0,0,0.08);
        border-color: var(--primary);
    }

    .img-wrapper {
        position: relative;
        height: 280px;
        overflow: hidden;
        border-radius: 35px;
        background: #f8fafc;
    }

    .img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 25px;
        transition: transform 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
    }

    .product-card-premium:hover .img-wrapper img {
        transform: scale(1.15) rotate(3deg);
    }

    .badge-premium {
        position: absolute;
        top: 20px;
        left: 20px;
        padding: 10px 20px;
        border-radius: 100px;
        font-weight: 800;
        font-size: 0.7rem;
        z-index: 10;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .product-details {
        padding: 25px 15px 15px;
    }

    .product-title {
        font-weight: 900;
        color: var(--slate-900);
        font-size: 1.25rem;
        margin-bottom: 10px;
        letter-spacing: -0.5px;
        line-height: 1.2;
    }

    .product-price-tag {
        font-size: 1.8rem;
        font-weight: 900;
        color: var(--primary);
        letter-spacing: -1px;
    }

    .btn-add-cart {
        width: 55px;
        height: 55px;
        border-radius: 20px;
        background: var(--slate-900);
        color: white;
        border: none;
        transition: all 0.4s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .product-card-premium:hover .btn-add-cart {
        background: var(--primary);
        transform: rotate(-10deg) scale(1.1);
    }
</style>

<!-- Products Hero Section -->
<section class="products-hero text-center text-white">
    <div class="container" data-aos="fade-up">
        <h1 class="display-4 fw-900 mb-3">Our Collection</h1>
        <p class="lead opacity-75">Discover the latest in premium electronics and technology.</p>
    </div>
</section>

<div class="container pb-5">
    <div class="row g-4">
        <!-- Sidebar Filters -->
        <div class="col-lg-3">
            <div class="filter-card p-4" data-aos="fade-right">
                <h5 class="fw-bold mb-4">Search Products</h5>
                <form action="products.php" method="GET" class="mb-5">
                    <div class="search-box-premium border">
                        <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search ?? ''); ?>">
                        <button type="submit" class="btn btn-primary-premium p-2">
                            <i class="fas fa-search px-2"></i>
                        </button>
                    </div>
                </form>

                <h5 class="fw-bold mb-4">Categories</h5>
                <div class="category-list">
                    <a href="products.php" class="category-link <?php echo !$category_id ? 'active' : ''; ?>">
                        <i class="fas fa-th-large"></i> All Products
                    </a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="products.php?category=<?php echo $cat['id']; ?>" 
                           class="category-link <?php echo $category_id == $cat['id'] ? 'active' : ''; ?>">
                            <i class="fas fa-chevron-right small"></i> <?php echo htmlspecialchars($cat['name']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <div class="mt-5 p-4 bg-light rounded-4">
                    <h6 class="fw-bold mb-3">Need Help?</h6>
                    <p class="small text-secondary mb-3">Contact our support team for assistance with your purchase.</p>
                    <a href="#" class="btn btn-dark w-100 rounded-3 py-2 fw-bold small">Contact Support</a>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-5 reveal-up">
                <div>
                    <h4 class="fw-900 mb-0 fs-2">
                        <?php if ($search): ?>
                            Results for "<?php echo htmlspecialchars($search); ?>"
                        <?php elseif ($category_id): ?>
                            <?php echo htmlspecialchars($categories[array_search($category_id, array_column($categories, 'id'))]['name'] ?? 'Products'); ?>
                        <?php else: ?>
                            All Collections
                        <?php endif; ?>
                    </h4>
                    <p class="text-secondary small fw-bold mt-1 text-uppercase letter-spacing-1"><?php echo count($products); ?> Products Available</p>
                </div>
            </div>

            <?php if (empty($products)): ?>
                <div class="text-center py-5 reveal-up">
                    <div class="mb-4">
                        <i class="fas fa-search fa-4x text-light"></i>
                    </div>
                    <h3 class="fw-bold">No products found</h3>
                    <p class="text-secondary">Try adjusting your filters or search terms.</p>
                    <a href="products.php" class="btn btn-primary-premium mt-3">Reset All Filters</a>
                </div>
            <?php else: ?>
                <div class="row g-5">
                    <?php foreach ($products as $index => $product): ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="product-card-premium reveal-up" style="animation-delay: <?php echo $index * 0.1; ?>s">
                                <div class="img-wrapper">
                                    <?php if ($product['stock'] <= LOW_STOCK_THRESHOLD && $product['stock'] > 0): ?>
                                        <span class="badge-premium bg-warning text-dark">Limited</span>
                                    <?php elseif ($product['stock'] == 0): ?>
                                        <span class="badge-premium bg-danger text-white">Sold Out</span>
                                    <?php endif; ?>
                                    
                                    <a href="product.php?id=<?php echo $product['id']; ?>">
                                        <?php if ($product['image']): ?>
                                            <img src="../assets/images/uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                                                 alt="<?php echo htmlspecialchars($product['name']); ?>">
                                        <?php else: ?>
                                            <img src="../assets/images/placeholder.jpg" alt="No image">
                                        <?php endif; ?>
                                    </a>
                                </div>
                                <div class="product-details">
                                    <a href="product.php?id=<?php echo $product['id']; ?>" class="product-title text-decoration-none">
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </a>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="product-price-tag">
                                            $<?php echo number_format($product['price'], 2); ?>
                                        </div>
                                        <?php if ($product['stock'] > 0): ?>
                                            <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn-add-cart">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($result['total_pages'] > 1): ?>
                    <nav class="mt-5" data-aos="fade-up">
                        <ul class="pagination pagination-premium justify-content-center">
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link shadow-sm" href="?page=<?php echo $page - 1; ?><?php echo $category_id ? "&category=$category_id" : ''; ?><?php echo $search ? "&search=" . urlencode($search) : ''; ?>">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $result['total_pages']; $i++): ?>
                                <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                                    <a class="page-link shadow-sm" href="?page=<?php echo $i; ?><?php echo $category_id ? "&category=$category_id" : ''; ?><?php echo $search ? "&search=" . urlencode($search) : ''; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            
                            <?php if ($page < $result['total_pages']): ?>
                                <li class="page-item">
                                    <a class="page-link shadow-sm" href="?page=<?php echo $page + 1; ?><?php echo $category_id ? "&category=$category_id" : ''; ?><?php echo $search ? "&search=" . urlencode($search) : ''; ?>">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

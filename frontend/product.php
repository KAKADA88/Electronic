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

// Get product ID
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get product details
$product = getProduct($product_id);

if (!$product) {
    header('Location: products.php');
    exit;
}

// Get related products
$related = [];
if ($product['category_id']) {
    $result = getProducts($product['category_id'], null, 1, 4);
    $related = array_filter($result['products'], function($p) use ($product_id) {
        return $p['id'] != $product_id;
    });
    $related = array_slice($related, 0, 4);
}

$pageTitle = $product['name'];
include 'includes/header.php';
?>

<style>
    /* Premium Product Page Redesign */
    .product-detail-container {
        padding-top: 80px;
        padding-bottom: 120px;
        background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.03), transparent);
    }

    .breadcrumb-premium {
        background: transparent;
        padding: 0;
        margin-bottom: 50px;
    }

    .breadcrumb-item a {
        color: #94a3b8;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .breadcrumb-item.active {
        color: var(--primary);
        font-weight: 800;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .product-gallery-wrapper {
        position: sticky;
        top: 120px;
    }

    .product-gallery-card {
        background: white;
        border-radius: 50px;
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.03);
        box-shadow: 0 40px 80px rgba(0,0,0,0.06);
        transition: transform 0.5s cubic-bezier(0.2, 0.8, 0.2, 1);
    }

    .product-gallery-card:hover {
        transform: scale(1.02);
    }

    .main-product-img {
        width: 100%;
        height: auto;
        min-height: 500px;
        object-fit: contain;
        padding: 40px;
        background: #fcfdfe;
    }

    .product-info-premium {
        padding-left: 20px;
    }

    .product-badge-detail {
        display: inline-block;
        padding: 10px 24px;
        border-radius: 100px;
        background: var(--gradient-primary);
        color: white;
        font-weight: 800;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 25px;
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
    }

    .product-main-title {
        font-size: 4rem;
        font-weight: 900;
        color: var(--slate-900);
        letter-spacing: -3px;
        line-height: 1;
        margin-bottom: 30px;
    }

    .price-card-premium {
        background: white;
        border-radius: 40px;
        padding: 40px;
        margin-bottom: 40px;
        border: 1px solid rgba(0,0,0,0.04);
        box-shadow: 0 20px 40px rgba(0,0,0,0.03);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .price-amount {
        font-size: 3.5rem;
        font-weight: 900;
        color: var(--slate-900);
        letter-spacing: -2px;
    }

    .price-currency {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--primary);
        margin-right: 5px;
    }

    .stock-indicator {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 35px;
        padding: 12px 20px;
        background: rgba(16, 185, 129, 0.05);
        border-radius: 100px;
        width: fit-content;
    }

    .stock-indicator.out {
        background: rgba(239, 68, 68, 0.05);
    }

    .dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        position: relative;
    }

    .dot::after {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        border: 2px solid currentColor;
        animation: pulse-dot 2s infinite;
    }

    @keyframes pulse-dot {
        0% { transform: scale(1); opacity: 1; }
        100% { transform: scale(2.5); opacity: 0; }
    }

    .qty-selector-premium {
        display: flex;
        align-items: center;
        background: #f8fafc;
        border-radius: 24px;
        padding: 8px;
        border: 1px solid #f1f5f9;
    }

    .qty-btn-premium {
        width: 50px;
        height: 50px;
        border-radius: 18px;
        border: none;
        background: white;
        color: var(--slate-900);
        font-weight: 800;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    .qty-btn-premium:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-2px);
    }

    .btn-buy-now {
        padding: 24px 50px;
        border-radius: 30px;
        font-weight: 900;
        font-size: 1.2rem;
        background: var(--slate-900);
        color: white;
        border: none;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2);
    }

    .btn-buy-now:hover {
        background: var(--primary);
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 30px 60px rgba(99, 102, 241, 0.3);
        color: white;
    }

    .feature-box {
        padding: 30px;
        background: white;
        border-radius: 35px;
        border: 1px solid rgba(0,0,0,0.03);
        text-align: center;
        transition: all 0.3s ease;
    }

    .feature-box:hover {
        transform: translateY(-10px);
        border-color: var(--primary);
        box-shadow: 0 20px 40px rgba(0,0,0,0.04);
    }

    .feature-icon-wrapper {
        width: 60px;
        height: 60px;
        background: #f8fafc;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-size: 1.5rem;
        margin: 0 auto 20px;
    }

    .related-card {
        background: white;
        border-radius: 40px;
        padding: 20px;
        border: 1px solid rgba(0,0,0,0.03);
        transition: all 0.4s ease;
    }

    .related-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 30px 60px rgba(0,0,0,0.06);
    }

    .related-img {
        border-radius: 30px;
        height: 220px;
        object-fit: cover;
        margin-bottom: 20px;
    }
</style>

<div class="container product-detail-container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="breadcrumb-premium" data-aos="fade-down">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="products.php">Store</a></li>
            <?php if ($product['category_name']): ?>
                <li class="breadcrumb-item"><a href="products.php?category=<?php echo $product['category_id']; ?>"><?php echo htmlspecialchars($product['category_name']); ?></a></li>
            <?php endif; ?>
            <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($product['name']); ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Product Gallery -->
        <div class="col-lg-6">
            <div class="product-gallery-wrapper">
                <div class="product-gallery-card reveal-up">
                    <?php if ($product['image']): ?>
                        <img src="../assets/images/uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             class="main-product-img">
                    <?php else: ?>
                        <img src="../assets/images/placeholder.jpg" class="main-product-img" alt="Placeholder">
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-lg-6">
            <div class="product-info-premium reveal-up" style="animation-delay: 0.2s;">
                <?php if ($product['category_name']): ?>
                    <span class="product-badge-detail"><?php echo htmlspecialchars($product['category_name']); ?></span>
                <?php endif; ?>

                <h1 class="product-main-title"><?php echo htmlspecialchars($product['name']); ?></h1>

                <div class="stock-indicator <?php echo $product['stock'] > 0 ? '' : 'out'; ?>">
                    <?php if ($product['stock'] > 0): ?>
                        <div class="dot" style="color: #10b981; background: #10b981;"></div>
                        <span class="text-success small fw-bold">In Stock & Ready to Ship</span>
                    <?php else: ?>
                        <div class="dot" style="color: #ef4444; background: #ef4444;"></div>
                        <span class="text-danger small fw-bold">Currently Sold Out</span>
                    <?php endif; ?>
                </div>

                <div class="price-card-premium">
                    <div class="price-main">
                        <span class="price-currency">$</span>
                        <span class="price-amount"><?php echo number_format($product['price'], 2); ?></span>
                    </div>
                    <?php if ($product['compare_price'] && $product['compare_price'] > $product['price']): ?>
                        <div class="badge bg-rose-500 rounded-pill px-3 py-2 text-white fw-bold">
                            Save $<?php echo number_format($product['compare_price'] - $product['price'], 2); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="description-section mb-5">
                    <h5 class="fw-bold mb-3 text-dark text-uppercase letter-spacing-1 small">The Details</h5>
                    <p class="text-secondary fw-500 lh-lg fs-5">
                        <?php echo nl2br(htmlspecialchars($product['description'] ?? 'Experience the perfect blend of innovation and design. This premium electronic product offers unmatched performance for tech enthusiasts.')); ?>
                    </p>
                </div>

                <?php if ($product['stock'] > 0): ?>
                    <div class="actions-section">
                        <label class="fw-bold small text-secondary text-uppercase mb-3 d-block letter-spacing-1">Quantity</label>
                        <div class="d-flex align-items-center gap-4 flex-wrap">
                            <div class="qty-selector-premium shadow-sm">
                                <button class="qty-btn-premium" onclick="changeQty(-1)"><i class="fas fa-minus small"></i></button>
                                <input type="number" id="quantity" class="qty-input-premium border-0 bg-transparent text-center fw-900 fs-5" style="width: 70px;" value="1" min="1" max="<?php echo $product['stock']; ?>" readonly>
                                <button class="qty-btn-premium" onclick="changeQty(1, <?php echo $product['stock']; ?>)"><i class="fas fa-plus small"></i></button>
                            </div>
                            
                            <button onclick="addToCart(<?php echo $product['id']; ?>, getQuantity())" class="btn-buy-now">
                                <i class="fas fa-shopping-bag"></i> 
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-soft-danger rounded-5 p-4 d-flex align-items-center gap-4 border-0 shadow-sm">
                        <div class="fs-1">🔔</div>
                        <div>
                            <h6 class="fw-bold mb-1 text-danger">Sold Out</h6>
                            <p class="small mb-0 text-secondary fw-bold">We'll notify you when it's back.</p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Features Row -->
                <div class="row g-4 mt-5 pt-4">
                    <div class="col-md-4">
                        <div class="feature-box">
                            <div class="feature-icon-wrapper"><i class="fas fa-bolt"></i></div>
                            <h6>Express</h6>
                            <p>Fast Delivery</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-box">
                            <div class="feature-icon-wrapper"><i class="fas fa-shield-halved"></i></div>
                            <h6>Secure</h6>
                            <p>2 Year Warranty</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-box">
                            <div class="feature-icon-wrapper"><i class="fas fa-leaf"></i></div>
                            <h6>Eco</h6>
                            <p>Green Packaging</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($related)): ?>
        <div class="mt-5 pt-5 border-top">
            <div class="d-flex justify-content-between align-items-center mb-5" data-aos="fade-up">
                <h2 class="fw-900 mb-0">Related Products</h2>
                <a href="products.php" class="btn btn-outline-dark rounded-4 px-4 fw-bold small">View All</a>
            </div>
            
            <div class="row g-4">
                <?php foreach ($related as $relProduct): ?>
                    <div class="col-md-3" data-aos="fade-up">
                        <div class="product-card-premium h-100 bg-white border rounded-4 overflow-hidden">
                            <div class="img-wrapper position-relative" style="height: 250px;">
                                <a href="product.php?id=<?php echo $relProduct['id']; ?>">
                                    <?php if ($relProduct['image']): ?>
                                        <img src="../assets/images/uploads/<?php echo htmlspecialchars($relProduct['image']); ?>" class="w-100 h-100 object-fit-cover">
                                    <?php else: ?>
                                        <img src="../assets/images/placeholder.jpg" class="w-100 h-100 object-fit-cover">
                                    <?php endif; ?>
                                </a>
                            </div>
                            <div class="p-4">
                                <h6 class="fw-bold mb-2">
                                    <a href="product.php?id=<?php echo $relProduct['id']; ?>" class="text-decoration-none text-dark">
                                        <?php echo htmlspecialchars($relProduct['name']); ?>
                                    </a>
                                </h6>
                                <div class="fw-900 text-primary">$<?php echo number_format($relProduct['price'], 2); ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    function getQuantity() {
        return parseInt(document.getElementById('quantity').value) || 1;
    }

    function changeQty(amount, max = 99) {
        const input = document.getElementById('quantity');
        let current = parseInt(input.value) || 1;
        let newValue = current + amount;
        
        if (newValue >= 1 && newValue <= max) {
            input.value = newValue;
        }
    }
</script>

<?php include 'includes/footer.php'; ?>

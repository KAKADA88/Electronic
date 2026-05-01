<?php
session_start();
require_once __DIR__ . '/../backend/auth.php';
require_once '../backend/config.php';
require_once '../backend/products.php';

// Get user data if logged in
$user = isLoggedIn() ? getCurrentUserData() : null;

// Get featured products (latest 8 products)
$featured = getProducts(null, null, 1, 8);
$products = $featured['products'];
$categories = getCategories();

$pageTitle = "Home";
include 'includes/header.php';
?>

<style>
    /* Page Specific Premium Styles */
    .hero {
        position: relative;
        min-height: 90vh;
        background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.15), transparent),
                    radial-gradient(circle at bottom left, rgba(236, 72, 153, 0.1), transparent),
                    #0f172a;
        overflow: hidden;
        border-radius: 0 0 80px 80px;
    }

    .hero::before {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        background: url('../assets/images/grid.svg');
        opacity: 0.2;
        pointer-events: none;
    }

    .hero-content {
        position: relative;
        z-index: 10;
        backdrop-filter: blur(5px);
        padding: 60px;
        border-radius: 40px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .category-card {
        background: white;
        padding: 40px 30px;
        border-radius: 30px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid rgba(0,0,0,0.05);
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    }

    .category-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 20px 40px rgba(99, 102, 241, 0.12);
        border-color: var(--primary);
    }

    .category-icon {
        width: 80px;
        height: 80px;
        background: var(--gray-50);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 24px;
        margin: 0 auto 25px;
        transition: all 0.3s ease;
    }

    .category-card:hover .category-icon {
        background: var(--gradient-primary);
        color: white;
        transform: rotate(10deg);
    }

    .product-card {
        background: white;
        border-radius: 30px;
        border: 1px solid rgba(0,0,0,0.05);
        transition: all 0.4s ease;
        overflow: hidden;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 30px 60px rgba(0,0,0,0.08);
    }

    .product-image {
        height: 300px;
        overflow: hidden;
        position: relative;
        background: #f8fafc;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 20px;
        transition: transform 0.6s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.1);
    }

    .product-overlay {
        position: absolute;
        inset: 0;
        background: rgba(99, 102, 241, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: all 0.3s ease;
        backdrop-filter: blur(4px);
    }

    .product-card:hover .product-overlay {
        opacity: 1;
    }

    .feature-card {
        background: white;
        padding: 40px;
        border-radius: 30px;
        border: 1px solid rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    .feature-card:hover {
        background: var(--gray-900);
        color: white;
        transform: translateY(-5px);
    }

    .feature-card:hover p {
        color: rgba(255, 255, 255, 0.7) !important;
    }

    .section-title-premium {
        position: relative;
        display: inline-block;
        padding-bottom: 15px;
    }

    .section-title-premium::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 4px;
        background: var(--gradient-primary);
        border-radius: 10px;
    }

    .text-center .section-title-premium::after {
        left: 50%;
        transform: translateX(-50%);
    }

    .newsletter-section {
        background: var(--gradient-primary);
        border-radius: 50px;
        padding: 80px 40px;
        margin: 100px 20px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .newsletter-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }
</style>

<!-- Hero Section -->
<section class="hero d-flex align-items-center" data-aos="fade-in">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7" data-aos="fade-right" data-aos-delay="200">
                <div class="hero-content text-start">
                    <span class="badge bg-primary px-3 py-2 rounded-pill mb-4 text-uppercase fw-bold letter-spacing-1">Limited Edition Drop</span>
                    <h2 class="display-1 fw-900 text-white mb-4">The Future of <br><span class="text-primary">Innovation</span></h2>
                    <p class="lead text-white-50 mb-5 fs-4" style="max-width: 600px;">Elevate your digital experience with our curated selection of high-performance gadgets and premium electronics.</p>
                    <div class="d-flex flex-wrap gap-4">
                        <a href="products.php" class="btn btn-primary-premium btn-lg px-5 py-3 fs-5">
                            <i class="fas fa-shopping-bag me-2"></i>Explore Store
                        </a>
                        <a href="#featured" class="btn btn-outline-light btn-lg px-5 py-3 fs-5 rounded-4 fw-bold">
                            View Deals
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block" data-aos="fade-left" data-aos-delay="400">
                 <div class="hero-image-wrapper position-relative">
                     <img src="https://illustrations.popsy.co/white/abstract-art-6.svg" alt="Tech" class="img-fluid floating-animation">
                 </div>
             </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section py-5 my-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5" data-aos="fade-up">
            <div>
                <h2 class="display-5 fw-800 mb-0 section-title-premium">Top Categories</h2>
                <p class="text-secondary fs-5 mt-3">Curated collections for every tech enthusiast</p>
            </div>
            <a href="products.php" class="btn btn-link text-primary fw-bold text-decoration-none fs-5 d-none d-sm-block">
                See All Collections <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
        
        <div class="row g-4">
            <?php 
                $cat_icons = [
                    'Laptops' => '💻',
                    'Smartphones' => '📱',
                    'Audio' => '🎧',
                    'Gaming' => '🎮',
                    'Cameras' => '📷',
                    'Wearables' => '⌚'
                ];
            ?>
            <?php foreach (array_slice($categories, 0, 4) as $index => $category): ?>
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                    <a href="products.php?category=<?php echo $category['id']; ?>" class="category-card text-decoration-none h-100 d-block">
                        <div class="category-icon fs-1">
                            <?php echo $cat_icons[$category['name']] ?? '📦'; ?>
                        </div>
                        <h3 class="h4 fw-800 text-dark mb-2"><?php echo htmlspecialchars($category['name']); ?></h3>
                        <p class="text-secondary mb-0 small"><?php echo htmlspecialchars($category['description'] ?? 'Premium selection'); ?></p>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section id="featured" class="featured-section py-5 bg-white rounded-5 shadow-sm mx-3">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-5 fw-900 section-title-premium">Featured Arrivals</h2>
            <p class="text-secondary fs-5 mt-3">Handpicked electronics with cutting-edge technology</p>
        </div>
        
        <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <div class="fs-1 mb-3">🛍️</div>
                <p class="fs-4 text-secondary">New collection arriving soon.</p>
                <a href="products.php" class="btn btn-primary-premium mt-3">Browse Catalog</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($products as $index => $product): ?>
                    <div class="col-sm-6 col-lg-4 col-xl-3" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                        <div class="product-card h-100">
                            <div class="product-image position-relative">
                                <?php if ($product['image']): ?>
                                    <img src="../assets/images/uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                                         class="img-fluid" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php else: ?>
                                    <img src="../assets/images/placeholder.jpg" class="img-fluid" alt="No image">
                                <?php endif; ?>
                                
                                <?php if ($product['stock'] <= LOW_STOCK_THRESHOLD && $product['stock'] > 0): ?>
                                    <span class="badge bg-warning position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill shadow-sm text-dark fw-bold">Limited</span>
                                <?php elseif ($product['stock'] == 0): ?>
                                    <span class="badge bg-danger position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill shadow-sm fw-bold">Out of Stock</span>
                                <?php endif; ?>
                                
                                <div class="product-overlay">
                                    <div class="d-flex gap-2">
                                        <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn btn-white rounded-circle shadow p-3" <?php echo $product['stock'] == 0 ? 'disabled' : ''; ?>>
                                            <i class="fas fa-cart-plus text-primary fs-5"></i>
                                        </button>
                                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-white rounded-circle shadow p-3">
                                            <i class="fas fa-eye text-primary fs-5"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="product-info p-4">
                                <p class="text-primary fw-800 small text-uppercase mb-1"><?php echo htmlspecialchars($product['category_name'] ?? 'Gadget'); ?></p>
                                <h3 class="h5 fw-800 mb-3">
                                    <a href="product.php?id=<?php echo $product['id']; ?>" class="text-dark text-decoration-none hover-primary">
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </a>
                                </h3>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="fs-4 fw-900 text-dark">$<?php echo number_format($product['price'], 2); ?></div>
                                    <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn btn-primary-premium btn-sm rounded-3 px-3" <?php echo $product['stock'] == 0 ? 'disabled' : ''; ?>>
                                        Add
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Trust Section -->
<section class="trust-section py-5 my-5">
    <div class="container text-center">
        <h4 class="text-secondary text-uppercase fw-bold letter-spacing-1 mb-5" data-aos="fade-up">Trusted by industry leaders</h4>
        <div class="row align-items-center justify-content-center g-5 opacity-50" data-aos="fade-up" data-aos-delay="200">
            <div class="col-4 col-md-2"><i class="fab fa-apple fa-3x"></i></div>
            <div class="col-4 col-md-2"><i class="fab fa-google fa-3x"></i></div>
            <div class="col-4 col-md-2"><i class="fab fa-amazon fa-3x"></i></div>
            <div class="col-4 col-md-2"><i class="fab fa-microsoft fa-3x"></i></div>
            <div class="col-4 col-md-2"><i class="fab fa-sony fa-3x"></i></div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section py-5 my-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="0">
                <div class="feature-card h-100">
                    <div class="fs-1 mb-3">🚀</div>
                    <h4 class="fw-800">Priority Shipping</h4>
                    <p class="text-secondary mb-0">Fast, insured delivery to your doorstep worldwide.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
                <div class="feature-card h-100">
                    <div class="fs-1 mb-3">🛡️</div>
                    <h4 class="fw-800">Elite Security</h4>
                    <p class="text-secondary mb-0">Advanced encryption for all your transactions.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
                <div class="feature-card h-100">
                    <div class="fs-1 mb-3">💎</div>
                    <h4 class="fw-800">Premium Quality</h4>
                    <p class="text-secondary mb-0">Every product is tested for peak performance.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
                <div class="feature-card h-100">
                    <div class="fs-1 mb-3">⚡</div>
                    <h4 class="fw-800">Instant Support</h4>
                    <p class="text-secondary mb-0">24/7 concierge service for our valued customers.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section container" data-aos="fade-up">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <h2 class="display-5 fw-900 mb-3">Join the Tech Elite</h2>
            <p class="fs-5 opacity-75 mb-0">Subscribe to get early access to drops, exclusive discounts, and tech news.</p>
        </div>
        <div class="col-lg-6">
            <form class="d-flex gap-2">
                <input type="email" class="form-control form-control-lg rounded-4 border-0 px-4" placeholder="Enter your email address">
                <button type="submit" class="btn btn-dark btn-lg px-4 rounded-4 fw-bold">Subscribe</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

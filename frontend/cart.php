<?php
session_start();
require_once __DIR__ . '/../backend/auth.php';
require_once '../backend/config.php';
require_once '../backend/cart.php';

// Require login
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Get current user data
$user = getCurrentUserData();

// Get cart items
$cart_items = getCartItems(getCurrentUser());
$total = getCartTotal(getCurrentUser());
$itemCount = array_sum(array_column($cart_items, 'quantity'));

$pageTitle = 'Shopping Cart';
include 'includes/header.php';
?>

<style>
    .cart-container {
        padding-top: 60px;
        padding-bottom: 100px;
    }

    .cart-card {
        background: white;
        border-radius: 30px;
        border: 1px solid rgba(0,0,0,0.05);
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0,0,0,0.03);
    }

    .cart-item-row {
        padding: 25px;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.3s ease;
    }

    .cart-item-row:last-child {
        border-bottom: none;
    }

    .cart-item-row:hover {
        background: #fcfdfe;
    }

    .cart-img-wrapper {
        width: 120px;
        height: 120px;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
    }

    .cart-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .item-info h5 {
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .item-info .category {
        font-size: 0.75rem;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .qty-control-cart {
        display: flex;
        align-items: center;
        background: #f8fafc;
        border-radius: 12px;
        padding: 4px;
        width: fit-content;
    }

    .qty-btn-cart {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: none;
        background: white;
        color: #1e293b;
        font-weight: 700;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        transition: all 0.2s ease;
    }

    .qty-btn-cart:hover:not(:disabled) {
        background: var(--primary);
        color: white;
    }

    .qty-btn-cart:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .qty-input-cart {
        width: 45px;
        text-align: center;
        border: none;
        background: transparent;
        font-weight: 800;
        font-size: 0.95rem;
    }

    .btn-remove-item {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ef4444;
        background: #fef2f2;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-remove-item:hover {
        background: #ef4444;
        color: white;
        transform: scale(1.1);
    }

    .summary-card-premium {
        background: white;
        border-radius: 30px;
        border: 1px solid rgba(0,0,0,0.05);
        padding: 35px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.05);
        position: sticky;
        top: 120px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        font-weight: 700;
        color: #64748b;
    }

    .summary-row.total {
        color: #1e293b;
        font-size: 1.5rem;
        font-weight: 900;
        margin-top: 25px;
        padding-top: 25px;
        border-top: 2px dashed #f1f5f9;
    }

    .btn-checkout-premium {
        width: 100%;
        padding: 18px;
        border-radius: 18px;
        font-weight: 800;
        font-size: 1.1rem;
        background: var(--gradient-primary);
        color: white;
        border: none;
        box-shadow: 0 15px 35px rgba(99, 102, 241, 0.25);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }

    .btn-checkout-premium:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 45px rgba(99, 102, 241, 0.35);
        color: white;
    }

    .empty-cart-premium {
        text-align: center;
        padding: 100px 0;
    }

    .empty-cart-icon-wrapper {
        width: 120px;
        height: 120px;
        background: #f8fafc;
        border-radius: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        font-size: 3rem;
        color: #cbd5e1;
    }
</style>

<div class="container cart-container">
    <div class="d-flex justify-content-between align-items-center mb-5" data-aos="fade-down">
        <div>
            <h1 class="fw-900 mb-2">Shopping Cart</h1>
            <p class="text-secondary fw-bold">Manage your items and proceed to checkout</p>
        </div>
        <a href="products.php" class="btn btn-light rounded-pill px-4 fw-bold">
            <i class="fas fa-arrow-left me-2"></i> Back to Store
        </a>
    </div>

    <?php if (empty($cart_items)): ?>
        <div class="empty-cart-premium" data-aos="zoom-in">
            <div class="empty-cart-icon-wrapper shadow-sm">
                <i class="fas fa-shopping-basket"></i>
            </div>
            <h2 class="fw-900 mb-3">Your cart is empty</h2>
            <p class="text-secondary mb-5 fw-bold">Looks like you haven't added any premium gadgets yet.</p>
            <a href="products.php" class="btn btn-primary-premium">
                Start Shopping Now
            </a>
        </div>
    <?php else: ?>
        <div class="row g-5">
            <!-- Cart Items List -->
            <div class="col-lg-8">
                <div class="cart-card" data-aos="fade-right">
                    <div class="p-4 bg-light border-bottom">
                        <div class="row align-items-center">
                            <div class="col-6"><span class="fw-800 text-uppercase small letter-spacing-1 text-secondary">Product Details</span></div>
                            <div class="col-3 text-center"><span class="fw-800 text-uppercase small letter-spacing-1 text-secondary">Quantity</span></div>
                            <div class="col-3 text-end"><span class="fw-800 text-uppercase small letter-spacing-1 text-secondary">Subtotal</span></div>
                        </div>
                    </div>

                    <div class="cart-items-list">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item-row" id="cart-item-<?php echo $item['id']; ?>">
                                <div class="row align-items-center">
                                    <!-- Product Info -->
                                    <div class="col-6">
                                        <div class="d-flex align-items-center gap-4">
                                            <div class="cart-img-wrapper shadow-sm">
                                                <?php if ($item['image']): ?>
                                                    <img src="../assets/images/uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                                <?php else: ?>
                                                    <img src="../assets/images/placeholder.jpg" alt="Placeholder">
                                                <?php endif; ?>
                                            </div>
                                            <div class="item-info">
                                                <span class="category"><?php echo htmlspecialchars($item['category_name'] ?? 'Gadget'); ?></span>
                                                <h5><?php echo htmlspecialchars($item['name']); ?></h5>
                                                <div class="fw-bold text-primary small">$<?php echo number_format($item['price'], 2); ?></div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Quantity Control -->
                                    <div class="col-3">
                                        <div class="d-flex flex-column align-items-center gap-2">
                                            <div class="qty-control-cart border">
                                                <button class="qty-btn-cart" onclick="updateCartItem(<?php echo $item['id']; ?>, <?php echo $item['quantity'] - 1; ?>)" <?php echo $item['quantity'] <= 1 ? 'disabled' : ''; ?>>
                                                    <i class="fas fa-minus small"></i>
                                                </button>
                                                <input type="number" class="qty-input-cart" value="<?php echo $item['quantity']; ?>" readonly>
                                                <button class="qty-btn-cart" onclick="updateCartItem(<?php echo $item['id']; ?>, <?php echo $item['quantity'] + 1; ?>)" <?php echo $item['quantity'] >= ($item['stock'] ?? 99) ? 'disabled' : ''; ?>>
                                                    <i class="fas fa-plus small"></i>
                                                </button>
                                            </div>
                                            <?php if (($item['stock'] ?? 0) <= 5): ?>
                                                <span class="text-danger extra-small fw-bold">Only <?php echo $item['stock'] ?? 0; ?> left!</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <!-- Subtotal & Actions -->
                                    <div class="col-3">
                                        <div class="d-flex align-items-center justify-content-end gap-4">
                                            <div class="text-end">
                                                <div class="fw-900 text-dark fs-5">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                                            </div>
                                            <button class="btn-remove-item" onclick="removeFromCart(<?php echo $item['id']; ?>)">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mt-4 p-4 rounded-4 bg-soft-primary d-flex align-items-center gap-3 border-0" data-aos="fade-up">
                    <i class="fas fa-truck-fast text-primary fa-lg"></i>
                    <p class="mb-0 fw-bold small text-primary">Your order qualifies for <span class="text-decoration-underline">FREE Express Delivery</span></p>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="summary-card-premium" data-aos="fade-left">
                    <h4 class="fw-900 mb-4">Order Summary</h4>
                    
                    <div class="summary-row">
                        <span>Subtotal (<?php echo $itemCount; ?> items)</span>
                        <span>$<?php echo number_format($total, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Estimated Shipping</span>
                        <span class="text-success fw-bold">FREE</span>
                    </div>
                    <div class="summary-row">
                        <span>Tax (Estimated)</span>
                        <span>$<?php echo number_format($total * 0.05, 2); ?></span>
                    </div>

                    <div class="summary-row total">
                        <span>Total</span>
                        <span class="text-primary">$<?php echo number_format($total * 1.05, 2); ?></span>
                    </div>

                    <div class="mt-5">
                        <a href="checkout.php" class="btn-checkout-premium">
                            <i class="fas fa-lock"></i> Proceed to Checkout
                        </a>
                        <p class="text-center mt-3 text-secondary small fw-bold">
                            <i class="fas fa-shield-halved me-2"></i> Secure SSL Encrypted Checkout
                        </p>
                    </div>

                    <div class="payment-icons d-flex justify-content-center gap-3 mt-4 opacity-50">
                        <i class="fab fa-cc-visa fa-2x"></i>
                        <i class="fab fa-cc-mastercard fa-2x"></i>
                        <i class="fab fa-cc-paypal fa-2x"></i>
                        <i class="fab fa-cc-apple-pay fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    function updateCartItem(cartId, quantity) {
        if (quantity < 1) return;
        
        // Show loading state or toast
        fetch('../backend/update_cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `cart_id=${cartId}&quantity=${quantity}`
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                location.reload();
            } else {
                alert(result.message || 'Error updating cart');
            }
        });
    }

    function removeFromCart(cartId) {
        if (!confirm('Remove this item from your cart?')) return;
        
        fetch('../backend/remove_from_cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `cart_id=${cartId}`
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                const row = document.getElementById(`cart-item-${cartId}`);
                row.style.opacity = '0';
                row.style.transform = 'translateX(50px)';
                setTimeout(() => location.reload(), 300);
            } else {
                alert(result.message || 'Error removing item');
            }
        });
    }
</script>

<?php include 'includes/footer.php'; ?>

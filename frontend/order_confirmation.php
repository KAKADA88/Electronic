<?php
session_start();
require_once __DIR__ . '/../backend/auth.php';
require_once '../backend/config.php';

// Require login
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Get order ID
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$order_id) {
    header('Location: profile.php');
    exit;
}

// Get order details
global $pdo;
$stmt = $pdo->prepare("
    SELECT o.*, u.name as customer_name, u.email as customer_email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ? AND o.user_id = ?
");
$stmt->execute([$order_id, getCurrentUser()]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header('Location: profile.php');
    exit;
}

// Get order items
$stmt = $pdo->prepare("
    SELECT oi.*, p.name as product_name, p.image as product_image
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Order Confirmed';
include 'includes/header.php';
?>

<style>
    .confirmation-container {
        padding-top: 80px;
        padding-bottom: 120px;
    }

    .success-card-premium {
        background: white;
        border-radius: 45px;
        padding: 60px;
        text-align: center;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 25px 70px rgba(0,0,0,0.07);
        max-width: 800px;
        margin: 0 auto;
    }

    .success-icon-wrapper {
        width: 100px;
        height: 100px;
        background: var(--gradient-primary);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        margin: 0 auto 40px;
        box-shadow: 0 15px 35px rgba(99, 102, 241, 0.3);
        animation: scaleIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    @keyframes scaleIn {
        from { transform: scale(0); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .order-number-pill {
        display: inline-block;
        padding: 10px 25px;
        background: #f1f5f9;
        color: #1e293b;
        border-radius: 50px;
        font-weight: 900;
        font-size: 1rem;
        margin-bottom: 30px;
    }

    .instruction-card {
        background: #f8fafc;
        border-radius: 30px;
        padding: 40px;
        margin-top: 50px;
        text-align: left;
        border: 1px solid #f1f5f9;
    }

    .bank-details-box {
        background: white;
        padding: 25px;
        border-radius: 20px;
        border: 2px dashed #cbd5e1;
        margin-top: 20px;
    }

    .btn-action-premium {
        padding: 18px 40px;
        border-radius: 20px;
        font-weight: 800;
        transition: all 0.3s ease;
    }

    .btn-action-premium:hover {
        transform: translateY(-5px);
    }
</style>

<div class="container confirmation-container">
    <div class="success-card-premium" data-aos="zoom-in">
        <div class="success-icon-wrapper">
            <i class="fas fa-check"></i>
        </div>
        
        <h1 class="fw-900 display-4 mb-3">Order Received!</h1>
        <p class="text-secondary fs-5 fw-bold mb-4">Thank you for choosing Electronic Online Shop. Your order is being processed.</p>
        
        <div class="order-number-pill">
            Order #<?php echo $order['id']; ?>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-5">
                <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-primary-premium btn-action-premium w-100">
                    <i class="fas fa-box-open me-2"></i> Track Order
                </a>
            </div>
            <div class="col-md-5">
                <a href="products.php" class="btn btn-outline-dark btn-action-premium w-100">
                    <i class="fas fa-shopping-bag me-2"></i> Continue Shopping
                </a>
            </div>
        </div>

        <?php if ($order['payment_method'] === 'bank_transfer'): ?>
            <div class="instruction-card" data-aos="fade-up" data-aos-delay="200">
                <h5 class="fw-900 mb-3 text-dark"><i class="fas fa-university text-primary me-2"></i> Bank Transfer Instructions</h5>
                <p class="small text-secondary fw-bold">Please transfer the total amount to the following bank account to complete your order. Use your Order ID as the reference.</p>
                
                <div class="bank-details-box">
                    <div class="row g-3">
                        <div class="col-6">
                            <span class="text-secondary extra-small fw-800 text-uppercase letter-spacing-1">Bank Name</span>
                            <div class="fw-900 text-dark">ABA BANK</div>
                        </div>
                        <div class="col-6 text-end">
                            <span class="text-secondary extra-small fw-800 text-uppercase letter-spacing-1">Account Number</span>
                            <div class="fw-900 text-primary">001 234 567</div>
                        </div>
                        <div class="col-6">
                            <span class="text-secondary extra-small fw-800 text-uppercase letter-spacing-1">Account Name</span>
                            <div class="fw-900 text-dark">ELECTRONIC SHOP CO., LTD</div>
                        </div>
                        <div class="col-6 text-end">
                            <span class="text-secondary extra-small fw-800 text-uppercase letter-spacing-1">Total Amount</span>
                            <div class="fw-900 text-dark">$<?php echo number_format($order['total_price'], 2); ?></div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 p-3 bg-soft-warning rounded-3 border-0 d-flex align-items-center gap-3">
                    <i class="fas fa-info-circle text-warning"></i>
                    <p class="extra-small fw-bold text-dark mb-0">Your order will be processed once we verify the payment. Usually within 1-2 hours.</p>
                </div>
            </div>
        <?php elseif ($order['payment_method'] === 'cod'): ?>
            <div class="instruction-card" data-aos="fade-up" data-aos-delay="200">
                <h5 class="fw-900 mb-3 text-dark"><i class="fas fa-hand-holding-usd text-success me-2"></i> Cash on Delivery</h5>
                <p class="small text-secondary fw-bold">You have selected Cash on Delivery. Please prepare the exact amount of <span class="text-dark fw-900">$<?php echo number_format($order['total_price'], 2); ?></span> for when your order arrives.</p>
                <div class="mt-4 p-3 bg-soft-success rounded-3 border-0 d-flex align-items-center gap-3">
                    <i class="fas fa-truck text-success"></i>
                    <p class="extra-small fw-bold text-dark mb-0">Our delivery partner will contact you before arriving at your address.</p>
                </div>
            </div>
        <?php endif; ?>

        <div class="mt-5 pt-5 border-top">
            <p class="small text-secondary fw-bold">A confirmation email has been sent to <span class="text-dark"><?php echo htmlspecialchars($order['customer_email']); ?></span></p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

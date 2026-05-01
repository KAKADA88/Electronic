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
    SELECT o.*, u.name as customer_name, u.email as customer_email, u.phone as customer_phone 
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
    SELECT oi.*, p.name as product_name, p.image as product_image, c.name as category_name
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Check columns in order table for dynamic display
$stmt = $pdo->query("SHOW COLUMNS FROM orders");
$order_columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = 'Order Details #' . ($order['order_number'] ?? $order_id);
include 'includes/header.php';
?>

<style>
    .order-details-container {
        padding-top: 80px;
        padding-bottom: 120px;
        background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.03), transparent);
    }

    .order-header-card {
        background: white;
        border-radius: 45px;
        padding: 40px;
        border: 1px solid rgba(0,0,0,0.03);
        box-shadow: 0 20px 60px rgba(0,0,0,0.03);
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
    }

    .order-header-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 8px;
        background: var(--gradient-primary);
    }

    .order-id-badge {
        background: var(--slate-900);
        color: white;
        padding: 10px 25px;
        border-radius: 100px;
        font-weight: 900;
        font-size: 1.1rem;
        letter-spacing: -0.5px;
    }

    .status-timeline {
        display: flex;
        justify-content: space-between;
        margin: 60px 0;
        position: relative;
    }

    .status-timeline::before {
        content: '';
        position: absolute;
        top: 30px;
        left: 5%;
        right: 5%;
        height: 6px;
        background: #f1f5f9;
        z-index: 1;
        border-radius: 10px;
    }

    .timeline-progress-bar {
        position: absolute;
        top: 30px;
        left: 5%;
        height: 6px;
        background: var(--gradient-primary);
        z-index: 2;
        border-radius: 10px;
        transition: width 1s cubic-bezier(0.2, 0.8, 0.2, 1);
    }

    .timeline-step {
        position: relative;
        z-index: 3;
        text-align: center;
        width: 20%;
    }

    .step-icon {
        width: 65px;
        height: 65px;
        border-radius: 50%;
        background: white;
        border: 4px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        color: #94a3b8;
        font-size: 1.4rem;
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .timeline-step.active .step-icon {
        border-color: var(--primary);
        color: var(--primary);
        transform: scale(1.2);
        box-shadow: 0 15px 30px rgba(99, 102, 241, 0.2);
    }

    .timeline-step.completed .step-icon {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
    }

    .step-label {
        font-weight: 900;
        font-size: 0.75rem;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-top: 10px;
    }

    .timeline-step.active .step-label, 
    .timeline-step.completed .step-label {
        color: var(--slate-900);
    }

    .info-card-premium {
        background: white;
        border-radius: 35px;
        padding: 35px;
        height: 100%;
        border: 1px solid rgba(0,0,0,0.03);
        box-shadow: 0 15px 40px rgba(0,0,0,0.02);
        transition: all 0.3s ease;
    }

    .info-card-premium:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.04);
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        font-weight: 700;
        color: #64748b;
    }

    .summary-row.total {
        padding-top: 25px;
        margin-top: 15px;
        border-top: 2px dashed #f1f5f9;
        color: var(--slate-900);
        font-size: 1.5rem;
        font-weight: 900;
    }

    .item-thumb {
        width: 100px;
        height: 100px;
        border-radius: 25px;
        overflow: hidden;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
    }

    .badge-status {
        padding: 10px 20px;
        border-radius: 100px;
        font-weight: 900;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .bg-soft-pending { background: #fef3c7; color: #92400e; }
    .bg-soft-processing { background: #e0f2fe; color: #075985; }
    .bg-soft-shipped { background: #e0e7ff; color: #3730a3; }
    .bg-soft-delivered { background: #dcfce7; color: #166534; }
    .bg-soft-cancelled { background: #fee2e2; color: #991b1b; }
</style>

<div class="container order-details-container">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-end mb-5" data-aos="fade-down">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="profile.php" class="text-primary text-decoration-none fw-bold">PROFILE</a></li>
                    <li class="breadcrumb-item active fw-bold">ORDER DETAILS</li>
                </ol>
            </nav>
            <h1 class="display-5 fw-900 text-slate-900 mb-0">
                Order <span class="text-primary">#<?php echo $order['order_number'] ?? $order['id']; ?></span>
            </h1>
            <p class="text-secondary fw-bold mt-2">Placed on <?php echo date('F d, Y \a\t h:i A', strtotime($order['created_at'])); ?></p>
        </div>
        <div class="d-flex gap-3">
            <button onclick="window.print()" class="btn btn-outline-dark rounded-4 px-4 py-3 fw-900 shadow-sm">
                <i class="fas fa-print me-2"></i> INVOICE
            </button>
            <a href="mailto:support@electronicshop.com" class="btn btn-primary-premium px-4 py-3">
                <i class="fas fa-headset me-2"></i> SUPPORT
            </a>
        </div>
    </div>

    <!-- Status Tracker -->
    <div class="order-header-card" data-aos="fade-up">
        <h5 class="fw-900 text-slate-900 mb-5 d-flex align-items-center gap-3">
            <i class="fas fa-route text-primary"></i> Track Order
        </h5>
        <div class="status-timeline">
            <?php 
                $status = $order['status'] ?? 'pending';
                $steps = [
                    ['id' => 'pending', 'label' => 'Pending', 'icon' => 'fa-clock'],
                    ['id' => 'processing', 'label' => 'Processing', 'icon' => 'fa-cog'],
                    ['id' => 'shipped', 'label' => 'Shipped', 'icon' => 'fa-truck'],
                    ['id' => 'delivered', 'label' => 'Delivered', 'icon' => 'fa-check-double']
                ];
                
                $currentStepIdx = 0;
                foreach($steps as $idx => $step) {
                    if ($step['id'] === $status) {
                        $currentStepIdx = $idx;
                        break;
                    }
                }
                $progressWidth = ($currentStepIdx / (count($steps) - 1)) * 90;
            ?>
            
            <div class="timeline-progress-bar" style="width: <?php echo $progressWidth; ?>%;"></div>
            
            <?php foreach($steps as $idx => $step): 
                $class = '';
                if ($idx < $currentStepIdx) $class = 'completed';
                elseif ($idx == $currentStepIdx) $class = 'active';
            ?>
                <div class="timeline-step <?php echo $class; ?>">
                    <div class="step-icon">
                        <i class="fas <?php echo $step['icon']; ?>"></i>
                    </div>
                    <div class="step-label"><?php echo $step['label']; ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="row g-5">
        <div class="col-lg-8">
            <!-- Items Card -->
            <div class="order-header-card p-0" data-aos="fade-right">
                <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-900 mb-0">Items in your order</h5>
                    <span class="badge bg-soft-<?php echo $status; ?> badge-status"><?php echo $status; ?></span>
                </div>
                <div class="items-list">
                    <?php foreach ($order_items as $item): ?>
                        <div class="order-item-premium p-4">
                            <div class="d-flex align-items-center gap-4">
                                <div class="item-thumb shadow-sm">
                                    <?php if ($item['product_image']): ?>
                                        <img src="../assets/images/uploads/<?php echo htmlspecialchars($item['product_image']); ?>" class="img-fluid">
                                    <?php else: ?>
                                        <img src="../assets/images/placeholder.jpg" class="img-fluid">
                                    <?php endif; ?>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="text-primary extra-small fw-800 text-uppercase letter-spacing-2 mb-1">
                                        <?php echo htmlspecialchars($item['category_name'] ?? 'Gadget'); ?>
                                    </div>
                                    <h6 class="fw-900 text-slate-900 mb-2 fs-5"><?php echo htmlspecialchars($item['product_name']); ?></h6>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-secondary">
                                            Qty: <span class="text-slate-900"><?php echo $item['quantity']; ?></span> × 
                                            $<?php echo number_format($item['price'], 2); ?>
                                        </span>
                                        <span class="fw-900 text-slate-900 fs-5">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Summary and Shipping Info -->
            <div class="row g-4">
                <div class="col-md-6" data-aos="fade-up">
                    <div class="info-card-premium">
                        <h5 class="fw-900 mb-4"><i class="fas fa-map-marker-alt text-danger"></i> Shipping Address</h5>
                        <div class="p-4 bg-light rounded-4 border-0">
                            <p class="fw-bold text-slate-700 lh-lg mb-0">
                                <?php 
                                    $addr = $order['shipping_address'] ?? $order['address'] ?? 'No address provided';
                                    echo nl2br(htmlspecialchars($addr)); 
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="info-card-premium">
                        <h5 class="fw-900 mb-4"><i class="fas fa-wallet text-success"></i> Payment Info</h5>
                        <div class="summary-row">
                            <span>Method</span>
                            <span class="text-slate-900"><?php echo str_replace('_', ' ', strtoupper($order['payment_method'])); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Status</span>
                            <span class="text-success">PAID</span>
                        </div>
                        <?php if ($order['notes']): ?>
                            <div class="mt-4 pt-4 border-top">
                                <span class="d-block extra-small fw-800 text-secondary mb-2">NOTES</span>
                                <p class="small fw-bold text-slate-600 mb-0"><?php echo htmlspecialchars($order['notes']); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Price Summary Sidebar -->
        <div class="col-lg-4">
            <div class="info-card-premium reveal-up" style="background: var(--slate-900); color: white;">
                <h5 class="text-white mb-4"><i class="fas fa-receipt"></i> Order Summary</h5>
                
                <?php if (in_array('subtotal', $order_columns)): ?>
                    <div class="summary-row text-white-50">
                        <span>Subtotal</span>
                        <span class="text-white">$<?php echo number_format($order['subtotal'], 2); ?></span>
                    </div>
                    <div class="summary-row text-white-50">
                        <span>Shipping</span>
                        <span class="text-white">$<?php echo number_format($order['shipping_cost'], 2); ?></span>
                    </div>
                    <div class="summary-row text-white-50">
                        <span>Tax (8%)</span>
                        <span class="text-white">$<?php echo number_format($order['tax'], 2); ?></span>
                    </div>
                <?php endif; ?>

                <div class="summary-row total text-white">
                    <span>Total Paid</span>
                    <span>$<?php echo number_format($order['total_price'], 2); ?></span>
                </div>

                <div class="mt-5 p-4 rounded-4" style="background: rgba(255,255,255,0.05);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="fs-2">🛡️</div>
                        <h6 class="fw-900 mb-0">Buyer Protection</h6>
                    </div>
                    <p class="small opacity-75 fw-bold mb-0">Your order is protected by our 30-day money-back guarantee.</p>
                </div>

                <button class="btn btn-primary-premium w-100 mt-4 py-3" onclick="window.print()">
                    DOWNLOAD INVOICE
                </button>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

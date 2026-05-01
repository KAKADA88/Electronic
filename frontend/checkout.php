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

// Get cart items
$cart_items = getCartItems(getCurrentUser());
$total = getCartTotal(getCurrentUser());

if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}

// Get user data
$user = getCurrentUserData();

$pageTitle = 'Checkout';
include 'includes/header.php';
?>

<style>
    .checkout-container {
        padding-top: 60px;
        padding-bottom: 100px;
    }

    .checkout-card-premium {
        background: white;
        border-radius: 35px;
        padding: 45px;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        margin-bottom: 40px;
    }

    .checkout-step-badge {
        width: 40px;
        height: 40px;
        background: rgba(99, 102, 241, 0.1);
        color: var(--primary);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.1rem;
    }

    .form-label-premium {
        font-weight: 800;
        color: #64748b;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 12px;
    }

    .form-control-premium {
        padding: 15px 25px;
        border-radius: 18px;
        border: 2px solid #f1f5f9;
        background: #f8fafc;
        font-weight: 600;
        color: #1e293b;
        transition: all 0.3s ease;
    }

    .form-control-premium:focus {
        background: white;
        border-color: var(--primary);
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.05);
        outline: none;
    }

    .payment-option-premium {
        padding: 25px;
        border-radius: 20px;
        border: 2px solid #f1f5f9;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .payment-option-premium:hover {
        border-color: var(--primary-light);
        background: white;
    }

    .payment-option-premium.selected {
        border-color: var(--primary);
        background: white;
        box-shadow: 0 10px 25px rgba(99, 102, 241, 0.08);
    }

    .payment-details-box {
        display: none;
        padding: 20px;
        background: #f8fafc;
        border-radius: 20px;
        margin-top: 15px;
        border: 1px dashed #e2e8f0;
    }

    .payment-details-box.show {
        display: block;
        animation: slideDown 0.3s ease-out;
    }

    /* Bank Specific Styles */
    .bank-selection-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 15px;
        margin-top: 20px;
    }

    .bank-card {
        background: white;
        border: 2px solid #f1f5f9;
        border-radius: 18px;
        padding: 15px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
        position: relative;
    }

    .bank-card:hover {
        border-color: var(--primary-light);
        transform: translateY(-5px);
    }

    .bank-card.selected {
        border-color: var(--primary);
        background: rgba(99, 102, 241, 0.02);
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.05);
    }

    .bank-logo {
        height: 40px;
        width: auto;
        object-fit: contain;
        margin-bottom: 10px;
        filter: grayscale(100%);
        opacity: 0.6;
        transition: all 0.3s ease;
    }

    .bank-card.selected .bank-logo {
        filter: grayscale(0%);
        opacity: 1;
        transform: scale(1.1);
    }

    .bank-name {
        font-weight: 800;
        font-size: 0.8rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .bank-card.selected .bank-name {
        color: var(--primary);
    }

    .bank-check {
        position: absolute;
        top: 10px;
        right: 10px;
        color: var(--primary);
        font-size: 1rem;
        opacity: 0;
        transform: scale(0);
        transition: all 0.3s ease;
    }

    .bank-card.selected .bank-check {
        opacity: 1;
        transform: scale(1);
    }

    .bank-transfer-details {
        background: #fcfdfe;
        border-radius: 25px;
        padding: 30px;
        border: 1px solid #f1f5f9;
        margin-top: 25px;
        display: none;
    }

    .bank-transfer-details.show {
        display: block;
        animation: reveal-up 0.5s ease;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f1f5f9;
    }

    .detail-label {
        font-weight: 700;
        color: #64748b;
        font-size: 0.85rem;
    }

    .detail-value {
        font-weight: 800;
        color: var(--slate-900);
        font-size: 0.95rem;
    }

    .copy-btn {
        background: transparent;
        border: none;
        color: var(--primary);
        font-size: 0.8rem;
        font-weight: 800;
        margin-left: 10px;
        cursor: pointer;
    }

    .instruction-box {
        background: white;
        border-radius: 15px;
        padding: 20px;
        margin-top: 20px;
    }

    .instruction-item {
        display: flex;
        gap: 15px;
        margin-bottom: 12px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #475569;
    }

    .instruction-num {
        width: 22px;
        height: 22px;
        background: var(--slate-900);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        flex-shrink: 0;
    }

    /* Online Payment Specific Styles */
    .card-form-premium {
        background: #fcfdfe;
        border-radius: 25px;
        padding: 30px;
        border: 1px solid #f1f5f9;
        margin-top: 25px;
        display: none;
    }

    .card-form-premium.show {
        display: block;
        animation: reveal-up 0.5s ease;
    }

    .card-input-group {
        position: relative;
        margin-bottom: 20px;
    }

    .card-input-icon {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 1.2rem;
    }

    .visa-master-logos {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
        padding: 15px;
        background: white;
        border-radius: 15px;
        border: 1px solid #f1f5f9;
        width: fit-content;
    }

    .card-type-logo {
        height: 25px;
        opacity: 0.5;
        transition: all 0.3s ease;
    }

    .card-type-logo.active {
        opacity: 1;
        transform: scale(1.1);
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .process-step {
        display: flex;
        gap: 20px;
        margin-bottom: 25px;
    }

    .process-icon {
        width: 45px;
        height: 45px;
        background: white;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        flex-shrink: 0;
        color: var(--primary);
    }

    .process-text h6 {
        font-weight: 800;
        margin-bottom: 3px;
        color: var(--slate-900);
    }

    .process-text p {
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 0;
        font-weight: 600;
    }

    .payment-icon-wrapper {
        width: 55px;
        height: 55px;
        background: white;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .summary-card-checkout {
        background: white;
        border-radius: 35px;
        border: 1px solid rgba(0,0,0,0.05);
        padding: 40px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.05);
        position: sticky;
        top: 120px;
    }

    .summary-item-checkout {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }

    .summary-img-wrapper {
        width: 65px;
        height: 65px;
        border-radius: 15px;
        overflow: hidden;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        flex-shrink: 0;
    }

    .summary-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .btn-place-order {
        width: 100%;
        padding: 20px;
        border-radius: 20px;
        font-weight: 800;
        font-size: 1.15rem;
        background: var(--gradient-primary);
        color: white;
        border: none;
        box-shadow: 0 15px 35px rgba(99, 102, 241, 0.25);
        transition: all 0.3s ease;
        margin-top: 30px;
    }

    .btn-place-order:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 45px rgba(99, 102, 241, 0.35);
        color: white;
    }
</style>

<div class="container checkout-container">
    <div class="mb-5" data-aos="fade-down">
        <h1 class="fw-900 mb-2">Secure Checkout</h1>
        <p class="text-secondary fw-bold">Complete your purchase by providing your delivery details</p>
    </div>

    <form action="../backend/checkout.php" method="POST" id="checkoutForm">
        <div class="row g-5">
            <!-- Left Column: Forms -->
            <div class="col-lg-8">
                <!-- Shipping Info -->
                <div class="checkout-card-premium" data-aos="fade-right">
                    <div class="d-flex align-items-center gap-3 mb-5">
                        <div class="checkout-step-badge">1</div>
                        <h4 class="fw-900 mb-0">Shipping Information</h4>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label-premium">Full Name</label>
                            <input type="text" name="name" class="form-control form-control-premium" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-premium">Phone Number</label>
                            <input type="tel" name="phone" class="form-control form-control-premium" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="+1 (555) 000-0000" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label-premium">Email Address</label>
                            <input type="email" name="email" class="form-control form-control-premium" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label-premium">Delivery Address</label>
                            <textarea name="address" class="form-control form-control-premium" rows="3" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="payment-option-premium" onclick="selectPayment('online_payment')">
                                <input type="radio" name="payment_method" value="online_payment" class="d-none">
                                <div class="payment-icon-wrapper text-info"><i class="fas fa-credit-card"></i></div>
                                <div>
                                    <div class="fw-800 text-dark">Online Payment</div>
                                    <div class="extra-small text-secondary fw-bold">Visa / MasterCard</div>
                                </div>
                            </label>
                            
                            <!-- Online Payment Details -->
                            <div id="online-details" class="card-form-premium">
                                <div class="visa-master-logos">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" class="card-type-logo active" alt="Visa">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="card-type-logo active" alt="MasterCard">
                                </div>
                                
                                <div class="card-input-group">
                                    <label class="form-label-premium">Card Number</label>
                                    <input type="text" class="form-control form-control-premium" placeholder="0000 0000 0000 0000">
                                    <div class="card-input-icon"><i class="fas fa-lock"></i></div>
                                </div>
                                
                                <div class="row g-3">
                                    <div class="col-6">
                                        <label class="form-label-premium">Expiry Date</label>
                                        <input type="text" class="form-control form-control-premium" placeholder="MM/YY">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label-premium">CVV</label>
                                        <input type="text" class="form-control form-control-premium" placeholder="123">
                                    </div>
                                </div>

                                <div class="mt-4 p-3 rounded-4 bg-white border d-flex align-items-center gap-3">
                                    <div class="text-success"><i class="fas fa-shield-check fa-2x"></i></div>
                                    <div class="small fw-bold text-secondary">
                                        Secure checkout system with fast and automatic confirmation.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="checkout-card-premium" data-aos="fade-right" data-aos-delay="100">
                    <div class="d-flex align-items-center gap-3 mb-5">
                        <div class="checkout-step-badge">2</div>
                        <h4 class="fw-900 mb-0">Payment Method</h4>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="payment-option-premium selected" onclick="selectPayment('cod')">
                                <input type="radio" name="payment_method" value="cod" class="d-none" checked>
                                <div class="payment-icon-wrapper text-success"><i class="fas fa-truck"></i></div>
                                <div>
                                    <div class="fw-800 text-dark">Cash on Delivery (COD)</div>
                                    <div class="extra-small text-secondary fw-bold">Pay when you receive</div>
                                </div>
                            </label>
                            <div id="cod-details" class="payment-details-box show">
                                <ul class="list-unstyled small fw-bold text-secondary mb-0">
                                    <li class="mb-2">✅ Pay when you receive your order 🚚</li>
                                    <li class="mb-2">✅ No need to pay online</li>
                                    <li class="mb-2">✅ Safe and simple for all customers</li>
                                    <li class="text-primary">👉 Recommended for local orders</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="payment-option-premium" onclick="selectPayment('bank_transfer')">
                                <input type="radio" name="payment_method" value="bank_transfer" class="d-none">
                                <div class="payment-icon-wrapper text-primary"><i class="fas fa-university"></i></div>
                                <div>
                                    <div class="fw-800 text-dark">Bank Transfer</div>
                                    <div class="extra-small text-secondary fw-bold">Direct bank deposit</div>
                                </div>
                            </label>
                            
                            <!-- New Professional Bank Selection -->
                            <div id="bank-details" class="payment-details-box">
                                <h6 class="fw-800 small text-slate-900 mb-3 text-uppercase letter-spacing-1">Select your bank</h6>
                                <div class="bank-selection-grid">
                                    <div class="bank-card" onclick="selectBank('ABA')">
                                        <div class="bank-check"><i class="fas fa-check-circle"></i></div>
                                        <img src="https://www.ababank.com/assets/templates/ababank/img/aba-logo.png" class="bank-logo" alt="ABA">
                                        <div class="bank-name">ABA Bank</div>
                                        <input type="radio" name="selected_bank" value="ABA" class="d-none">
                                    </div>
                                    <div class="bank-card" onclick="selectBank('Wing')">
                                        <div class="bank-check"><i class="fas fa-check-circle"></i></div>
                                        <img src="https://www.wingmoney.com/wp-content/themes/wingmoney/img/wing-logo.png" class="bank-logo" alt="Wing">
                                        <div class="bank-name">Wing Bank</div>
                                        <input type="radio" name="selected_bank" value="Wing" class="d-none">
                                    </div>
                                    <div class="bank-card" onclick="selectBank('ACLEDA')">
                                        <div class="bank-check"><i class="fas fa-check-circle"></i></div>
                                        <img src="https://www.acledabank.com.kh/qr/assets/images/acleda-logo.png" class="bank-logo" alt="ACLEDA">
                                        <div class="bank-name">ACLEDA</div>
                                        <input type="radio" name="selected_bank" value="ACLEDA" class="d-none">
                                    </div>
                                </div>

                                <!-- Dynamic Bank Account Details -->
                                <div id="bank-transfer-info" class="bank-transfer-details mt-4">
                                    <div class="detail-row">
                                        <span class="detail-label">Account Name</span>
                                        <span class="detail-value">ELECTRO SHOP</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Account Number</span>
                                        <span class="detail-value">
                                            <span id="display-acc-num">000 000 000</span>
                                            <button type="button" class="copy-btn" onclick="copyAccNum()"><i class="far fa-copy"></i> COPY</button>
                                        </span>
                                    </div>
                                    <div class="detail-row border-0 mb-0 pb-0">
                                        <span class="detail-label">Total Amount</span>
                                        <span class="detail-value text-primary fs-5">$<?php echo number_format($total, 2); ?></span>
                                    </div>

                                    <div class="instruction-box">
                                        <div class="instruction-item">
                                            <div class="instruction-num">1</div>
                                            <div>Transfer the total amount to the account above</div>
                                        </div>
                                        <div class="instruction-item">
                                            <div class="instruction-num">2</div>
                                            <div>Take a screenshot or save the receipt</div>
                                        </div>
                                        <div class="instruction-item">
                                            <div class="instruction-num">3</div>
                                            <div>Upload payment proof after order (optional)</div>
                                        </div>
                                        <div class="instruction-item mb-0">
                                            <div class="instruction-num">4</div>
                                            <div>Wait for admin confirmation (usually within 15 mins)</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mt-4">
                            <div class="p-4 rounded-5 bg-light border-0 d-flex align-items-center gap-4">
                                <div class="fs-1">🔐</div>
                                <div>
                                    <h6 class="fw-900 mb-1">Payment Security</h6>
                                    <p class="small fw-bold text-secondary mb-0">All transactions are protected 🔒 Customer data is safe. No hidden charges.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Process Guide -->
                <div class="checkout-card-premium" data-aos="fade-right" data-aos-delay="200">
                    <div class="d-flex align-items-center gap-3 mb-5">
                        <div class="checkout-step-badge">3</div>
                        <h4 class="fw-900 mb-0">Order Process</h4>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="process-step">
                                <div class="process-icon">🛒</div>
                                <div class="process-text">
                                    <h6>Step 1</h6>
                                    <p>Add product to cart</p>
                                </div>
                            </div>
                            <div class="process-step">
                                <div class="process-icon">📋</div>
                                <div class="process-text">
                                    <h6>Step 2</h6>
                                    <p>Go to checkout</p>
                                </div>
                            </div>
                            <div class="process-step">
                                <div class="process-icon">💳</div>
                                <div class="process-text">
                                    <h6>Step 3</h6>
                                    <p>Choose payment method</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="process-step">
                                <div class="process-icon">📦</div>
                                <div class="process-text">
                                    <h6>Step 4</h6>
                                    <p>Confirm order</p>
                                </div>
                            </div>
                            <div class="process-step">
                                <div class="process-icon">🚚</div>
                                <div class="process-text">
                                    <h6>Step 5</h6>
                                    <p>Receive your product</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Order Summary -->
            <div class="col-lg-4">
                <div class="summary-card-checkout" data-aos="fade-left">
                    <h4 class="fw-900 mb-4">Order Summary</h4>
                    
                    <div class="summary-items-list mb-4">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="summary-item-checkout">
                                <div class="summary-img-wrapper">
                                    <?php if ($item['image']): ?>
                                        <img src="../assets/images/uploads/<?php echo htmlspecialchars($item['image']); ?>">
                                    <?php else: ?>
                                        <img src="../assets/images/placeholder.jpg">
                                    <?php endif; ?>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-800 small text-dark mb-1 lh-sm"><?php echo htmlspecialchars($item['name']); ?></div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-secondary extra-small fw-bold">Qty: <?php echo $item['quantity']; ?></span>
                                        <span class="fw-900 small text-primary">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="border-top pt-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary fw-bold small">Subtotal</span>
                            <span class="text-dark fw-900 small">$<?php echo number_format($total, 2); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary fw-bold small">Shipping</span>
                            <span class="text-success fw-bold small">FREE</span>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="text-secondary fw-bold small">Processing Fee</span>
                            <span class="text-dark fw-900 small">$0.00</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center border-top pt-4">
                            <span class="fw-900 text-dark fs-5">Total Amount</span>
                            <span class="fw-900 text-primary fs-4">$<?php echo number_format($total, 2); ?></span>
                        </div>
                    </div>

                    <button type="submit" class="btn-place-order d-flex align-items-center justify-content-center gap-3">
                        <i class="fas fa-lock"></i> Complete Order
                    </button>
                    
                    <p class="text-center mt-4 text-secondary extra-small fw-bold">
                        By placing an order, you agree to our <a href="#" class="text-primary">Terms & Conditions</a>
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function selectPayment(method) {
        // Remove selected class from all options
        document.querySelectorAll('.payment-option-premium').forEach(opt => {
            opt.classList.remove('selected');
        });
        
        // Hide all detail boxes
        document.querySelectorAll('.payment-details-box, .bank-transfer-details, .card-form-premium').forEach(box => {
            box.classList.remove('show');
        });

        // Add selected class to the current one
        const selectedLabel = event.currentTarget;
        selectedLabel.classList.add('selected');
        selectedLabel.querySelector('input').checked = true;

        // Show the relevant detail box
        if (method === 'cod') {
            document.getElementById('cod-details').classList.add('show');
        } else if (method === 'bank_transfer') {
            document.getElementById('bank-details').classList.add('show');
        } else if (method === 'online_payment') {
            document.getElementById('online-details').classList.add('show');
        }
    }

    function selectBank(bankName) {
        // Remove selected from all bank cards
        document.querySelectorAll('.bank-card').forEach(card => {
            card.classList.remove('selected');
        });

        // Add selected to current card
        const selectedCard = event.currentTarget;
        selectedCard.classList.add('selected');
        selectedCard.querySelector('input').checked = true;

        // Show details box
        const detailsBox = document.getElementById('bank-transfer-info');
        detailsBox.classList.add('show');

        // Update account number based on bank
        const accNumDisplay = document.getElementById('display-acc-num');
        const bankData = {
            'ABA': '001 234 567',
            'Wing': '098 765 432',
            'ACLEDA': '1122 3344 5566'
        };
        accNumDisplay.textContent = bankData[bankName];
    }

    function copyAccNum() {
        const accNum = document.getElementById('display-acc-num').textContent;
        navigator.clipboard.writeText(accNum).then(() => {
            showToast('Account number copied!', 'info');
        });
    }
</script>

<?php include 'includes/footer.php'; ?>

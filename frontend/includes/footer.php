    <footer class="site-footer bg-dark text-white pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h2 class="navbar-brand text-white mb-4">
                        <i class="fas fa-bolt me-2"></i>ELECTRO
                    </h2>
                    <p class="text-secondary">Premium electronic gadgets and accessories with the best quality and warranty. Join the future of technology today.</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="col-md-2 mb-4">
                    <h5 class="fw-bold mb-4">Quick Links</h5>
                    <ul class="list-unstyled text-secondary">
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/frontend/index.php" class="text-decoration-none text-secondary hover-white">Home</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/frontend/products.php" class="text-decoration-none text-secondary hover-white">Store</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary hover-white">About Us</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary hover-white">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-md-2 mb-4">
                    <h5 class="fw-bold mb-4">Account</h5>
                    <ul class="list-unstyled text-secondary">
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/frontend/profile.php" class="text-decoration-none text-secondary hover-white">My Profile</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/frontend/cart.php" class="text-decoration-none text-secondary hover-white">Shopping Cart</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary hover-white">Order History</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary hover-white">Wishlist</a></li>
                    </ul>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-4">Newsletter</h5>
                    <p class="text-secondary mb-4">Subscribe to receive updates on new products and special offers.</p>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control bg-dark border-secondary text-white rounded-start-4 ps-4 py-3" placeholder="Your email address">
                        <button class="btn btn-primary-premium rounded-end-4 px-4" type="button">Join</button>
                    </div>
                </div>
            </div>
            
            <hr class="border-secondary mt-5 mb-4">
            
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="text-secondary small mb-0">© <?php echo date('Y'); ?> Electro Online Shop. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                    <div class="payment-icons opacity-50">
                        <i class="fab fa-cc-visa fa-2x me-3"></i>
                        <i class="fab fa-cc-mastercard fa-2x me-3"></i>
                        <i class="fab fa-cc-paypal fa-2x me-3"></i>
                        <i class="fab fa-cc-apple-pay fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animations JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- jQuery (Optional for legacy compatibility) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo SITE_URL; ?>/assets/js/script.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-out-cubic'
        });

        // Header Scroll Effect
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.site-header');
            if (window.scrollY > 50) {
                header.style.padding = '10px 0';
                header.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
            } else {
                header.style.padding = '15px 0';
                header.style.boxShadow = 'none';
            }
        });
    </script>
</body>
</html>
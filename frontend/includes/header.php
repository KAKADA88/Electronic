<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?php echo SITE_URL; ?>/assets/images/favicon.svg">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animations -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    
    <style>
        /* Global Reset & Premium Touches */
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #ec4899;
            --gradient-primary: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            --glass-bg: rgba(255, 255, 255, 0.85);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

        /* Premium Navbar */
        .site-header {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 1.75rem;
            font-weight: 900;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
        }

        .nav-link {
            font-weight: 700;
            color: #64748b !important;
            transition: all 0.3s ease;
            padding: 10px 20px !important;
            border-radius: 12px;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary) !important;
            background: rgba(99, 102, 241, 0.05);
        }

        .btn-cart-nav {
            position: relative;
            padding: 10px 20px;
            border-radius: 12px;
            background: var(--gray-900);
            color: white !important;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .btn-cart-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--secondary);
            color: white;
            font-size: 0.7rem;
            padding: 4px 8px;
            border-radius: 50px;
            font-weight: 900;
            border: 2px solid white;
        }

        /* Universal Components */
        .btn-primary-premium {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 14px;
            font-weight: 800;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
        }

        .btn-primary-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(99, 102, 241, 0.3);
            color: white;
        }
    </style>
</head>
<body>
    <header class="site-header">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="<?php echo SITE_URL; ?>/frontend/index.php">
                    <i class="fas fa-bolt me-2"></i>ELECTRO
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/frontend/index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/frontend/products.php">Store</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Categories</a>
                        </li>
                    </ul>
                    
                    <div class="d-flex align-items-center gap-3">
                        <?php if (isLoggedIn()): ?>
                            <div class="dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                                    <div class="avatar-sm">
                                        <?php if (!empty($user['avatar'])): ?>
                                            <img src="<?php echo SITE_URL; ?>/assets/images/uploads/avatars/<?php echo $user['avatar']; ?>" class="rounded-circle" width="35">
                                        <?php else: ?>
                                            <i class="fas fa-user-circle fa-lg"></i>
                                        <?php endif; ?>
                                    </div>
                                    <span><?php echo explode(' ', $_SESSION['user_name'])[0]; ?></span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-3 rounded-4">
                                    <li><a class="dropdown-item rounded-3 py-2 fw-bold" href="<?php echo SITE_URL; ?>/frontend/profile.php">Profile</a></li>
                                    <?php if (isAdmin()): ?>
                                        <li><a class="dropdown-item rounded-3 py-2 fw-bold text-primary" href="<?php echo SITE_URL; ?>/frontend/admin/dashboard.php">Admin Panel</a></li>
                                    <?php endif; ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item rounded-3 py-2 fw-bold text-danger" href="<?php echo SITE_URL; ?>/backend/logout.php">Logout</a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a href="<?php echo SITE_URL; ?>/frontend/login.php" class="nav-link fw-bold">Login</a>
                            <a href="<?php echo SITE_URL; ?>/frontend/register.php" class="btn btn-primary-premium">Join Now</a>
                        <?php endif; ?>
                        
                        <a href="<?php echo SITE_URL; ?>/frontend/cart.php" class="btn-cart-nav">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-badge">
                                <?php 
                                    if (isLoggedIn()) {
                                        require_once __DIR__ . '/../../backend/cart.php';
                                        echo getCartCount(getCurrentUser());
                                    } else {
                                        echo '0';
                                    }
                                ?>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>
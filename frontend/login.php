<?php
session_start();
require_once __DIR__ . '/../backend/auth.php';
require_once '../backend/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: index.php');
    }
    exit;
}

$error = '';
$success = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    $result = login($email, $password, $remember);
    
    if ($result['success']) {
        // Redirect to intended page or default
        $redirect = $_SESSION['redirect_after_login'] ?? null;
        unset($_SESSION['redirect_after_login']);
        
        if ($redirect) {
            header('Location: ' . SITE_URL . $redirect);
        } elseif ($result['role'] === 'admin') {
            header('Location: admin/dashboard.php');
        } else {
            header('Location: index.php');
        }
        exit;
    } else {
        $error = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo SITE_NAME; ?></title>
    <link rel="icon" type="image/svg+xml" href="../assets/images/favicon.svg">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
/* Modern & Premium Auth Page Enhancements */
.auth-page {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.auth-container {
    width: 100%;
    max-width: 500px;
}

.auth-card {
    background: white;
    padding: 60px;
    border-radius: 40px;
    box-shadow: 0 40px 100px rgba(0,0,0,0.4);
    position: relative;
    overflow: hidden;
}

.auth-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 8px;
    background: var(--gradient-primary);
}

.auth-header {
    text-align: center;
    margin-bottom: 40px;
}

.auth-header h1 {
    font-size: 2.5rem;
    font-weight: 900;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 10px;
    letter-spacing: -1.5px;
}

.auth-header p {
    color: var(--gray-500);
    font-weight: 700;
}

.auth-form .form-group {
    margin-bottom: 25px;
}

.auth-form label {
    font-size: 0.9rem;
    font-weight: 800;
    color: var(--gray-700);
    text-transform: uppercase;
    display: block;
    margin-bottom: 10px;
}

.auth-form input[type="email"],
.auth-form input[type="password"] {
    width: 100%;
    padding: 18px 25px;
    border-radius: 18px;
    border: 2px solid var(--gray-100);
    background: var(--gray-50);
    font-size: 1rem;
    font-weight: 600;
    transition: all var(--transition-base);
}

.auth-form input:focus {
    border-color: var(--primary);
    background: white;
    outline: none;
    box-shadow: 0 10px 30px rgba(99, 102, 241, 0.1);
}

.btn-block {
    width: 100%;
    padding: 20px;
    border-radius: 18px;
    font-size: 1.1rem;
    font-weight: 800;
    text-transform: uppercase;
    margin-top: 20px;
}

.auth-footer {
    text-align: center;
    margin-top: 30px;
    font-weight: 700;
}

.auth-footer a {
    color: var(--primary);
    text-decoration: none;
}

.demo-credentials {
    margin-top: 40px;
    padding: 25px;
    background: var(--gray-50);
    border-radius: 20px;
    font-size: 0.9rem;
    color: var(--gray-600);
    border: 1px solid var(--gray-200);
}

.demo-credentials p { margin-bottom: 5px; }
.demo-credentials strong { color: var(--gray-900); }
</style>
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1><?php echo SITE_NAME; ?></h1>
                <p>Welcome back! Please login to your account</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['registered'])): ?>
                <div class="alert alert-success">
                    Registration successful! Please login.
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['timeout'])): ?>
                <div class="alert alert-warning">
                    Session expired. Please login again.
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="auth-form">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo htmlspecialchars($email ?? ''); ?>"
                           placeholder="Enter your email">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Enter your password">
                </div>
                
                <div class="form-group checkbox-group">
                    <label>
                        <input type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
            
            <div class="auth-footer">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
                <p><a href="index.php">← Back to Home</a></p>
            </div>
            
            <div class="demo-credentials">
                <p><strong>Demo Credentials:</strong></p>
                <p>Admin: admin@electronicshop.com / admin123</p>
                <p>Customer: john@example.com / customer123</p>
            </div>
        </div>
    </div>
</body>
</html>

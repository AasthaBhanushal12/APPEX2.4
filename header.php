<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get the correct path for includes based on current directory
$base_path = '';
if (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) {
    $base_path = '../';
}

include_once $base_path . 'includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Food Ordering System'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        :root {
            --primary-gradient: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            --secondary-gradient: linear-gradient(135deg, #f857a6 0%, #ff5858 100%);
            --success-gradient: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%);
            --warm-gradient: linear-gradient(135deg, #f2994a 0%, #f2c94c 100%);
            --ocean-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            
            --primary-color: #6a11cb;
            --secondary-color: #2575fc;
            --accent-pink: #f857a6;
            
            --bg-primary: #0f0f1e;
            --bg-secondary: #1a1a2e;
            --bg-card: #16213e;
            
            --text-primary: #ffffff;
            --text-secondary: #b8b8d4;
            --text-muted: #7c7c9a;
            
            --border-color: rgba(255, 255, 255, 0.1);
            
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.3);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.4);
            --shadow-lg: 0 16px 48px rgba(0, 0, 0, 0.5);
            
            --glow-primary: 0 0 20px rgba(106, 17, 203, 0.5);
            --glow-secondary: 0 0 20px rgba(37, 117, 252, 0.5);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg-primary);
            background-image: 
                radial-gradient(ellipse at top, rgba(106, 17, 203, 0.15), transparent),
                radial-gradient(ellipse at bottom, rgba(37, 117, 252, 0.15), transparent);
            color: var(--text-primary);
            line-height: 1.7;
            overflow-x: hidden;
            min-height: 100vh;
        }
        
        /* Navbar */
        .navbar {
            background: rgba(22, 33, 62, 0.95);
            backdrop-filter: blur(20px) saturate(180%);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
            padding: 1rem 0;
            border-bottom: 1px solid rgba(106, 17, 203, 0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.75rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .nav-link {
            color: var(--text-secondary) !important;
            font-weight: 500;
            padding: 0.6rem 1rem !important;
            margin: 0 0.2rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .nav-link:hover {
            color: var(--text-primary) !important;
            background: rgba(106, 17, 203, 0.2);
            transform: translateY(-2px);
        }
        
        .nav-link.active {
            background: var(--primary-gradient);
            color: white !important;
            box-shadow: 0 4px 12px rgba(106, 17, 203, 0.5);
        }
        
        .badge-cart {
            position: absolute;
            top: -2px;
            right: -2px;
            background: var(--secondary-gradient);
            border-radius: 12px;
            padding: 2px 6px;
            font-size: 0.7rem;
            font-weight: 700;
            color: white;
            min-width: 18px;
            text-align: center;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .dropdown-menu {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            padding: 0.5rem;
            margin-top: 0.5rem;
        }
        
        .dropdown-item {
            color: var(--text-secondary);
            padding: 0.7rem 1rem;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        
        .dropdown-item:hover {
            background: var(--primary-gradient);
            color: white;
        }
        
        /* Main container */
        main.container {
            max-width: 1400px;
            padding-top: 2rem;
            padding-bottom: 4rem;
        }
        
        /* Hero Section */
        .hero-section {
            background: var(--primary-gradient);
            border-radius: 32px;
            padding: 5rem 2rem;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        /* Cards */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(106, 17, 203, 0.5);
        }
        
        .card-header {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 1rem 1.5rem;
            font-weight: 600;
        }
        
        .card-body {
            padding: 1.5rem;
            color: var(--text-secondary);
        }
        
        .card-title {
            color: var(--text-primary);
            font-weight: 700;
        }
        
        .card-text {
            color: var(--text-muted);
        }
        
        /* Food Cards */
        .food-card {
            height: 100%;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .food-card .card-img-top {
            height: 250px;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        
        .food-card:hover .card-img-top {
            transform: scale(1.1);
        }
        
        .food-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg), var(--glow-primary);
        }
        
        /* Buttons */
        .btn {
            border-radius: 12px;
            padding: 0.7rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-primary {
            background: var(--primary-gradient);
            color: white;
            box-shadow: 0 4px 12px rgba(106, 17, 203, 0.4);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(106, 17, 203, 0.6);
        }
        
        .btn-success {
            background: var(--success-gradient);
            color: white;
        }
        
        .btn-outline-primary {
            border: 2px solid;
            border-image: var(--primary-gradient) 1;
            color: var(--secondary-color);
            background: transparent;
        }
        
        .btn-outline-primary:hover {
            background: var(--primary-gradient);
            color: white;
            border-image: none;
        }
        
        /* Forms */
        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(106, 17, 203, 0.25);
            color: var(--text-primary);
        }
        
        .form-control::placeholder {
            color: var(--text-muted);
        }
        
        .form-label {
            color: var(--text-secondary);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .input-group-text {
            background: rgba(106, 17, 203, 0.2);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
        }
        
        /* Tables */
        .table {
            color: var(--text-secondary);
        }
        
        .table thead {
            background: rgba(106, 17, 203, 0.2);
            color: var(--text-primary);
        }
        
        .table tbody tr {
            border-bottom: 1px solid var(--border-color);
            transition: background 0.2s ease;
        }
        
        .table tbody tr:hover {
            background: rgba(106, 17, 203, 0.1);
        }
        
        /* Badges */
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-weight: 600;
        }
        
        .bg-warning {
            background: var(--warm-gradient) !important;
        }
        
        .bg-success {
            background: var(--success-gradient) !important;
        }
        
        .bg-danger {
            background: var(--secondary-gradient) !important;
        }
        
        .bg-info {
            background: var(--ocean-gradient) !important;
        }
        
        .bg-primary {
            background: var(--primary-gradient) !important;
        }
        
        /* Alerts */
        .alert {
            border-radius: 16px;
            border: none;
            padding: 1rem 1.5rem;
            animation: slideInDown 0.4s ease;
        }
        
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-success {
            background: var(--success-gradient);
            color: white;
        }
        
        .alert-danger {
            background: var(--secondary-gradient);
            color: white;
        }
        
        .alert-info {
            background: var(--ocean-gradient);
            color: white;
        }
        
        /* Text Colors */
        .text-primary {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800 !important;
        }
        
        .text-muted {
            color: var(--text-muted) !important;
        }
        
        .text-gradient {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Category Cards */
        .category-card {
            border-radius: 20px;
            padding: 2rem;
            color: white;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .category-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: var(--shadow-lg);
        }
        
        /* Footer */
        .footer {
            background: var(--bg-card);
            border-top: 1px solid var(--border-color);
            padding: 3rem 0 1.5rem;
            margin-top: 4rem;
        }
        
        .footer h5 {
            color: var(--text-primary);
            margin-bottom: 1rem;
        }
        
        .footer p, .footer a {
            color: var(--text-muted);
            text-decoration: none;
        }
        
        .footer a:hover {
            color: var(--secondary-color);
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--primary-gradient);
            border-radius: 10px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.4rem;
            }
            
            .hero-section {
                padding: 3rem 1.5rem;
                border-radius: 20px;
            }
            
            .food-card .card-img-top {
                height: 200px;
            }
        }
        
        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="<?php echo $base_path; ?>index.php">
                <i class="fas fa-utensils"></i> FoodieExpress
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base_path; ?>index.php"><i class="fas fa-home"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base_path; ?>menu.php"><i class="fas fa-book-open"></i> Menu</a>
                    </li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item position-relative">
                            <a class="nav-link" href="<?php echo $base_path; ?>view-cart.php">
                                <i class="fas fa-shopping-cart"></i> Cart
                                <?php 
                                $cart_count = 0;
                                if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                                    $cart_count = array_sum($_SESSION['cart']);
                                }
                                if ($cart_count > 0): 
                                ?>
                                    <span class="badge-cart"><?php echo $cart_count; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base_path; ?>my-orders.php"><i class="fas fa-receipt"></i> My Orders</a>
                        </li>
                        <?php if (isAdmin()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo $base_path; ?>admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Admin</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> <?php echo sanitize($_SESSION['user_name']); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo $base_path; ?>profile.php"><i class="fas fa-user-edit"></i> Profile</a></li>
                                <li><hr class="dropdown-divider" style="border-color: var(--border-color);"></li>
                                <li><a class="dropdown-item" href="<?php echo $base_path; ?>logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $base_path; ?>login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn-primary text-white" href="<?php echo $base_path; ?>register.php"><i class="fas fa-user-plus"></i> Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <main class="container mt-4">
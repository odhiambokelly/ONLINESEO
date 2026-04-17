<?php
require_once 'db.php';
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Grantoolkit - Link Building Made Simple</title>
    <meta name="description" content="Grantoolkit - Publish guest posts on trusted websites. Access high-authority websites for effective link building and SEO growth.">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">
                    <span class="logo-icon">G</span>
                    <span class="logo-text">rantoolkit</span>
                </a>
                
                <button class="mobile-menu-toggle" id="mobileMenuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <ul class="nav-menu" id="navMenu">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link <?php echo $currentPage == 'index' ? 'active' : ''; ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="faq.php" class="nav-link <?php echo $currentPage == 'faq' ? 'active' : ''; ?>">FAQs</a>
                    </li>
                    <li class="nav-item">
                        <a href="marketplace.php" class="nav-link <?php echo $currentPage == 'marketplace' ? 'active' : ''; ?>">Marketplace</a>
                    </li>
                    <li class="nav-item">
                        <a href="blog.php" class="nav-link <?php echo $currentPage == 'blog' ? 'active' : ''; ?>">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a href="about.php" class="nav-link <?php echo $currentPage == 'about' ? 'active' : ''; ?>">About Us</a>
                    </li>
                </ul>
                
                <div class="nav-actions">
                    <?php if (isLoggedIn()): ?>
                        <div class="user-dropdown">
                            <button class="btn btn-outline dropdown-toggle">
                                <i class="fas fa-user"></i>
                                <?php echo htmlspecialchars($_SESSION['username']); ?>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                                <a href="profile.php"><i class="fas fa-cog"></i> Settings</a>
                                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline">
                            <i class="fas fa-user"></i> Login
                        </a>
                        <a href="register.php" class="btn btn-primary">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>
    
    <!-- Mobile Menu Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

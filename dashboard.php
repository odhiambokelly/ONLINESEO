<?php
$pageTitle = 'Dashboard';
require_once 'includes/db.php';

// Require login
if (!isLoggedIn()) {
    redirect('login.php?redirect=dashboard.php');
}

$userId = $_SESSION['user_id'];
$userRole = $_SESSION['user_role'];

// Get user stats
try {
    if ($userRole === 'buyer') {
        // Buyer stats
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE buyer_id = ?");
        $stmt->execute([$userId]);
        $totalOrders = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE buyer_id = ? AND status = 'completed'");
        $stmt->execute([$userId]);
        $completedOrders = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE buyer_id = ? AND status = 'pending'");
        $stmt->execute([$userId]);
        $pendingOrders = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("SELECT SUM(price) FROM orders WHERE buyer_id = ? AND status = 'completed'");
        $stmt->execute([$userId]);
        $totalSpent = $stmt->fetchColumn() ?: 0;
        
        // Recent orders
        $stmt = $pdo->prepare("SELECT o.*, w.domain FROM orders o JOIN websites w ON o.website_id = w.id WHERE o.buyer_id = ? ORDER BY o.created_at DESC LIMIT 5");
        $stmt->execute([$userId]);
        $recentOrders = $stmt->fetchAll();
    } else {
        // Publisher stats
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM websites WHERE user_id = ?");
        $stmt->execute([$userId]);
        $totalWebsites = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders o JOIN websites w ON o.website_id = w.id WHERE w.user_id = ?");
        $stmt->execute([$userId]);
        $totalOrders = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders o JOIN websites w ON o.website_id = w.id WHERE w.user_id = ? AND o.status = 'completed'");
        $stmt->execute([$userId]);
        $completedOrders = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("SELECT SUM(o.price) FROM orders o JOIN websites w ON o.website_id = w.id WHERE w.user_id = ? AND o.status = 'completed'");
        $stmt->execute([$userId]);
        $totalEarned = $stmt->fetchColumn() ?: 0;
        
        // Recent orders
        $stmt = $pdo->prepare("SELECT o.*, w.domain FROM orders o JOIN websites w ON o.website_id = w.id WHERE w.user_id = ? ORDER BY o.created_at DESC LIMIT 5");
        $stmt->execute([$userId]);
        $recentOrders = $stmt->fetchAll();
    }
} catch(PDOException $e) {
    $totalOrders = $completedOrders = $pendingOrders = $totalSpent = $totalEarned = $totalWebsites = 0;
    $recentOrders = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Grantoolkit</title>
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
                
                <div class="nav-actions">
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
                </div>
            </nav>
        </div>
    </header>
    
    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <ul class="sidebar-nav">
                <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                
                <?php if ($userRole === 'buyer'): ?>
                <li><a href="marketplace.php"><i class="fas fa-store"></i> Marketplace</a></li>
                <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> My Orders</a></li>
                <li><a href="campaigns.php"><i class="fas fa-bullhorn"></i> Campaigns</a></li>
                <?php else: ?>
                <li><a href="my-websites.php"><i class="fas fa-globe"></i> My Websites</a></li>
                <li><a href="orders.php"><i class="fas fa-tasks"></i> Orders</a></li>
                <li><a href="earnings.php"><i class="fas fa-dollar-sign"></i> Earnings</a></li>
                <?php endif; ?>
                
                <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
                <div>
                    <?php if ($userRole === 'buyer'): ?>
                    <a href="marketplace.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> New Order
                    </a>
                    <?php else: ?>
                    <a href="add-website.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Website
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="dashboard-cards">
                <?php if ($userRole === 'buyer'): ?>
                <div class="dashboard-card">
                    <div class="dashboard-card-icon blue">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="dashboard-card-value"><?php echo $totalOrders; ?></div>
                    <div class="dashboard-card-label">Total Orders</div>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-card-icon green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="dashboard-card-value"><?php echo $completedOrders; ?></div>
                    <div class="dashboard-card-label">Completed</div>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-card-icon orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="dashboard-card-value"><?php echo $pendingOrders; ?></div>
                    <div class="dashboard-card-label">Pending</div>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-card-icon red">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="dashboard-card-value">$<?php echo number_format($totalSpent, 2); ?></div>
                    <div class="dashboard-card-label">Total Spent</div>
                </div>
                <?php else: ?>
                <div class="dashboard-card">
                    <div class="dashboard-card-icon blue">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="dashboard-card-value"><?php echo $totalWebsites; ?></div>
                    <div class="dashboard-card-label">My Websites</div>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-card-icon green">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="dashboard-card-value"><?php echo $totalOrders; ?></div>
                    <div class="dashboard-card-label">Total Orders</div>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-card-icon orange">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="dashboard-card-value"><?php echo $completedOrders; ?></div>
                    <div class="dashboard-card-label">Completed</div>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-card-icon red">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="dashboard-card-value">$<?php echo number_format($totalEarned, 2); ?></div>
                    <div class="dashboard-card-label">Total Earned</div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Recent Orders -->
            <div class="content-card">
                <div class="content-card-header">
                    <h3 class="content-card-title">Recent Orders</h3>
                    <a href="orders.php" class="view-all-link">View All <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="content-card-body">
                    <?php if (!empty($recentOrders)): ?>
                    <table class="marketplace-table">
                        <thead>
                            <tr>
                                <th>Website</th>
                                <th>Article</th>
                                <th>Status</th>
                                <th>Price</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td><?php echo $order['domain']; ?></td>
                                <td><?php echo $order['article_title'] ?: 'N/A'; ?></td>
                                <td>
                                    <span class="category-badge" style="
                                        <?php 
                                        switch($order['status']) {
                                            case 'completed': echo 'background: rgba(34, 197, 94, 0.1); color: var(--success);'; break;
                                            case 'pending': echo 'background: rgba(245, 158, 11, 0.1); color: var(--warning);'; break;
                                            case 'in_progress': echo 'background: rgba(37, 99, 235, 0.1); color: var(--primary);'; break;
                                            default: echo 'background: rgba(239, 68, 68, 0.1); color: var(--danger);';
                                        }
                                        ?>
                                    "><?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?></span>
                                </td>
                                <td>$<?php echo number_format($order['price'], 2); ?></td>
                                <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <div style="text-align: center; padding: 3rem;">
                        <i class="fas fa-shopping-cart" style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;"></i>
                        <p>No orders yet.</p>
                        <?php if ($userRole === 'buyer'): ?>
                        <a href="marketplace.php" class="btn btn-primary" style="margin-top: 1rem;">Browse Marketplace</a>
                        <?php else: ?>
                        <a href="add-website.php" class="btn btn-primary" style="margin-top: 1rem;">Add Your First Website</a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="content-card" style="margin-top: 2rem;">
                <div class="content-card-header">
                    <h3 class="content-card-title">Quick Actions</h3>
                </div>
                <div class="content-card-body">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <?php if ($userRole === 'buyer'): ?>
                        <a href="marketplace.php" class="value-card" style="text-align: center; text-decoration: none; color: inherit;">
                            <i class="fas fa-store" style="color: var(--primary);"></i>
                            <h3>Browse Marketplace</h3>
                            <p>Find websites for your campaigns</p>
                        </a>
                        <a href="orders.php" class="value-card" style="text-align: center; text-decoration: none; color: inherit;">
                            <i class="fas fa-list" style="color: var(--secondary);"></i>
                            <h3>View Orders</h3>
                            <p>Track your order status</p>
                        </a>
                        <?php else: ?>
                        <a href="add-website.php" class="value-card" style="text-align: center; text-decoration: none; color: inherit;">
                            <i class="fas fa-plus-circle" style="color: var(--primary);"></i>
                            <h3>Add Website</h3>
                            <p>List a new website for sale</p>
                        </a>
                        <a href="earnings.php" class="value-card" style="text-align: center; text-decoration: none; color: inherit;">
                            <i class="fas fa-chart-line" style="color: var(--secondary);"></i>
                            <h3>View Earnings</h3>
                            <p>Check your revenue</p>
                        </a>
                        <?php endif; ?>
                        <a href="profile.php" class="value-card" style="text-align: center; text-decoration: none; color: inherit;">
                            <i class="fas fa-cog" style="color: var(--accent);"></i>
                            <h3>Settings</h3>
                            <p>Update your profile</p>
                        </a>
                        <a href="support.php" class="value-card" style="text-align: center; text-decoration: none; color: inherit;">
                            <i class="fas fa-headset" style="color: #8b5cf6;"></i>
                            <h3>Support</h3>
                            <p>Get help when you need it</p>
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script src="js/main.js"></script>
</body>
</html>

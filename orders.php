<?php
$pageTitle = 'My Orders';
require_once 'includes/db.php';

// Require login
if (!isLoggedIn()) {
    redirect('login.php?redirect=orders.php');
}

$userId = $_SESSION['user_id'];
$userRole = $_SESSION['user_role'];

// Get orders
try {
    if ($userRole === 'buyer') {
        $stmt = $pdo->prepare("SELECT o.*, w.domain FROM orders o JOIN websites w ON o.website_id = w.id WHERE o.buyer_id = ? ORDER BY o.created_at DESC");
        $stmt->execute([$userId]);
    } else {
        $stmt = $pdo->prepare("SELECT o.*, w.domain FROM orders o JOIN websites w ON o.website_id = w.id WHERE w.user_id = ? ORDER BY o.created_at DESC");
        $stmt->execute([$userId]);
    }
    $orders = $stmt->fetchAll();
} catch(PDOException $e) {
    $orders = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Grantoolkit</title>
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
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <?php if ($userRole === 'buyer'): ?>
                <li><a href="marketplace.php"><i class="fas fa-store"></i> Marketplace</a></li>
                <?php endif; ?>
                <li><a href="orders.php" class="active"><i class="fas fa-shopping-cart"></i> My Orders</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">My Orders</h1>
                <?php if ($userRole === 'buyer'): ?>
                <a href="marketplace.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> New Order
                </a>
                <?php endif; ?>
            </div>
            
            <div class="content-card">
                <div class="content-card-body">
                    <?php if (!empty($orders)): ?>
                    <table class="marketplace-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Website</th>
                                <th>Article</th>
                                <th>Status</th>
                                <th>Price</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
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
                                <td>
                                    <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-outline" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <div style="text-align: center; padding: 4rem;">
                        <i class="fas fa-shopping-cart" style="font-size: 4rem; color: var(--gray-300); margin-bottom: 1.5rem;"></i>
                        <h3 style="font-size: 1.5rem; font-weight: 700; color: var(--gray-900); margin-bottom: 0.5rem;">No orders yet</h3>
                        <p style="color: var(--gray-500); margin-bottom: 1.5rem;">
                            <?php echo $userRole === 'buyer' ? 'Start browsing our marketplace to place your first order.' : 'Orders will appear here when buyers purchase placements on your websites.'; ?>
                        </p>
                        <?php if ($userRole === 'buyer'): ?>
                        <a href="marketplace.php" class="btn btn-primary">Browse Marketplace</a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
    
    <script src="js/main.js"></script>
</body>
</html>

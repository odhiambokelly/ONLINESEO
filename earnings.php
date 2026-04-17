<?php
$pageTitle = 'Earnings';
require_once 'includes/db.php';

// Require login
if (!isLoggedIn()) {
    redirect('login.php?redirect=earnings.php');
}

if ($_SESSION['user_role'] !== 'publisher') {
    redirect('dashboard.php');
}

$userId = $_SESSION['user_id'];

// Get earnings stats
try {
    $stmt = $pdo->prepare("SELECT SUM(o.price) as total FROM orders o JOIN websites w ON o.website_id = w.id WHERE w.user_id = ? AND o.status = 'completed'");
    $stmt->execute([$userId]);
    $totalEarned = $stmt->fetchColumn() ?: 0;
    
    $stmt = $pdo->prepare("SELECT SUM(o.price) as pending FROM orders o JOIN websites w ON o.website_id = w.id WHERE w.user_id = ? AND o.status = 'pending'");
    $stmt->execute([$userId]);
    $pendingEarnings = $stmt->fetchColumn() ?: 0;
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders o JOIN websites w ON o.website_id = w.id WHERE w.user_id = ? AND o.status = 'completed'");
    $stmt->execute([$userId]);
    $completedOrders = $stmt->fetchColumn();
} catch(PDOException $e) {
    $totalEarned = $pendingEarnings = $completedOrders = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Earnings - Grantoolkit</title>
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
                <li><a href="my-websites.php"><i class="fas fa-globe"></i> My Websites</a></li>
                <li><a href="orders.php"><i class="fas fa-tasks"></i> Orders</a></li>
                <li><a href="earnings.php" class="active"><i class="fas fa-dollar-sign"></i> Earnings</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Earnings</h1>
            </div>
            
            <!-- Stats Cards -->
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <div class="dashboard-card-icon green">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="dashboard-card-value">$<?php echo number_format($totalEarned, 2); ?></div>
                    <div class="dashboard-card-label">Total Earned</div>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-card-icon orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="dashboard-card-value">$<?php echo number_format($pendingEarnings, 2); ?></div>
                    <div class="dashboard-card-label">Pending</div>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-card-icon blue">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="dashboard-card-value"><?php echo $completedOrders; ?></div>
                    <div class="dashboard-card-label">Completed Orders</div>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-card-icon red">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="dashboard-card-value">$<?php echo number_format($totalEarned * 0.8, 2); ?></div>
                    <div class="dashboard-card-label">Available for Withdrawal</div>
                </div>
            </div>
            
            <!-- Withdrawal -->
            <div class="content-card">
                <div class="content-card-header">
                    <h3 class="content-card-title">Withdraw Funds</h3>
                </div>
                <div class="content-card-body">
                    <div style="background: var(--gray-50); border-radius: var(--radius-lg); padding: 2rem; text-align: center;">
                        <i class="fas fa-university" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
                        <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--gray-900); margin-bottom: 0.5rem;">Bank Transfer</h3>
                        <p style="color: var(--gray-500); margin-bottom: 1.5rem;">Minimum withdrawal: $50.00</p>
                        <button class="btn btn-primary btn-lg" <?php echo $totalEarned < 50 ? 'disabled' : ''; ?>>
                            <i class="fas fa-money-bill-wave"></i> Request Withdrawal
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script src="js/main.js"></script>
</body>
</html>

<?php
$pageTitle = 'My Websites';
require_once 'includes/db.php';

// Require login
if (!isLoggedIn()) {
    redirect('login.php?redirect=my-websites.php');
}

if ($_SESSION['user_role'] !== 'publisher') {
    redirect('dashboard.php');
}

$userId = $_SESSION['user_id'];

// Get user's websites
try {
    $stmt = $pdo->prepare("SELECT * FROM websites WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$userId]);
    $websites = $stmt->fetchAll();
} catch(PDOException $e) {
    $websites = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Websites - Grantoolkit</title>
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
                <li><a href="my-websites.php" class="active"><i class="fas fa-globe"></i> My Websites</a></li>
                <li><a href="orders.php"><i class="fas fa-tasks"></i> Orders</a></li>
                <li><a href="earnings.php"><i class="fas fa-dollar-sign"></i> Earnings</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">My Websites</h1>
                <a href="add-website.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Website
                </a>
            </div>
            
            <div class="content-card">
                <div class="content-card-body">
                    <?php if (!empty($websites)): ?>
                    <table class="marketplace-table">
                        <thead>
                            <tr>
                                <th>Website</th>
                                <th>Category</th>
                                <th>DR/DA</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($websites as $website): ?>
                            <tr>
                                <td><?php echo $website['domain']; ?></td>
                                <td><?php echo $website['category']; ?></td>
                                <td><?php echo $website['dr']; ?> / <?php echo $website['da']; ?></td>
                                <td>$<?php echo number_format($website['price'], 2); ?></td>
                                <td>
                                    <span class="category-badge" style="
                                        <?php 
                                        switch($website['status']) {
                                            case 'active': echo 'background: rgba(34, 197, 94, 0.1); color: var(--success);'; break;
                                            case 'pending': echo 'background: rgba(245, 158, 11, 0.1); color: var(--warning);'; break;
                                            default: echo 'background: rgba(239, 68, 68, 0.1); color: var(--danger);';
                                        }
                                        ?>
                                    "><?php echo ucfirst($website['status']); ?></span>
                                </td>
                                <td>
                                    <a href="edit-website.php?id=<?php echo $website['id']; ?>" class="btn btn-outline" style="padding: 0.375rem 0.75rem; font-size: 0.875rem;">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <div style="text-align: center; padding: 4rem;">
                        <i class="fas fa-globe" style="font-size: 4rem; color: var(--gray-300); margin-bottom: 1.5rem;"></i>
                        <h3 style="font-size: 1.5rem; font-weight: 700; color: var(--gray-900); margin-bottom: 0.5rem;">No websites yet</h3>
                        <p style="color: var(--gray-500); margin-bottom: 1.5rem;">Add your first website to start earning from link placements.</p>
                        <a href="add-website.php" class="btn btn-primary">Add Website</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
    
    <script src="js/main.js"></script>
</body>
</html>

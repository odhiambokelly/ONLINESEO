<?php
$pageTitle = 'Place Order';
require_once 'includes/db.php';

// Require login
if (!isLoggedIn()) {
    redirect('login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
}

if ($_SESSION['user_role'] !== 'buyer') {
    redirect('dashboard.php');
}

$websiteId = isset($_GET['website']) ? intval($_GET['website']) : 0;

if (!$websiteId) {
    redirect('marketplace.php');
}

// Get website details
try {
    $stmt = $pdo->prepare("SELECT * FROM websites WHERE id = ? AND status = 'active'");
    $stmt->execute([$websiteId]);
    $website = $stmt->fetch();
    
    if (!$website) {
        redirect('marketplace.php');
    }
} catch(PDOException $e) {
    redirect('marketplace.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $articleTitle = sanitize($_POST['article_title'] ?? '');
    $articleContent = sanitize($_POST['article_content'] ?? '');
    $targetUrl = sanitize($_POST['target_url'] ?? '');
    $anchorText = sanitize($_POST['anchor_text'] ?? '');
    
    if (empty($articleTitle) || empty($targetUrl) || empty($anchorText)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($targetUrl, FILTER_VALIDATE_URL)) {
        $error = 'Please enter a valid URL.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO orders (buyer_id, website_id, article_title, article_content, target_url, anchor_text, price, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$_SESSION['user_id'], $websiteId, $articleTitle, $articleContent, $targetUrl, $anchorText, $website['price']]);
            
            $success = 'Order placed successfully! We will review and process it shortly.';
        } catch(PDOException $e) {
            $error = 'An error occurred. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order - Grantoolkit</title>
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
    
    <div class="auth-page" style="min-height: calc(100vh - 70px); padding: 2rem 1.5rem;">
        <div class="auth-container" style="max-width: 800px;">
            <div class="auth-card">
                <div class="auth-header">
                    <a href="marketplace.php" class="view-all-link" style="margin-bottom: 1rem; display: inline-flex;">
                        <i class="fas fa-arrow-left"></i> Back to Marketplace
                    </a>
                    <h1>Place Order</h1>
                    <p>Complete your order for <?php echo $website['domain']; ?></p>
                </div>
                
                <?php if ($error): ?>
                <div class="alert alert-error" style="margin-bottom: 1.5rem;">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                <div class="alert alert-success" style="margin-bottom: 1.5rem;">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success; ?>
                </div>
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
                </div>
                <?php else: ?>
                
                <!-- Website Summary -->
                <div style="background: var(--gray-50); border-radius: var(--radius-lg); padding: 1.5rem; margin-bottom: 2rem;">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <img src="https://www.google.com/s2/favicons?domain=<?php echo $website['domain']; ?>&sz=32" alt="" style="width: 32px; height: 32px;">
                        <div>
                            <h3 style="font-weight: 700; color: var(--gray-900);"><?php echo $website['domain']; ?></h3>
                            <span class="category-badge"><?php echo $website['category']; ?></span>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; font-size: 0.875rem;">
                        <div>
                            <span style="color: var(--gray-500);">Traffic:</span>
                            <strong><?php echo number_format($website['monthly_traffic']); ?></strong>
                        </div>
                        <div>
                            <span style="color: var(--gray-500);">DR:</span>
                            <strong><?php echo $website['dr']; ?></strong>
                        </div>
                        <div>
                            <span style="color: var(--gray-500);">DA:</span>
                            <strong><?php echo $website['da']; ?></strong>
                        </div>
                    </div>
                    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--gray-200); display: flex; justify-content: space-between; align-items: center;">
                        <span style="color: var(--gray-600);">Price:</span>
                        <span style="font-size: 1.5rem; font-weight: 800; color: var(--gray-900);">$<?php echo number_format($website['price'], 2); ?></span>
                    </div>
                </div>
                
                <form method="POST" action="" data-validate>
                    <div class="form-group">
                        <label class="form-label">Article Title *</label>
                        <input type="text" name="article_title" class="form-input" placeholder="Enter the title of your article" required value="<?php echo isset($_POST['article_title']) ? htmlspecialchars($_POST['article_title']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Article Content (Optional)</label>
                        <textarea name="article_content" class="form-input" placeholder="Paste your article content here, or leave blank and we'll create it for you" style="min-height: 200px;"><?php echo isset($_POST['article_content']) ? htmlspecialchars($_POST['article_content']) : ''; ?></textarea>
                        <small style="color: var(--gray-500);">Leave blank if you want us to create the content for you.</small>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Target URL *</label>
                            <input type="url" name="target_url" class="form-input" placeholder="https://yourwebsite.com/page" required value="<?php echo isset($_POST['target_url']) ? htmlspecialchars($_POST['target_url']) : ''; ?>">
                            <small style="color: var(--gray-500);">The page you want to link to.</small>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Anchor Text *</label>
                            <input type="text" name="anchor_text" class="form-input" placeholder="Click here" required value="<?php echo isset($_POST['anchor_text']) ? htmlspecialchars($_POST['anchor_text']) : ''; ?>">
                            <small style="color: var(--gray-500);">The clickable text for your link.</small>
                        </div>
                    </div>
                    
                    <div style="background: rgba(37, 99, 235, 0.05); border: 1px solid rgba(37, 99, 235, 0.2); border-radius: var(--radius); padding: 1rem; margin-bottom: 1.5rem;">
                        <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
                            <i class="fas fa-info-circle" style="color: var(--primary); margin-top: 0.25rem;"></i>
                            <div>
                                <strong style="color: var(--gray-900);">Order Summary</strong>
                                <p style="color: var(--gray-600); font-size: 0.9375rem; margin-top: 0.25rem;">
                                    You will be charged $<?php echo number_format($website['price'], 2); ?> for this placement. 
                                    Most orders are completed within 24-48 hours.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block btn-lg">
                        <i class="fas fa-credit-card"></i> Place Order - $<?php echo number_format($website['price'], 2); ?>
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="js/main.js"></script>
</body>
</html>

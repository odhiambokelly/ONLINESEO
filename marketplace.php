<?php
$pageTitle = 'Marketplace';
require_once 'includes/header.php';

// Get filter parameters
$category = isset($_GET['category']) ? sanitize($_GET['category']) : '';
$niche = isset($_GET['niche']) ? sanitize($_GET['niche']) : '';
$country = isset($_GET['country']) ? sanitize($_GET['country']) : '';
$minDr = isset($_GET['min_dr']) ? intval($_GET['min_dr']) : 0;
$maxPrice = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 0;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Build query
$where = ["status = 'active'"];
$params = [];

if ($category) {
    $where[] = "category = ?";
    $params[] = $category;
}
if ($niche) {
    $where[] = "niche LIKE ?";
    $params[] = "%$niche%";
}
if ($minDr) {
    $where[] = "dr >= ?";
    $params[] = $minDr;
}
if ($maxPrice) {
    $where[] = "price <= ?";
    $params[] = $maxPrice;
}
if ($search) {
    $where[] = "(domain LIKE ? OR category LIKE ? OR niche LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$whereClause = implode(' AND ', $where);

// Get total count
try {
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM websites WHERE $whereClause");
    $countStmt->execute($params);
    $totalWebsites = $countStmt->fetchColumn();
} catch(PDOException $e) {
    $totalWebsites = 0;
}

$totalPages = ceil($totalWebsites / $perPage);

// Get websites
try {
    $sql = "SELECT * FROM websites WHERE $whereClause ORDER BY dr DESC LIMIT ? OFFSET ?";
    $stmt = $pdo->prepare($sql);
    $paramIndex = 1;
    foreach ($params as $param) {
        $stmt->bindValue($paramIndex++, $param);
    }
    $stmt->bindValue($paramIndex++, $perPage, PDO::PARAM_INT);
    $stmt->bindValue($paramIndex, $offset, PDO::PARAM_INT);
    $stmt->execute();
    $websites = $stmt->fetchAll();
} catch(PDOException $e) {
    $websites = [];
}

// Get categories for filter
try {
    $catStmt = $pdo->query("SELECT DISTINCT category FROM websites WHERE status = 'active' ORDER BY category");
    $categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $categories = [];
}

// Get niches for filter
try {
    $nicheStmt = $pdo->query("SELECT DISTINCT niche FROM websites WHERE status = 'active' ORDER BY niche LIMIT 20");
    $niches = $nicheStmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $niches = [];
}
?>

<section class="section marketplace-preview" style="padding-top: 2rem;">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Website <span>Marketplace</span></h2>
            <p class="section-subtitle">Browse <?php echo number_format($totalWebsites); ?> high-authority websites for your link building campaigns.</p>
        </div>
        
        <!-- Filters -->
        <div class="content-card" style="margin-bottom: 2rem;">
            <div class="content-card-body">
                <form method="GET" class="filters-bar">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Search websites..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    
                    <div class="filter-group">
                        <label class="filter-label">Category:</label>
                        <select name="category" class="filter-select">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat; ?>" <?php echo $category === $cat ? 'selected' : ''; ?>><?php echo $cat; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label class="filter-label">Min DR:</label>
                        <select name="min_dr" class="filter-select">
                            <option value="0">Any</option>
                            <option value="30" <?php echo $minDr == 30 ? 'selected' : ''; ?>>30+</option>
                            <option value="50" <?php echo $minDr == 50 ? 'selected' : ''; ?>>50+</option>
                            <option value="70" <?php echo $minDr == 70 ? 'selected' : ''; ?>>70+</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label class="filter-label">Max Price:</label>
                        <select name="max_price" class="filter-select">
                            <option value="0">Any</option>
                            <option value="10" <?php echo $maxPrice == 10 ? 'selected' : ''; ?>>$10</option>
                            <option value="50" <?php echo $maxPrice == 50 ? 'selected' : ''; ?>>$50</option>
                            <option value="100" <?php echo $maxPrice == 100 ? 'selected' : ''; ?>>$100</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    
                    <?php if ($category || $minDr || $maxPrice || $search): ?>
                    <a href="marketplace.php" class="btn btn-outline">
                        <i class="fas fa-times"></i> Clear
                    </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        
        <!-- Websites Table -->
        <div class="marketplace-table-container">
            <div class="marketplace-header">
                <h3>Available Websites</h3>
            </div>
            <table class="marketplace-table">
                <thead>
                    <tr>
                        <th>Website</th>
                        <th>Category</th>
                        <th>Metrics</th>
                        <th>DR & DA</th>
                        <th>Niche</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($websites)): ?>
                        <?php foreach ($websites as $site): ?>
                        <tr>
                            <td>
                                <div class="website-info">
                                    <img src="https://www.google.com/s2/favicons?domain=<?php echo $site['domain']; ?>&sz=32" alt="" class="website-favicon">
                                    <div>
                                        <div class="website-domain"><?php echo $site['domain']; ?></div>
                                        <span class="unlock-url"><i class="fas fa-lock"></i> Unlock URL</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="category-badge"><?php echo $site['category']; ?></span>
                            </td>
                            <td>
                                <div class="metric-box">
                                    <span class="metric-label">Traffic: <?php echo number_format($site['monthly_traffic']); ?></span>
                                    <span class="metric-label">Links: <?php echo $site['links_allowed']; ?> <?php echo $site['link_type']; ?></span>
                                    <span class="metric-label">Lang: <?php echo $site['language']; ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="dr-badge">DR: <?php echo $site['dr']; ?></span>
                                <span class="da-badge">DA: <?php echo $site['da']; ?></span>
                            </td>
                            <td>
                                <div class="niche-tags">
                                    <?php 
                                    $siteNiches = explode(',', $site['niche']);
                                    foreach (array_slice($siteNiches, 0, 2) as $n): 
                                    ?>
                                    <span class="niche-tag"><?php echo trim($n); ?></span>
                                    <?php endforeach; ?>
                                    <?php if (count($siteNiches) > 2): ?>
                                    <span class="niche-tag more">+<?php echo count($siteNiches) - 2; ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="price-cell">
                                <div class="price">$<?php echo number_format($site['price'], 2); ?></div>
                            </td>
                            <td>
                                <?php if (isLoggedIn()): ?>
                                <a href="order.php?website=<?php echo $site['id']; ?>" class="btn-buy">Buy Post</a>
                                <?php else: ?>
                                <a href="login.php?redirect=marketplace.php" class="btn-buy">Buy Post</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 3rem;">
                                <i class="fas fa-search" style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;"></i>
                                <p>No websites found matching your criteria.</p>
                                <a href="marketplace.php" class="btn btn-primary" style="margin-top: 1rem;">Clear Filters</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page' => 1])); ?>">
                <i class="fas fa-chevron-left"></i>
            </a>
            <?php else: ?>
            <span class="disabled"><i class="fas fa-chevron-left"></i></span>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i == $page): ?>
                <span class="active"><?php echo $i; ?></span>
                <?php else: ?>
                <a href="?page=<?php echo $i; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page' => 1])); ?>"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($page < $totalPages): ?>
            <a href="?page=<?php echo $page + 1; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page' => 1])); ?>">
                <i class="fas fa-chevron-right"></i>
            </a>
            <?php else: ?>
            <span class="disabled"><i class="fas fa-chevron-right"></i></span>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

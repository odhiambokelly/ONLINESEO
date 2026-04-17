<?php
$pageTitle = 'Blog';
require_once 'includes/header.php';

// Get single post if slug provided
$slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';

if ($slug) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE slug = ? AND status = 'published'");
        $stmt->execute([$slug]);
        $post = $stmt->fetch();
        
        if (!$post) {
            header('Location: blog.php');
            exit;
        }
    } catch(PDOException $e) {
        $post = null;
    }
} else {
    // Get all posts
    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $perPage = 9;
    $offset = ($page - 1) * $perPage;
    
    $category = isset($_GET['category']) ? sanitize($_GET['category']) : '';
    
    try {
        $where = "status = 'published'";
        $params = [];
        
        if ($category) {
            $where .= " AND category = ?";
            $params[] = $category;
        }
        
        // Get total
        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM blog_posts WHERE $where");
        $countStmt->execute($params);
        $totalPosts = $countStmt->fetchColumn();
        
        // Get posts
        $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE $where ORDER BY created_at DESC LIMIT ? OFFSET ?");
        $paramIndex = 1;
        foreach ($params as $param) {
            $stmt->bindValue($paramIndex++, $param);
        }
        $stmt->bindValue($paramIndex++, $perPage, PDO::PARAM_INT);
        $stmt->bindValue($paramIndex, $offset, PDO::PARAM_INT);
        $stmt->execute();
        $posts = $stmt->fetchAll();
        
        $totalPages = ceil($totalPosts / $perPage);
    } catch(PDOException $e) {
        $posts = [];
        $totalPosts = 0;
        $totalPages = 0;
    }
    
    // Get categories
    try {
        $catStmt = $pdo->query("SELECT DISTINCT category FROM blog_posts WHERE status = 'published' ORDER BY category");
        $categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);
    } catch(PDOException $e) {
        $categories = [];
    }
}
?>

<?php if (isset($post) && $post): ?>
<!-- Single Post View -->
<section class="section" style="padding-top: 2rem;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            <a href="blog.php" class="view-all-link" style="margin-bottom: 2rem; display: inline-flex;">
                <i class="fas fa-arrow-left"></i> Back to Blog
            </a>
            
            <article class="content-card">
                <div style="height: 300px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); display: flex; align-items: center; justify-content: center; color: var(--white);">
                    <i class="fas fa-newspaper" style="font-size: 5rem;"></i>
                </div>
                <div style="padding: 2.5rem;">
                    <span class="blog-category"><?php echo $post['category']; ?></span>
                    <h1 style="font-size: 2rem; font-weight: 800; color: var(--gray-900); margin: 1rem 0;"><?php echo $post['title']; ?></h1>
                    <div style="display: flex; align-items: center; gap: 1rem; color: var(--gray-500); margin-bottom: 2rem;">
                        <span><i class="fas fa-user"></i> <?php echo $post['author']; ?></span>
                        <span><i class="fas fa-calendar"></i> <?php echo date('F d, Y', strtotime($post['created_at'])); ?></span>
                    </div>
                    
                    <?php if ($post['content']): ?>
                    <div style="line-height: 1.8; color: var(--gray-700);">
                        <?php echo nl2br($post['content']); ?>
                    </div>
                    <?php else: ?>
                    <div style="line-height: 1.8; color: var(--gray-700);">
                        <p><?php echo $post['excerpt']; ?></p>
                        <p>This is a sample blog post content. In a real implementation, this would contain the full article text with detailed information about <?php echo strtolower($post['category']); ?>.</p>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                        <h3 style="margin-top: 2rem; margin-bottom: 1rem; color: var(--gray-900);">Key Takeaways</h3>
                        <ul style="margin-left: 1.5rem; margin-bottom: 1.5rem;">
                            <li>Understand the fundamentals of <?php echo strtolower($post['category']); ?></li>
                            <li>Implement best practices for optimal results</li>
                            <li>Measure and track your progress effectively</li>
                            <li>Stay updated with the latest trends and techniques</li>
                        </ul>
                        <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </article>
        </div>
    </div>
</section>

<?php else: ?>
<!-- Blog List View -->
<section class="section blog-section" style="padding-top: 2rem;">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Our <span>Blog</span></h2>
            <p class="section-subtitle">Latest insights on SEO, link building, and content marketing.</p>
        </div>
        
        <!-- Category Filter -->
        <?php if (!empty($categories)): ?>
        <div style="display: flex; gap: 0.5rem; justify-content: center; margin-bottom: 2rem; flex-wrap: wrap;">
            <a href="blog.php" class="category-badge <?php echo !$category ? 'active' : ''; ?>" style="padding: 0.5rem 1rem; <?php echo !$category ? 'background: var(--primary); color: white;' : ''; ?>">All</a>
            <?php foreach ($categories as $cat): ?>
            <a href="?category=<?php echo urlencode($cat); ?>" class="category-badge <?php echo $category === $cat ? 'active' : ''; ?>" style="padding: 0.5rem 1rem; <?php echo $category === $cat ? 'background: var(--primary); color: white;' : ''; ?>"><?php echo $cat; ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <!-- Blog Grid -->
        <div class="blog-grid">
            <?php if (!empty($posts)): ?>
                <?php foreach ($posts as $post): ?>
                <article class="blog-card">
                    <div class="blog-image">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="blog-content">
                        <span class="blog-category"><?php echo $post['category']; ?></span>
                        <h3 class="blog-title"><?php echo $post['title']; ?></h3>
                        <p style="color: var(--gray-500); font-size: 0.9375rem; margin-bottom: 1rem;">
                            <?php echo $post['excerpt'] ? substr($post['excerpt'], 0, 100) . '...' : 'Read more about this topic...'; ?>
                        </p>
                        <div class="blog-meta">
                            <span><?php echo date('d M Y', strtotime($post['created_at'])); ?></span>
                            <a href="blog.php?slug=<?php echo $post['slug']; ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
                    <i class="fas fa-newspaper" style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;"></i>
                    <p>No blog posts found.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?><?php echo $category ? '&category=' . urlencode($category) : ''; ?>">
                <i class="fas fa-chevron-left"></i>
            </a>
            <?php else: ?>
            <span class="disabled"><i class="fas fa-chevron-left"></i></span>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i == $page): ?>
                <span class="active"><?php echo $i; ?></span>
                <?php else: ?>
                <a href="?page=<?php echo $i; ?><?php echo $category ? '&category=' . urlencode($category) : ''; ?>"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($page < $totalPages): ?>
            <a href="?page=<?php echo $page + 1; ?><?php echo $category ? '&category=' . urlencode($category) : ''; ?>">
                <i class="fas fa-chevron-right"></i>
            </a>
            <?php else: ?>
            <span class="disabled"><i class="fas fa-chevron-right"></i></span>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>

<?php
// Database configuration
$host = 'localhost';
$dbname = 'grantoolkit';
$username = 'root';
$password = '';

// Create connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // If database doesn't exist, create it
    try {
        $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE $dbname");
        
        // Create tables
        createTables($pdo);
    } catch(PDOException $e2) {
        die("Connection failed: " . $e2->getMessage());
    }
}

function createTables($pdo) {
    // Users table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('buyer', 'publisher', 'admin') DEFAULT 'buyer',
        full_name VARCHAR(100),
        company VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    
    // Websites table
    $pdo->exec("CREATE TABLE IF NOT EXISTS websites (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        url VARCHAR(255) NOT NULL,
        domain VARCHAR(100) NOT NULL,
        category VARCHAR(50),
        niche VARCHAR(100),
        language VARCHAR(20) DEFAULT 'English',
        monthly_traffic INT DEFAULT 0,
        dr INT DEFAULT 0,
        da INT DEFAULT 0,
        pa INT DEFAULT 0,
        links_allowed INT DEFAULT 3,
        link_type VARCHAR(50) DEFAULT 'DoFollow',
        price DECIMAL(10,2) NOT NULL,
        description TEXT,
        status ENUM('active', 'pending', 'suspended') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    
    // Blog posts table
    $pdo->exec("CREATE TABLE IF NOT EXISTS blog_posts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        slug VARCHAR(255) UNIQUE NOT NULL,
        excerpt TEXT,
        content LONGTEXT,
        category VARCHAR(50),
        author VARCHAR(100),
        featured_image VARCHAR(255),
        status ENUM('published', 'draft') DEFAULT 'draft',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    
    // Orders table
    $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        buyer_id INT NOT NULL,
        website_id INT NOT NULL,
        article_title VARCHAR(255),
        article_content LONGTEXT,
        target_url VARCHAR(255),
        anchor_text VARCHAR(255),
        status ENUM('pending', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending',
        price DECIMAL(10,2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        completed_at TIMESTAMP NULL,
        FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (website_id) REFERENCES websites(id) ON DELETE CASCADE
    )");
    
    // FAQ table
    $pdo->exec("CREATE TABLE IF NOT EXISTS faqs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        question TEXT NOT NULL,
        answer TEXT NOT NULL,
        category VARCHAR(50),
        sort_order INT DEFAULT 0,
        status ENUM('active', 'inactive') DEFAULT 'active'
    )");
    
    // Insert sample data
    insertSampleData($pdo);
}

function insertSampleData($pdo) {
    // Check if data already exists
    $stmt = $pdo->query("SELECT COUNT(*) FROM websites");
    if ($stmt->fetchColumn() > 0) return;
    
    // Sample websites
    $websites = [
        ['domain' => 'cnn.com', 'url' => 'https://cnn.com', 'category' => 'News', 'niche' => 'General', 'traffic' => 2248, 'dr' => 29, 'da' => 36, 'price' => 2.99],
        ['domain' => 'times.com', 'url' => 'https://times.com', 'category' => 'Fashion', 'niche' => 'Fashion, Health', 'traffic' => 52712, 'dr' => 71, 'da' => 60, 'price' => 2.99],
        ['domain' => 'merriam-webster.com', 'url' => 'https://merriam-webster.com', 'category' => 'Automobiles', 'niche' => 'Automobiles, Beauty', 'traffic' => 81638249, 'dr' => 94, 'da' => 95, 'price' => 2.99],
        ['domain' => 'newsweek.com', 'url' => 'https://newsweek.com', 'category' => 'Business', 'niche' => 'Business, Home', 'traffic' => 27171510, 'dr' => 82, 'da' => 78, 'price' => 32.89],
        ['domain' => 'verywellhealth.com', 'url' => 'https://verywellhealth.com', 'category' => 'Beauty', 'niche' => 'Beauty, Business', 'traffic' => 19074, 'dr' => 77, 'da' => 64, 'price' => 8.97],
        ['domain' => 'techcrunch.com', 'url' => 'https://techcrunch.com', 'category' => 'Technology', 'niche' => 'Tech, Startup', 'traffic' => 1500000, 'dr' => 91, 'da' => 93, 'price' => 15.99],
        ['domain' => 'forbes.com', 'url' => 'https://forbes.com', 'category' => 'Business', 'niche' => 'Finance, Business', 'traffic' => 45000000, 'dr' => 95, 'da' => 96, 'price' => 49.99],
        ['domain' => 'healthline.com', 'url' => 'https://healthline.com', 'category' => 'Health', 'niche' => 'Health, Wellness', 'traffic' => 25000000, 'dr' => 92, 'da' => 91, 'price' => 25.99],
    ];
    
    $stmt = $pdo->prepare("INSERT INTO websites (user_id, url, domain, category, niche, monthly_traffic, dr, da, price, status) VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, 'active')");
    foreach ($websites as $site) {
        $stmt->execute([$site['url'], $site['domain'], $site['category'], $site['niche'], $site['traffic'], $site['dr'], $site['da'], $site['price']]);
    }
    
    // Sample blog posts
    $posts = [
        ['title' => 'How to Start a Blog in 2026: A Complete Guide', 'slug' => 'how-to-start-a-blog-2026', 'category' => 'Blogging', 'excerpt' => 'Learn the essential steps to launch a successful blog this year.'],
        ['title' => 'How to Build Trust Signals That Improve SEO', 'slug' => 'build-trust-signals-seo', 'category' => 'SEO', 'excerpt' => 'Discover proven strategies to build credibility and boost your rankings.'],
        ['title' => 'AI Search Citations: How AI Determines Trusted Sources', 'slug' => 'ai-search-citations', 'category' => 'SEO', 'excerpt' => 'Understanding how AI systems evaluate and cite sources.'],
        ['title' => 'Link Building Strategies That Work in 2026', 'slug' => 'link-building-strategies-2026', 'category' => 'Link Building', 'excerpt' => 'Modern approaches to building high-quality backlinks.'],
    ];
    
    $stmt = $pdo->prepare("INSERT INTO blog_posts (title, slug, category, excerpt, author, status) VALUES (?, ?, ?, ?, 'Grantoolkit Team', 'published')");
    foreach ($posts as $post) {
        $stmt->execute([$post['title'], $post['slug'], $post['category'], $post['excerpt']]);
    }
    
    // Sample FAQs
    $faqs = [
        ['question' => 'How quickly will my content be published?', 'answer' => 'Most Grantoolkit placements go live within 24-48 hours after order confirmation. Some publishers may take longer depending on their editorial schedule, but you will always see the estimated publication time before you place your order.', 'category' => 'General'],
        ['question' => 'What happens if a publisher removes my article?', 'answer' => 'We offer a placement guarantee. If a publisher removes your article within the agreed timeframe, we will either get it reinstated or provide a full refund.', 'category' => 'General'],
        ['question' => 'Can Grantoolkit help me choose the right sites?', 'answer' => 'Yes! Our team can provide recommendations based on your niche, budget, and SEO goals. Contact us for a free consultation.', 'category' => 'Support'],
        ['question' => 'Do I need to provide my own article?', 'answer' => 'You can provide your own article, or we can create one for you through our content writing service. Just select the content creation option when placing your order.', 'category' => 'Content'],
        ['question' => 'Are the backlinks permanent?', 'answer' => 'Most publishers guarantee permanent placements. The specific guarantee period is shown on each listing before you purchase.', 'category' => 'Links'],
        ['question' => 'What payment methods do you accept?', 'answer' => 'We accept credit cards, PayPal, and bank transfers for larger orders. All payments are processed securely.', 'category' => 'Payment'],
    ];
    
    $stmt = $pdo->prepare("INSERT INTO faqs (question, answer, category) VALUES (?, ?, ?)");
    foreach ($faqs as $faq) {
        $stmt->execute([$faq['question'], $faq['answer'], $faq['category']]);
    }
}

// Session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserRole() {
    return $_SESSION['user_role'] ?? null;
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function formatNumber($num) {
    if ($num >= 1000000) {
        return number_format($num / 1000000, 1) . 'M';
    } elseif ($num >= 1000) {
        return number_format($num / 1000, 1) . 'K';
    }
    return $num;
}
?>

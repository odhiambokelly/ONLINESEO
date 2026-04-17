<?php
$pageTitle = 'Home';
require_once 'includes/header.php';

// Get statistics
$stats = [
    'websites' => 121947,
    'orders' => 737394,
    'publishers' => 22750,
    'agencies' => 38996
];

// Get featured websites
try {
    $stmt = $pdo->query("SELECT * FROM websites WHERE status = 'active' ORDER BY RAND() LIMIT 5");
    $featuredWebsites = $stmt->fetchAll();
} catch(PDOException $e) {
    $featuredWebsites = [];
}

// Get recent blog posts
try {
    $stmt = $pdo->query("SELECT * FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC LIMIT 3");
    $recentPosts = $stmt->fetchAll();
} catch(PDOException $e) {
    $recentPosts = [];
}

// Get FAQs
try {
    $stmt = $pdo->query("SELECT * FROM faqs WHERE status = 'active' ORDER BY sort_order LIMIT 6");
    $faqs = $stmt->fetchAll();
} catch(PDOException $e) {
    $faqs = [];
}
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Guest Posts On Trusted Websites</h1>
            <p class="hero-subtitle">Publish guest posts with real publishers and clear pricing</p>
            <p class="hero-price">From Only <span>$2.99</span></p>
            <div class="hero-buttons">
                <a href="login.php" class="btn btn-white btn-lg">
                    <i class="fas fa-user"></i> Sign in Now
                </a>
                <a href="register.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-user-plus"></i> Create an Account
                </a>
            </div>
            <div class="hero-trust">
                <span>Trusted by:</span>
                <strong>38,996+</strong>
                <span>SEO agencies</span>
                <div class="trust-avatars">
                    <img src="https://ui-avatars.com/api/?name=John+Doe&background=random" alt="User">
                    <img src="https://ui-avatars.com/api/?name=Jane+Smith&background=random" alt="User">
                    <img src="https://ui-avatars.com/api/?name=Mike+Johnson&background=random" alt="User">
                    <img src="https://ui-avatars.com/api/?name=Sarah+Williams&background=random" alt="User">
                    <img src="https://ui-avatars.com/api/?name=David+Brown&background=random" alt="User">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fas fa-globe"></i>
                </div>
                <div class="stat-number" data-count="<?php echo $stats['websites']; ?>"><?php echo number_format($stats['websites']); ?></div>
                <div class="stat-label">Register Websites</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number" data-count="<?php echo $stats['orders']; ?>"><?php echo number_format($stats['orders']); ?></div>
                <div class="stat-label">Orders Delivered</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number" data-count="<?php echo $stats['publishers']; ?>"><?php echo number_format($stats['publishers']); ?></div>
                <div class="stat-label">Publishers & Writers</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-number" data-count="<?php echo $stats['agencies']; ?>"><?php echo number_format($stats['agencies']); ?></div>
                <div class="stat-label">SEO agencies</div>
            </div>
        </div>
    </div>
</section>

<!-- Marketplace Preview -->
<section class="section marketplace-preview">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Access <span>121,947</span> High-Authority Websites</h2>
            <p class="section-subtitle">Browse our curated directory of vetted publishers filtered by niche, location, audience size, and SEO metrics.</p>
        </div>
        
        <div class="marketplace-table-container">
            <div class="marketplace-header">
                <h3>Featured Websites</h3>
            </div>
            <table class="marketplace-table">
                <thead>
                    <tr>
                        <th>Websites</th>
                        <th>Categories</th>
                        <th>Monthly Traffic</th>
                        <th>DR & DA</th>
                        <th>Niches</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($featuredWebsites)): ?>
                        <?php foreach ($featuredWebsites as $site): ?>
                        <tr>
                            <td>
                                <div class="website-info">
                                    <img src="https://www.google.com/s2/favicons?domain=<?php echo $site['domain']; ?>&sz=32" alt="" class="website-favicon">
                                    <div>
                                        <div class="website-domain"><?php echo substr($site['domain'], 0, 15); ?>...</div>
                                        <span class="unlock-url"><i class="fas fa-lock"></i> Unlock URL</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="category-badge"><?php echo $site['category']; ?></span>
                            </td>
                            <td>
                                <div class="metric-box">
                                    <span class="metric-label">Language: <?php echo $site['language']; ?></span>
                                    <span class="metric-value"><?php echo number_format($site['monthly_traffic']); ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="dr-badge">DR: <?php echo $site['dr']; ?></span>
                                <span class="da-badge">DA: <?php echo $site['da']; ?></span>
                            </td>
                            <td>
                                <div class="niche-tags">
                                    <?php 
                                    $niches = explode(',', $site['niche']);
                                    $count = 0;
                                    foreach ($niches as $niche): 
                                        if ($count++ >= 2) break;
                                    ?>
                                    <span class="niche-tag"><?php echo trim($niche); ?></span>
                                    <?php endforeach; ?>
                                    <?php if (count($niches) > 2): ?>
                                    <span class="niche-tag more">+<?php echo count($niches) - 2; ?> more</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="price-cell">
                                <div class="price">$<?php echo number_format($site['price'], 2); ?></div>
                                <button class="btn-buy">Buy Post</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 2rem;">
                                <p>No websites available at the moment.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div style="text-align: center;">
            <a href="marketplace.php" class="view-all-link">
                View the full list <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="section how-it-works">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">A Workspace Built for <span>Seamless Outsourcing</span></h2>
            <p class="section-subtitle">Get started in minutes and scale your link building efforts effortlessly.</p>
        </div>
        
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h3 class="step-title">Sign Up & Explore</h3>
                <p class="step-description">Create your free Grantoolkit account and browse our curated directory of vetted publishers, filtered by niche, location, audience size, and SEO metrics.</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <h3 class="step-title">Launch Your Campaign</h3>
                <p class="step-description">Choose the sites that match your goals and submit your content or brief right inside the platform.</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <h3 class="step-title">Get Fast Placement</h3>
                <p class="step-description">Most campaigns go live in under 48 hours, so your message reaches your audience quickly.</p>
            </div>
            <div class="step-card">
                <div class="step-number">4</div>
                <h3 class="step-title">Enjoy Peace of Mind</h3>
                <p class="step-description">All placements include Grantoolkit's protection guarantee for the agreed term.</p>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="register.php" class="btn btn-primary btn-lg">Get Started Now</a>
        </div>
    </div>
</section>

<!-- Countries Section -->
<section class="section countries-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Promote Your Business Across <span>150 Countries</span> Worldwide</h2>
            <p class="section-subtitle">Target specific regions and reach your ideal audience globally.</p>
        </div>
        
        <div class="countries-tabs">
            <button class="country-tab active" data-region="america">America</button>
            <button class="country-tab" data-region="europe">Europe</button>
            <button class="country-tab" data-region="asia">Asia</button>
            <button class="country-tab" data-region="africa">Africa</button>
            <button class="country-tab" data-region="middle-east">Middle East</button>
        </div>
        
        <div class="countries-grid" data-region="america">
            <a href="marketplace.php?country=usa" class="country-item"><i class="fas fa-flag-usa"></i> USA</a>
            <a href="marketplace.php?country=canada" class="country-item"><i class="fas fa-maple-leaf"></i> Canada</a>
            <a href="marketplace.php?country=brazil" class="country-item"><i class="fas fa-globe-americas"></i> Brazil</a>
            <a href="marketplace.php?country=mexico" class="country-item"><i class="fas fa-pepper-hot"></i> Mexico</a>
            <a href="marketplace.php?country=argentina" class="country-item"><i class="fas fa-mountain"></i> Argentina</a>
            <a href="marketplace.php?country=chile" class="country-item"><i class="fas fa-wine-glass"></i> Chile</a>
            <a href="marketplace.php?country=colombia" class="country-item"><i class="fas fa-coffee"></i> Colombia</a>
            <a href="marketplace.php?country=peru" class="country-item"><i class="fas fa-hiking"></i> Peru</a>
        </div>
        
        <div class="countries-grid" data-region="europe" style="display: none;">
            <a href="marketplace.php?country=uk" class="country-item"><i class="fas fa-crown"></i> UK</a>
            <a href="marketplace.php?country=germany" class="country-item"><i class="fas fa-beer"></i> Germany</a>
            <a href="marketplace.php?country=france" class="country-item"><i class="fas fa-wine-bottle"></i> France</a>
            <a href="marketplace.php?country=italy" class="country-item"><i class="fas fa-pizza-slice"></i> Italy</a>
            <a href="marketplace.php?country=spain" class="country-item"><i class="fas fa-sun"></i> Spain</a>
            <a href="marketplace.php?country=netherlands" class="country-item"><i class="fas fa-windmill"></i> Netherlands</a>
            <a href="marketplace.php?country=sweden" class="country-item"><i class="fas fa-snowflake"></i> Sweden</a>
            <a href="marketplace.php?country=poland" class="country-item"><i class="fas fa-church"></i> Poland</a>
        </div>
        
        <div class="countries-grid" data-region="asia" style="display: none;">
            <a href="marketplace.php?country=india" class="country-item"><i class="fas fa-om"></i> India</a>
            <a href="marketplace.php?country=china" class="country-item"><i class="fas fa-dragon"></i> China</a>
            <a href="marketplace.php?country=japan" class="country-item"><i class="fas fa-torii-gate"></i> Japan</a>
            <a href="marketplace.php?country=singapore" class="country-item"><i class="fas fa-building"></i> Singapore</a>
            <a href="marketplace.php?country=thailand" class="country-item"><i class="fas fa-umbrella-beach"></i> Thailand</a>
            <a href="marketplace.php?country=vietnam" class="country-item"><i class="fas fa-motorcycle"></i> Vietnam</a>
            <a href="marketplace.php?country=indonesia" class="country-item"><i class="fas fa-island-tropical"></i> Indonesia</a>
            <a href="marketplace.php?country=philippines" class="country-item"><i class="fas fa-water"></i> Philippines</a>
        </div>
        
        <div class="countries-grid" data-region="africa" style="display: none;">
            <a href="marketplace.php?country=south-africa" class="country-item"><i class="fas fa-elephant"></i> South Africa</a>
            <a href="marketplace.php?country=nigeria" class="country-item"><i class="fas fa-music"></i> Nigeria</a>
            <a href="marketplace.php?country=kenya" class="country-item"><i class="fas fa-safari"></i> Kenya</a>
            <a href="marketplace.php?country=egypt" class="country-item"><i class="fas fa-pyramid"></i> Egypt</a>
            <a href="marketplace.php?country=ghana" class="country-item"><i class="fas fa-star"></i> Ghana</a>
            <a href="marketplace.php?country=morocco" class="country-item"><i class="fas fa-mosque"></i> Morocco</a>
        </div>
        
        <div class="countries-grid" data-region="middle-east" style="display: none;">
            <a href="marketplace.php?country=uae" class="country-item"><i class="fas fa-building"></i> UAE</a>
            <a href="marketplace.php?country=saudi-arabia" class="country-item"><i class="fas fa-oil-can"></i> Saudi Arabia</a>
            <a href="marketplace.php?country=israel" class="country-item"><i class="fas fa-star-of-david"></i> Israel</a>
            <a href="marketplace.php?country=turkey" class="country-item"><i class="fas fa-mosque"></i> Turkey</a>
            <a href="marketplace.php?country=qatar" class="country-item"><i class="fas fa-gem"></i> Qatar</a>
            <a href="marketplace.php?country=kuwait" class="country-item"><i class="fas fa-city"></i> Kuwait</a>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="section faq-section" id="faq">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Frequently Asked <span>Questions</span></h2>
            <p class="section-subtitle">Got questions? We've got answers.</p>
        </div>
        
        <div class="faq-list">
            <?php if (!empty($faqs)): ?>
                <?php foreach ($faqs as $index => $faq): ?>
                <div class="faq-item <?php echo $index === 0 ? 'active' : ''; ?>">
                    <button class="faq-question">
                        <?php echo $faq['question']; ?>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        <p><?php echo $faq['answer']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="faq-item active">
                    <button class="faq-question">
                        How quickly will my content be published?
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        <p>Most Grantoolkit placements go live within 24-48 hours after order confirmation. Some publishers may take longer depending on their editorial schedule, but you'll always see the estimated publication time before you place your order.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        What happens if a publisher removes my article?
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        <p>We offer a placement guarantee. If a publisher removes your article within the agreed timeframe, we'll either get it reinstated or provide a full refund.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        Can Grantoolkit help me choose the right sites?
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        <p>Yes! Our team can provide recommendations based on your niche, budget, and SEO goals. Contact us for a free consultation.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="faq.php" class="btn btn-outline">View All FAQs</a>
        </div>
    </div>
</section>

<!-- Blog Section -->
<section class="section blog-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Our <span>Blog</span></h2>
            <p class="section-subtitle">Latest insights on SEO, link building, and content marketing.</p>
        </div>
        
        <div class="blog-grid">
            <?php if (!empty($recentPosts)): ?>
                <?php foreach ($recentPosts as $post): ?>
                <article class="blog-card">
                    <div class="blog-image">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="blog-content">
                        <span class="blog-category"><?php echo $post['category']; ?></span>
                        <h3 class="blog-title"><?php echo $post['title']; ?></h3>
                        <div class="blog-meta">
                            <span><?php echo date('d M Y', strtotime($post['created_at'])); ?></span>
                            <a href="blog.php?slug=<?php echo $post['slug']; ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            <?php else: ?>
                <article class="blog-card">
                    <div class="blog-image">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="blog-content">
                        <span class="blog-category">Blogging</span>
                        <h3 class="blog-title">How to Start a Blog in 2026: A Complete Guide</h3>
                        <div class="blog-meta">
                            <span>07 Apr 2026</span>
                            <a href="blog.php" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
                <article class="blog-card">
                    <div class="blog-image">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="blog-content">
                        <span class="blog-category">SEO</span>
                        <h3 class="blog-title">How to Build Trust Signals That Improve SEO</h3>
                        <div class="blog-meta">
                            <span>20 Mar 2026</span>
                            <a href="blog.php" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
                <article class="blog-card">
                    <div class="blog-image">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="blog-content">
                        <span class="blog-category">SEO</span>
                        <h3 class="blog-title">AI Search Citations: How AI Determines Trusted Sources</h3>
                        <div class="blog-meta">
                            <span>04 Mar 2026</span>
                            <a href="blog.php" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
            <?php endif; ?>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="blog.php" class="btn btn-primary">View All Posts</a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section testimonials-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Loved by Customers <span>Worldwide</span></h2>
            <p class="section-subtitle">Let us handle the SEO, link building, and digital outreach so you can focus on what matters most: growing your business.</p>
        </div>
        
        <div class="testimonial-card">
            <p class="testimonial-quote">"Finally, a platform that connects me to real blogs with real results. Grantoolkit delivers every single time!"</p>
            <div class="testimonial-author">Carlos M.</div>
            <div class="testimonial-role">SEO Strategist</div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

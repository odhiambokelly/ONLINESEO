<?php
$pageTitle = 'FAQs';
require_once 'includes/header.php';

// Get all FAQs grouped by category
try {
    $stmt = $pdo->query("SELECT * FROM faqs WHERE status = 'active' ORDER BY category, sort_order");
    $allFaqs = $stmt->fetchAll();
    
    // Group by category
    $groupedFaqs = [];
    foreach ($allFaqs as $faq) {
        $cat = $faq['category'] ?: 'General';
        if (!isset($groupedFaqs[$cat])) {
            $groupedFaqs[$cat] = [];
        }
        $groupedFaqs[$cat][] = $faq;
    }
} catch(PDOException $e) {
    $groupedFaqs = [];
}

// Default FAQs if none in database
$defaultFaqs = [
    'General' => [
        ['question' => 'How quickly will my content be published?', 'answer' => 'Most Grantoolkit placements go live within 24-48 hours after order confirmation. Some publishers may take longer depending on their editorial schedule, but you will always see the estimated publication time before you place your order.'],
        ['question' => 'What happens if a publisher removes my article?', 'answer' => 'We offer a placement guarantee. If a publisher removes your article within the agreed timeframe, we will either get it reinstated or provide a full refund.'],
        ['question' => 'Can Grantoolkit help me choose the right sites?', 'answer' => 'Yes! Our team can provide recommendations based on your niche, budget, and SEO goals. Contact us for a free consultation.'],
    ],
    'Content' => [
        ['question' => 'Do I need to provide my own article?', 'answer' => 'You can provide your own article, or we can create one for you through our content writing service. Just select the content creation option when placing your order.'],
        ['question' => 'What are the content requirements?', 'answer' => 'Content should be original, well-written, and relevant to the target website\'s audience. Most publishers require at least 500 words, and the content should not be overly promotional.'],
        ['question' => 'Can I include images in my article?', 'answer' => 'Yes, most publishers accept images. We recommend including 1-2 relevant images to enhance your article. Make sure you have the rights to use any images you submit.'],
    ],
    'Links' => [
        ['question' => 'Are the backlinks permanent?', 'answer' => 'Most publishers guarantee permanent placements. The specific guarantee period is shown on each listing before you purchase. Typically, guarantees range from 6 months to lifetime.'],
        ['question' => 'Will publishers mark my links as "NoFollow"?', 'answer' => 'Each listing clearly indicates the type of links allowed. Most of our publishers offer DoFollow links, but some may use NoFollow depending on their editorial policies.'],
        ['question' => 'How many links can I include in one article?', 'answer' => 'The number of links allowed varies by publisher. Most allow 1-3 links per article. This information is displayed on each website listing.'],
    ],
    'Payment' => [
        ['question' => 'What payment methods do you accept?', 'answer' => 'We accept credit cards (Visa, MasterCard, American Express), PayPal, and bank transfers for larger orders. All payments are processed securely.'],
        ['question' => 'Is there a minimum order amount?', 'answer' => 'No, there is no minimum order amount. You can start with a single placement and scale up as needed.'],
        ['question' => 'Do you offer refunds?', 'answer' => 'Yes, we offer refunds if a publisher fails to deliver within the promised timeframe or if the placement does not meet the agreed specifications.'],
    ],
    'Account' => [
        ['question' => 'Is it free to create an account?', 'answer' => 'Yes, creating a buyer account is completely free. You only pay when you place an order.'],
        ['question' => 'Can I be both a buyer and a publisher?', 'answer' => 'Yes, you can have both buyer and publisher accounts, or you can contact us to upgrade your account to include both roles.'],
        ['question' => 'How do I become a publisher?', 'answer' => 'To become a publisher, register for an account and select "Publisher" as your role. Then submit your websites for review. Our team will vet your sites and approve them if they meet our quality standards.'],
    ],
];

// Use default FAQs if database is empty
if (empty($groupedFaqs)) {
    $groupedFaqs = $defaultFaqs;
}
?>

<section class="section faq-section" style="padding-top: 2rem;">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Frequently Asked <span>Questions</span></h2>
            <p class="section-subtitle">Find answers to common questions about Grantoolkit.</p>
        </div>
        
        <!-- Category Tabs -->
        <div style="display: flex; gap: 0.5rem; justify-content: center; margin-bottom: 3rem; flex-wrap: wrap;">
            <?php $first = true; foreach ($groupedFaqs as $category => $faqs): ?>
            <button class="category-badge faq-tab <?php echo $first ? 'active' : ''; ?>" 
                    data-category="<?php echo $category; ?>"
                    style="padding: 0.625rem 1.25rem; cursor: pointer; border: none; background: <?php echo $first ? 'var(--primary)' : 'var(--gray-100)'; ?>; color: <?php echo $first ? 'white' : 'var(--gray-600)'; ?>;">
                <?php echo $category; ?>
            </button>
            <?php $first = false; endforeach; ?>
        </div>
        
        <!-- FAQ Content -->
        <?php $first = true; foreach ($groupedFaqs as $category => $faqs): ?>
        <div class="faq-category-content" data-category="<?php echo $category; ?>" style="display: <?php echo $first ? 'block' : 'none'; ?>;">
            <div class="faq-list">
                <?php foreach ($faqs as $index => $faq): ?>
                <div class="faq-item <?php echo $index === 0 && $first ? 'active' : ''; ?>">
                    <button class="faq-question">
                        <?php echo is_array($faq) ? $faq['question'] : $faq['question']; ?>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        <p><?php echo is_array($faq) ? $faq['answer'] : $faq['answer']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php $first = false; endforeach; ?>
        
        <!-- Contact CTA -->
        <div style="margin-top: 4rem; text-align: center; padding: 3rem; background: var(--gray-100); border-radius: var(--radius-xl);">
            <h3 style="font-size: 1.5rem; font-weight: 700; color: var(--gray-900); margin-bottom: 1rem;">Still Have Questions?</h3>
            <p style="color: var(--gray-600); margin-bottom: 1.5rem;">Our support team is here to help. Reach out and we'll get back to you as soon as possible.</p>
            <a href="contact.php" class="btn btn-primary btn-lg">
                <i class="fas fa-envelope"></i> Contact Support
            </a>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // FAQ Category Tabs
    const tabs = document.querySelectorAll('.faq-tab');
    const contents = document.querySelectorAll('.faq-category-content');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            
            // Update tabs
            tabs.forEach(t => {
                t.style.background = 'var(--gray-100)';
                t.style.color = 'var(--gray-600)';
            });
            this.style.background = 'var(--primary)';
            this.style.color = 'white';
            
            // Update content
            contents.forEach(c => {
                if (c.getAttribute('data-category') === category) {
                    c.style.display = 'block';
                } else {
                    c.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>

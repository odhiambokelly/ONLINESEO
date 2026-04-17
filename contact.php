<?php
$pageTitle = 'Contact Us';
require_once 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // In a real application, you would send an email here
        // For now, we'll just show a success message
        $success = 'Thank you for your message! We will get back to you soon.';
    }
}
?>

<section class="section" style="padding-top: 2rem;">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Get in <span>Touch</span></h2>
            <p class="section-subtitle">Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
        </div>
        
        <div class="contact-grid">
            <!-- Contact Info -->
            <div class="contact-info">
                <h3>Contact Information</h3>
                <p>Reach out to us through any of these channels. Our team is ready to help!</p>
                
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>Email</h4>
                        <p>support@grantoolkit.com</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h4>Phone</h4>
                        <p>+1 (555) 123-4567</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h4>Address</h4>
                        <p>123 SEO Street<br>Digital City, DC 10001<br>United States</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h4>Business Hours</h4>
                        <p>Monday - Friday: 9AM - 6PM EST<br>Weekend: Closed</p>
                    </div>
                </div>
                
                <div style="margin-top: 2rem;">
                    <h4 style="margin-bottom: 1rem;">Follow Us</h4>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form">
                <h3>Send us a Message</h3>
                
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
                <?php endif; ?>
                
                <form method="POST" action="" data-validate>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Your Name *</label>
                            <input type="text" name="name" class="form-input" placeholder="John Doe" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-input" placeholder="john@example.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Subject *</label>
                        <select name="subject" class="form-input" required>
                            <option value="">Select a subject</option>
                            <option value="general" <?php echo isset($_POST['subject']) && $_POST['subject'] === 'general' ? 'selected' : ''; ?>>General Inquiry</option>
                            <option value="support" <?php echo isset($_POST['subject']) && $_POST['subject'] === 'support' ? 'selected' : ''; ?>>Technical Support</option>
                            <option value="sales" <?php echo isset($_POST['subject']) && $_POST['subject'] === 'sales' ? 'selected' : ''; ?>>Sales Question</option>
                            <option value="billing" <?php echo isset($_POST['subject']) && $_POST['subject'] === 'billing' ? 'selected' : ''; ?>>Billing Issue</option>
                            <option value="partnership" <?php echo isset($_POST['subject']) && $_POST['subject'] === 'partnership' ? 'selected' : ''; ?>>Partnership Opportunity</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Message *</label>
                        <textarea name="message" class="form-input" placeholder="How can we help you?" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block btn-lg">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="section" style="padding-top: 0;">
    <div class="container">
        <div style="background: var(--gray-100); border-radius: var(--radius-xl); height: 400px; display: flex; align-items: center; justify-content: center; flex-direction: column; color: var(--gray-500);">
            <i class="fas fa-map-marked-alt" style="font-size: 4rem; margin-bottom: 1rem;"></i>
            <p>Interactive Map Coming Soon</p>
        </div>
    </div>
</section>

<!-- Quick Links -->
<section class="section" style="background: var(--gray-100);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Other Ways to <span>Connect</span></h2>
            <p class="section-subtitle">Find quick answers or connect with our community.</p>
        </div>
        
        <div class="values-grid" style="grid-template-columns: repeat(3, 1fr);">
            <div class="value-card" style="text-align: center;">
                <i class="fas fa-question-circle" style="color: var(--primary);"></i>
                <h3>Help Center</h3>
                <p>Browse our comprehensive knowledge base for quick answers.</p>
                <a href="faq.php" class="btn btn-outline" style="margin-top: 1rem;">Visit FAQ</a>
            </div>
            <div class="value-card" style="text-align: center;">
                <i class="fas fa-comments" style="color: var(--secondary);"></i>
                <h3>Live Chat</h3>
                <p>Chat with our support team in real-time during business hours.</p>
                <a href="#" class="btn btn-outline" style="margin-top: 1rem;">Start Chat</a>
            </div>
            <div class="value-card" style="text-align: center;">
                <i class="fas fa-users" style="color: var(--accent);"></i>
                <h3>Community</h3>
                <p>Join our community forum to connect with other users.</p>
                <a href="#" class="btn btn-outline" style="margin-top: 1rem;">Join Community</a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

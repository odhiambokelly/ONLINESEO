# Grantoolkit - Link Building Marketplace

Grantoolkit is a comprehensive link building and guest posting marketplace platform built with PHP and HTML. It connects website owners (publishers) with businesses and SEO agencies (buyers) looking to build high-quality backlinks.

## Features

### For Buyers
- Browse 120,000+ high-authority websites
- Filter by category, DR, DA, traffic, and price
- Place orders with custom content
- Track order status in real-time
- Dashboard with spending analytics

### For Publishers
- List websites for sale
- Set custom pricing
- Manage orders from buyers
- Track earnings and withdrawals
- Dashboard with performance metrics

### General Features
- User registration and authentication
- Responsive design for all devices
- FAQ section with categorized questions
- Blog with SEO and link building tips
- Contact form for support
- Admin dashboard (coming soon)

## Pages

| Page | Description |
|------|-------------|
| `index.php` | Homepage with hero, stats, featured websites, and testimonials |
| `marketplace.php` | Browse and filter all available websites |
| `blog.php` | Blog posts and articles |
| `about.php` | About the company and team |
| `faq.php` | Frequently asked questions |
| `contact.php` | Contact form and information |
| `login.php` | User login |
| `register.php` | User registration (buyer/publisher) |
| `dashboard.php` | User dashboard with stats and recent orders |
| `profile.php` | Profile settings and password change |
| `orders.php` | View all orders |
| `order.php` | Place a new order |
| `my-websites.php` | Publisher's website listings |
| `earnings.php` | Publisher's earnings overview |
| `logout.php` | Logout functionality |

## Installation

### Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mod_rewrite enabled (for Apache)

### Setup Steps

1. **Clone or download the project** to your web server directory

2. **Create a MySQL database** named `grantoolkit`

3. **Configure database connection** in `includes/db.php`:
   ```php
   $host = 'localhost';
   $dbname = 'grantoolkit';
   $username = 'your_mysql_username';
   $password = 'your_mysql_password';
   ```

4. **The database tables will be created automatically** on first run

5. **Sample data will be inserted automatically** including:
   - 8 sample websites
   - 4 sample blog posts
   - 6 sample FAQs

6. **Access the website** at `http://your-domain.com/`

## Directory Structure

```
grantoolkit/
├── includes/
│   ├── db.php          # Database connection and helper functions
│   ├── header.php      # Shared header component
│   └── footer.php      # Shared footer component
├── css/
│   └── style.css       # Main stylesheet
├── js/
│   └── main.js         # JavaScript functionality
├── images/             # Image assets
├── index.php           # Homepage
├── marketplace.php     # Website marketplace
├── blog.php            # Blog page
├── about.php           # About page
├── faq.php             # FAQ page
├── contact.php         # Contact page
├── login.php           # Login page
├── register.php        # Registration page
├── dashboard.php       # User dashboard
├── profile.php         # Profile settings
├── orders.php          # Orders list
├── order.php           # Place order
├── my-websites.php     # Publisher websites
├── earnings.php        # Publisher earnings
├── logout.php          # Logout
└── README.md           # This file
```

## Database Schema

### Tables

**users**
- id, username, email, password, role, full_name, company, created_at

**websites**
- id, user_id, url, domain, category, niche, language, monthly_traffic, dr, da, price, status

**orders**
- id, buyer_id, website_id, article_title, article_content, target_url, anchor_text, status, price, created_at

**blog_posts**
- id, title, slug, excerpt, content, category, author, status, created_at

**faqs**
- id, question, answer, category, sort_order, status

## Security Features

- Password hashing with bcrypt
- SQL injection prevention with prepared statements
- XSS protection with htmlspecialchars
- CSRF protection ready (tokens can be added)
- Session management
- Input validation and sanitization

## Customization

### Colors
Edit CSS variables in `css/style.css`:
```css
:root {
    --primary: #2563eb;
    --secondary: #10b981;
    --accent: #f59e0b;
    --dark: #0f172a;
    /* ... */
}
```

### Logo
Replace the logo in `includes/header.php`:
```html
<a href="index.php" class="logo">
    <span class="logo-icon">G</span>
    <span class="logo-text">rantoolkit</span>
</a>
```

### Content
- Edit sample data in `includes/db.php` function `insertSampleData()`
- Modify page content directly in respective PHP files

## License

This project is open source and available under the MIT License.

## Support

For support, please contact us at support@grantoolkit.com or use the contact form on the website.

## Credits

- Font Awesome for icons
- Google Fonts for typography
- UI Avatars for placeholder avatars

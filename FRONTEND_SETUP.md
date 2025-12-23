# Front-end Website Setup with PHP

## 🚀 Quick Start

### Start the Front-end Server

```bash
cd /Users/ridmashehan/Downloads/Mentor-1.0.0
./start-frontend.sh
```

Or manually:
```bash
php -S localhost:3000
```

Then open: **http://localhost:3000**

---

## 📁 Structure

```
Mentor-1.0.0/
├── index.php              # Home page
├── about.php              # About page (to be created)
├── courses.php            # Courses page (to be created)
├── contact.php            # Contact page (to be created)
├── config/
│   └── config.php        # Configuration & database helpers
├── includes/
│   ├── header.php        # Reusable header component
│   └── footer.php        # Reusable footer component
├── assets/               # CSS, JS, images (existing)
└── admin/                # Admin panel (separate)
```

---

## ✅ What's Done

- ✅ Configuration file with database connection
- ✅ Reusable header component
- ✅ Reusable footer component
- ✅ Home page (index.php) with dynamic content
- ✅ Helper functions to get content from database
- ✅ Server startup script

---

## 📝 To Complete Setup

### 1. Create Other Pages

You need to create PHP versions of:
- `about.php` - About page
- `courses.php` - Courses listing
- `trainers.php` - Trainers page
- `events.php` - Events page
- `pricing.php` - Pricing page
- `contact.php` - Contact page
- `course-details.php` - Course detail page

### 2. How to Create a Page

Example for `about.php`:

```php
<?php
require_once __DIR__ . '/config/config.php';

$pageTitle = 'About Us';
$pageDescription = 'Learn more about us';
$bodyClass = 'about-page';

include __DIR__ . '/includes/header.php';
?>

<!-- Your page content here -->
<section class="section">
  <div class="container">
    <h1>About Us</h1>
    <p>Content here...</p>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
```

---

## 🔗 Integration with Admin Panel

The front-end website automatically pulls content from the database:

- **Courses** - Displayed from `content` table where `type='course'` and `status='published'`
- **Settings** - Site name, description, email from `settings` table
- **Pages** - Any content with `type='page'` can be displayed

---

## 🎨 Features

- ✅ **Dynamic Content** - Pulls from database
- ✅ **Reusable Components** - Header & Footer
- ✅ **Clean URLs** - PHP files (can add .htaccess for cleaner URLs)
- ✅ **Database Integration** - Uses same database as admin panel
- ✅ **Responsive Design** - Original Bootstrap template maintained

---

## 📝 Next Steps

1. **Start the server:**
   ```bash
   ./start-frontend.sh
   ```

2. **Create remaining pages** by converting HTML files to PHP

3. **Add content via admin panel** at http://localhost:8000/admin

4. **Content will appear on front-end** automatically!

---

## 🔧 Configuration

Edit `config/config.php` to:
- Change site URL
- Adjust database settings (uses admin panel's database)
- Modify site name and settings

---

## 💡 Tips

- Content created in admin panel with `type='course'` and `status='published'` will show on front-end
- Use the admin panel to manage all website content
- Original HTML files are preserved - you can reference them when creating PHP versions


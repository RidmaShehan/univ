# Project Structure Documentation

## Directory Overview

### `/public`
Public entry point for the website. Contains routing logic for public pages.

**Files:**
- `index.php` - Public router that handles page requests

### `/admin`
Complete admin panel with authentication and content management.

**Structure:**
```
admin/
├── index.php              # Admin entry point and router
├── pages/                 # Admin page views
│   ├── auth/
│   │   └── login.php      # Login page
│   ├── dashboard/
│   │   └── index.php      # Dashboard
│   ├── users/
│   │   ├── index.php      # Users list
│   │   └── form.php       # User form (create/edit)
│   ├── content/
│   │   ├── index.php      # Content list
│   │   └── form.php       # Content form
│   ├── settings/
│   │   └── index.php      # Settings page
│   └── layouts/
│       └── main.php       # Main admin layout
├── components/            # Reusable admin components
│   ├── header.php        # Admin header
│   ├── sidebar.php       # Admin sidebar
│   ├── navbar.php        # Admin navbar
│   ├── footer.php        # Admin footer
│   └── modals.php        # Modal components
├── app/                  # Admin application logic
│   ├── config/           # Configuration
│   ├── controllers/      # Controllers
│   ├── models/           # Models
│   ├── services/         # Services
│   ├── middlewares/      # Middleware
│   └── core/             # Core classes
├── assets/               # Admin assets
│   ├── css/
│   ├── js/
│   └── images/
└── uploads/              # Uploaded files
```

### `/app`
Core application logic following MVC pattern.

**Structure:**
```
app/
├── Controllers/          # Request handlers
│   ├── BaseController.php
│   └── ContentController.php
├── Models/              # Data models
│   ├── ContentModel.php
│   └── UserModel.php
├── Services/            # Business logic services
│   └── DatabaseService.php
└── Helpers/             # Utility functions
    └── Helper.php
```

### `/api`
RESTful API endpoints for AJAX operations.

**Files:**
- `index.php` - API router handling all API requests

**Endpoints:**
- `/api/content` - Content CRUD
- `/api/users` - User CRUD
- `/api/settings` - Settings management

### `/config`
Configuration files.

**Files:**
- `config.php` - Main application configuration
- `database.php` - Database connection settings

### `/includes`
Frontend reusable components.

**Files:**
- `header.php` - Site header (includes HTML head, navigation)
- `footer.php` - Site footer
- `navbar.php` - Navigation menu component

### Root PHP Files
Converted HTML pages to PHP:

- `index.php` - Home page
- `about.php` - About page
- `courses.php` - Courses listing
- `course-details.php` - Individual course page
- `trainers.php` - Trainers page
- `events.php` - Events page
- `pricing.php` - Pricing page
- `contact.php` - Contact page

## Database Schema

### Tables

1. **users** - Admin users
   - id, username, email, password, full_name, role, status, etc.

2. **content** - Website content
   - id, title, slug, content, excerpt, type, status, featured_image, etc.

3. **settings** - Site settings
   - id, key, value, type, group, description

4. **activity_log** - Activity tracking
   - id, user_id, action, model, model_id, description, ip_address, etc.

## Component Usage

### Frontend Components

**Header:**
```php
<?php
$pageTitle = 'Page Title';
$pageDescription = 'Page description';
$bodyClass = 'page-class';
include __DIR__ . '/includes/header.php';
?>
```

**Footer:**
```php
<?php include __DIR__ . '/includes/footer.php'; ?>
```

**Navbar:**
Automatically included in header.php

### Admin Components

All admin components are included in the main layout:
```php
<?php require __DIR__ . '/../../components/header.php'; ?>
<?php require __DIR__ . '/../../components/sidebar.php'; ?>
<?php require __DIR__ . '/../../components/navbar.php'; ?>
```

## File Naming Conventions

- **Controllers:** PascalCase (e.g., `ContentController.php`)
- **Models:** PascalCase (e.g., `UserModel.php`)
- **Views:** lowercase with hyphens (e.g., `user-form.php`)
- **Config files:** lowercase (e.g., `database.php`)
- **Helper functions:** PascalCase class names

## Security Considerations

1. All database queries use PDO prepared statements
2. CSRF tokens required for form submissions
3. Input sanitization via Helper::sanitize()
4. Password hashing with bcrypt
5. Session-based authentication
6. Protected admin routes via middleware

## Adding New Features

### New Page
1. Create PHP file in root
2. Include header/footer components
3. Add route if using router

### New Model
1. Create file in `app/Models/`
2. Extend base functionality
3. Use DatabaseService for queries

### New API Endpoint
1. Add route in `api/index.php`
2. Create handler function
3. Return JSON responses

### New Admin Feature
1. Create controller in `admin/app/controllers/`
2. Create view in `admin/pages/`
3. Add route in `admin/routes/web.php`


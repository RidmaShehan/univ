# Quick Start Guide

## Installation Steps

1. **Database Setup**
   ```bash
   mysql -u root -p
   CREATE DATABASE mentor_admin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   exit
   mysql -u root -p mentor_admin < admin/app/config/database.sql
   ```

2. **Configure Database**
   - Edit `admin/app/config/database.php`
   - Update: host, dbname, username, password

3. **Set Permissions**
   ```bash
   chmod 755 admin/uploads
   ```

4. **Access Admin Panel**
   - URL: `http://your-domain.com/admin`
   - Login: admin@mentor.com / admin123

## File Structure Overview

```
admin/
├── index.php              # Entry point
├── .htaccess              # URL rewriting
├── routes/web.php         # All routes defined here
│
├── app/
│   ├── config/            # Configuration files
│   ├── controllers/       # Request handlers
│   ├── models/            # Database models
│   ├── services/          # Business logic services
│   ├── middlewares/       # Auth & role checks
│   └── core/              # Base classes
│
├── pages/                 # View templates
│   ├── layouts/           # Main layout
│   ├── dashboard/         # Dashboard views
│   ├── users/             # User management
│   ├── content/           # Content management
│   └── settings/          # Settings page
│
└── components/            # Reusable UI components
```

## Key Features

✅ **Authentication System**
- Login/Logout
- Session management
- Password hashing (bcrypt)

✅ **User Management**
- CRUD operations
- Role-based access (Admin/Editor)
- Avatar uploads

✅ **Content Management**
- Create/Edit/Delete content
- Multiple content types (Page, Post, Course, Event)
- Featured image uploads
- SEO fields (meta title, description)

✅ **Security**
- CSRF protection
- Prepared statements (PDO)
- Input sanitization
- File upload validation

✅ **UI Components**
- Responsive sidebar
- Top navbar
- Flash messages
- Modals
- Tables with pagination

## Common Tasks

### Add a New Route

Edit `routes/web.php`:
```php
$router->get('/my-page', 'MyController@index');
```

### Add a New Controller

Create `app/controllers/MyController.php`:
```php
<?php
namespace App\Controllers;
use App\Core\BaseController;
use App\Middlewares\AuthMiddleware;

class MyController extends BaseController
{
    public function __construct() {
        parent::__construct();
        AuthMiddleware::handle();
    }
    
    public function index() {
        $this->render('my/index', ['title' => 'My Page']);
    }
}
```

### Add a New Model

Create `app/models/MyModel.php`:
```php
<?php
namespace App\Models;
use App\Core\BaseModel;

class MyModel extends BaseModel
{
    protected $table = 'my_table';
}
```

## Troubleshooting

**404 Errors?**
- Check `.htaccess` exists
- Verify mod_rewrite enabled
- Check BASE_URL in config.php

**Database Errors?**
- Verify credentials in `database.php`
- Check database exists
- Ensure user has permissions

**Upload Errors?**
- Check `uploads/` directory permissions
- Verify PHP upload settings

## Next Steps

1. Change default admin password
2. Configure your database settings
3. Customize UI colors in `assets/css/admin.css`
4. Add more content types as needed
5. Extend with additional features


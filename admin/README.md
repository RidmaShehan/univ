# Mentor Admin Panel

A full-featured, enterprise-ready admin panel built with PHP, following MVC architecture and modern best practices.

## Features

- ✅ **Session-based Authentication** - Secure login/logout system
- ✅ **Role-based Access Control** - Admin and Editor roles
- ✅ **User Management** - Complete CRUD operations for users
- ✅ **Content Management** - Manage website content (pages, posts, courses, events)
- ✅ **System Settings** - Configurable system settings
- ✅ **Activity Logging** - Track all user activities
- ✅ **File Upload** - Secure image uploads with validation
- ✅ **CSRF Protection** - Built-in CSRF token validation
- ✅ **Clean URLs** - SEO-friendly routing
- ✅ **Responsive Design** - TailAdmin (Tailwind CSS) based UI
- ✅ **Component-based** - Reusable UI components

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache with mod_rewrite enabled
- PDO extension enabled

## Installation

### 1. Database Setup

1. Create a MySQL database:
```sql
CREATE DATABASE mentor_admin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Import the database schema:
```bash
mysql -u root -p mentor_admin < admin/app/config/database.sql
```

Or import the SQL file through phpMyAdmin.

### 2. Configuration

1. Update database credentials in `admin/app/config/database.php`:
```php
return [
    'host' => 'localhost',
    'dbname' => 'mentor_admin',
    'username' => 'your_username',
    'password' => 'your_password',
    // ...
];
```

2. Update base URL in `admin/app/config/config.php` if needed:
```php
define('BASE_URL', '/admin'); // Change if your admin panel is in a different location
```

### 3. File Permissions

Ensure the uploads directory is writable:
```bash
chmod 755 admin/uploads
```

### 4. Web Server Configuration

#### Apache

Ensure `.htaccess` is enabled and mod_rewrite is active. The `.htaccess` file is already included in the `admin` directory.

#### Nginx

Add this configuration to your Nginx server block:
```nginx
location /admin {
    try_files $uri $uri/ /admin/index.php?$query_string;
}
```

## Default Login Credentials

After installation, you can login with:

- **Email:** admin@mentor.com
- **Password:** admin123

**⚠️ IMPORTANT:** Change the default password immediately after first login!

## Directory Structure

```
admin/
├── app/
│   ├── config/          # Configuration files
│   ├── controllers/     # Controllers (MVC)
│   ├── core/            # Core classes (Router, BaseController, BaseModel)
│   ├── middlewares/     # Authentication & Role middlewares
│   ├── models/          # Database models
│   └── services/        # Services (Database, Security, FileUpload)
├── assets/
│   ├── css/             # Stylesheets
│   ├── js/              # JavaScript files
│   └── images/          # Images
├── components/          # Reusable UI components
├── pages/               # View templates
│   ├── auth/            # Authentication views
│   ├── content/         # Content management views
│   ├── dashboard/       # Dashboard views
│   ├── layouts/         # Layout templates
│   ├── settings/        # Settings views
│   └── users/           # User management views
├── routes/              # Route definitions
├── uploads/             # Uploaded files
├── .htaccess           # Apache configuration
├── index.php           # Entry point
└── README.md           # This file
```

## Usage

### Accessing the Admin Panel

Navigate to: `http://your-domain.com/admin`

### Creating a New User

1. Login as admin
2. Navigate to **Users** → **Add User**
3. Fill in the form and submit

### Managing Content

1. Navigate to **Content** → **Add Content**
2. Fill in the content details
3. Choose content type (Page, Post, Course, Event)
4. Set status (Draft, Published, Archived)
5. Upload featured image (optional)
6. Save

### System Settings

1. Navigate to **Settings** (Admin only)
2. Update system settings
3. Save changes

## Security Features

- **Prepared Statements:** All database queries use PDO prepared statements
- **CSRF Protection:** All forms include CSRF tokens
- **Password Hashing:** Uses bcrypt with cost factor 12
- **Input Sanitization:** All user inputs are sanitized
- **File Upload Validation:** MIME type and size validation
- **Session Security:** Secure session configuration
- **Role-based Access:** Middleware protection for admin routes

## Extending the System

### Adding a New Controller

1. Create a new file in `app/controllers/`:
```php
<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Middlewares\AuthMiddleware;

class MyController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::handle();
    }

    public function index()
    {
        $this->render('my/index', ['title' => 'My Page']);
    }
}
```

2. Add route in `routes/web.php`:
```php
$router->get('/my', 'MyController@index');
```

### Adding a New Model

1. Create a new file in `app/models/`:
```php
<?php
namespace App\Models;

use App\Core\BaseModel;

class MyModel extends BaseModel
{
    protected $table = 'my_table';
    protected $primaryKey = 'id';
}
```

## Troubleshooting

### 404 Errors

- Ensure mod_rewrite is enabled
- Check `.htaccess` file exists
- Verify BASE_URL in config.php matches your setup

### Database Connection Errors

- Verify database credentials in `database.php`
- Ensure MySQL service is running
- Check database exists and user has permissions

### File Upload Issues

- Check `uploads/` directory permissions (should be 755 or 777)
- Verify PHP upload_max_filesize and post_max_size settings
- Check file type is in allowed list

### Session Issues

- Ensure session directory is writable
- Check PHP session configuration
- Verify session name doesn't conflict

## License

This admin panel is built for the Mentor template project.

## Support

For issues or questions, please refer to the code comments or create an issue in the repository.


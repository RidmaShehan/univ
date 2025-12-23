# Setup Guide

## Quick Start

### 1. Database Setup

```bash
# Create database
mysql -u root -p -e "CREATE DATABASE mentor_admin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Import schema
mysql -u root -p mentor_admin < admin/app/config/database.sql
```

Or manually:
1. Open MySQL client
2. Create database: `CREATE DATABASE mentor_admin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`
3. Import `admin/app/config/database.sql`

### 2. Configuration

Edit `config/database.php`:
```php
return [
    'host' => 'localhost',
    'dbname' => 'mentor_admin',
    'username' => 'your_username',
    'password' => 'your_password',
    // ...
];
```

### 3. Start Server

**Option 1: PHP Built-in Server**
```bash
php -S localhost:8000
```

**Option 2: Apache/Nginx**
- Point document root to project directory
- Ensure mod_rewrite is enabled (for Apache)

### 4. Access

- **Frontend:** http://localhost:8000
- **Admin Panel:** http://localhost:8000/admin
  - Username: `admin`
  - Password: `admin123`

## File Permissions

Ensure uploads directory is writable:
```bash
chmod 755 admin/uploads
```

## Troubleshooting

### Database Connection Error
- Check credentials in `config/database.php`
- Verify MySQL service is running
- Ensure database exists

### 404 Errors
- Check web server configuration
- Verify .htaccess (if using Apache)
- Check file paths in includes

### Admin Login Issues
- Verify database was imported correctly
- Check default admin user exists
- Clear browser cookies/session

### Upload Errors
- Check `admin/uploads` directory permissions
- Verify PHP upload settings in php.ini
- Check file size limits

## Production Deployment

1. **Security:**
   - Change default admin password
   - Update database credentials
   - Set `APP_ENV` to `production` in config
   - Disable error display

2. **Performance:**
   - Enable PHP opcache
   - Use CDN for static assets
   - Configure caching

3. **Backup:**
   - Regular database backups
   - Backup uploads directory
   - Version control for code


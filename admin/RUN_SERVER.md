# How to Run the PHP Admin Panel Server

## Quick Start (PHP Built-in Server)

### Step 1: Setup Database

1. **Create the database:**
   ```bash
   mysql -u root -p
   CREATE DATABASE mentor_admin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   exit
   ```

2. **Import the schema:**
   ```bash
   mysql -u root -p mentor_admin < admin/app/config/database.sql
   ```

### Step 2: Configure Database

Edit `admin/app/config/database.php`:
```php
return [
    'host' => 'localhost',
    'dbname' => 'mentor_admin',
    'username' => 'root',        // Change to your MySQL username
    'password' => '',            // Change to your MySQL password
    'charset' => 'utf8mb4',
    // ...
];
```

### Step 3: Set Permissions

```bash
chmod 755 admin/uploads
```

### Step 4: Start PHP Built-in Server

**Option A: Run from project root (Recommended)**
```bash
cd /Users/ridmashehan/Downloads/Mentor-1.0.0
php -S localhost:8000 -t admin admin/index.php
```

**Option B: Run from admin directory**
```bash
cd /Users/ridmashehan/Downloads/Mentor-1.0.0/admin
php -S localhost:8000
```

**Option C: Run on different port**
```bash
php -S localhost:8080 -t admin admin/index.php
```

### Step 5: Access the Admin Panel

Open your browser and go to:
```
http://localhost:8000
```

**Default Login Credentials:**
- Email: `admin@mentor.com`
- Password: `admin123`

---

## Alternative: Using Apache/Nginx (Production)

### Apache Setup

1. **Enable mod_rewrite:**
   ```bash
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

2. **Create Virtual Host** (edit `/etc/apache2/sites-available/admin.conf`):
   ```apache
   <VirtualHost *:80>
       ServerName admin.local
       DocumentRoot /Users/ridmashehan/Downloads/Mentor-1.0.0/admin
       
       <Directory /Users/ridmashehan/Downloads/Mentor-1.0.0/admin>
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

3. **Enable the site:**
   ```bash
   sudo a2ensite admin.conf
   sudo systemctl restart apache2
   ```

4. **Add to /etc/hosts:**
   ```
   127.0.0.1 admin.local
   ```

5. **Access:** `http://admin.local`

### Nginx Setup

1. **Create config** (`/etc/nginx/sites-available/admin`):
   ```nginx
   server {
       listen 80;
       server_name admin.local;
       root /Users/ridmashehan/Downloads/Mentor-1.0.0/admin;
       index index.php;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location ~ \.php$ {
           fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
           fastcgi_index index.php;
           fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
           include fastcgi_params;
       }
   }
   ```

2. **Enable site:**
   ```bash
   sudo ln -s /etc/nginx/sites-available/admin /etc/nginx/sites-enabled/
   sudo nginx -t
   sudo systemctl restart nginx
   ```

---

## Troubleshooting

### Port Already in Use
```bash
# Find process using port 8000
lsof -i :8000

# Kill the process
kill -9 <PID>

# Or use different port
php -S localhost:8080 -t admin admin/index.php
```

### Database Connection Error
- Check MySQL is running: `sudo systemctl status mysql`
- Verify credentials in `database.php`
- Ensure database exists: `mysql -u root -p -e "SHOW DATABASES;"`

### 404 Errors
- Ensure you're accessing the correct URL
- Check `.htaccess` file exists in `admin/` directory
- For PHP built-in server, use: `php -S localhost:8000 -t admin admin/index.php`

### Permission Errors
```bash
chmod -R 755 admin/uploads
chmod 644 admin/.htaccess
```

### Session Errors
```bash
# Check PHP session directory is writable
ls -la /var/lib/php/sessions
sudo chmod 1733 /var/lib/php/sessions
```

---

## Development vs Production

### Development (PHP Built-in Server)
- ✅ Quick setup
- ✅ No configuration needed
- ✅ Good for testing
- ❌ Not for production
- ❌ Limited features

### Production (Apache/Nginx)
- ✅ Full featured
- ✅ Better performance
- ✅ Production ready
- ❌ Requires configuration
- ❌ More setup needed

---

## Quick Commands Reference

```bash
# Start server
php -S localhost:8000 -t admin admin/index.php

# Start on different port
php -S localhost:8080 -t admin admin/index.php

# Start with specific host
php -S 0.0.0.0:8000 -t admin admin/index.php

# Check PHP version
php -v

# Check if MySQL is running
sudo systemctl status mysql

# Test database connection
mysql -u root -p mentor_admin
```

---

## Next Steps After Starting Server

1. ✅ Access `http://localhost:8000`
2. ✅ Login with default credentials
3. ✅ **Change the default admin password immediately!**
4. ✅ Configure your database settings
5. ✅ Start managing users and content

---

## Notes

- The PHP built-in server is **NOT recommended for production**
- Always change default passwords in production
- Use HTTPS in production environments
- Keep your database credentials secure
- Regularly backup your database


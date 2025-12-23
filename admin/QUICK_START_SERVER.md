# Quick Start - Run PHP Server

## 🚀 Fastest Way to Start

### Method 1: Use the Startup Script (Easiest)

```bash
cd /Users/ridmashehan/Downloads/Mentor-1.0.0/admin
./start-server.sh
```

Or with custom port:
```bash
./start-server.sh 8080
```

### Method 2: Manual PHP Command

```bash
cd /Users/ridmashehan/Downloads/Mentor-1.0.0/admin
php -S localhost:8000 -t . index.php
```

### Method 3: From Project Root

```bash
cd /Users/ridmashehan/Downloads/Mentor-1.0.0
php -S localhost:8000 -t admin admin/index.php
```

---

## ⚙️ Before Running - Setup Required

### 1. Database Setup (One-time)

```bash
# Create database
mysql -u root -p
CREATE DATABASE mentor_admin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit

# Import schema
mysql -u root -p mentor_admin < admin/app/config/database.sql
```

### 2. Configure Database

Edit `admin/app/config/database.php`:
```php
'username' => 'root',      // Your MySQL username
'password' => 'your_password',  // Your MySQL password
```

### 3. Set Permissions

```bash
chmod 755 admin/uploads
```

---

## 🌐 Access the Admin Panel

Once server is running:
- **URL:** http://localhost:8000
- **Login:** admin@mentor.com
- **Password:** admin123

---

## 🛑 Stop the Server

Press `Ctrl + C` in the terminal

---

## 🔧 Troubleshooting

**Port already in use?**
```bash
# Use different port
php -S localhost:8080 -t . index.php
```

**Database connection error?**
- Check MySQL is running: `brew services list` (on macOS)
- Verify credentials in `database.php`
- Ensure database exists

**404 errors?**
- Make sure you're in the `admin` directory
- Or use: `php -S localhost:8000 -t admin admin/index.php`

---

## 📝 Notes

- PHP built-in server is for **development only**
- Not recommended for production
- Default password should be changed after first login


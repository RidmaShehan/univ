# Fix: Server Error - "Failed to open stream: No such file or directory"

## ✅ Correct Way to Run the Server

### Option 1: From Admin Directory (Recommended)

```bash
cd /Users/ridmashehan/Downloads/Mentor-1.0.0/admin
php -S localhost:8000
```

### Option 2: Use the Startup Script

```bash
cd /Users/ridmashehan/Downloads/Mentor-1.0.0/admin
./start-server.sh
```

### Option 3: From Project Root

```bash
cd /Users/ridmashehan/Downloads/Mentor-1.0.0
php -S localhost:8000 -t admin
```

---

## ❌ Common Mistakes

### Wrong: Running from wrong directory
```bash
# Don't do this from project root without -t flag
cd /Users/ridmashehan/Downloads/Mentor-1.0.0
php -S localhost:8000  # ❌ This won't work
```

### Wrong: Incorrect syntax
```bash
php -S localhost:8000 -t . index.php  # ❌ Wrong syntax
```

### ✅ Correct: Simple command
```bash
cd admin
php -S localhost:8000  # ✅ This works!
```

---

## 🔍 Verify Your Setup

1. **Check you're in the right directory:**
   ```bash
   pwd
   # Should show: /Users/ridmashehan/Downloads/Mentor-1.0.0/admin
   ```

2. **Verify index.php exists:**
   ```bash
   ls -la index.php
   # Should show: -rw-r--r-- ... index.php
   ```

3. **Check PHP version:**
   ```bash
   php -v
   # Should show: PHP 8.4.5 or similar
   ```

---

## 🚀 Quick Fix Steps

1. **Navigate to admin directory:**
   ```bash
   cd /Users/ridmashehan/Downloads/Mentor-1.0.0/admin
   ```

2. **Start the server:**
   ```bash
   php -S localhost:8000
   ```

3. **Open browser:**
   ```
   http://localhost:8000
   ```

---

## 📝 Notes

- The PHP built-in server automatically uses `index.php` as the router
- You don't need to specify `index.php` in the command
- The `-t` flag sets the document root (only needed when running from parent directory)
- Always run from the `admin` directory for simplest setup


# 🚀 START THE SERVER - Copy & Paste This Command

## ✅ CORRECT COMMAND (Copy this exactly):

```bash
cd /Users/ridmashehan/Downloads/Mentor-1.0.0/admin && php -S localhost:8000 router.php
```

Or use the script:
```bash
cd /Users/ridmashehan/Downloads/Mentor-1.0.0/admin && ./start-server.sh
```

---

## 📋 Step-by-Step Instructions

### Step 1: Open Terminal

### Step 2: Navigate to admin directory
```bash
cd /Users/ridmashehan/Downloads/Mentor-1.0.0/admin
```

### Step 3: Start the server
```bash
php -S localhost:8000 router.php
```

### Step 4: Open browser
Go to: **http://localhost:8000**

---

## ⚠️ Important Notes

- **MUST use `router.php`** - This is required for URL rewriting
- **MUST be in the `admin` directory** when running the command
- The server will show: `[Mon Dec 22 ...] Development Server (http://localhost:8000) started`

---

## 🔧 If You Still Get Errors

1. **Verify you're in the right directory:**
   ```bash
   pwd
   # Should show: /Users/ridmashehan/Downloads/Mentor-1.0.0/admin
   ```

2. **Check files exist:**
   ```bash
   ls -la index.php router.php
   # Both files should exist
   ```

3. **Try different port:**
   ```bash
   php -S localhost:8080 router.php
   ```

---

## ✅ Success Indicators

When the server starts correctly, you'll see:
```
[Mon Dec 22 15:00:00 2024] PHP 8.4.5 Development Server (http://localhost:8000) started
```

Then open http://localhost:8000 and you should see the login page!


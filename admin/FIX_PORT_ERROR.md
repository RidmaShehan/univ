# Fix: Port 8000 Already in Use

## Quick Solutions

### Option 1: Kill the Process Using Port 8000

```bash
# Find the process
lsof -ti:8000

# Kill it
kill -9 $(lsof -ti:8000)

# Then start server again
./start-server.sh
```

### Option 2: Use a Different Port (Easiest)

```bash
# Use port 8080 instead
php -S localhost:8080 router.php
```

Or with the script:
```bash
./start-server.sh 8080
```

### Option 3: Find What's Using the Port

```bash
# See what's using port 8000
lsof -i:8000

# You'll see output like:
# COMMAND   PID USER   FD   TYPE DEVICE SIZE/OFF NODE NAME
# php     12345 user    3u  IPv4  ...      0t0  TCP *:8000 (LISTEN)
```

---

## One-Line Fix

```bash
kill -9 $(lsof -ti:8000) 2>/dev/null; ./start-server.sh
```

---

## Alternative Ports to Use

- **8080** - Common alternative
- **3000** - Another common choice
- **8888** - Easy to remember
- **9000** - Another option

Example:
```bash
php -S localhost:8080 router.php
```

Then access: **http://localhost:8080**

---

## Updated Script

The `start-server.sh` script has been updated to:
- ✅ Automatically detect if port is in use
- ✅ Ask if you want to kill the process
- ✅ Fall back to port 8080 if you decline

Just run: `./start-server.sh` and it will handle it!


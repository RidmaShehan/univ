#!/bin/bash

# Front-end Website Server Startup Script

echo "========================================="
echo "  Mentor Front-end Website - Server"
echo "========================================="
echo ""

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "❌ PHP is not installed!"
    exit 1
fi

# Get PHP version
PHP_VERSION=$(php -v | head -n 1)
echo "✅ PHP found: $PHP_VERSION"
echo ""

# Set default port
PORT=${1:-3000}

# Check if port is already in use
if lsof -Pi :$PORT -sTCP:LISTEN -t >/dev/null 2>&1 ; then
    echo "⚠️  Port $PORT is already in use!"
    PID=$(lsof -ti:$PORT)
    echo "   Found process $PID using port $PORT"
    echo ""
    echo "🛑 Killing process $PID..."
    kill -9 $PID 2>/dev/null
    sleep 1
    echo "✅ Port $PORT is now free"
    echo ""
fi

echo "🚀 Starting server on http://localhost:$PORT"
echo ""
echo "📝 Access the website at: http://localhost:$PORT"
echo ""
echo "Press Ctrl+C to stop the server"
echo "========================================="
echo ""

# Change to project root directory
cd "$(dirname "$0")"

# Start PHP built-in server
php -S localhost:$PORT


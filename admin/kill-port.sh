#!/bin/bash

# Kill process on port 8000 (or specified port)

PORT=${1:-8000}

echo "🔍 Checking port $PORT..."

PID=$(lsof -ti:$PORT)

if [ -z "$PID" ]; then
    echo "✅ Port $PORT is free - nothing to kill"
    exit 0
fi

echo "🛑 Found process $PID using port $PORT"
echo "Killing process..."
kill -9 $PID 2>/dev/null

sleep 1

# Verify it's killed
if lsof -ti:$PORT >/dev/null 2>&1; then
    echo "❌ Failed to kill process"
    exit 1
else
    echo "✅ Port $PORT is now free!"
    exit 0
fi


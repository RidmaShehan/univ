<?php
/**
 * Router script for PHP built-in server
 * 
 * This file is used by PHP's built-in server to route all requests
 * through index.php for proper URL rewriting
 */

// If the request is for a file that exists, serve it directly
$requestUri = $_SERVER['REQUEST_URI'];
$parsedUrl = parse_url($requestUri);
$path = $parsedUrl['path'];

// Remove BASE_URL prefix if present (for when accessing via /admin path)
$basePath = '/admin';
if (strpos($path, $basePath) === 0) {
    $path = substr($path, strlen($basePath));
}

// Ensure path starts with /
if (empty($path) || $path[0] !== '/') {
    $path = '/' . $path;
}

// Remove query string for file checking
$filePath = __DIR__ . $path;

// If it's a static file that exists, serve it directly
if ($path !== '/' && file_exists($filePath) && !is_dir($filePath)) {
    $ext = pathinfo($filePath, PATHINFO_EXTENSION);
    // Serve static files (CSS, JS, images, etc.)
    if (in_array($ext, ['css', 'js', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico', 'woff', 'woff2', 'ttf', 'eot'])) {
        return false; // Serve the file directly
    }
}

// Otherwise, route through index.php
require __DIR__ . '/index.php';


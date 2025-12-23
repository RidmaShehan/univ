<?php
/**
 * Public Entry Point
 * Routes to appropriate page based on request
 */

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Load configuration
require_once BASE_PATH . '/config/config.php';

// Get the requested page
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);
$path = str_replace('/public', '', $path);
$path = trim($path, '/');

// Default to index if empty
if (empty($path) || $path === 'index.php') {
    $path = 'index';
}

// Map routes to PHP files
$routes = [
    'index' => 'index.php',
    'about' => 'about.php',
    'courses' => 'courses.php',
    'course-details' => 'course-details.php',
    'trainers' => 'trainers.php',
    'events' => 'events.php',
    'pricing' => 'pricing.php',
    'contact' => 'contact.php',
];

// Check if route exists
if (isset($routes[$path])) {
    $file = BASE_PATH . '/' . $routes[$path];
    if (file_exists($file)) {
        require $file;
    } else {
        http_response_code(404);
        echo "Page not found";
    }
} else {
    // Try to load the file directly
    $file = BASE_PATH . '/' . $path . '.php';
    if (file_exists($file)) {
        require $file;
    } else {
        http_response_code(404);
        echo "Page not found";
    }
}


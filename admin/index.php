<?php
/**
 * Admin Panel Entry Point
 * 
 * Bootstrap and route requests
 */

// Define application root
define('APP_ROOT', __DIR__);

// Load configuration
require_once __DIR__ . '/app/config/config.php';

// Autoloader
spl_autoload_register(function ($class) {
    // Convert namespace to file path
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/app/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Load routes
$router = require __DIR__ . '/routes/web.php';

// Dispatch request
$router->dispatch();


<?php
/**
 * Application Configuration
 * 
 * Main configuration file for the admin panel
 */

// Prevent direct access
// APP_ROOT should be defined in index.php before loading this file
if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__, 2));
}

// Application Settings
define('APP_NAME', 'Mentor Admin Panel');
define('APP_VERSION', '1.0.0');
define('APP_ENV', 'development'); // development, production

// Base URLs - Always use /admin as base
// This ensures assets load correctly from any admin page
if (!defined('BASE_URL')) {
    // Always use /admin as the base URL
    // This works because all admin files are in the /admin directory
    define('BASE_URL', '/admin');
    define('ASSETS_URL', BASE_URL . '/assets');
    define('UPLOADS_URL', BASE_URL . '/uploads');
}

// Paths
define('UPLOADS_PATH', APP_ROOT . '/uploads');
define('MAX_UPLOAD_SIZE', 5242880); // 5MB in bytes

// Session Configuration
define('SESSION_LIFETIME', 3600); // 1 hour
define('SESSION_NAME', 'ADMIN_SESSION');

// Security
define('CSRF_TOKEN_NAME', 'csrf_token');
define('PASSWORD_MIN_LENGTH', 8);

// Pagination
define('ITEMS_PER_PAGE', 10);

// Timezone
date_default_timezone_set('UTC');

// Error Reporting (disable in production)
if (defined('APP_ENV') && APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    if (defined('SESSION_NAME')) {
        session_name(SESSION_NAME);
    }
    session_start();
}


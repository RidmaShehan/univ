<?php
/**
 * Front-end Website Configuration
 */

// Site settings
define('SITE_NAME', 'Mentor');
define('SITE_URL', 'http://localhost:3000'); // Change to your domain
define('BASE_PATH', __DIR__ . '/..');

// Assets base URL (for CSS, JS, images)
// Use absolute path from document root - works from any directory
if (!defined('ASSETS_URL')) {
    // Simple approach: use absolute path from document root
    // This assumes assets folder is in the document root
    // If your project is in a subdirectory, adjust this path
    define('ASSETS_URL', '/assets');
    define('BASE_URL', '');
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration (shared with admin)
$db = null;
try {
    // Load admin autoloader
    require_once __DIR__ . '/../admin/app/config/config.php';
    
    // Get database connection using admin's Database service
    $dbConfig = require __DIR__ . '/../admin/app/config/database.php';
    $dsn = sprintf(
        "mysql:host=%s;dbname=%s;charset=%s",
        $dbConfig['host'],
        $dbConfig['dbname'],
        $dbConfig['charset']
    );
    $db = new PDO(
        $dsn,
        $dbConfig['username'],
        $dbConfig['password'],
        $dbConfig['options']
    );
} catch (Exception $e) {
    // Database connection failed - site can still work without DB
    $db = null;
    error_log("Front-end database connection failed: " . $e->getMessage());
}

// Helper function to get site settings
function getSetting($key, $default = '') {
    global $db;
    if (!$db) return $default;
    
    try {
        $stmt = $db->prepare("SELECT value FROM settings WHERE `key` = ? LIMIT 1");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        return $result ? $result['value'] : $default;
    } catch (Exception $e) {
        return $default;
    }
}

// Get published content
function getContent($type = 'page', $slug = null, $limit = null) {
    global $db;
    if (!$db) return [];
    
    try {
        $sql = "SELECT * FROM content WHERE type = ? AND status = 'published'";
        $params = [$type];
        
        if ($slug) {
            $sql .= " AND slug = ?";
            $params[] = $slug;
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetch();
        }
        
        if ($limit) {
            $sql .= " ORDER BY created_at DESC LIMIT ?";
            $params[] = (int)$limit;
        } else {
            $sql .= " ORDER BY created_at DESC";
        }
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

// Get frontend section content
function getFrontendSection($page, $sectionKey, $default = '') {
    global $db;
    if (!$db) return $default;
    
    try {
        $stmt = $db->prepare("SELECT content, title, image FROM frontend_sections WHERE page = ? AND section_key = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$page, $sectionKey]);
        $result = $stmt->fetch();
        return $result ? ($result['content'] ?? $result['title'] ?? $default) : $default;
    } catch (Exception $e) {
        return $default;
    }
}

// Get frontend section image
function getFrontendSectionImage($page, $sectionKey) {
    global $db;
    if (!$db) return null;
    
    try {
        $stmt = $db->prepare("SELECT image FROM frontend_sections WHERE page = ? AND section_key = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$page, $sectionKey]);
        $result = $stmt->fetch();
        return $result && $result['image'] ? $result['image'] : null;
    } catch (Exception $e) {
        return null;
    }
}

// Get statistics
function getStatistics() {
    global $db;
    if (!$db) return [];
    
    try {
        $stmt = $db->prepare("SELECT * FROM statistics WHERE is_active = 1 ORDER BY `order` ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

// Get testimonials
function getTestimonials($limit = null) {
    global $db;
    if (!$db) return [];
    
    try {
        $sql = "SELECT * FROM testimonials WHERE is_active = 1 ORDER BY `order` ASC";
        if ($limit) {
            $sql .= " LIMIT ?";
        }
        $stmt = $db->prepare($sql);
        if ($limit) {
            $stmt->execute([(int)$limit]);
        } else {
            $stmt->execute();
        }
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}


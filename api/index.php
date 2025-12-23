<?php
/**
 * API Entry Point
 * 
 * Handles all API requests
 */

header('Content-Type: application/json');

// CORS headers (adjust for production)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Load configuration
require_once BASE_PATH . '/config/config.php';
require_once BASE_PATH . '/app/Helpers/Helper.php';
require_once BASE_PATH . '/app/Services/DatabaseService.php';
require_once BASE_PATH . '/app/Models/ContentModel.php';
require_once BASE_PATH . '/app/Models/UserModel.php';

// Get request method and path
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = str_replace('/api', '', $path);
$path = trim($path, '/');
$segments = explode('/', $path);

// Route API requests
$resource = $segments[0] ?? '';
$id = $segments[1] ?? null;

try {
    switch ($resource) {
        case 'content':
            handleContentRequest($method, $id);
            break;
        case 'users':
            handleUserRequest($method, $id);
            break;
        case 'settings':
            handleSettingsRequest($method, $id);
            break;
        default:
            Helper::jsonResponse(['error' => 'Resource not found'], 404);
    }
} catch (Exception $e) {
    Helper::jsonResponse(['error' => $e->getMessage()], 500);
}

/**
 * Handle content requests
 */
function handleContentRequest($method, $id) {
    $model = new ContentModel();
    
    switch ($method) {
        case 'GET':
            if ($id) {
                $content = $model->getById($id);
                if ($content) {
                    Helper::jsonResponse($content);
                } else {
                    Helper::jsonResponse(['error' => 'Content not found'], 404);
                }
            } else {
                $type = $_GET['type'] ?? null;
                $status = $_GET['status'] ?? 'published';
                $limit = $_GET['limit'] ?? null;
                $content = $model->getAll($type, $status, $limit);
                Helper::jsonResponse($content);
            }
            break;
            
        case 'POST':
            // Verify CSRF token for POST requests
            $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
            if (!Helper::verifyCsrfToken($token)) {
                Helper::jsonResponse(['error' => 'Invalid CSRF token'], 403);
            }
            
            $data = [
                'title' => $_POST['title'] ?? '',
                'slug' => Helper::generateSlug($_POST['title'] ?? ''),
                'content' => $_POST['content'] ?? '',
                'excerpt' => $_POST['excerpt'] ?? '',
                'type' => $_POST['type'] ?? 'page',
                'status' => $_POST['status'] ?? 'draft',
                'author_id' => $_SESSION['user_id'] ?? 1,
                'featured_image' => $_POST['featured_image'] ?? null
            ];
            
            $id = $model->create($data);
            Helper::jsonResponse(['id' => $id, 'message' => 'Content created'], 201);
            break;
            
        case 'PUT':
        case 'PATCH':
            parse_str(file_get_contents('php://input'), $data);
            
            if (!$id) {
                Helper::jsonResponse(['error' => 'ID required'], 400);
            }
            
            $updateData = [];
            if (isset($data['title'])) $updateData['title'] = $data['title'];
            if (isset($data['content'])) $updateData['content'] = $data['content'];
            if (isset($data['excerpt'])) $updateData['excerpt'] = $data['excerpt'];
            if (isset($data['status'])) $updateData['status'] = $data['status'];
            if (isset($data['featured_image'])) $updateData['featured_image'] = $data['featured_image'];
            
            $model->update($id, $updateData);
            Helper::jsonResponse(['message' => 'Content updated']);
            break;
            
        case 'DELETE':
            if (!$id) {
                Helper::jsonResponse(['error' => 'ID required'], 400);
            }
            
            $model->delete($id);
            Helper::jsonResponse(['message' => 'Content deleted']);
            break;
            
        default:
            Helper::jsonResponse(['error' => 'Method not allowed'], 405);
    }
}

/**
 * Handle user requests
 */
function handleUserRequest($method, $id) {
    $model = new UserModel();
    
    switch ($method) {
        case 'GET':
            if ($id) {
                $user = $model->getById($id);
                if ($user) {
                    // Remove password from response
                    unset($user['password']);
                    Helper::jsonResponse($user);
                } else {
                    Helper::jsonResponse(['error' => 'User not found'], 404);
                }
            } else {
                $limit = $_GET['limit'] ?? 10;
                $offset = $_GET['offset'] ?? 0;
                $users = $model->getAll($limit, $offset);
                Helper::jsonResponse($users);
            }
            break;
            
        case 'POST':
            $data = [
                'username' => $_POST['username'] ?? '',
                'email' => $_POST['email'] ?? '',
                'password' => $_POST['password'] ?? '',
                'full_name' => $_POST['full_name'] ?? '',
                'role' => $_POST['role'] ?? 'editor',
                'status' => $_POST['status'] ?? 'active'
            ];
            
            $id = $model->create($data);
            Helper::jsonResponse(['id' => $id, 'message' => 'User created'], 201);
            break;
            
        case 'PUT':
        case 'PATCH':
            parse_str(file_get_contents('php://input'), $data);
            
            if (!$id) {
                Helper::jsonResponse(['error' => 'ID required'], 400);
            }
            
            $updateData = [];
            if (isset($data['email'])) $updateData['email'] = $data['email'];
            if (isset($data['full_name'])) $updateData['full_name'] = $data['full_name'];
            if (isset($data['role'])) $updateData['role'] = $data['role'];
            if (isset($data['status'])) $updateData['status'] = $data['status'];
            if (isset($data['password'])) $updateData['password'] = $data['password'];
            
            $model->update($id, $updateData);
            Helper::jsonResponse(['message' => 'User updated']);
            break;
            
        case 'DELETE':
            if (!$id) {
                Helper::jsonResponse(['error' => 'ID required'], 400);
            }
            
            $model->delete($id);
            Helper::jsonResponse(['message' => 'User deleted']);
            break;
            
        default:
            Helper::jsonResponse(['error' => 'Method not allowed'], 405);
    }
}

/**
 * Handle settings requests
 */
function handleSettingsRequest($method, $id) {
    $db = DatabaseService::getInstance();
    
    switch ($method) {
        case 'GET':
            if ($id) {
                $setting = $db->fetchOne("SELECT * FROM settings WHERE `key` = ?", [$id]);
                if ($setting) {
                    Helper::jsonResponse($setting);
                } else {
                    Helper::jsonResponse(['error' => 'Setting not found'], 404);
                }
            } else {
                $settings = $db->fetchAll("SELECT * FROM settings ORDER BY `group`, `key`");
                Helper::jsonResponse($settings);
            }
            break;
            
        case 'POST':
        case 'PUT':
        case 'PATCH':
            $data = json_decode(file_get_contents('php://input'), true) ?: $_POST;
            
            $key = $data['key'] ?? $id;
            if (!$key) {
                Helper::jsonResponse(['error' => 'Setting key required'], 400);
            }
            
            $existing = $db->fetchOne("SELECT * FROM settings WHERE `key` = ?", [$key]);
            
            if ($existing) {
                $db->update('settings', [
                    'value' => $data['value'] ?? '',
                    'type' => $data['type'] ?? 'text',
                    'group' => $data['group'] ?? 'general'
                ], '`key` = ?', [$key]);
            } else {
                $db->insert('settings', [
                    'key' => $key,
                    'value' => $data['value'] ?? '',
                    'type' => $data['type'] ?? 'text',
                    'group' => $data['group'] ?? 'general'
                ]);
            }
            
            Helper::jsonResponse(['message' => 'Setting saved']);
            break;
            
        default:
            Helper::jsonResponse(['error' => 'Method not allowed'], 405);
    }
}


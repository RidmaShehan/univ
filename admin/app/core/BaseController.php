<?php
/**
 * Base Controller
 * 
 * Base class for all controllers with common functionality
 */

namespace App\Core;

use App\Services\Database;
use App\Services\Security;

abstract class BaseController
{
    protected $db;
    protected $viewPath;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        $this->viewPath = dirname(__DIR__, 2) . '/pages';
    }

    /**
     * Render view
     */
    protected function render($view, $data = [])
    {
        extract($data);
        $viewFile = $this->viewPath . '/' . $view . '.php';
        
        if (!file_exists($viewFile)) {
            throw new \Exception("View file not found: {$view}");
        }

        // For login page, render directly without layout
        if (strpos($view, 'auth/login') !== false) {
            require $viewFile;
            return;
        }

        // For other pages, capture content and use layout
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Include layout
        require $this->viewPath . '/layouts/main.php';
    }

    /**
     * Return JSON response
     */
    protected function json($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Redirect
     */
    protected function redirect($url)
    {
        header("Location: " . BASE_URL . $url);
        exit;
    }

    /**
     * Get POST data
     */
    protected function post($key = null, $default = null)
    {
        if ($key === null) {
            return $_POST;
        }
        return $_POST[$key] ?? $default;
    }

    /**
     * Get GET data
     */
    protected function get($key = null, $default = null)
    {
        if ($key === null) {
            return $_GET;
        }
        return $_GET[$key] ?? $default;
    }

    /**
     * Validate CSRF token
     */
    protected function validateCsrf()
    {
        $token = $this->post(CSRF_TOKEN_NAME);
        if (!Security::verifyCsrfToken($token)) {
            $this->json(['success' => false, 'message' => 'Invalid CSRF token'], 403);
        }
    }

    /**
     * Check if request is AJAX
     */
    protected function isAjax()
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    }
}


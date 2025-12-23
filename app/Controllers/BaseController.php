<?php
/**
 * Base Controller
 * 
 * Base controller class that all controllers extend
 */

class BaseController {
    protected $db;
    
    public function __construct() {
        require_once __DIR__ . '/../Services/DatabaseService.php';
        $this->db = DatabaseService::getInstance();
    }
    
    /**
     * Render a view
     */
    protected function render($view, $data = []) {
        extract($data);
        require __DIR__ . "/../../views/{$view}.php";
    }
    
    /**
     * Return JSON response
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Redirect
     */
    protected function redirect($url) {
        header("Location: $url");
        exit;
    }
}


<?php
/**
 * Content Controller
 * 
 * Handles content-related requests
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Models/ContentModel.php';
require_once __DIR__ . '/../Helpers/Helper.php';

class ContentController extends BaseController {
    private $model;
    
    public function __construct() {
        parent::__construct();
        $this->model = new ContentModel();
    }
    
    /**
     * List all content
     */
    public function index() {
        $type = $_GET['type'] ?? null;
        $status = $_GET['status'] ?? 'published';
        $limit = $_GET['limit'] ?? null;
        
        $content = $this->model->getAll($type, $status, $limit);
        
        $this->json($content);
    }
    
    /**
     * Get single content item
     */
    public function show($id) {
        $content = $this->model->getById($id);
        
        if (!$content) {
            $this->json(['error' => 'Content not found'], 404);
        }
        
        $this->json($content);
    }
    
    /**
     * Create new content
     */
    public function create() {
        // Verify CSRF token
        $token = $_POST['csrf_token'] ?? '';
        if (!Helper::verifyCsrfToken($token)) {
            $this->json(['error' => 'Invalid CSRF token'], 403);
        }
        
        $data = [
            'title' => Helper::sanitize($_POST['title'] ?? ''),
            'slug' => Helper::generateSlug($_POST['title'] ?? ''),
            'content' => $_POST['content'] ?? '',
            'excerpt' => Helper::sanitize($_POST['excerpt'] ?? ''),
            'type' => $_POST['type'] ?? 'page',
            'status' => $_POST['status'] ?? 'draft',
            'author_id' => $_SESSION['user_id'] ?? 1,
            'featured_image' => $_POST['featured_image'] ?? null
        ];
        
        // Validation
        if (empty($data['title'])) {
            $this->json(['error' => 'Title is required'], 400);
        }
        
        $id = $this->model->create($data);
        $this->json(['id' => $id, 'message' => 'Content created'], 201);
    }
    
    /**
     * Update content
     */
    public function update($id) {
        parse_str(file_get_contents('php://input'), $data);
        
        $updateData = [];
        if (isset($data['title'])) {
            $updateData['title'] = Helper::sanitize($data['title']);
            $updateData['slug'] = Helper::generateSlug($data['title']);
        }
        if (isset($data['content'])) $updateData['content'] = $data['content'];
        if (isset($data['excerpt'])) $updateData['excerpt'] = Helper::sanitize($data['excerpt']);
        if (isset($data['status'])) $updateData['status'] = $data['status'];
        if (isset($data['featured_image'])) $updateData['featured_image'] = $data['featured_image'];
        
        $this->model->update($id, $updateData);
        $this->json(['message' => 'Content updated']);
    }
    
    /**
     * Delete content
     */
    public function delete($id) {
        $this->model->delete($id);
        $this->json(['message' => 'Content deleted']);
    }
}


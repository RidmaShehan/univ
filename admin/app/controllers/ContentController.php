<?php
/**
 * Content Controller
 * 
 * Handles content CRUD operations
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\ContentModel;
use App\Models\ActivityLogModel;
use App\Services\Security;
use App\Services\FileUpload;
use App\Middlewares\AuthMiddleware;

class ContentController extends BaseController
{
    private $contentModel;
    private $activityLog;

    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::handle();
        
        $this->contentModel = new ContentModel();
        $this->activityLog = new ActivityLogModel();
    }

    /**
     * List content
     */
    public function index()
    {
        $page = (int)($this->get('page', 1));
        $type = $this->get('type', '');
        $status = $this->get('status', '');

        $conditions = [];
        if ($type) {
            $conditions['type'] = $type;
        }
        if ($status) {
            $conditions['status'] = $status;
        }

        $result = $this->contentModel->paginate($page, ITEMS_PER_PAGE, $conditions, 'created_at DESC');

        $data = [
            'title' => 'Content',
            'content' => $result['items'],
            'pagination' => $result['pagination'],
            'type' => $type,
            'status' => $status
        ];

        $this->render('content/index', $data);
    }

    /**
     * Show create content form
     */
    public function create()
    {
        $data = [
            'title' => 'Create Content',
            'content' => null
        ];

        $this->render('content/form', $data);
    }

    /**
     * Store new content
     */
    public function store()
    {
        $this->validateCsrf();

        $title = Security::sanitize($this->post('title'));
        $slug = Security::sanitize($this->post('slug', ''));
        $content = $this->post('content');
        $excerpt = Security::sanitize($this->post('excerpt'));
        $type = Security::sanitize($this->post('type', 'page'));
        $status = Security::sanitize($this->post('status', 'draft'));
        $metaTitle = Security::sanitize($this->post('meta_title'));
        $metaDescription = Security::sanitize($this->post('meta_description'));

        // Validation
        if (empty($title)) {
            $_SESSION['error'] = 'Title is required';
            $this->redirect('/content/create');
            return;
        }

        // Generate slug if not provided
        if (empty($slug)) {
            $slug = $this->contentModel->generateSlug($title);
        } else {
            $slug = $this->contentModel->generateSlug($slug);
        }

        // Handle featured image upload
        $featuredImage = null;
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            try {
                $fileUpload = new FileUpload();
                $featuredImage = $fileUpload->upload($_FILES['featured_image'], 'content');
            } catch (\Exception $e) {
                $_SESSION['error'] = 'Image upload failed: ' . $e->getMessage();
                $this->redirect('/content/create');
                return;
            }
        }

        // Create content
        $contentId = $this->contentModel->create([
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'excerpt' => $excerpt,
            'type' => $type,
            'featured_image' => $featuredImage,
            'status' => $status,
            'author_id' => $_SESSION['user_id'],
            'meta_title' => $metaTitle,
            'meta_description' => $metaDescription
        ]);

        // Log activity
        $this->activityLog->log('create', 'content', $contentId, "Created content: {$title}");

        $_SESSION['success'] = 'Content created successfully';
        $this->redirect('/content');
    }

    /**
     * Show edit content form
     */
    public function edit($id)
    {
        $content = $this->contentModel->find($id);

        if (!$content) {
            $_SESSION['error'] = 'Content not found';
            $this->redirect('/content');
            return;
        }

        $data = [
            'title' => 'Edit Content',
            'content' => $content
        ];

        $this->render('content/form', $data);
    }

    /**
     * Update content
     */
    public function update($id)
    {
        $this->validateCsrf();

        $content = $this->contentModel->find($id);
        if (!$content) {
            $_SESSION['error'] = 'Content not found';
            $this->redirect('/content');
            return;
        }

        $title = Security::sanitize($this->post('title'));
        $slug = Security::sanitize($this->post('slug', ''));
        $contentText = $this->post('content');
        $excerpt = Security::sanitize($this->post('excerpt'));
        $type = Security::sanitize($this->post('type'));
        $status = Security::sanitize($this->post('status'));
        $metaTitle = Security::sanitize($this->post('meta_title'));
        $metaDescription = Security::sanitize($this->post('meta_description'));

        // Validation
        if (empty($title)) {
            $_SESSION['error'] = 'Title is required';
            $this->redirect("/content/{$id}/edit");
            return;
        }

        // Generate slug if not provided or changed
        if (empty($slug) || $slug !== $content['slug']) {
            $slug = $this->contentModel->generateSlug($slug ?: $title, $id);
        }

        $updateData = [
            'title' => $title,
            'slug' => $slug,
            'content' => $contentText,
            'excerpt' => $excerpt,
            'type' => $type,
            'status' => $status,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDescription
        ];

        // Handle featured image upload
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            try {
                $fileUpload = new FileUpload();
                // Delete old image
                if ($content['featured_image']) {
                    $fileUpload->delete($content['featured_image']);
                }
                $updateData['featured_image'] = $fileUpload->upload($_FILES['featured_image'], 'content');
            } catch (\Exception $e) {
                $_SESSION['error'] = 'Image upload failed: ' . $e->getMessage();
                $this->redirect("/content/{$id}/edit");
                return;
            }
        }

        // Update content
        $this->contentModel->update($id, $updateData);

        // Log activity
        $this->activityLog->log('update', 'content', $id, "Updated content: {$title}");

        $_SESSION['success'] = 'Content updated successfully';
        $this->redirect('/content');
    }

    /**
     * Delete content
     */
    public function delete($id)
    {
        $this->validateCsrf();

        $content = $this->contentModel->find($id);
        if (!$content) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Content not found']);
            } else {
                $_SESSION['error'] = 'Content not found';
                $this->redirect('/content');
            }
            return;
        }

        // Delete featured image if exists
        if ($content['featured_image']) {
            $fileUpload = new FileUpload();
            $fileUpload->delete($content['featured_image']);
        }

        // Delete content
        $this->contentModel->delete($id);

        // Log activity
        $this->activityLog->log('delete', 'content', $id, "Deleted content: {$content['title']}");

        if ($this->isAjax()) {
            $this->json(['success' => true, 'message' => 'Content deleted successfully']);
        } else {
            $_SESSION['success'] = 'Content deleted successfully';
            $this->redirect('/content');
        }
    }
}


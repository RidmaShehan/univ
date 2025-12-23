<?php
/**
 * Frontend Content Controller
 * 
 * Manages all frontend site content editing
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\FrontendSectionModel;
use App\Models\StatisticModel;
use App\Models\TestimonialModel;
use App\Services\Security;
use App\Services\FileUpload;
use App\Middlewares\AuthMiddleware;

class FrontendController extends BaseController
{
    private $sectionModel;
    private $statisticModel;
    private $testimonialModel;

    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::handle();
        
        $this->sectionModel = new FrontendSectionModel();
        $this->statisticModel = new StatisticModel();
        $this->testimonialModel = new TestimonialModel();
    }

    /**
     * Frontend content management index
     */
    public function index()
    {
        $data = [
            'title' => 'Frontend Content',
            'pages' => [
                'home' => 'Home Page',
                'about' => 'About Page',
                'footer' => 'Footer',
                'contact' => 'Contact Page'
            ]
        ];

        $this->render('frontend/index', $data);
    }

    /**
     * Edit page sections
     */
    public function editPage($page)
    {
        $sections = $this->sectionModel->getPageSections($page);
        
        // Convert sections array to key-value pairs
        $sectionData = [];
        foreach ($sections as $section) {
            $sectionData[$section['section_key']] = $section;
        }

        $data = [
            'title' => 'Edit ' . ucfirst($page) . ' Page',
            'page' => $page,
            'sections' => $sectionData
        ];

        $this->render('frontend/edit-page', $data);
    }

    /**
     * Update page sections
     */
    public function updatePage($page)
    {
        $this->validateCsrf();

        $postData = $_POST;
        
        foreach ($postData as $key => $value) {
            if (strpos($key, 'section_') === 0) {
                $sectionKey = str_replace('section_', '', $key);
                
                $data = [
                    'content' => $value,
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                
                // Special handling for about_points - convert to JSON
                if ($sectionKey === 'about_points') {
                    $lines = array_filter(array_map('trim', explode("\n", $value)));
                    $data['content'] = json_encode($lines);
                }
                
                // Handle image uploads
                if (isset($_FILES['image_' . $sectionKey]) && $_FILES['image_' . $sectionKey]['error'] === UPLOAD_ERR_OK) {
                    try {
                        $fileUpload = new FileUpload();
                        $image = $fileUpload->upload($_FILES['image_' . $sectionKey], 'sections');
                        $data['image'] = $image;
                    } catch (\Exception $e) {
                        // Continue without image if upload fails
                    }
                }
                
                $this->sectionModel->saveSection($page, $sectionKey, $data);
            }
        }
        
        // Handle direct image uploads without section prefix
        foreach ($_FILES as $key => $file) {
            if (strpos($key, 'image_') === 0 && $file['error'] === UPLOAD_ERR_OK) {
                $sectionKey = str_replace('image_', '', $key);
                try {
                    $fileUpload = new FileUpload();
                    $image = $fileUpload->upload($file, 'sections');
                    $this->sectionModel->saveSection($page, $sectionKey, [
                        'image' => $image,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
                } catch (\Exception $e) {
                    // Continue without image if upload fails
                }
            }
        }

        $_SESSION['success'] = 'Page content updated successfully';
        $this->redirect('/frontend/edit/' . $page);
    }

    /**
     * Manage statistics
     */
    public function statistics()
    {
        $stats = $this->statisticModel->getAll(false);
        
        $data = [
            'title' => 'Statistics',
            'statistics' => $stats
        ];

        $this->render('frontend/statistics', $data);
    }

    /**
     * Save statistics
     */
    public function saveStatistics()
    {
        $this->validateCsrf();

        $stats = $_POST['statistics'] ?? [];
        
        foreach ($stats as $id => $data) {
            $updateData = [
                'label' => Security::sanitize($data['label'] ?? ''),
                'value' => (int)($data['value'] ?? 0),
                'order' => (int)($data['order'] ?? 0),
                'is_active' => isset($data['is_active']) ? 1 : 0
            ];
            
            if (isset($data['icon'])) {
                $updateData['icon'] = Security::sanitize($data['icon']);
            }
            
            if ($id === 'new') {
                // Create new
                $this->statisticModel->create($updateData);
            } else {
                // Update existing
                $this->statisticModel->update($id, $updateData);
            }
        }

        $_SESSION['success'] = 'Statistics updated successfully';
        $this->redirect('/frontend/statistics');
    }

    /**
     * Manage testimonials
     */
    public function testimonials()
    {
        $testimonials = $this->testimonialModel->getAll(false);
        
        $data = [
            'title' => 'Testimonials',
            'testimonials' => $testimonials
        ];

        $this->render('frontend/testimonials', $data);
    }

    /**
     * Save testimonials
     */
    public function saveTestimonials()
    {
        $this->validateCsrf();

        $testimonials = $_POST['testimonials'] ?? [];
        
        foreach ($testimonials as $id => $data) {
            $updateData = [
                'name' => Security::sanitize($data['name'] ?? ''),
                'position' => Security::sanitize($data['position'] ?? ''),
                'content' => $data['content'] ?? '',
                'rating' => (int)($data['rating'] ?? 5),
                'order' => (int)($data['order'] ?? 0),
                'is_active' => isset($data['is_active']) ? 1 : 0
            ];
            
            // Handle avatar upload
            if (isset($_FILES['testimonials']['name'][$id]['avatar']) && 
                $_FILES['testimonials']['error'][$id]['avatar'] === UPLOAD_ERR_OK) {
                try {
                    $fileUpload = new FileUpload();
                    $file = [
                        'name' => $_FILES['testimonials']['name'][$id]['avatar'],
                        'type' => $_FILES['testimonials']['type'][$id]['avatar'],
                        'tmp_name' => $_FILES['testimonials']['tmp_name'][$id]['avatar'],
                        'error' => $_FILES['testimonials']['error'][$id]['avatar'],
                        'size' => $_FILES['testimonials']['size'][$id]['avatar']
                    ];
                    $updateData['avatar'] = $fileUpload->upload($file, 'testimonials');
                } catch (\Exception $e) {
                    // Continue without avatar if upload fails
                }
            }
            
            if ($id === 'new') {
                $this->testimonialModel->create($updateData);
            } else {
                $this->testimonialModel->update($id, $updateData);
            }
        }

        $_SESSION['success'] = 'Testimonials updated successfully';
        $this->redirect('/frontend/testimonials');
    }

    /**
     * Delete testimonial
     */
    public function deleteTestimonial($id)
    {
        $this->validateCsrf();
        $this->testimonialModel->delete($id);
        $_SESSION['success'] = 'Testimonial deleted successfully';
        $this->redirect('/frontend/testimonials');
    }
}


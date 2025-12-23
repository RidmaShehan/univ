<?php
/**
 * Dashboard Controller
 * 
 * Handles dashboard page
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\UserModel;
use App\Models\ContentModel;
use App\Models\ActivityLogModel;
use App\Middlewares\AuthMiddleware;

class DashboardController extends BaseController
{
    private $userModel;
    private $contentModel;
    private $activityLog;

    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::handle();
        
        $this->userModel = new UserModel();
        $this->contentModel = new ContentModel();
        $this->activityLog = new ActivityLogModel();
    }

    /**
     * Show dashboard
     */
    public function index()
    {
        // Get statistics
        $stats = [
            'total_users' => $this->userModel->count(),
            'active_users' => $this->userModel->count(['status' => 'active']),
            'total_content' => $this->contentModel->count(),
            'published_content' => $this->contentModel->count(['status' => 'published']),
            'draft_content' => $this->contentModel->count(['status' => 'draft']),
        ];

        // Get recent activities
        $recentActivities = $this->activityLog->getRecent(10);

        // Get recent users
        $recentUsers = $this->userModel->findAll([], 'created_at DESC', 5);

        // Get recent content
        $recentContent = $this->contentModel->findAll([], 'created_at DESC', 5);

        $data = [
            'title' => 'Dashboard',
            'stats' => $stats,
            'recent_activities' => $recentActivities,
            'recent_users' => $recentUsers,
            'recent_content' => $recentContent
        ];

        $this->render('dashboard/index', $data);
    }
}


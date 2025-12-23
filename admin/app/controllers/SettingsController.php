<?php
/**
 * Settings Controller
 * 
 * Handles system settings
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\SettingModel;
use App\Models\ActivityLogModel;
use App\Services\Security;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\RoleMiddleware;

class SettingsController extends BaseController
{
    private $settingModel;
    private $activityLog;

    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::handle();
        RoleMiddleware::admin(); // Only admins can manage settings
        
        $this->settingModel = new SettingModel();
        $this->activityLog = new ActivityLogModel();
    }

    /**
     * Show settings page
     */
    public function index()
    {
        $settings = $this->settingModel->getAllAsArray();

        $data = [
            'title' => 'Settings',
            'settings' => $settings
        ];

        $this->render('settings/index', $data);
    }

    /**
     * Update settings
     */
    public function update()
    {
        $this->validateCsrf();

        $postData = $this->post();

        foreach ($postData as $key => $value) {
            if ($key === CSRF_TOKEN_NAME) {
                continue;
            }

            // Get existing setting to determine type
            $existing = $this->settingModel->getByKey($key);
            $type = $existing['type'] ?? 'text';

            $this->settingModel->setValue($key, $value, $type);
        }

        // Log activity
        $this->activityLog->log('update', 'settings', null, 'Settings updated');

        $_SESSION['success'] = 'Settings updated successfully';
        $this->redirect('/settings');
    }
}


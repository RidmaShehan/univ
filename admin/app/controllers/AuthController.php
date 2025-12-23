<?php
/**
 * Authentication Controller
 * 
 * Handles login, logout, and authentication
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\UserModel;
use App\Models\ActivityLogModel;
use App\Services\Security;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\RoleMiddleware;

class AuthController extends BaseController
{
    private $userModel;
    private $activityLog;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new UserModel();
        $this->activityLog = new ActivityLogModel();
    }

    /**
     * Show login page
     */
    public function login()
    {
        AuthMiddleware::guest();
        
        $data = [
            'title' => 'Login - Admin Panel',
            'error' => null
        ];
        
        $this->render('auth/login', $data);
    }

    /**
     * Process login
     */
    public function processLogin()
    {
        AuthMiddleware::guest();
        $this->validateCsrf();

        $email = $this->post('email');
        $password = $this->post('password');

        if (empty($email) || empty($password)) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Email and password are required']);
            } else {
                $_SESSION['error'] = 'Email and password are required';
                $this->redirect('/login');
            }
            return;
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !Security::verifyPassword($password, $user['password'])) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Invalid email or password']);
            } else {
                $_SESSION['error'] = 'Invalid email or password';
                $this->redirect('/login');
            }
            return;
        }

        if ($user['status'] !== 'active') {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Your account is inactive']);
            } else {
                $_SESSION['error'] = 'Your account is inactive';
                $this->redirect('/login');
            }
            return;
        }

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_username'] = $user['username'];
        $_SESSION['user_full_name'] = $user['full_name'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_avatar'] = $user['avatar'];

        // Update last login
        $this->userModel->updateLastLogin($user['id']);

        // Log activity
        $this->activityLog->log('login', 'user', $user['id'], 'User logged in');

        if ($this->isAjax()) {
            $this->json(['success' => true, 'message' => 'Login successful', 'redirect' => BASE_URL . '/dashboard']);
        } else {
            $this->redirect('/dashboard');
        }
    }

    /**
     * Logout
     */
    public function logout()
    {
        AuthMiddleware::handle();

        $userId = $_SESSION['user_id'] ?? null;

        // Log activity
        if ($userId) {
            $this->activityLog->log('logout', 'user', $userId, 'User logged out');
        }

        // Destroy session
        session_unset();
        session_destroy();

        $this->redirect('/login');
    }
}


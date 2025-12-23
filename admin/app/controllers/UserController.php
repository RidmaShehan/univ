<?php
/**
 * User Controller
 * 
 * Handles user CRUD operations
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\UserModel;
use App\Models\ActivityLogModel;
use App\Services\Security;
use App\Services\FileUpload;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\RoleMiddleware;

class UserController extends BaseController
{
    private $userModel;
    private $activityLog;

    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::handle();
        RoleMiddleware::admin(); // Only admins can manage users
        
        $this->userModel = new UserModel();
        $this->activityLog = new ActivityLogModel();
    }

    /**
     * List users
     */
    public function index()
    {
        $page = (int)($this->get('page', 1));
        $search = $this->get('search', '');

        if (!empty($search)) {
            $result = $this->userModel->search($search, $page, ITEMS_PER_PAGE);
        } else {
            $result = $this->userModel->paginate($page, ITEMS_PER_PAGE, [], 'created_at DESC');
        }

        $data = [
            'title' => 'Users',
            'users' => $result['items'],
            'pagination' => $result['pagination'],
            'search' => $search
        ];

        $this->render('users/index', $data);
    }

    /**
     * Show create user form
     */
    public function create()
    {
        $data = [
            'title' => 'Create User',
            'user' => null
        ];

        $this->render('users/form', $data);
    }

    /**
     * Store new user
     */
    public function store()
    {
        $this->validateCsrf();

        $username = Security::sanitize($this->post('username'));
        $email = Security::sanitize($this->post('email'));
        $password = $this->post('password');
        $fullName = Security::sanitize($this->post('full_name'));
        $role = Security::sanitize($this->post('role', 'editor'));
        $status = Security::sanitize($this->post('status', 'active'));

        // Validation
        if (empty($username) || empty($email) || empty($password)) {
            $_SESSION['error'] = 'Username, email, and password are required';
            $this->redirect('/users/create');
            return;
        }

        // Check if email exists
        if ($this->userModel->findByEmail($email)) {
            $_SESSION['error'] = 'Email already exists';
            $this->redirect('/users/create');
            return;
        }

        // Check if username exists
        if ($this->userModel->findByUsername($username)) {
            $_SESSION['error'] = 'Username already exists';
            $this->redirect('/users/create');
            return;
        }

        // Handle avatar upload
        $avatar = null;
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            try {
                $fileUpload = new FileUpload();
                $avatar = $fileUpload->upload($_FILES['avatar'], 'avatar');
            } catch (\Exception $e) {
                $_SESSION['error'] = 'Avatar upload failed: ' . $e->getMessage();
                $this->redirect('/users/create');
                return;
            }
        }

        // Create user
        $userId = $this->userModel->create([
            'username' => $username,
            'email' => $email,
            'password' => Security::hashPassword($password),
            'full_name' => $fullName,
            'role' => $role,
            'status' => $status,
            'avatar' => $avatar
        ]);

        // Log activity
        $this->activityLog->log('create', 'user', $userId, "Created user: {$username}");

        $_SESSION['success'] = 'User created successfully';
        $this->redirect('/users');
    }

    /**
     * Show edit user form
     */
    public function edit($id)
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            $_SESSION['error'] = 'User not found';
            $this->redirect('/users');
            return;
        }

        $data = [
            'title' => 'Edit User',
            'user' => $user
        ];

        $this->render('users/form', $data);
    }

    /**
     * Update user
     */
    public function update($id)
    {
        $this->validateCsrf();

        $user = $this->userModel->find($id);
        if (!$user) {
            $_SESSION['error'] = 'User not found';
            $this->redirect('/users');
            return;
        }

        $username = Security::sanitize($this->post('username'));
        $email = Security::sanitize($this->post('email'));
        $password = $this->post('password');
        $fullName = Security::sanitize($this->post('full_name'));
        $role = Security::sanitize($this->post('role'));
        $status = Security::sanitize($this->post('status'));

        // Validation
        if (empty($username) || empty($email)) {
            $_SESSION['error'] = 'Username and email are required';
            $this->redirect("/users/{$id}/edit");
            return;
        }

        // Check if email exists (excluding current user)
        $existingUser = $this->userModel->findByEmail($email);
        if ($existingUser && $existingUser['id'] != $id) {
            $_SESSION['error'] = 'Email already exists';
            $this->redirect("/users/{$id}/edit");
            return;
        }

        // Check if username exists (excluding current user)
        $existingUser = $this->userModel->findByUsername($username);
        if ($existingUser && $existingUser['id'] != $id) {
            $_SESSION['error'] = 'Username already exists';
            $this->redirect("/users/{$id}/edit");
            return;
        }

        $updateData = [
            'username' => $username,
            'email' => $email,
            'full_name' => $fullName,
            'role' => $role,
            'status' => $status
        ];

        // Update password if provided
        if (!empty($password)) {
            $updateData['password'] = Security::hashPassword($password);
        }

        // Handle avatar upload
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            try {
                $fileUpload = new FileUpload();
                // Delete old avatar
                if ($user['avatar']) {
                    $fileUpload->delete($user['avatar']);
                }
                $updateData['avatar'] = $fileUpload->upload($_FILES['avatar'], 'avatar');
            } catch (\Exception $e) {
                $_SESSION['error'] = 'Avatar upload failed: ' . $e->getMessage();
                $this->redirect("/users/{$id}/edit");
                return;
            }
        }

        // Update user
        $this->userModel->update($id, $updateData);

        // Log activity
        $this->activityLog->log('update', 'user', $id, "Updated user: {$username}");

        $_SESSION['success'] = 'User updated successfully';
        $this->redirect('/users');
    }

    /**
     * Delete user
     */
    public function delete($id)
    {
        $this->validateCsrf();

        $user = $this->userModel->find($id);
        if (!$user) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'User not found']);
            } else {
                $_SESSION['error'] = 'User not found';
                $this->redirect('/users');
            }
            return;
        }

        // Prevent deleting own account
        if ($user['id'] == $_SESSION['user_id']) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'You cannot delete your own account']);
            } else {
                $_SESSION['error'] = 'You cannot delete your own account';
                $this->redirect('/users');
            }
            return;
        }

        // Delete avatar if exists
        if ($user['avatar']) {
            $fileUpload = new FileUpload();
            $fileUpload->delete($user['avatar']);
        }

        // Delete user
        $this->userModel->delete($id);

        // Log activity
        $this->activityLog->log('delete', 'user', $id, "Deleted user: {$user['username']}");

        if ($this->isAjax()) {
            $this->json(['success' => true, 'message' => 'User deleted successfully']);
        } else {
            $_SESSION['success'] = 'User deleted successfully';
            $this->redirect('/users');
        }
    }
}


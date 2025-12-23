<?php
/**
 * User Model
 * 
 * Handles user-related database operations
 */

require_once __DIR__ . '/../../app/Services/DatabaseService.php';

class UserModel {
    private $db;
    
    public function __construct() {
        $this->db = DatabaseService::getInstance();
    }
    
    /**
     * Get all users
     */
    public function getAll($limit = null, $offset = 0) {
        $sql = "SELECT id, username, email, full_name, role, status, created_at, last_login FROM users ORDER BY created_at DESC";
        $params = [];
        
        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $params[] = (int)$limit;
            $params[] = (int)$offset;
        }
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get user by ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM users WHERE id = ?";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    /**
     * Get user by email
     */
    public function getByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = ?";
        return $this->db->fetchOne($sql, [$email]);
    }
    
    /**
     * Get user by username
     */
    public function getByUsername($username) {
        $sql = "SELECT * FROM users WHERE username = ?";
        return $this->db->fetchOne($sql, [$username]);
    }
    
    /**
     * Create user
     */
    public function create($data) {
        // Hash password if provided
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        return $this->db->insert('users', $data);
    }
    
    /**
     * Update user
     */
    public function update($id, $data) {
        // Hash password if provided
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }
        return $this->db->update('users', $data, 'id = ?', [$id]);
    }
    
    /**
     * Delete user
     */
    public function delete($id) {
        return $this->db->delete('users', 'id = ?', [$id]);
    }
    
    /**
     * Verify password
     */
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Update last login
     */
    public function updateLastLogin($id) {
        $data = ['last_login' => date('Y-m-d H:i:s')];
        return $this->db->update('users', $data, 'id = ?', [$id]);
    }
}


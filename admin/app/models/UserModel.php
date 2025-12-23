<?php
/**
 * User Model
 * 
 * Handles user-related database operations
 */

namespace App\Models;

use App\Core\BaseModel;

class UserModel extends BaseModel
{
    protected $table = 'users';
    protected $primaryKey = 'id';

    /**
     * Find user by email
     */
    public function findByEmail($email)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    /**
     * Find user by username
     */
    public function findByUsername($username)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    /**
     * Update last login
     */
    public function updateLastLogin($userId)
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET last_login = NOW() WHERE id = ?");
        return $stmt->execute([$userId]);
    }

    /**
     * Search users
     */
    public function search($query, $page = 1, $perPage = 10)
    {
        $offset = (int)(($page - 1) * $perPage);
        $perPage = (int)$perPage;
        $searchTerm = "%{$query}%";
        
        // Validate pagination parameters
        if ($perPage <= 0) $perPage = 10;
        if ($offset < 0) $offset = 0;
        
        $sql = "SELECT * FROM {$this->table} 
                WHERE username LIKE ? OR email LIKE ? OR full_name LIKE ?
                ORDER BY created_at DESC
                LIMIT {$perPage} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        $items = $stmt->fetchAll();

        $countSql = "SELECT COUNT(*) as total FROM {$this->table} 
                     WHERE username LIKE ? OR email LIKE ? OR full_name LIKE ?";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        $total = $countStmt->fetch()['total'];
        $totalPages = ceil($total / $perPage);

        return [
            'items' => $items,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => $totalPages,
                'has_prev' => $page > 1,
                'has_next' => $page < $totalPages
            ]
        ];
    }
}


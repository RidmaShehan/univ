<?php
/**
 * Content Model
 * 
 * Handles content-related database operations
 */

require_once __DIR__ . '/../../app/Services/DatabaseService.php';

class ContentModel {
    private $db;
    
    public function __construct() {
        $this->db = DatabaseService::getInstance();
    }
    
    /**
     * Get all content
     */
    public function getAll($type = null, $status = 'published', $limit = null) {
        $sql = "SELECT * FROM content WHERE 1=1";
        $params = [];
        
        if ($type) {
            $sql .= " AND type = ?";
            $params[] = $type;
        }
        
        if ($status) {
            $sql .= " AND status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT ?";
            $params[] = (int)$limit;
        }
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get content by slug
     */
    public function getBySlug($slug, $type = null) {
        $sql = "SELECT * FROM content WHERE slug = ?";
        $params = [$slug];
        
        if ($type) {
            $sql .= " AND type = ?";
            $params[] = $type;
        }
        
        return $this->db->fetchOne($sql, $params);
    }
    
    /**
     * Get content by ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM content WHERE id = ?";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    /**
     * Create content
     */
    public function create($data) {
        return $this->db->insert('content', $data);
    }
    
    /**
     * Update content
     */
    public function update($id, $data) {
        return $this->db->update('content', $data, 'id = ?', [$id]);
    }
    
    /**
     * Delete content
     */
    public function delete($id) {
        return $this->db->delete('content', 'id = ?', [$id]);
    }
}


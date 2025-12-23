<?php
/**
 * Content Model
 * 
 * Handles content-related database operations
 */

namespace App\Models;

use App\Core\BaseModel;

class ContentModel extends BaseModel
{
    protected $table = 'content';
    protected $primaryKey = 'id';

    /**
     * Find content by slug
     */
    public function findBySlug($slug)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }

    /**
     * Get content by type
     */
    public function getByType($type, $page = 1, $perPage = 10)
    {
        return $this->paginate($page, $perPage, ['type' => $type], 'created_at DESC');
    }

    /**
     * Get published content
     */
    public function getPublished($type = null, $page = 1, $perPage = 10)
    {
        $conditions = ['status' => 'published'];
        if ($type) {
            $conditions['type'] = $type;
        }
        return $this->paginate($page, $perPage, $conditions, 'created_at DESC');
    }

    /**
     * Generate slug from title
     */
    public function generateSlug($title, $excludeId = null)
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        $originalSlug = $slug;
        $counter = 1;

        while (true) {
            $existing = $this->findBySlug($slug);
            if (!$existing || ($excludeId && $existing['id'] == $excludeId)) {
                break;
            }
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}


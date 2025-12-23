<?php
/**
 * Testimonial Model
 * 
 * Handles testimonials management
 */

namespace App\Models;

use App\Core\BaseModel;

class TestimonialModel extends BaseModel
{
    protected $table = 'testimonials';

    /**
     * Get all active testimonials
     */
    public function getAll($activeOnly = true)
    {
        $sql = "SELECT * FROM {$this->table}";
        if ($activeOnly) {
            $sql .= " WHERE is_active = 1";
        }
        $sql .= " ORDER BY `order` ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get testimonial by ID
     */
    public function find($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Create testimonial
     */
    public function create($data)
    {
        return $this->db->insert($this->table, $data);
    }

    /**
     * Update testimonial
     */
    public function update($id, $data)
    {
        return $this->db->update($this->table, $data, 'id = ?', [$id]);
    }

    /**
     * Delete testimonial
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}


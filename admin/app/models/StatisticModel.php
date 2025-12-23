<?php
/**
 * Statistic Model
 * 
 * Handles statistics/counts management
 */

namespace App\Models;

use App\Core\BaseModel;

class StatisticModel extends BaseModel
{
    protected $table = 'statistics';

    /**
     * Get all active statistics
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
     * Get statistic by ID
     */
    public function find($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Create statistic
     */
    public function create($data)
    {
        return $this->db->insert($this->table, $data);
    }

    /**
     * Update statistic
     */
    public function update($id, $data)
    {
        return $this->db->update($this->table, $data, 'id = ?', [$id]);
    }

    /**
     * Delete statistic
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}


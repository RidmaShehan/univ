<?php
/**
 * Activity Log Model
 * 
 * Handles activity logging
 */

namespace App\Models;

use App\Core\BaseModel;
use App\Services\Security;

class ActivityLogModel extends BaseModel
{
    protected $table = 'activity_log';
    protected $primaryKey = 'id';

    /**
     * Log activity
     */
    public function log($action, $model = null, $modelId = null, $description = null)
    {
        return $this->create([
            'user_id' => $_SESSION['user_id'] ?? null,
            'action' => $action,
            'model' => $model,
            'model_id' => $modelId,
            'description' => $description,
            'ip_address' => Security::getClientIp(),
            'user_agent' => Security::getUserAgent()
        ]);
    }

    /**
     * Get recent activities
     */
    public function getRecent($limit = 50)
    {
        $stmt = $this->db->prepare("
            SELECT al.*, u.username, u.full_name 
            FROM {$this->table} al
            LEFT JOIN users u ON al.user_id = u.id
            ORDER BY al.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    /**
     * Get activities by user
     */
    public function getByUser($userId, $limit = 50)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table}
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll();
    }
}


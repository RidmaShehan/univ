<?php
/**
 * Setting Model
 * 
 * Handles settings-related database operations
 */

namespace App\Models;

use App\Core\BaseModel;

class SettingModel extends BaseModel
{
    protected $table = 'settings';
    protected $primaryKey = 'id';

    /**
     * Get setting by key
     */
    public function getByKey($key)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE `key` = ? LIMIT 1");
        $stmt->execute([$key]);
        return $stmt->fetch();
    }

    /**
     * Get setting value
     */
    public function getValue($key, $default = null)
    {
        $setting = $this->getByKey($key);
        if ($setting) {
            // Handle different types
            switch ($setting['type']) {
                case 'boolean':
                    return filter_var($setting['value'], FILTER_VALIDATE_BOOLEAN);
                case 'number':
                    return is_numeric($setting['value']) ? (int)$setting['value'] : $default;
                case 'json':
                    return json_decode($setting['value'], true);
                default:
                    return $setting['value'];
            }
        }
        return $default;
    }

    /**
     * Set setting value
     */
    public function setValue($key, $value, $type = 'text')
    {
        $setting = $this->getByKey($key);
        
        // Handle different types
        if ($type === 'json' && is_array($value)) {
            $value = json_encode($value);
        } elseif ($type === 'boolean') {
            $value = $value ? '1' : '0';
        }

        if ($setting) {
            return $this->update($setting['id'], [
                'value' => $value,
                'type' => $type
            ]);
        } else {
            return $this->create([
                'key' => $key,
                'value' => $value,
                'type' => $type
            ]);
        }
    }

    /**
     * Get settings by group
     */
    public function getByGroup($group)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE `group` = ? ORDER BY `key`");
        $stmt->execute([$group]);
        return $stmt->fetchAll();
    }

    /**
     * Get all settings as key-value array
     */
    public function getAllAsArray()
    {
        $settings = $this->findAll();
        $result = [];
        foreach ($settings as $setting) {
            $result[$setting['key']] = $this->getValue($setting['key']);
        }
        return $result;
    }
}


<?php
/**
 * Frontend Section Model
 * 
 * Handles frontend section content management
 */

namespace App\Models;

use App\Core\BaseModel;

class FrontendSectionModel extends BaseModel
{
    protected $table = 'frontend_sections';

    /**
     * Get section by page and key
     */
    public function getSection($page, $sectionKey)
    {
        $sql = "SELECT * FROM {$this->table} WHERE page = ? AND section_key = ? AND is_active = 1 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$page, $sectionKey]);
        return $stmt->fetch();
    }

    /**
     * Get all sections for a page
     */
    public function getPageSections($page)
    {
        $sql = "SELECT * FROM {$this->table} WHERE page = ? AND is_active = 1 ORDER BY `order` ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$page]);
        return $stmt->fetchAll();
    }

    /**
     * Update or create section
     */
    public function saveSection($page, $sectionKey, $data)
    {
        $existing = $this->getSection($page, $sectionKey);
        
        if ($existing) {
            // Update
            $fields = [];
            $params = [];
            
            foreach ($data as $key => $value) {
                $fields[] = "{$key} = ?";
                $params[] = $value;
            }
            
            $params[] = $page;
            $params[] = $sectionKey;
            
            $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . 
                   " WHERE page = ? AND section_key = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($params);
        } else {
            // Create
            $data['page'] = $page;
            $data['section_key'] = $sectionKey;
            return $this->create($data);
        }
    }

    /**
     * Get section value (convenience method)
     */
    public function getValue($page, $sectionKey, $default = '')
    {
        $section = $this->getSection($page, $sectionKey);
        return $section ? ($section['content'] ?? $section['title'] ?? $default) : $default;
    }
}


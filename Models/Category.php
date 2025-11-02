<?php

require_once __DIR__ . '/Model.php';

class Category extends Model {
    protected $table = 'categories';

    public function getAllActiveCategories() {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY display_order ASC, name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCategoryBySlug($slug) {
        return $this->first('slug', $slug);
    }

    public function getParentCategories() {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' AND parent_id IS NULL ORDER BY display_order ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getSubCategories($parentId) {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' AND parent_id = :parent_id ORDER BY display_order ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':parent_id', $parentId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCategoryWithStoresCount($categoryId) {
        $query = "SELECT c.*, COUNT(s.id) as total_stores 
                  FROM {$this->table} c 
                  LEFT JOIN stores s ON c.id = s.category_id AND s.status = 'active' 
                  WHERE c.id = :category_id 
                  GROUP BY c.id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':category_id', $categoryId);
        $stmt->execute();
        return $stmt->fetch();
    }
}
?>
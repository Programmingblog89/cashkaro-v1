<?php

require_once __DIR__ . '/Model.php';

class Store extends Model {
    protected $table = 'stores';

    public function getAllActiveStores($limit = null) {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY display_order ASC, name ASC";
        if ($limit) {
            $query .= " LIMIT {$limit}";
        }
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getFeaturedStores($limit = 12) {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' AND is_featured = 1 ORDER BY display_order ASC LIMIT {$limit}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getPopularStores($limit = 12) {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' AND is_popular = 1 ORDER BY display_order ASC LIMIT {$limit}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getStoreBySlug($slug) {
        return $this->first('slug', $slug);
    }

    public function getStoresByCategory($categoryId, $limit = null) {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' AND category_id = :category_id ORDER BY display_order ASC";
        if ($limit) {
            $query .= " LIMIT {$limit}";
        }
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':category_id', $categoryId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function searchStores($keyword) {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' AND (name LIKE :keyword OR description LIKE :keyword) ORDER BY name ASC";
        $stmt = $this->db->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getStoreWithOffers($storeId) {
        $query = "SELECT s.*, COUNT(o.id) as total_offers 
                  FROM {$this->table} s 
                  LEFT JOIN offers o ON s.id = o.store_id AND o.status = 'active' 
                  WHERE s.id = :store_id 
                  GROUP BY s.id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':store_id', $storeId);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function incrementClickCount($storeId) {
        $query = "UPDATE {$this->table} SET display_order = display_order + 1 WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $storeId);
        return $stmt->execute();
    }
}

?>
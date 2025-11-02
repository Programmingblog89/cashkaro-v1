<?php

require_once __DIR__ . '/Model.php';

class Offer extends Model {
    protected $table = 'offers';

    public function getAllActiveOffers($limit = null) {
        $query = "SELECT o.*, s.name as store_name, s.logo as store_logo, s.slug as store_slug 
                  FROM {$this->table} o 
                  INNER JOIN stores s ON o.store_id = s.id 
                  WHERE o.status = 'active' AND s.status = 'active' 
                  AND (o.end_date IS NULL OR o.end_date > NOW()) 
                  ORDER BY o.is_featured DESC, o.created_at DESC";
        if ($limit) {
            $query .= " LIMIT {$limit}";
        }
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getFeaturedOffers($limit = 10) {
        $query = "SELECT o.*, s.name as store_name, s.logo as store_logo, s.slug as store_slug 
                  FROM {$this->table} o 
                  INNER JOIN stores s ON o.store_id = s.id 
                  WHERE o.status = 'active' AND o.is_featured = 1 AND s.status = 'active' 
                  AND (o.end_date IS NULL OR o.end_date > NOW()) 
                  ORDER BY o.created_at DESC LIMIT {$limit}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getOffersByStore($storeId, $limit = null) {
        $query = "SELECT * FROM {$this->table} 
                  WHERE store_id = :store_id AND status = 'active' 
                  AND (end_date IS NULL OR end_date > NOW()) 
                  ORDER BY is_featured DESC, created_at DESC";
        if ($limit) {
            $query .= " LIMIT {$limit}";
        }
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':store_id', $storeId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getFlashDeals($limit = 10) {
        $query = "SELECT o.*, s.name as store_name, s.logo as store_logo, s.slug as store_slug 
                  FROM {$this->table} o 
                  INNER JOIN stores s ON o.store_id = s.id 
                  WHERE o.status = 'active' AND o.offer_type = 'flash' AND s.status = 'active' 
                  AND o.end_date > NOW() 
                  ORDER BY o.end_date ASC LIMIT {$limit}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCouponOffers($storeId = null) {
        $query = "SELECT o.*, s.name as store_name, s.logo as store_logo, s.slug as store_slug 
                  FROM {$this->table} o 
                  INNER JOIN stores s ON o.store_id = s.id 
                  WHERE o.status = 'active' AND o.offer_type = 'coupon' AND s.status = 'active' 
                  AND (o.end_date IS NULL OR o.end_date > NOW())";
        if ($storeId) {
            $query .= " AND o.store_id = :store_id";
        }
        $query .= " ORDER BY o.created_at DESC";
        
        $stmt = $this->db->prepare($query);
        if ($storeId) {
            $stmt->bindParam(':store_id', $storeId);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function incrementClickCount($offerId) {
        $query = "UPDATE {$this->table} SET click_count = click_count + 1 WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $offerId);
        return $stmt->execute();
    }

    public function incrementConversionCount($offerId) {
        $query = "UPDATE {$this->table} SET conversion_count = conversion_count + 1 WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $offerId);
        return $stmt->execute();
    }

    public function expireOldOffers() {
        $query = "UPDATE {$this->table} SET status = 'expired' WHERE end_date < NOW() AND status = 'active'";
        $stmt = $this->db->prepare($query);
        return $stmt->execute();
    }
}

?>
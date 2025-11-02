<?php

require_once __DIR__ . '/Model.php';

class Click extends Model {
    protected $table = 'clicks';

    public function recordClick($data) {
        $data['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? null;
        $data['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? null;
        $data['referrer'] = $_SERVER['HTTP_REFERER'] ?? null;
        return $this->create($data);
    }

    public function getStoreClicks($storeId, $days = 30) {
        $query = "SELECT COUNT(*) as total FROM {$this->table} 
                  WHERE store_id = :store_id 
                  AND created_at >= DATE_SUB(NOW(), INTERVAL :days DAY)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':store_id', $storeId);
        $stmt->bindParam(':days', $days);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'];
    }

    public function getOfferClicks($offerId, $days = 30) {
        $query = "SELECT COUNT(*) as total FROM {$this->table} 
                  WHERE offer_id = :offer_id 
                  AND created_at >= DATE_SUB(NOW(), INTERVAL :days DAY)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':offer_id', $offerId);
        $stmt->bindParam(':days', $days);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'];
    }

    public function getUserClickHistory($userId, $limit = 20) {
        $query = "SELECT c.*, s.name as store_name, s.logo as store_logo, o.title as offer_title 
                  FROM {$this->table} c 
                  INNER JOIN stores s ON c.store_id = s.id 
                  LEFT JOIN offers o ON c.offer_id = o.id 
                  WHERE c.user_id = :user_id 
                  ORDER BY c.created_at DESC LIMIT {$limit}";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

?>
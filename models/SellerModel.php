<?php
class SellerModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getVerificationStatus($user_id) {
        $stmt = $this->conn->prepare("SELECT seller_verified FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result ? $result['seller_verified'] : 0;
    }

    public function getSellerListings($seller_id) {
        // Added starting_price here
        $stmt = $this->conn->prepare("SELECT title, status, current_bid, starting_price FROM listings WHERE seller_id = ?");
        $stmt->bind_param("i", $seller_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getSellerBids($seller_id) {
            $stmt = $this->conn->prepare("
                SELECT b.amount, b.created_at, l.title, u.name as buyer_name 
                FROM bids b 
                JOIN listings l ON b.listing_id = l.id 
                JOIN users u ON b.buyer_id = u.id 
                WHERE l.seller_id = ? 
                ORDER BY b.created_at DESC
            ");
            $stmt->bind_param("i", $seller_id);
            $stmt->execute();
            return $stmt->get_result();
        }
}
?>
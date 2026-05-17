<?php
class ListingModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function createListing($data) {
        $sql = "INSERT INTO listings (seller_id, category_id, title, description, `condition`, starting_price, end_datetime, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pending_review')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iissdds", 
            $data['seller_id'], 
            $data['category_id'], 
            $data['title'], 
            $data['description'], 
            $data['condition'], 
            $data['starting_price'], 
            $data['end_datetime']
        );
        return $stmt->execute();
    }

    public function getPendingListings() {
        return $this->conn->query("SELECT l.*, u.name as seller_name FROM listings l JOIN users u ON l.seller_id = u.id WHERE l.status = 'pending_review'");
    }

    // ADDED THIS MISSING METHOD
    public function approveListing($id) {
        $stmt = $this->conn->prepare("UPDATE listings SET status = 'active' WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
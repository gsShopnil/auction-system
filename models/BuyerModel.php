<?php
class BuyerModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Fetch a single listing by ID with seller information
     */
    public function getListingById($id) {
        $stmt = $this->conn->prepare("SELECT l.*, u.name as seller_name FROM listings l JOIN users u ON l.seller_id = u.id WHERE l.id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Fetch all listings that are active and have not yet expired
     */
    public function getActiveListings() {
        return $this->conn->query("SELECT l.*, u.name as seller_name 
                                   FROM listings l 
                                   JOIN users u ON l.seller_id = u.id 
                                   WHERE l.status = 'active' AND l.end_datetime > NOW() 
                                   ORDER BY l.created_at DESC");
    }

    /**
     * Place a bid with transaction safety
     * Ensures bid is higher than starting_price (if first bid) or current_bid
     */
    public function placeBid($listing_id, $buyer_id, $amount) {
        // Start a database transaction to prevent simultaneous bid conflicts
        $this->conn->begin_transaction();
        
        try {
            // Use FOR UPDATE to lock the row until the transaction is complete
            $stmt = $this->conn->prepare("SELECT current_bid, starting_price FROM listings WHERE id = ? FOR UPDATE");
            $stmt->bind_param("i", $listing_id);
            $stmt->execute();
            $data = $stmt->get_result()->fetch_assoc();
            
            if (!$data) {
                throw new Exception("Listing not found.");
            }

            // Logic: The "Base Price" to beat is the current bid, 
            // but if no bids have been made yet (current_bid is 0), use the starting_price.
            $min_required = ($data['current_bid'] > 0) ? $data['current_bid'] : $data['starting_price'];

            if ($amount > $min_required) {
                // 1. Update the listing table with the new highest bid
                $update_stmt = $this->conn->prepare("UPDATE listings SET current_bid = ? WHERE id = ?");
                $update_stmt->bind_param("di", $amount, $listing_id);
                $update_stmt->execute();

                // 2. Insert the bid record into the bids history table
                $insert_stmt = $this->conn->prepare("INSERT INTO bids (listing_id, buyer_id, amount) VALUES (?, ?, ?)");
                $insert_stmt->bind_param("iid", $listing_id, $buyer_id, $amount);
                $insert_stmt->execute();
                
                // Commit the changes to the database
                $this->conn->commit();
                return ['status' => 'success'];
            } else {
                // If the bid is too low, rollback any changes (though none were made)
                $this->conn->rollback();
                return [
                    'status' => 'error', 
                    'message' => 'Your bid must be higher than the current price of $' . number_format($min_required, 2)
                ];
            }
        } catch (Exception $e) {
            // Rollback on any SQL error or exception
            $this->conn->rollback();
            return ['status' => 'error', 'message' => 'Bidding process failed. Please try again.'];
        }
    }
}
?>
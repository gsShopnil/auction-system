<?php
require_once('../config/db.php');
require_once('../models/ListingModel.php');
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') die("Unauthorized");

$listingModel = new ListingModel($conn);

// Approve Seller
if (isset($_POST['approve_seller'])) {
    $conn->query("UPDATE users SET seller_verified = 1 WHERE id = " . (int)$_POST['user_id']);
    $conn->query("UPDATE seller_verification_requests SET status = 'approved' WHERE id = " . (int)$_POST['request_id']);
    header("Location: ../views/admin/dashboard.php?msg=seller_approved");
    exit();
}

// Approve Listing
if (isset($_POST['approve_listing'])) {
    if ($listingModel->approveListing($_POST['listing_id'])) {
        header("Location: ../views/admin/dashboard.php?msg=listing_approved");
        exit();
    } else {
        echo "Error approving listing.";
    }
}
?>
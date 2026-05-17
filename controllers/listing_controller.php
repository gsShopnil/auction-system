<?php
require_once('../config/db.php');
require_once('../models/ListingModel.php'); // Changed this
session_start();

if (isset($_POST['create_listing'])) {
    $listingModel = new ListingModel($conn); // Use ListingModel
    
    $data = [
        'seller_id' => $_SESSION['user_id'],
        'title' => $_POST['title'],
        'description' => $_POST['description'],
        'category_id' => $_POST['category_id'],
        'condition' => $_POST['condition'],
        'starting_price' => $_POST['starting_price'],
        'end_datetime' => $_POST['end_datetime']
    ];

    if ($listingModel->createListing($data)) {
        header("Location: ../views/dashboard.php?msg=listing_created");
    } else {
        echo "Error: Database failure.";
    }
}
?>
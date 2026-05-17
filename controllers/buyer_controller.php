<?php
require_once('../config/db.php');
require_once('../models/BuyerModel.php');
session_start();

$buyerModel = new BuyerModel($conn);

if (isset($_POST['bid'])) {
    $response = $buyerModel->placeBid($_POST['listing_id'], $_SESSION['user_id'], (float)$_POST['amount']);
    echo json_encode($response);
}
?>
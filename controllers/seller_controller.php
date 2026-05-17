<?php
require_once('../config/db.php');
session_start();

if (isset($_POST['request_verification'])) {
    $user_id = $_SESSION['user_id'];
    $motivation = $_POST['motivation'];
    
    // Handle File Upload
    $target_dir = "../uploads/";
    $file_name = time() . "_" . basename($_FILES["id_document"]["name"]);
    $target_file = $target_dir . $file_name;
    
    if (move_uploaded_file($_FILES["id_document"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO seller_verification_requests (user_id, motivation, id_document_path) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $user_id, $motivation, $target_file);
        
        if ($stmt->execute()) {
            header("Location: ../views/dashboard.php?msg=request_sent");
        }
    }
}
?>
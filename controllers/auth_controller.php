<?php
require_once('../config/db.php');
require_once('../models/UserModel.php');
session_start();

$userModel = new UserModel($conn);

// REGISTRATION
if (isset($_POST['register'])) {
    if ($userModel->registerUser($_POST['name'], $_POST['email'], $_POST['password'], $_POST['phone'], $_POST['role'])) {
        header("Location: ../views/auth/login.php?msg=registered");
    } else {
        header("Location: ../views/auth/register.php?error=db_error");
    }
}

// LOGIN WITH ROLE-BASED REDIRECTION
if (isset($_POST['login'])) {
    $user = $userModel->loginUser($_POST['email']);
    
    if ($user && password_verify($_POST['password'], $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        // DIRECT REDIRECTION BASED ON ROLE
        if ($_SESSION['role'] === 'admin') {
            header("Location: /Auction/views/admin/dashboard.php");
        } else {
            header("Location: /Auction/views/dashboard.php");
        }
        exit(); // Always use exit after a header redirect
    } else {
        header("Location: ../views/auth/login.php?error=invalid");
    }
}

// LOGOUT
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ../views/auth/login.php");
}
?>
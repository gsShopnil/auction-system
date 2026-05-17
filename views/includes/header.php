<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AuctionSystem | Live Bidding</title>
    <link rel="stylesheet" href="/Auction/assets/css/style.css">
</head>
<body>
    <nav>
        <div>
            <!-- Clicking the logo always takes you to the public home page -->
            <a href="/Auction/public/index.php" style="margin:0; font-size: 1.2em; border:none;">
                <strong>AuctionSystem</strong>
            </a>
        </div>
        <div>
            <?php if(isset($_SESSION['user_id'])): ?>
                <!-- If Logged In: Show user-specific links -->
                <?php if($_SESSION['role'] === 'admin'): ?>
                    <a href="/Auction/views/admin/dashboard.php">Admin Panel</a>
                <?php else: ?>
                    <a href="/Auction/views/dashboard.php">Dashboard</a>
                <?php endif; ?>
                
                <a href="/Auction/controllers/auth_controller.php?logout=true" style="color: #ff4d4d;">Logout</a>
            <?php else: ?>
                <!-- If Guest: Show Login and Register -->
                <a href="/Auction/views/auth/login.php">Login</a>
                <a href="/Auction/views/auth/register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>
    <div class="content-wrapper">
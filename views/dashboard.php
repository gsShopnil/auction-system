<?php 
include('includes/header.php'); 
require_once('../config/db.php');
require_once('../models/SellerModel.php');
require_once('../models/BuyerModel.php');

// 1. Security: Check login
if(!isset($_SESSION['user_id'])) { 
    header("Location: /Auction/views/auth/login.php"); 
    exit(); 
}

// 2. Security: If Admin accidentally lands here, send them to Admin Panel
if($_SESSION['role'] === 'admin') {
    header("Location: /Auction/views/admin/dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sellerModel = new SellerModel($conn);
$buyerModel = new BuyerModel($conn);
$is_verified = $sellerModel->getVerificationStatus($user_id);
?>

<div class="container">
    <h2>Dashboard</h2>
    
    <?php if($_SESSION['role'] == 'buyer'): ?>
        <h3>Browse Live Auctions</h3>
        <table>
            <tr><th>Title</th><th>Seller</th><th>Starting Price</th><th>Current Bid</th><th>Action</th></tr>
            <?php $active = $buyerModel->getActiveListings();
            while($item = $active->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($item['title']) ?></td>
                    <td><?= htmlspecialchars($item['seller_name']) ?></td>
                    <td>$<?= number_format($item['starting_price'], 2) ?></td>
                    <td>$<?= number_format($item['current_bid'], 2) ?></td>
                    <td><a href="/Auction/views/buyer/details.php?id=<?= $item['id'] ?>">Bid</a></td>
                </tr>
            <?php endwhile; ?>
        </table>

    <?php elseif($_SESSION['role'] == 'seller'): ?>
        <h3>Seller Actions</h3>
        <?php if($is_verified): ?>
            <a href="/Auction/views/seller/create_listing.php" style="color: #28a745; font-weight: bold; text-decoration: none; display: block; margin-bottom: 20px;">+ Create New Listing</a>
            
            <h3>My Listings</h3>
            <table>
                <tr><th>Title</th><th>Starting Price</th><th>Current Bid</th><th>Status</th></tr>
                <?php $items = $sellerModel->getSellerListings($user_id);
                while($item = $items->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['title']) ?></td>
                        <td>$<?= number_format($item['starting_price'], 2) ?></td>
                        <td>$<?= number_format($item['current_bid'], 2) ?></td>
                        <td><?= ucfirst($item['status']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>

            <h3>Recent Bids Received</h3>
            <table>
                <tr><th>Item</th><th>Buyer</th><th>Amount</th><th>Time</th></tr>
                <?php 
                $bids = $sellerModel->getSellerBids($user_id);
                if($bids->num_rows > 0):
                    while($bid = $bids->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($bid['title']) ?></td>
                            <td><?= htmlspecialchars($bid['buyer_name']) ?></td>
                            <td>$<?= number_format($bid['amount'], 2) ?></td>
                            <td><?= $bid['created_at'] ?></td>
                        </tr>
                    <?php endwhile; 
                else: ?>
                    <tr><td colspan="4">No bids received yet.</td></tr>
                <?php endif; ?>
            </table>
        <?php else: ?>
            <p>Your account is pending verification.</p>
            <a href="/Auction/views/seller/verify.php">Apply for Verification</a>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php include('includes/footer.php'); ?>
<?php
include('../views/includes/header.php');
require_once('../config/db.php');
require_once('../models/BuyerModel.php');

$buyerModel = new BuyerModel($conn);
$active_listings = $buyerModel->getActiveListings();
?>

<div class="container" style="max-width: 1100px; background: transparent; box-shadow: none;">
    
    <!-- Show this only to guests (not logged in) -->
    <?php if(!isset($_SESSION['user_id'])): ?>
        <div class="dashboard-card" style="text-align: center; background: #28a745; color: white; margin-bottom: 40px;">
            <h1 style="margin:0;">Welcome to AuctionSystem</h1>
            <p>The best place to buy and sell unique items. Register today to start bidding!</p>
        </div>
    <?php endif; ?>

    <h2 style="text-align: center; margin-bottom: 30px;">Live Auctions</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
        <?php if($active_listings->num_rows > 0): ?>
            <?php while($item = $active_listings->fetch_assoc()): 
                $price = ($item['current_bid'] > 0) ? $item['current_bid'] : $item['starting_price'];
            ?>
                <div class="dashboard-card" style="margin: 0; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                        <p style="color: #666; font-size: 0.85em;">Seller: <?php echo htmlspecialchars($item['seller_name']); ?></p>
                        
                        <div style="background: #f8f9fa; padding: 10px; border-radius: 4px; margin: 15px 0;">
                            <span style="display: block; font-size: 0.8em; color: #888;">Current Price</span>
                            <strong style="font-size: 1.3em; color: #28a745;">$<?php echo number_format($price, 2); ?></strong>
                        </div>
                    </div>
                    <a href="/Auction/views/buyer/details.php?id=<?php echo $item['id']; ?>" class="btn-bid" style="text-align: center; background: #333; color: white; padding: 10px; text-decoration: none; border-radius: 4px;">View & Bid</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align: center; grid-column: 1 / -1;">No active auctions found.</p>
        <?php endif; ?>
    </div>
</div>

<?php include('../views/includes/footer.php'); ?>
<?php 
include('../includes/header.php'); 
require_once('../../config/db.php');
require_once('../../models/ListingModel.php');

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: /Auction/views/dashboard.php"); 
    exit(); 
}

$listingModel = new ListingModel($conn);
$pending_sellers = $conn->query("SELECT svr.*, u.name FROM seller_verification_requests svr JOIN users u ON svr.user_id = u.id WHERE svr.status = 'pending'");
$pending_listings = $listingModel->getPendingListings();
?>

<div class="container" style="max-width: 900px;">
    <h2>Admin Panel</h2>
    
    <h3>Pending Seller Verifications</h3>
    <?php if ($pending_sellers->num_rows > 0): ?>
        <table>
            <tr><th>User</th><th>Motivation</th><th>Action</th></tr>
            <?php while($row = $pending_sellers->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['motivation']) ?></td>
                <td>
                    <form action="/Auction/controllers/admin_controller.php" method="POST">
                        <input type="hidden" name="request_id" value="<?= $row['id'] ?>">
                        <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
                        <button type="submit" name="approve_seller">Approve</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No pending seller requests.</p>
    <?php endif; ?>

    <h3 style="margin-top:40px;">Pending Listings</h3>
    <?php if ($pending_listings->num_rows > 0): ?>
        <table>
            <tr><th>Title</th><th>Seller</th><th>Action</th></tr>
            <?php while($row = $pending_listings->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['seller_name']) ?></td>
                <td>
                    <form action="/Auction/controllers/admin_controller.php" method="POST">
                        <input type="hidden" name="listing_id" value="<?= $row['id'] ?>">
                        <button type="submit" name="approve_listing" style="background:green;">Approve</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No pending listings found.</p>
    <?php endif; ?>
</div>
<?php include('../includes/footer.php'); ?>
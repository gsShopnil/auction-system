<?php 
include('../includes/header.php'); 
require_once('../../config/db.php');

// Security: Verify user is a verified seller
$user_id = $_SESSION['user_id'];
$user_check = $conn->query("SELECT seller_verified FROM users WHERE id = $user_id")->fetch_assoc();

if(!$user_check['seller_verified']) {
    echo "<div class='container'><h2>Access Denied</h2><p>You must be verified to create a listing.</p></div>";
    include('../includes/footer.php');
    exit();
}

$categories = $conn->query("SELECT * FROM categories");
?>

<div class="container">
    <h2>Create New Auction</h2>
    <form action="/Auction/controllers/listing_controller.php" method="POST">
        <input type="hidden" name="create_listing" value="1">
        
        <input type="text" name="title" placeholder="Item Title" required>
        <textarea name="description" placeholder="Description" style="height:100px; width:100%; margin:10px 0;"></textarea>
        
        <select name="category_id" required>
            <option value="">Select Category</option>
            <?php while($row = $categories->fetch_assoc()): ?>
                <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
            <?php endwhile; ?>
        </select>
        
        <select name="condition">
            <option value="new">New</option>
            <option value="like_new">Like New</option>
            <option value="good">Good</option>
            <option value="fair">Fair</option>
        </select>
        
        <input type="number" name="starting_price" step="0.01" placeholder="Starting Price" required>
        <label>Auction End Date/Time:</label>
        <input type="datetime-local" name="end_datetime" required>
        
        <button type="submit">Publish Listing</button>
    </form>
</div>
<?php include('../includes/footer.php'); ?>
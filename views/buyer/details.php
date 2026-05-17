<?php 
include('../includes/header.php'); 
require_once('../../config/db.php');
require_once('../../models/BuyerModel.php');

if(!isset($_SESSION['user_id'])) { header("Location: /Auction/views/auth/login.php"); exit(); }

$buyerModel = new BuyerModel($conn);
$item = $buyerModel->getListingById($_GET['id']);

if(!$item) { echo "<div class='container'><h2>Item not found!</h2></div>"; include('../includes/footer.php'); exit(); }
?>

<div class="container">
    <h2><?php echo htmlspecialchars($item['title']); ?></h2>
    <div class="dashboard-card">
        <p><strong>Starting Price:</strong> $<?php echo number_format($item['starting_price'], 2); ?></p>
        <h3 id="current-bid">Current Bid: $<?php echo number_format($item['current_bid'], 2); ?></h3>
    </div>

    <div style="margin-top: 20px;">
        <input type="number" id="bid-amount" placeholder="Enter bid amount" style="padding: 10px; width: 200px;" step="0.01">
        <button onclick="placeBid(<?php echo $item['id']; ?>)">Place Bid</button>
        <p id="response-msg" style="margin-top: 10px; font-weight: bold;"></p>
    </div>
</div>

<script>
function placeBid(listingId) {
    let amount = document.getElementById('bid-amount').value;
    let msg = document.getElementById('response-msg');
    
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "/Auction/controllers/buyer_controller.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            let res = JSON.parse(xhr.responseText);
            if(res.status == 'success') {
                document.getElementById('current-bid').innerText = 'Current Bid: $' + parseFloat(amount).toFixed(2);
                msg.innerText = 'Bid successful!';
                msg.style.color = "green";
            } else {
                msg.innerText = res.message;
                msg.style.color = "red";
            }
        }
    };
    xhr.send("bid=1&listing_id=" + listingId + "&amount=" + amount);
}
</script>

<?php include('../includes/footer.php'); ?>
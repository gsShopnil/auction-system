<?php include('../includes/header.php'); ?>
<div class="container">
    <h2>Seller Verification</h2>
    <form action="../../controllers/seller_controller.php" method="POST" enctype="multipart/form-data">
        <label>Why do you want to sell?</label>
        <textarea name="motivation" required style="width:100%; height:80px;"></textarea>
        
        <label>Upload ID Document:</label>
        <input type="file" name="id_document" required>
        
        <input type="hidden" name="request_verification" value="1">
        <button type="submit">Submit Request</button>
    </form>
</div>
<?php include('../includes/footer.php'); ?>
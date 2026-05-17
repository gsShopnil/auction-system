<?php include('../includes/header.php'); ?>
<div class="container">
    <h2>Create an Account</h2>
    
    <form action="../../controllers/auth_controller.php" method="POST">
        <input type="hidden" name="register" value="1">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="text" name="phone" placeholder="Phone Number">
        
        <label>Register as:</label>
        <select name="role">
            <option value="buyer">Buyer</option>
            <option value="seller">Seller</option>
        </select>
        
        <button type="submit">Register</button>
    </form>
</div>
<?php include('../includes/footer.php'); ?>
<?php include('../includes/header.php'); ?>
<div class="container">
    <h2>Login</h2>
    <?php if(isset($_GET['error'])): ?>
        <p style='color:red; text-align:center;'>Invalid email or password!</p>
    <?php endif; ?>
    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'registered'): ?>
        <p style='color:green; text-align:center;'>Registration successful! Please login.</p>
    <?php endif; ?>
    
    <form action="../../controllers/auth_controller.php" method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="hidden" name="login" value="1">
        <button type="submit">Login</button>
    </form>
</div>
<?php include('../includes/footer.php'); ?>
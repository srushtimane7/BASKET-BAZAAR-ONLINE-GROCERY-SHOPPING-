<?php include 'header.php'; ?>
<link rel="stylesheet" href="home.css">
<div class="home-container">

    <div class="home-left">
        <img src="images/basketbazaar.jpg" class="home-img" alt="Groceries">
    </div>

    <div class="home-right">
        <h1>Welcome to <span>Basket Bazaar</span></h1>
        <p>Your trusted online grocery store..Shop Smart, Eat Fresh!</p>

        <?php if(!isset($_SESSION['email'])): ?>
            <a href="register.php" class="btn-main">Register</a>
            <a href="login.php" class="btn-main">Login</a>
        <?php else: ?>
            <a href="shop.php" class="btn-main">Shop by Category</a>
        <?php endif; ?>
    </div>

</div>
</body></html>

       
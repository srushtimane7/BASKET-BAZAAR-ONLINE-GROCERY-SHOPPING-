<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Basket Bazaar</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="navbar">
    <a class="logo" href="index.php">Basket Bazaar</a>
    <a href="shop.php">Shop</a>
    <a href="cart.php">Cart</a>

    <span class="nav-right">
    <?php if(isset($_SESSION['email'])): ?>
        <?php echo htmlspecialchars($_SESSION['email']); ?> |
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="register.php">Register</a> |
        <a href="login.php">Login</a>
    <?php endif; ?>
    </span>
</div>
<div class="container">

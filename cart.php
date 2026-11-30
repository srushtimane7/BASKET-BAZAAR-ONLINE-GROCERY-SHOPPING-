<?php
include 'header.php';
include 'db.php';

if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['email'];

$res = mysqli_query($conn, "
    SELECT c.id, c.product_id, c.pack_type, c.quantity, c.line_total,
           p.name, p.image
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_email='$user'
");
?>

<h2 class="center">Your Cart</h2>

<div class="cart-container">
<?php
if(mysqli_num_rows($res)==0){
    echo "<p class='center'>Your cart is empty.</p>";
} else {
    while($r = mysqli_fetch_assoc($res)){
        echo "
        <div class='cart-card'>
            <img src='images/{$r['image']}'>
            <div class='cart-info'>
                <h3>{$r['name']}</h3>
                <p>Pack: {$r['pack_type']} | Qty: {$r['quantity']}</p>
                <p class='price'>₹{$r['line_total']}</p>
            </div>
            <form action='remove_item.php' method='post'>
                <input type='hidden' name='id' value='{$r['id']}'>
                <button class='btn-remove'>Remove</button>
            </form>
        </div>";
    }
?>
    <!-- Generate Bill Button -->
    <div class="center" style="margin-top:20px;">
        <a href="bill.php" class="btn-main">Generate Bill</a>
    </div>
<?php } ?>
</div>

<style>
.cart-container .cart-card {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
}

.cart-container .cart-card img,
.cart-container img {
    width: 60px !important;
    height: 60px !important;
    max-width: 60px !important;
    max-height: 60px !important;
    min-width: 60px !important;
    min-height: 60px !important;

    object-fit: contain !important;
    display: block !important;
    flex-shrink: 0 !important;
}
</style>
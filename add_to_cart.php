<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['email'];

// Check if form fields exist
if (!isset($_POST['product_id']) || !isset($_POST['pack']) || !isset($_POST['quantity'])) {
    die("Error: Missing data.");
}

$product_id = intval($_POST['product_id']);
$pack = $_POST['pack'];
$quantity = intval($_POST['quantity']);

// Fetch price based on pack
$price_column = ($pack == "1") ? "price_1pack" : "price_2pack";
$q = mysqli_query($conn, "SELECT $price_column FROM products WHERE id = $product_id");
$price_row = mysqli_fetch_assoc($q);
$price = $price_row[$price_column];

$line_total = $price * $quantity;

// Insert into cart
mysqli_query($conn, 
    "INSERT INTO cart (user_email, product_id, pack_type, quantity, line_total)
    VALUES ('$user_email', $product_id, '$pack', $quantity, $line_total)"
);

// Redirect back to previous page
header("Location: ".$_SERVER['HTTP_REFERER']);
exit();
?>

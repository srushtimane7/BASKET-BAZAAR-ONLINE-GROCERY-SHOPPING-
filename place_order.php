
<?php
include 'db.php';
session_start();

$user = $_SESSION['email'];

mysqli_query($conn, "DELETE FROM cart WHERE user_email='$user'");

header("Location: order_success.php");
exit;

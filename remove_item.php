
<?php
include 'db.php';
session_start();

if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['id'])){
    $id = intval($_POST['id']);
    $user = $_SESSION['email'];

    $stmt = mysqli_prepare($conn, "DELETE FROM cart WHERE id=? AND user_email=?");
    mysqli_stmt_bind_param($stmt, "is", $id, $user);
    mysqli_stmt_execute($stmt);
}

header("Location: cart.php");
exit;

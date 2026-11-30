<?php include 'header.php'; include 'db.php'; ?>
<link rel="stylesheet" href="styles.css">
<h2 class="center">Login</h2>
<form method="post" style="max-width:400px;margin:auto;">
    <input name="email" type="email" placeholder="Email" required><br><br>
    <input name="password" type="password" placeholder="Password" required><br><br>
    <button class="btn-main" name="login">Login</button>
</form>

<?php
if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT password FROM users WHERE email=?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if($row = mysqli_fetch_assoc($res)){
        if(password_verify($password, $row['password'])){
            $_SESSION['email'] = $email;
            header("Location: shop.php");
            exit;
        } else {
            echo "<script>alert('Invalid credentials');</script>";
        }
    } else {
        echo "<script>alert('Invalid credentials');</script>";
    }
}
?>

</body></html>

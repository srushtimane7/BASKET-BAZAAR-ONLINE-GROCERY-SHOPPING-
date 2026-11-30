<?php include 'header.php'; include 'db.php'; ?>
<link rel="stylesheet" href="styles.css">
<h2 class="center">Register</h2>
<form method="post" style="max-width:500px;margin:auto;">
    <input name="name" placeholder="Full name" required><br><br>
    <input name="email" type="email" placeholder="Email" required><br><br>
    <input name="password" type="password" placeholder="Password" required><br><br>
    <input name="address" placeholder="Address" required><br><br>
    <input name="phone" placeholder="Phone" required><br><br>
    <button class="btn-main" name="reg">Create Account</button>
</form>

<?php
if(isset($_POST['reg'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $addr = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $q = "INSERT INTO users(name,email,password,address,phone) VALUES('$name','$email','$pass','$addr','$phone')";
    if(mysqli_query($conn, $q)){
        echo "<script>alert('Registered');window.location='login.php';</script>";
    } else {
        echo "<script>alert('Error: ".mysqli_error($conn)."');</script>";
    }
}
?>

</body></html>

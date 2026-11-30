<?php
include 'header.php';
include 'db.php';

if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['email'];

$res = mysqli_query($conn, "
    SELECT c.pack_type, c.quantity, c.line_total, p.name
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_email='$user'
");

$subtotal = 0;
?>

<h2 class="center">Your Bill</h2>

<table class="bill-table">
<tr>
    <th>Product</th>
    <th>Pack</th>
    <th>Qty</th>
    <th>Amount (₹)</th>
</tr>

<?php
while($r = mysqli_fetch_assoc($res)){
    $subtotal += $r['line_total'];
    echo "
    <tr>
        <td>{$r['name']}</td>
        <td>{$r['pack_type']}</td>
        <td>{$r['quantity']}</td>
        <td>{$r['line_total']}</td>
    </tr>";
}

$gst = round($subtotal * 0.05, 2);
$total = $subtotal + $gst;
?>

<tr>
    <td colspan="3"><b>Subtotal</b></td>
    <td>₹<?= $subtotal ?></td>
</tr>
<tr>
    <td colspan="3"><b>GST (5%)</b></td>
    <td>₹<?= $gst ?></td>
</tr>
<tr>
    <td colspan="3"><b>Total Payable</b></td>
    <td><b>₹<?= $total ?></b></td>
</tr>
</table>

<div class="center" style="margin-top:20px;">
    <form action="place_order.php" method="post">
        <input type="hidden" name="amount" value="<?= $total ?>">
        <button class="btn-main">Place Order</button>
    </form>
</div>

<style>
.bill-table{
    width:80%;
    margin:20px auto;
    border-collapse: collapse;
}
.bill-table th, .bill-table td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}
.bill-table th{
    background:#2a7a2a;
    color:white;
}
.center{text-align:center;}
.btn-main{
    padding:10px 20px;
    background:#2a7a2a;
    color:white;
    border:none;
    border-radius:6px;
    font-size:16px;
}
</style>

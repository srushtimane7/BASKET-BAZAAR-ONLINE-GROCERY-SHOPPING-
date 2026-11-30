<?php
include 'header.php';
include 'db.php';

// Read category safely
$category = isset($_GET['cat']) ? trim($_GET['cat']) : null;

// If no category provided, show a friendly message and stop
if (!$category) {
    echo "<h2 class='center'>No category selected.</h2>";
    echo "</div></body></html>";
    exit;
}

// Prepare & fetch products for this category
$stmt = $conn->prepare("SELECT id, name, image, price_1pack, price_2pack FROM products WHERE category = ?");
$stmt->bind_param("s", $category);
$stmt->execute();
$res = $stmt->get_result();
?>
<!-- HTML starts here -->
<h2 class="center category-title"><?php echo htmlspecialchars($category); ?></h2>

<?php if (isset($_GET['added']) && $_GET['added'] == 1): ?>
    <p class="success-msg">✅ Product added to cart!</p>
<?php endif; ?>

<div class="product-grid">
    <?php if ($res->num_rows == 0): ?>
        <p class="center small">No products available in this category.</p>
    <?php else: ?>
        <?php while ($p = $res->fetch_assoc()): ?>
            <div class="product-card">
                <img src="images/<?php echo htmlspecialchars($p['image'], ENT_QUOTES); ?>"
                     alt="<?php echo htmlspecialchars($p['name'], ENT_QUOTES); ?>">

                <h3><?php echo htmlspecialchars($p['name']); ?></h3>

                <p class="price">₹<?php echo number_format($p['price_1pack'], 2); ?> (1 Pack)
                    | ₹<?php echo number_format($p['price_2pack'], 2); ?> (2 Pack)</p>

                <form method="post" action="add_to_cart.php" class="add-cart-form">
                    <input type="hidden" name="product_id" value="<?php echo (int)$p['id']; ?>">
                    <!-- include category so add_to_cart can redirect back correctly -->
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($category, ENT_QUOTES); ?>">

                    <select name="pack" aria-label="Pack">
                        <option value="1">1 Pack</option>
                        <option value="2">2 Pack</option>
                    </select>

                    <input type="number" name="quantity" value="1" min="1" aria-label="Quantity">

                    <button type="submit">Add</button>
                </form>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<style>
/* success message */
.success-msg {
    text-align: center;
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
    padding: 10px 15px;
    border-radius: 6px;
    margin: 12px auto;
    font-weight: 600;
    width: fit-content;
}

/* category title */
.category-title {
    margin-top: 30px;
    font-size: 26px;
    color: #2a7a2a;
}

/* grid */
.product-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    justify-content: center;
    margin: 20px 0 40px;
}

/* card */
.product-card {
    width: 220px;
    background: #fff;
    border-radius: 10px;
    padding: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: transform .16s, box-shadow .16s;
}

.product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

/* image */
.product-card img {
    width: 180px;
    height: 140px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 8px;
}

/* name & price */
.product-card h3 {
    margin: 6px 0;
    font-size: 16px;
    color: #333;
}
.price { color: #27ae60; margin-bottom: 8px; font-weight:600; }

/* form */
.add-cart-form {
    display: flex;
    flex-direction: column;
    gap: 6px;
    width: 100%;
    align-items: center;
}

.add-cart-form select,
.add-cart-form input[type=number] {
    padding: 6px;
    width: 88%;
    border-radius: 6px;
    border: 1px solid #d0d0d0;
    font-size: 14px;
}

/* button compact */
.add-cart-form button {
    width: 90%;
    padding: 7px 0;
    background: #2a7a2a;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
}
.add-cart-form button:hover { background:#1e5c1e; }

/* small text */
.small { color:#666; font-size:14px; text-align:center; }

/* responsive */
@media (max-width:600px) {
    .product-card { width:90%; }
    .product-card img { width:100%; height:auto; }
}
</style>

</div>
</body>
</html>

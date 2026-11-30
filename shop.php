<?php include 'header.php'; include 'db.php'; ?>

<h2 class="center">Shop by Category</h2>
<link rel="stylesheet" href="styles.css">

<!-- SEARCH BOX -->
<form method="get" action="shop.php" class="center" style="margin-bottom:25px;">
    <input type="text" name="search" placeholder="Search products..." 
           style="padding:10px; width:320px; border-radius:6px; border:1px solid #ccc;">
    <button class="btn-main" style="padding:10px 20px;">Search</button>
</form>

<?php
// IF SEARCH RESULTS
if(isset($_GET['search']) && $_GET['search'] !== ""){
    
    $term = "%" . $_GET['search'] . "%";

    $stmt = mysqli_prepare($conn, 
        "SELECT id, name, image, price_1pack, price_2pack 
         FROM products 
         WHERE name LIKE ?");
    mysqli_stmt_bind_param($stmt, "s", $term);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    echo "<h3 class='center'>Search Results</h3>";
    echo "<div class='products'>";

    if(mysqli_num_rows($res) == 0){
        echo "<p class='center small'>No products found.</p>";
    }

    while($p = mysqli_fetch_assoc($res)){

        echo "<div class='product-card'>
                <img src='images/{$p['image']}' alt='".htmlspecialchars($p['name'])."'>
                <h4>".htmlspecialchars($p['name'])."</h4>
                <p class='small'>₹{$p['price_1pack']} (1) | ₹{$p['price_2pack']} (2)</p>

                <form method='post' action='add_to_cart.php'>
                    <input type='hidden' name='product_id' value='{$p['id']}'>
                    
                    <select name='pack'>
                        <option value='1'>1 Pack</option>
                        <option value='2'>2 Pack</option>
                    </select>

                    <input type='number' name='quantity' value='1' min='1' 
                           style='width:60px; margin-left:6px;'>

                    <button class='btn-main' type='submit'>Add</button>
                </form>
            </div>";
    }

    echo "</div></body></html>";
    exit;
}
?>

<!-- IF NOT SEARCH → SHOW CATEGORIES -->
<div class="categories">
  <?php
  $cats = [
    ['name'=>'Beverages','img'=>'beverages.jpg'],
    ['name'=>'Dairy & Essentials','img'=>'dairy_essentials.jpg'],
    ['name'=>'Extras','img'=>'extras.jpg'],
    ['name'=>'Grains & Staples','img'=>'grains_staples.jpg'],
    ['name'=>'Sugar, Salt & Spices','img'=>'sugar_salt_spices.jpg'],
    ['name'=>'Vegetables & Fruits','img'=>'vegetables_fruits.jpg']
  ];

  foreach($cats as $c){
    $url = 'category.php?cat=' . urlencode($c['name']);
    echo "<div class='cat-card'>
            <a href='$url'><img src='images/{$c['img']}'></a>
            <h3><a href='$url'>".htmlspecialchars($c['name'])."</a></h3>
          </div>";
  }
  ?>
</div>

</div></body></html>

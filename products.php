<?php
session_start();
require 'includes/config.php';
require 'includes/functions.php';
$products = get_all_products($conn);
include 'includes/header.php';
?>
<div class="container">
  <h2>Products</h2>
  <?php foreach($products as $p): ?>
    <div class="product">
      <h3><?=esc($p['title'])?></h3>
      <p>Company: <?=esc($p['company'])?></p>
      <p>₹<?=number_format($p['price'],2)?></p>
      <form method="post" action="cart.php">
        <input type="hidden" name="product_id" value="<?=$p['id']?>">
        <input type="number" name="qty" value="1" min="1" max="<?=$p['stock']?>">
        <button name="add_to_cart" type="submit">Add to Cart</button>
      </form>
    </div>
  <?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>

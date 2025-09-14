<?php
session_start();
require 'includes/config.php';
require 'includes/functions.php';
$products = get_all_products($conn);
include 'includes/header.php';
?>
<div class="container">
  <h1>Welcome to WSMS</h1>
  <p>Order drinking water bottles online.</p>
  <h2>Available Bottles</h2>
  <div class="products">
  <?php foreach($products as $p): ?>
    <div class="product">
      <h3><?=htmlspecialchars($p['title'])?></h3>
      <p>Company: <?=htmlspecialchars($p['company'])?></p>
      <p>Price: ₹<?=number_format($p['price'],2)?></p>
      <p>Stock: <?=intval($p['stock'])?></p>
      <form method="post" action="cart.php">
        <input type="hidden" name="product_id" value="<?=$p['id']?>">
        <input type="number" name="qty" value="1" min="1" max="<?=$p['stock']?>">
        <button type="submit" name="add_to_cart">Add to Cart</button>
      </form>
    </div>
  <?php endforeach; ?>
  </div>
</div>
<?php include 'includes/footer.php'; ?>

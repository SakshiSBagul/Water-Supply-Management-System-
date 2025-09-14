<?php
session_start();
require 'includes/config.php';
require 'includes/functions.php';

if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['add_to_cart'])){
    $pid = intval($_POST['product_id']);
    $qty = max(1,intval($_POST['qty'] ?? 1));
    if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if(isset($_SESSION['cart'][$pid])) $_SESSION['cart'][$pid] += $qty;
    else $_SESSION['cart'][$pid] = $qty;
    header('Location: cart.php'); exit;
}
if(isset($_GET['action']) && $_GET['action']=='clear'){
    unset($_SESSION['cart']);
    header('Location: cart.php'); exit;
}

include 'includes/header.php';
?>
<div class="container">
<h2>Your Cart</h2>
<?php
$cart = $_SESSION['cart'] ?? [];
if(empty($cart)){ echo '<p>Cart is empty</p>'; }
else {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $res = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    $total=0;
    echo '<table border=1 cellpadding=5><tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>';
    while($p = $res->fetch_assoc()){
        $q = $cart[$p['id']];
        $sub = $q * $p['price'];
        $total += $sub;
        echo '<tr><td>'.esc($p['title']).'</td><td>'.$q.'</td><td>₹'.number_format($p['price'],2).'</td><td>₹'.number_format($sub,2).'</td></tr>';
    }
    echo '</table>';
    echo '<p>Total: ₹'.number_format($total,2).'</p>';
    echo '<a href="checkout.php">Proceed to Checkout</a> | <a href="cart.php?action=clear">Clear Cart</a>';
}
?>
</div>
<?php include 'includes/footer.php'; ?>

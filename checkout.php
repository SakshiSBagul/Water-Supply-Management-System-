<?php
session_start();
require 'includes/config.php';
require 'includes/functions.php';
require_login();
$cart = $_SESSION['cart'] ?? [];
if(empty($cart)){ header('Location: cart.php'); exit; }

if($_SERVER['REQUEST_METHOD']=='POST'){
    $address = $_POST['address'] ?? '';
    // calculate total
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $res = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    $total = 0;
    $items = [];
    while($p = $res->fetch_assoc()){
        $q = $cart[$p['id']];
        $sub = $q * $p['price'];
        $total += $sub;
        $items[] = $p + ['qty'=>$q];
    }
    $stmt = $conn->prepare("INSERT INTO orders (user_id,total,address) VALUES (?,?,?)");
    $uid = $_SESSION['user']['id'];
    $stmt->bind_param('ids',$uid,$total,$address);
    if($stmt->execute()){
        $order_id = $conn->insert_id;
        $stmt2 = $conn->prepare("INSERT INTO order_items (order_id,product_id,qty,price) VALUES (?,?,?,?)");
        foreach($items as $it){
            $stmt2->bind_param('iiid',$order_id,$it['id'],$it['qty'],$it['price']);
            $stmt2->execute();
        }
        unset($_SESSION['cart']);
        header('Location: myorders.php'); exit;
    } else $err='Error creating order';
}

include 'includes/header.php';
?>
<div class="container">
<h2>Checkout</h2>
<?php if(!empty($err)) echo '<p style="color:red">'.esc($err).'</p>'; ?>
<form method="post">
  <label>Delivery Address</label><br>
  <textarea name="address" required></textarea><br><br>
  <button type="submit">Place Order</button>
</form>
</div>
<?php include 'includes/footer.php'; ?>

<?php
session_start();
require 'includes/config.php';
require 'includes/functions.php';
require_login();
$id = intval($_GET['id'] ?? 0);
$uid = $_SESSION['user']['id'];
$stmt = $conn->prepare("SELECT * FROM orders WHERE id=? AND user_id=?");
$stmt->bind_param('ii',$id,$uid);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if(!$order){ die('Order not found'); }
$items = $conn->query("SELECT oi.*, p.title FROM order_items oi LEFT JOIN products p ON p.id=oi.product_id WHERE oi.order_id=$id");
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Invoice #<?=$order['id']?></title></head><body>
<h2>Invoice #<?=$order['id']?></h2>
<p>Placed: <?=$order['created_at']?></p>
<p>Delivery Address: <?=esc($order['address'])?></p>
<table border=1 cellpadding=5><tr><th>Item</th><th>Qty</th><th>Price</th></tr>
<?php while($it = $items->fetch_assoc()): ?>
<tr><td><?=esc($it['title'])?></td><td><?=$it['qty']?></td><td>₹<?=number_format($it['price'],2)?></td></tr>
<?php endwhile; ?>
</table>
<p>Total: ₹<?=number_format($order['total'],2)?></p>
<p><button onclick="window.print()">Print</button></p>
</body></html>

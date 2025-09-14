<?php
session_start();
require 'includes/config.php';
require 'includes/functions.php';
require_login();
$uid = $_SESSION['user']['id'];
$res = $conn->query("SELECT * FROM orders WHERE user_id=$uid ORDER BY created_at DESC");
include 'includes/header.php';
?>
<div class="container">
<h2>My Orders</h2>
<table border=1 cellpadding=5>
<tr><th>Order#</th><th>Total</th><th>Status</th><th>Placed</th><th>Action</th></tr>
<?php while($o = $res->fetch_assoc()): ?>
<tr>
  <td><?= $o['id'] ?></td>
  <td>₹<?= number_format($o['total'],2) ?></td>
  <td><?= esc($o['status']) ?></td>
  <td><?= $o['created_at'] ?></td>
  <td><a href="invoice.php?id=<?=$o['id']?>" target="_blank">Invoice</a></td>
</tr>
<?php endwhile; ?>
</table>
</div>
<?php include 'includes/footer.php'; ?>

<?php
session_start();
require '../includes/config.php';
if(empty($_SESSION['user']) || $_SESSION['user']['role']!='admin'){
    header('Location: login.php'); exit;
}
// simple dashboard counts
$c1 = $conn->query('SELECT COUNT(*) as c FROM orders')->fetch_assoc()['c'];
$c2 = $conn->query("SELECT COUNT(*) as c FROM orders WHERE status='new'")->fetch_assoc()['c'];
$c3 = $conn->query('SELECT COUNT(*) as c FROM users')->fetch_assoc()['c'];
include '../includes/header.php';
?>
<div class="container">
<h2>Admin Dashboard</h2>
<ul>
  <li>Total Orders: <?=$c1?></li>
  <li>New Orders: <?=$c2?></li>
  <li>Registered Users: <?=$c3?></li>
</ul>
<p><a href="products.php">Manage Products</a> | <a href="companies.php">Manage Companies</a> | <a href="orders.php">Orders</a> | <a href="users.php">Users</a></p>
</div>
<?php include '../includes/footer.php'; ?>

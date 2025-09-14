<?php
session_start();
require '../includes/config.php';
if(empty($_SESSION['user']) || $_SESSION['user']['role']!='admin'){ header('Location: login.php'); exit; }
if(isset($_GET['id']) && isset($_GET['status'])){
    $id = intval($_GET['id']); $st = $_GET['status'];
    $stmt = $conn->prepare('UPDATE orders SET status=? WHERE id=?'); $stmt->bind_param('si',$st,$id); $stmt->execute();
    header('Location: orders.php'); exit;
}
$orders = $conn->query('SELECT o.*, u.name as user_name FROM orders o LEFT JOIN users u ON u.id=o.user_id ORDER BY o.created_at DESC');
include '../includes/header.php';
?>
<div class="container">
<h2>Orders</h2>
<table border=1 cellpadding=5><tr><th>ID</th><th>User</th><th>Total</th><th>Status</th><th>Action</th></tr>
<?php while($o=$orders->fetch_assoc()): ?>
<tr><td><?=$o['id']?></td><td><?=htmlspecialchars($o['user_name'])?></td><td><?=$o['total']?></td><td><?=htmlspecialchars($o['status'])?></td>
<td><a href="orders.php?id=<?=$o['id']?>&status=accepted">Accept</a> | <a href="orders.php?id=<?=$o['id']?>&status=delivered">Deliver</a> | <a href="orders.php?id=<?=$o['id']?>&status=cancelled">Cancel</a></td></tr>
<?php endwhile; ?>
</table>
</div>
<?php include '../includes/footer.php'; ?>

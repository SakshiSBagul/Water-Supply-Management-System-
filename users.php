<?php
session_start();
require '../includes/config.php';
if(empty($_SESSION['user']) || $_SESSION['user']['role']!='admin'){ header('Location: login.php'); exit; }
$users = $conn->query('SELECT * FROM users ORDER BY created_at DESC');
include '../includes/header.php';
?>
<div class="container">
<h2>Registered Users</h2>
<table border=1 cellpadding=5><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr>
<?php while($u=$users->fetch_assoc()): ?>
<tr><td><?=$u['id']?></td><td><?=htmlspecialchars($u['name'])?></td><td><?=htmlspecialchars($u['email'])?></td><td><?=htmlspecialchars($u['role'])?></td><td><?=$u['created_at']?></td></tr>
<?php endwhile; ?>
</table>
</div>
<?php include '../includes/footer.php'; ?>

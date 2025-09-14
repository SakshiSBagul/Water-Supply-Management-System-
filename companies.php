<?php
session_start();
require '../includes/config.php';
if(empty($_SESSION['user']) || $_SESSION['user']['role']!='admin'){ header('Location: login.php'); exit; }
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['add'])){
    $name = $_POST['name']; $phone = $_POST['phone']; $addr = $_POST['address'] ?? '';
    $stmt = $conn->prepare("INSERT INTO companies (name,address,phone) VALUES (?,?,?)");
    $stmt->bind_param('sss',$name,$addr,$phone);
    $stmt->execute();
    header('Location: companies.php'); exit;
}
$companies = $conn->query('SELECT * FROM companies');
include '../includes/header.php';
?>
<div class="container">
<h2>Manage Companies</h2>
<form method="post">
<label>Name</label><input name="name"><br>
<label>Phone</label><input name="phone"><br>
<label>Address</label><textarea name="address"></textarea><br>
<button name="add" type="submit">Add Company</button>
</form>
<h3>Existing</h3>
<table border=1 cellpadding=5>
<?php while($c=$companies->fetch_assoc()): ?>
<tr><td><?=$c['id']?></td><td><?=htmlspecialchars($c['name'])?></td><td><?=htmlspecialchars($c['phone'])?></td><td><?=htmlspecialchars($c['address'])?></td></tr>
<?php endwhile; ?>
</table>
</div>
<?php include '../includes/footer.php'; ?>

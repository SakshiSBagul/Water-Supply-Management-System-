<?php
session_start();
require '../includes/config.php';
if(empty($_SESSION['user']) || $_SESSION['user']['role']!='admin') { header('Location: login.php'); exit; }
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['add'])){
    $title=$_POST['title']; $price=$_POST['price']; $stock=$_POST['stock']; $company_id = $_POST['company_id'] ?: null;
    $stmt = $conn->prepare("INSERT INTO products (company_id,title,description,price,stock) VALUES (?,?,?,?,?)");
    $desc = $_POST['description'] ?? '';
    $stmt->bind_param('issdi',$company_id,$title,$desc,$price,$stock);
    $stmt->execute();
    header('Location: products.php'); exit;
}
$prods = $conn->query('SELECT p.*, c.name as company FROM products p LEFT JOIN companies c ON p.company_id=c.id');
$companies = $conn->query('SELECT * FROM companies');
include '../includes/header.php';
?>
<div class="container">
<h2>Manage Products</h2>
<form method="post">
<label>Title</label><input name="title"><br>
<label>Company</label><select name="company_id"><option value="">--none--</option><?php while($c=$companies->fetch_assoc()) echo '<option value='.$c['id'].'>'.htmlspecialchars($c['name']).'</option>'; ?></select><br>
<label>Price</label><input name="price"><br>
<label>Stock</label><input name="stock"><br>
<label>Description</label><textarea name="description"></textarea><br>
<button name="add" type="submit">Add Product</button>
</form>
<h3>Existing</h3>
<table border=1 cellpadding=5><tr><th>ID</th><th>Title</th><th>Company</th><th>Price</th><th>Stock</th></tr>
<?php while($p=$prods->fetch_assoc()): ?>
<tr><td><?=$p['id']?></td><td><?=htmlspecialchars($p['title'])?></td><td><?=htmlspecialchars($p['company'])?></td><td><?=$p['price']?></td><td><?=$p['stock']?></td></tr>
<?php endwhile; ?>
</table>
</div>
<?php include '../includes/footer.php'; ?>

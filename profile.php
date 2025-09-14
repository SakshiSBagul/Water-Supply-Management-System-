<?php
session_start();
require 'includes/config.php';
require 'includes/functions.php';
require_login();
$uid = $_SESSION['user']['id'];
if($_SERVER['REQUEST_METHOD']=='POST'){
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $stmt = $conn->prepare("UPDATE users SET name=?, phone=?, address=? WHERE id=?");
    $stmt->bind_param('sssi',$name,$phone,$address,$uid);
    $stmt->execute();
    $_SESSION['user']['name'] = $name;
    $msg='Profile updated';
}
$res = $conn->query("SELECT * FROM users WHERE id=$uid");
$user = $res->fetch_assoc();
include 'includes/header.php';
?>
<div class="container">
<h2>Profile</h2>
<?php if(!empty($msg)) echo '<p style="color:green">'.esc($msg).'</p>'; ?>
<form method="post">
<label>Name</label><br><input name="name" value="<?=esc($user['name'])?>"><br>
<label>Phone</label><br><input name="phone" value="<?=esc($user['phone'])?>"><br>
<label>Address</label><br><textarea name="address"><?=esc($user['address'])?></textarea><br><br>
<button type="submit">Update</button>
</form>
</div>
<?php include 'includes/footer.php'; ?>

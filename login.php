<?php
session_start();
require 'includes/config.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $email = $_POST['email'] ?? '';
    $pass = $_POST['password'] ?? '';
    if($email && $pass){
        $stmt = $conn->prepare("SELECT id,name,email,password,role FROM users WHERE email=?");
        $stmt->bind_param('s',$email);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        if($res && password_verify($pass, $res['password'])){
            $_SESSION['user'] = ['id'=>$res['id'],'name'=>$res['name'],'email'=>$res['email'],'role'=>$res['role']];
            header('Location: index.php'); exit;
        } else $err='Invalid credentials';
    } else $err='Provide email and password';
}
include 'includes/header.php';
?>
<div class="container">
<h2>Login</h2>
<?php if(!empty($err)) echo '<p style="color:red">'.htmlspecialchars($err).'</p>'; ?>
<form method="post">
  <label>Email</label><br><input name="email"><br>
  <label>Password</label><br><input type="password" name="password"><br><br>
  <button type="submit">Login</button>
</form>
</div>
<?php include 'includes/footer.php'; ?>

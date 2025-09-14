<?php
session_start();
require 'includes/config.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $pass = $_POST['password'] ?? '';
    if($name && $email && $pass){
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name,email,password) VALUES (?, ?, ?)");
        $stmt->bind_param('sss',$name,$email,$hash);
        if($stmt->execute()){
            $_SESSION['user'] = ['id'=>$conn->insert_id,'name'=>$name,'email'=>$email];
            header('Location: index.php'); exit;
        } else {
            $err = 'Error: '.$conn->error;
        }
    } else $err='Fill all fields';
}
include 'includes/header.php';
?>
<div class="container">
<h2>Register</h2>
<?php if(!empty($err)) echo '<p style="color:red">'.htmlspecialchars($err).'</p>'; ?>
<form method="post">
  <label>Name</label><br><input name="name"><br>
  <label>Email</label><br><input name="email"><br>
  <label>Password</label><br><input type="password" name="password"><br><br>
  <button type="submit">Register</button>
</form>
</div>
<?php include 'includes/footer.php'; ?>

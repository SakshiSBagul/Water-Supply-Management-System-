<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>WSMS</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<header>
  <div class="nav">
    <a href="index.php">Home</a> |
    <a href="products.php">Products</a> |
    <a href="cart.php">Cart</a> |
    <?php if(!empty($_SESSION['user'])): ?>
      <a href="myorders.php">My Orders</a> |
      <a href="profile.php">Profile</a> |
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a> |
      <a href="register.php">Register</a>
    <?php endif; ?>
    | <a href="admin/">Admin</a>
  </div>
</header>

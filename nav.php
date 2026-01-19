<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$loggedIn = isset($_SESSION['id']);
?>

<nav>
  <ul>
    <li><a href="index.php?page=home">Home</a></li>
    <?php if (!$loggedIn): ?>
      <li><a href="login.php">Login</a></li>
      <li><a href="registration.php">Register</a></li>
      <li><a href="shop.php">Products</a></li>
    <?php else: ?>
      <li><a href="shop.php">Products</a></li>
      <li><a href="cart.php">Cart</a></li>
      <li><a href="logout.php" class="nav-right">Logout</a></li>
    <?php endif; ?>
    <li><a href="admin.php">Admin</a></li>
  </ul>
</nav>
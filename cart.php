<?php
require_once 'database.php';
session_start();

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

$db = new Database();
$total = 0;


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_from_cart'])) {
  
  $productId = $_POST['item_id'];
  
  if (isset($_SESSION['cart'][$productId])) {
    
    unset($_SESSION['cart'][$productId]);
  }
  header('Location: cart.php');
  exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy'])) {
  $_SESSION['cart'] = [];
  header('Location: cart.php');
  exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>My Cart</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <?php include_once 'nav.php'; ?>

  <h2 class="cart-title">My Cart</h2>

  <?php if (empty($_SESSION['cart'])): ?>
    <p>Your cart is empty.</p>
  <?php else: ?>
    <ul class="cart-list">
      
      <?php foreach ($_SESSION['cart'] as $productId => $quantity): ?>
        <?php
        $product = $db->getProductById($productId);
        $subtotal = $product->getPrice() * $quantity;
        $total += $subtotal;
        ?>
        <li class="cart-item">
          <img src="<?= $product->getImage() ?>" width="150" height="150">
          <p><?= $product->getName() ?> $<?= $product->getPrice() ?> x <?= $quantity ?> = $<?= $subtotal ?></p>

      
          <form method="post" style="display:inline;">
            <input type="hidden" name="item_id" value="<?= $productId ?>">
            <button type="submit" name="remove_from_cart">Remove</button>
          </form>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="cart-summary">
      <strong>Total: $<?= $total ?></strong>
      <form action="" method="post">
        <button type="submit" name="buy">Buy</button>
      </form>
    </div>

  <?php endif; ?>

</body>

</html>
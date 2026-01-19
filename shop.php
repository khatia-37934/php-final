<?php
require_once 'database.php';
session_start();

//id anu user id
if (!isset($_SESSION['id'])) {
  header('Location: login.php');
  exit();
}

$db = new Database();
$products = $db->getProducts();

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

// add to cart form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
  $productId = $_POST['product_id'];
  $userId = $_SESSION['id'];

  // add to cart in session
  if (isset($_SESSION['cart'][$productId])) {
    $_SESSION['cart'][$productId] += 1;
  } else {
    $_SESSION['cart'][$productId] = 1;
  }

  header('Location: shop.php');
  exit();
}

// tu metia 0ze daitvalos masivi tuara arc araferi
$item_count = array_sum($_SESSION['cart']) > 0 ? array_sum($_SESSION['cart']) : '';

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Document</title>
</head>

<body>
  <div>
    <?php include_once 'nav.php' ?>

  </div>


  <!-- product list -->
  <div class="product-list">
    <?php foreach ($products as $product) : ?>
      <div class="product-item">
        <img src="<?= $product->getImage() ?>" alt="<?= $product->getName() ?>" width="150" height="150">
        <h3><?= $product->getName() ?></h3>
        <p>Price: $<?= $product->getPrice() ?></p>
        <form action="" method="POST">
          <input type="hidden" name="product_id" value="<?= $product->getProductId() ?>">
          <button type="submit">Add to Cart</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>

</body>

</html>
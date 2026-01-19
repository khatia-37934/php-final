<?php
/*require_once 'database.php';
session_start();

// if logged in
if (!isset($_SESSION['id'])) {
  header('Location: login.php');
  exit();
} else {
  // if khatia if not redirect
  $admin = $_SESSION['name'] === 'khatia';
  if (!$admin) {
    header('Location: index.php');
    exit();
  }
}*/

require_once 'database.php';
session_start();

if (!isset($_SESSION['id'])) {
  header("Location: index.php?msg=login");
  exit();
}

if (strtolower(trim($_SESSION['name'])) !== 'khatia') {
  header("Location: index.php?msg=notadmin");
  exit();
}


$db = new Database();

$products = $db->getProducts();

// handle edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
  $productId = $_POST['product_id'];
  $image = $_POST['image'];
  $name = $_POST['name'];
  $price = $_POST['price'];

  $db->editProduct($productId, $image, $name, $price);

  // refresh the page to see changes
  header('Location: admin.php');
  exit();
}

// handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
  $productId = $_POST['product_id'];

  $db->deleteProduct($productId);

  // refresh the page to see changes
  header('Location: admin.php');
  exit();
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Document</title>
</head>

<style>
  form {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
</style>

<body>
  <div>
    <?php include_once 'nav.php' ?>
    <a style="padding: 0.5rem; background: black;" href="admin_add_product.php">Add New Product</a>
  </div>

  <div class="product-list">
    <?php foreach ($products as $product) : ?>
      <div class="product-item">
        <img src="<?= $product->getImage() ?>" alt="<?= $product->getName() ?>" width="150" height="150">
        <form action="" method="POST">
          <input type="hidden" name="product_id" value="<?= $product->getProductId() ?>">

          <label for="image">Image:</label>
          <input name="image" value="<?= $product->getImage() ?>" />

          <label for="name">Name:</label>
          <input name="name" value="<?= $product->getName() ?>" />

          <label for="price">Price:</label>
          <input type="number" name="price" value="<?= $product->getPrice() ?>" />

          <button type="submit" name="edit">Update</button>
          <button type="submit" name="delete" style="background: tomato !important;">Delete</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>

</body>

</html>
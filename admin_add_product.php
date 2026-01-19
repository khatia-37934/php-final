<?php
require_once 'database.php';
require_once 'product.php';
session_start();

// if logged in
if (!isset($_SESSION['id'])) {
  header('Location: login.php');
  exit();
} else {
  // if khatia if not redirect
  $admin = $_SESSION['username'] === 'khatia';
  if (!$admin) {
    header('Location: index.php');
    exit();
  }
}

$db = new Database();

// handle add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {

  // igebs monacemebs $_POST[] masividan
  // qvevita formidan chaiyara es ragaceebi im $_POST[] masivshi 
  // radgan inputs " name="price" "-ebi aweria an "name="image" "
  $image = $_POST['image'];
  $name = $_POST['name'];
  $price = $_POST['price'];
  $product = new Product(null, $name, $price, $image);
  $db->addProduct($product);

  // refresh to admin page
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
    <a style="padding: 0.5rem; background: black;" href="admin.php">Edit Products</a>
  </div>

  <form action="" method="POST">

    <label for="image">Image URL:</label>
    <input name="image" value="" />

    <label for="name">Name:</label>
    <input name="name" value="" />

    <label for="price">Price:</label>
    <input name="price" value="" type="number" />

    <button type="submit" name="add">Add</button>
  </form>

</body>

</html>
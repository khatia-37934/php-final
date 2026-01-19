<?php
require_once 'database.php';
session_start();

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

$db = new Database();
$total = 0;

// qvemot Delete form-shi ro ar eweros name="remove_from_cart" es $_POST["remove_from_cart"] carieli iqneboda,
// arc iarsebebda da ver washlidi cartidan items
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_from_cart'])) {
  // aq vigebt im ID-s romelic sachiroa ro produkti waishalos
  $productId = $_POST['item_id'];
  //es amowmebs vafhse arsebobs tuara eg produqti mag ID-it cartshi
  // $_SESSION['cart'] = [
  //   productId => quantity,
  //   ...
  // ]
  // anu
  // $_SESSION['cart'] = [
  //   1 => 2, // product with ID 1, quantity 2
  //   3 => 1, // product with ID 3, quantity 1
  // ]
  if (isset($_SESSION['cart'][$productId])) {
    // produqti waishalos cartidan
    unset($_SESSION['cart'][$productId]);
  }
  header('Location: cart.php');
  exit();
}

// handle purchase
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy'])) {
  // just clearing cart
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
      <!-- cart-shi yria obieqtebi romelic asea: 
          $_SESSION['cart'] = [
            productId => quantity,
            ...
          ]
          
          anu

          $_SESSION['cart'] = [
            1 => 2, // product with ID 1, quantity 2
            3 => 1, // product with ID 3, quantity 1
          ]

          es kide LOOP-avs magaze

      -->
      <?php foreach ($_SESSION['cart'] as $productId => $quantity): ?>
        <?php
        // bazidan moaqvs produqtis obieqti. product.php roa mag 
        $product = $db->getProductById($productId);

        // subtotal anu produqtis fasi x raodenoba 
        $subtotal = $product->getPrice() * $quantity;
        // total anu mtialad yvela produqti rac yria cart shi magati ertad fasis jami
        $total += $subtotal;
        ?>
        <li class="cart-item">
          <!-- amas gamoaqvs surati   -->
          <img src="<?= $product->getImage() ?>" width="150" height="150">

          <!-- amas gamoaqvs produqtis saxeli -->
          <p><?= $product->getName() ?> $<?= $product->getPrice() ?> x <?= $quantity ?> = $<?= $subtotal ?></p>

          <!-- forma romelic shlis kartidan products "name" ebi sachiroa ro $_POST[]-shi chavardes formas ro gavushvebt 'zevit askrole' -->
          <form method="post" style="display:inline;">
            <!-- hidden imitomaa ro araa sachiro userma dainaxos produqtis ID, 
             mara sachiroa ID imistvis rom $_SESSION['cart']-shi chayrili produqti romelsac eg ID aq amovshalot  -->
            <input type="hidden" name="item_id" value="<?= $productId ?>">
            <button type="submit" name="remove_from_cart">Remove</button>
          </form>
        </li>
      <?php endforeach; ?>
    </ul>
    <!-- gamoqvs fasis jami -->
    <div class="cart-summary">
      <strong>Total: $<?= $total ?></strong>
      <form action="" method="post">
        <button type="submit" name="buy">Buy</button>
      </form>
    </div>

    <!-- kide erti forma romelsac name="buy" aqvs 'askrole zevit' da naxav $_POST["buy"], eg name="buy" ro ar eweros is $_POST["buy"] carieli iqneboda, arc iarsebebda -->

  <?php endif; ?>

</body>

</html>
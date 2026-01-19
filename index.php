<?php
if (isset($_GET['msg'])) {
  if ($_GET['msg'] === 'notadmin') {
    echo '<div class="alert alert-error">❌ You are not admin!</div>';
  }

  if ($_GET['msg'] === 'login') {
    echo '<div class="alert alert-error">🔐 Please login to access admin page.</div>';
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <?php include_once 'nav.php' ?>

  <h1>Welcome</h1>

</body>

</html>
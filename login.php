<?php
session_start();
include_once 'database.php';
if (isset($_POST['submit'])) {
  $db = new Database();
  $user = $db->loginUser($_POST['username'], $_POST['password']);

  if ($user) {
    $_SESSION['id'] = $user['id'];
    $_SESSION['name'] = $user['name'];
    header("Location: shop.php");
  } else {
    echo "არასწორი მომხმარებელი ან პაროლი!";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log In</title>
  <link rel="stylesheet" href="style.css">

</head>

<body>
  <?php include_once 'nav.php' ?>
  <h2>Log In</h2>
  <form action="login.php" method="POST">
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required><br><br>
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required><br><br>
    <input type="submit" name="submit" value="submit">
  </form>
  <div class="auth-switch"><small>Don't have an account? <a href="registration.php">Sign Up Here! </a></small></div>
</body>

</html>
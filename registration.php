<?php
session_start();
include_once 'database.php';
include_once 'user.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $db = new Database();

  $newUser = new User(
    null,
    $_POST['name'],
    $_POST['lastname'],
    $_POST['tel'],
    $_POST['username'],
    $_POST['password']
  );

  if ($db->registerUser($newUser)) {
    header("Location: login.php");
    exit();
  } else {
    echo "Error during registration!";
  }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <?php include_once 'nav.php' ?>
  <h2>Sign Up</h2>
  <form action="registration.php" method="POST">
    <label for="name">First Name:</label>
    <input type="text" id="name" name="name" required><br>
    <label for="lastname">Last Name:</label>
    <input type="text" id="lastname" name="lastname" required><br>
    <label for="tel">Telephone:</label>
    <input type="text" id="tel" name="tel" required><br>
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required><br>
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required><br>
    <input type="submit" name="submit" value="Register">
  </form>
  <div class="auth-switch"><small>Already have an account? <a href="login.php">Login Here! </a></small></div>
</body>

</html>
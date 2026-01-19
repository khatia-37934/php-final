<?php
require_once 'User.php';
require_once 'Product.php';
class Database
{
  private $conn;
  public function __construct()
  {
    $this->conn = new mysqli("localhost", "root", "", "oop_auth");
    if ($this->conn->connect_error) {
      die("Connection failed: " . $this->conn->connect_error);
    }
  }
  public function loginUser($username, $password)
  {
    $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
      if (password_verify($password, $row['password'])) return $row;
    }
    return false;
  }
  public function registerUser(User $user)
  {
    $stmt = $this->conn->prepare("INSERT INTO users (name, lastname, tel, username, password) VALUES (?, ?, ?, ?, ?)");
    $hashedPassword = password_hash($user->getPassword(), PASSWORD_DEFAULT);

    $name = $user->getName();
    $lastname = $user->getLastName();
    $tel = $user->getTel();
    $username = $user->getUsername();

    $stmt->bind_param("sssss", $name, $lastname, $tel, $username, $hashedPassword);
    return $stmt->execute();
  }

  public function getProducts()
  {
    $stmt = $this->conn->prepare("SELECT * FROM product");
    $stmt->execute();
    $result = $stmt->get_result();
    $products = [];
    while ($row = $result->fetch_assoc()) {
      $products[] = new Product(
        $row['id'],
        $row['name'],
        $row['price'],
        $row['image']
      );
    }
    return $products;
  }

  public function getProductById($id)
  {
    $stmt = $this->conn->prepare("SELECT * FROM product WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
      // qmnis da abrunebs Product-is obieqts
      return new Product(
        $row['id'],
        $row['name'],
        $row['price'],
        $row['image']
      );
    }
    return null;
  }

  public function addProduct(Product $product)
  {
    $stmt = $this->conn->prepare("INSERT INTO product (name, price, image) VALUES (?, ?, ?)");
    $name = $product->getName();
    $price = $product->getPrice();
    $image = $product->getImage();
    $stmt->bind_param("sds", $name, $price, $image);
    return $stmt->execute();
  }

  public function editProduct($productId, $image, $name, $price)
  {
    $stmt = $this->conn->prepare("UPDATE product SET name = ?, price = ?, image = ? WHERE id = ?");
    $stmt->bind_param("sdsi", $name, $price, $image, $productId);
    return $stmt->execute();
  }

  public function deleteProduct($productId)
  {
    $stmt = $this->conn->prepare("DELETE FROM product WHERE id = ?");
    $stmt->bind_param("i", $productId);
    return $stmt->execute();
  }
}

<?php
class User 
{ 
  private ?int $id;
  private string $name;
  private string $lastname;
  private string $tel;
  private string $username;
  private string $password;

  public function __construct(?int $id, string $name, string $lastname, string $tel, ?string $username, ?string $password)
  {
    $this->id = $id;
    $this->name = $name;
    $this->lastname = $lastname;
    $this->tel = $tel;
    $this->username = $username;
    $this->password = $password;
  }
  public function getId()
  {
    return $this->id;
  }

  public function getName()
  {
    return $this->name;
  }
  public function getLastName()
  {
    return $this->lastname;
  }
  public function getTel()
  {
    return $this->tel;
  }
  public function getUsername()
  {
    return $this->username;
  }
  public function getPassword()
  {
    return $this->password;
  }
  public function setName(string $name)
  {
    $this->name = $name;
  }
  public function setLastName(string $lastname)
  {
    $this->lastname = $lastname;
  }
  public function setTel(string $tel)
  {
    $this->tel = $tel;
  }
  public function setUsername(string $username)
  {
    $this->username = $username;
  }
  public function setPassword(string $password)
  {
    $this->password = $password;
  }
}

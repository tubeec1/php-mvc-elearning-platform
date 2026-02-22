<?php 

$dsn = "mysql:host=localhost;dbname=e_learning;charset=utf8";
$user = "root";
$password = "";

try{
  $conn = new PDO($dsn, $user, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
  die("not connected because of ".$e->getMessage());
}

?>
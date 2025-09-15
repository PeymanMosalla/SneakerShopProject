<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // اگر در XAMPP پسورد نداری خالی بذار
$dbname = 'sneaker_shop';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>

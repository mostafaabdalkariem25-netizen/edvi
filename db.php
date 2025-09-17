<?php
try {
  $pdo = new PDO('mysql:host=localhost;dbname=yourdb', 'username', 'password');
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $pdo->exec("SET NAMES utf8mb4");
} catch (PDOException $e) {
  die("خطأ في الاتصال: " . $e->getMessage());
}
?>
<?php
$host: "mysql.users.ecs.westminster.ac.uk";
$dbname = "w1980224_0";   
$user = "w1980224";
$pass = "KA0CRcdOHEHu";

$dsn = "mysql:host:$host;port=3306;dbname=$dbname;charset=utf8mb4";

try {
  $pdo = new PDO($dsn, $user, $pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  die("Database connection failed: " . $e->getMessage());
}

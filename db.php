<?php
$DB_HOST = 'localhost';
$DB_NAME = 'oficina_db';
$DB_USER = 'root';
$DB_PASS = '';

try {
  $pdo = new
PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8", $DB_USER,$DB_PASS);
  $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e){
  die("erro: " . $e->getMessage());
}
?>
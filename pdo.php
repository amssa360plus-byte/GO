<?php
$user = "root";
$password = "root";
$dbname = "GO";
$host = "mysql-db";

$pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
?>
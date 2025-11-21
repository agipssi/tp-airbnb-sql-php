<?php
$host = '127.0.0.1';
$port = '3306';
$dbname = 'airbnb-db';
$username = 'root';
$password = 'root123';

try {
    $dbh = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>
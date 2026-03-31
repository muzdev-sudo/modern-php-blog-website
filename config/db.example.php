<?php
$host = 'localhost';
$dbname= 'cms_db';
$username = 'root'; // Apne MySQL username se replace karein
$password = ''; // Apne MySQL password se replace karein

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

try {
    $pdo = new PDO($dsn,$username,$password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Connection successful
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>

<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'MedOil';

$conn = mysqli_connect($host, $user, $password, $database);
if (!$conn) {
    die('Ошибка подключения к БД (MySQLi): ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8');

// PDO подключение
$dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
try {
    $pdo = new PDO($dsn, $user, $password, $options);
} catch (PDOException $e) {
    die('Ошибка подключения к БД (PDO): ' . $e->getMessage());
}
?>

<?php
require_once 'db.php';
header('Content-Type: application/json');

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$query = "SELECT * FROM products WHERE 1";
$params = [];

if ($search !== '') {
  $query .= " AND name LIKE ?";
  $params[] = "%$search%";
}

if ($category !== '') {
  $query .= " AND category = ?";
  $params[] = $category;
}

$stmt = mysqli_prepare($conn, $query);

if (!empty($params)) {
  $types = str_repeat('s', count($params));
  mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$products = [];
while ($row = mysqli_fetch_assoc($result)) {
  $products[] = $row;
}

echo json_encode($products);

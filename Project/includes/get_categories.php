<?php
require_once 'db.php';
header('Content-Type: application/json');

$result = mysqli_query($conn, "SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category != '' ORDER BY category");
$categories = [];

while ($row = mysqli_fetch_assoc($result)) {
  $categories[] = $row['category'];
}

echo json_encode($categories);

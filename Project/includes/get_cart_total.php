<?php
session_start();
header('Content-Type: application/json');
echo json_encode([
  'total' => array_sum($_SESSION['cart'] ?? [])
]);

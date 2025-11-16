<?php
declare(strict_types=1);
session_start();

// Гарантируем, что НИЧЕГО не выведется до JSON
ob_start();
header('Content-Type: application/json');

// Проверка ID
$id = intval($_POST['product_id'] ?? 0);
if ($id <= 0) {
  echo json_encode(['success' => false, 'error' => 'Неверный ID товара']);
  exit;
}

// Добавление товара
$_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;

// Ответ
echo json_encode([
  'success' => true,
  'cart' => $_SESSION['cart'],
  'total' => array_sum($_SESSION['cart'])
]);
exit;

<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'error' => 'Не авторизован']);
  exit;
}

$user_id = $_SESSION['user_id'];
$current = $_POST['current_password'] ?? '';
$new = $_POST['new_password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

// Проверка
if (empty($current) || empty($new) || empty($confirm)) {
  echo json_encode(['success' => false, 'error' => 'Все поля обязательны']);
  exit;
}

if ($new !== $confirm) {
  echo json_encode(['success' => false, 'error' => 'Пароли не совпадают']);
  exit;
}

$result = mysqli_query($conn, "SELECT password FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($result);

if (!$user || !password_verify($current, $user['password'])) {
  echo json_encode(['success' => false, 'error' => 'Неверный текущий пароль']);
  exit;
}

$new_hash = password_hash($new, PASSWORD_DEFAULT);
mysqli_query($conn, "UPDATE users SET password = '$new_hash' WHERE id = $user_id");

echo json_encode(['success' => true]);

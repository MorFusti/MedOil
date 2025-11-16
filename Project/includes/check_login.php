<?php
header('Content-Type: application/json');
require_once 'db.php';

$login = trim($_GET['login'] ?? '');
$email = trim($_GET['email'] ?? '');

if ($login) {
  if (strlen($login) < 3) {
    echo json_encode(['available' => false, 'error' => 'Логин слишком короткий']);
    exit;
  }

  $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE login = ?");
  mysqli_stmt_bind_param($stmt, "s", $login);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_store_result($stmt);

  $exists = mysqli_stmt_num_rows($stmt) > 0;

  echo json_encode([
    'available' => !$exists,
    'error' => $exists ? 'Логин уже занят' : null
  ]);
  exit;
}

if ($email) {
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['available' => false, 'error' => 'Некорректный email']);
    exit;
  }

  $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
  mysqli_stmt_bind_param($stmt, "s", $email);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_store_result($stmt);

  $exists = mysqli_stmt_num_rows($stmt) > 0;

  echo json_encode([
    'available' => !$exists,
    'error' => $exists ? 'Email уже зарегистрирован' : null
  ]);
  exit;
}

echo json_encode(['available' => false, 'error' => 'Нет параметров']);
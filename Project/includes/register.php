<?php
session_start();
require_once 'db.php';

$full_name = trim($_POST['full_name']);
$login = trim($_POST['login']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$password = $_POST['password'];

if (!$full_name || !$login || !$email || !$phone || !$password) {
  header('Location: /index.php?error=Все+поля+обязательны');
  exit;
}

$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE login = ?");
mysqli_stmt_bind_param($stmt, "s", $login);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
  header('Location: /index.php?error=Логин+уже+используется');
  exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, login, email, phone, password, role) VALUES (?, ?, ?, ?, ?, 'user')");
mysqli_stmt_bind_param($stmt, "sssss", $full_name, $login, $email, $phone, $hashed);
mysqli_stmt_execute($stmt);

// автологин
$_SESSION['user_id'] = mysqli_insert_id($conn);
$_SESSION['user_name'] = $full_name;
$_SESSION['role'] = 'user';

header('Location: /index.php?success=1');
exit;

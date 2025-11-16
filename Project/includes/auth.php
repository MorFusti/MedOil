<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $login = trim($_POST['login']);
  $password = $_POST['password'];

  $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE login = ?");
  mysqli_stmt_bind_param($stmt, "s", $login);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);

  if ($user = mysqli_fetch_assoc($result)) {
    if (password_verify($password, $user['password'])) {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_name'] = $user['full_name'];
      $_SESSION['role'] = $user['role'];
      header('Location: /index.php');
      exit;
    }
  }

  // Общая ошибка
  header('Location: /index.php?error=Неверный+логин+или+пароль');
  exit;
}

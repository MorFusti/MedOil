<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/includes/db.php'; 


if (!isset($_SESSION['user_id'])) {
  header('Location: /login.php');
  exit;
}
$user_id = $_SESSION['user_id'];
$res = mysqli_query($conn, "SELECT role FROM users WHERE id = $user_id LIMIT 1");
$user = mysqli_fetch_assoc($res);
if (!$user || $user['role'] !== 'admin') {
  header('Location: /');
  exit;
}

$id = $_GET['id'] ?? null;
if ($id) {
  
  $stmtItems = mysqli_prepare($conn, "DELETE FROM order_items WHERE order_id = ?");
  mysqli_stmt_bind_param($stmtItems, "i", $id);
  mysqli_stmt_execute($stmtItems);

  
  $stmt = mysqli_prepare($conn, "DELETE FROM orders WHERE id = ?");
  mysqli_stmt_bind_param($stmt, "i", $id);
  mysqli_stmt_execute($stmt);
}

header('Location: ../index.php');
exit;

<?php
session_start();
include 'db.php';

header('Content-Type: text/html; charset=utf-8');

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
  echo "Вы не авторизованы.";
  exit;
}

$user_id = $_SESSION['user_id'];
$date = $_POST['date'] ?? null;
$time = $_POST['time'] ?? null;
$type = $_POST['type'] ?? 'online';
$comment = trim($_POST['comment'] ?? '');

// Валидация даты
if (!$date || !$time || !in_array($type, ['online', 'offline'])) {
  echo "Заполните все поля корректно.";
  exit;
}

// Проверка, что дата позже сегодняшней
$today = new DateTime('today');
$selectedDate = DateTime::createFromFormat('Y-m-d', $date);

if (!$selectedDate || $selectedDate <= $today) {
  echo "Дата должна быть позже сегодняшней.";
  exit;
}

// Сохранение записи
$stmt = mysqli_prepare($conn, "INSERT INTO appointments (user_id, date, time, type, comment) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'issss', $user_id, $date, $time, $type, $comment);

if (mysqli_stmt_execute($stmt)) {
  header("Location: /appointment_success.php");
  exit;
} else {
  echo "Ошибка при сохранении: " . mysqli_error($conn);
}

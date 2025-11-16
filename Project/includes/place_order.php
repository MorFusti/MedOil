<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /cart.php');
    exit;
}

$user_id = $_SESSION['user_id'] ?? 0;
if (!$user_id || empty($_SESSION['cart'])) {
    header('Location: /cart.php');
    exit;
}

$full_name = trim($_POST['full_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$payment_method = $_POST['payment_method'] ?? 'cash';
$total = floatval($_POST['total'] ?? 0);

// Простая валидация
if (!$full_name || !$phone || !$address || $total <= 0) {
    $_SESSION['order_error'] = 'Пожалуйста, заполните все поля корректно.';
    header('Location: /checkout.php');
    exit;
}

// Безопасное экранирование
$full_name = mysqli_real_escape_string($conn, $full_name);
$phone = mysqli_real_escape_string($conn, $phone);
$address = mysqli_real_escape_string($conn, $address);
$payment_method = ($payment_method === 'card') ? 'card' : 'cash';

// Вставляем заказ
$query = "INSERT INTO orders (user_id, full_name, phone, address, payment_method, total, status, created_at)
          VALUES (?, ?, ?, ?, ?, ?, 'ожидает', NOW())";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "issssd", $user_id, $full_name, $phone, $address, $payment_method, $total);

if (!mysqli_stmt_execute($stmt)) {
    $_SESSION['order_error'] = 'Ошибка при сохранении заказа. Попробуйте позже.';
    header('Location: /checkout.php');
    exit;
}

$order_id = mysqli_insert_id($conn);

// Вставляем позиции заказа
$stmt_items = mysqli_prepare($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");

foreach ($_SESSION['cart'] as $product_id => $quantity) {
    // Для точности можно взять цену из БД, но тут используем то, что есть
    $res = mysqli_query($conn, "SELECT price FROM products WHERE id = " . intval($product_id));
    $row = mysqli_fetch_assoc($res);
    $price = $row['price'] ?? 0;

    mysqli_stmt_bind_param($stmt_items, "iiid", $order_id, $product_id, $quantity, $price);
    mysqli_stmt_execute($stmt_items);
}

unset($_SESSION['cart']);

$_SESSION['order_success'] = 'Заказ успешно оформлен!';

header('Location: /dashboard.php');
exit;

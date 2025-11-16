<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
$cart = $_SESSION['cart'] ?? [];
$cartCount = array_sum($cart);

// Получаем роль пользователя, если он вошёл
$user_role = null;
if (isset($_SESSION['user_id'])) {
   include(__DIR__ . '/db.php');
    $user_id = $_SESSION['user_id'];
    $res = mysqli_query($conn, "SELECT role FROM users WHERE id = $user_id LIMIT 1");
    if ($res) {
      $user = mysqli_fetch_assoc($res);
      $user_role = $user['role'] ?? null;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>MedOil — натуральные масла и консультации</title>
  <link rel="icon" href="/assets/icons/favicon.svg" type="image/svg+xml" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/alpinejs" defer></script>
  <script src="https://unpkg.com/inputmask@5.0.8/dist/inputmask.min.js"></script>
</head>

<body
  x-data="cartSystemFull()"
  x-init="init()"
  @cart-updated.window="updateCartCount($event.detail)">

<header class="bg-white border-b shadow-sm">
  <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
    <a href="/index.php" class="text-xl font-bold text-blue-800 hover:text-blue-800">
      MedOil
    </a>
    <nav class="space-x-4 text-sm md:text-base">
      <a href="/catalog.php" class="text-gray-700 hover:text-blue-600">Каталог</a>
      <a href="/consultation_info.php" class="text-gray-700 hover:text-blue-600">Консультация</a>
      <a href="/blog.php" class="text-gray-700 hover:text-blue-600">Блог</a>

      <a href="/cart.php" class="relative inline-block text-gray-700 hover:text-blue-600 text-sm font-medium">
        🛒 Корзина
        <span id="cart-count"
              x-show="cartCount > 0"
              x-text="cartCount"
              x-transition
              class="absolute -top-2 -right-4 bg-red-500 text-white text-xs rounded-full px-2 py-0.5 animate-bounce">
        </span>
      </a>

      <?php if (!isset($_SESSION['user_id'])): ?>
        <button @click="showLogin = true"
                class="border border-blue-600 text-blue-700 px-4 py-2 rounded hover:bg-blue-50 transition text-sm">
          Войти
        </button>
      <?php elseif ($user_role === 'admin'): ?>
        <a href="/admin/index.php"
           class="border border-blue-600 text-blue-700 px-4 py-2 rounded hover:bg-green-50 transition text-sm mr-2">
          Админ-панель
        </a>
      <?php else: ?>
        <a href="/dashboard.php"
           class="border border-blue-600 text-blue-700 px-4 py-2 rounded hover:bg-green-50 transition text-sm mr-2">
          Личный кабинет
        </a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main class="min-h-screen">
<!-- тут содержимое страницы -->

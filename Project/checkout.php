<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
  header('Location: /login.php');
  exit;
}

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'] ?? [];

// Получаем только выбранные товары из параметра items
$selected_ids = isset($_GET['items']) ? array_filter(array_map('intval', explode(',', $_GET['items']))) : [];

if (empty($selected_ids)) {
  header('Location: /cart.php');
  exit;
}

$products = [];
$total = 0;

// Загружаем данные только по выбранным ID, если они есть в корзине
foreach ($selected_ids as $id) {
  if (isset($cart[$id])) {
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id = $id LIMIT 1");
    if ($row = mysqli_fetch_assoc($res)) {
      $row['quantity'] = $cart[$id];
      $row['subtotal'] = $row['quantity'] * $row['price'];
      $total += $row['subtotal'];
      $products[] = $row;
    }
  }
}

// Предзаполнение данных пользователя
$user_name = '';
$user_phone = '';
$res = mysqli_query($conn, "SELECT full_name, phone FROM users WHERE id = $user_id LIMIT 1");
if ($row = mysqli_fetch_assoc($res)) {
  $user_name = htmlspecialchars($row['full_name']);
  $user_phone = htmlspecialchars($row['phone']);
}

// Проверка и вывод уведомлений
$order_error = $_SESSION['order_error'] ?? '';
$order_success = $_SESSION['order_success'] ?? '';
unset($_SESSION['order_error'], $_SESSION['order_success']);
?>

<section class="max-w-4xl mx-auto px-4 py-12">
  <h1 class="text-3xl font-bold mb-8 text-center text-blue-700">Оформление заказа</h1>

  <?php if ($order_error): ?>
    <div class="mb-6 text-red-600 font-semibold text-center"><?= $order_error ?></div>
  <?php endif; ?>
  <?php if ($order_success): ?>
    <div class="mb-6 text-green-600 font-semibold text-center"><?= $order_success ?></div>
  <?php endif; ?>

  <div class="bg-white shadow rounded-xl p-6 max-w-md mx-auto border border-blue-200">
    <h2 class="text-xl font-semibold mb-4 text-blue-700">Ваш заказ</h2>
    <ul class="mb-6">
      <?php foreach ($products as $item): ?>
        <li class="flex justify-between mb-2 text-gray-800">
          <span><?= htmlspecialchars($item['name']) ?> × <?= $item['quantity'] ?></span>
          <span><?= number_format($item['subtotal'], 2, ',', ' ') ?> ₽</span>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="text-right font-bold text-lg mb-6 text-blue-700">
      Итого: <?= number_format($total, 2, ',', ' ') ?> ₽
    </div>

    <form action="/includes/place_order.php" method="POST" class="space-y-4" novalidate>
      <div>
        <label for="full_name" class="block mb-1 font-medium text-blue-700">Имя получателя</label>
        <input id="full_name" name="full_name" type="text" required
               class="w-full border border-blue-300 rounded px-3 py-2"
               value="<?= $user_name ?>">
      </div>
      <div>
        <label for="phone" class="block mb-1 font-medium text-blue-700">Телефон</label>
        <input id="phone" name="phone" type="tel" required
               class="w-full border border-blue-300 rounded px-3 py-2"
               value="<?= $user_phone ?>">
      </div>
      <div>
        <label for="address" class="block mb-1 font-medium text-blue-700">Адрес доставки</label>
        <textarea id="address" name="address" required rows="3"
                  class="w-full border border-blue-300 rounded px-3 py-2"
                  placeholder="г. Москва, ул. Ленина, д. 1, кв. 10"></textarea>
      </div>
      <div>
        <span class="block mb-1 font-medium text-blue-700">Способ оплаты</span>
        <label class="inline-flex items-center mr-6">
          <input type="radio" name="payment_method" value="cash" checked class="mr-2"> Наличными
        </label>
        <label class="inline-flex items-center">
          <input type="radio" name="payment_method" value="card" class="mr-2"> Картой
        </label>
      </div>

      <input type="hidden" name="total" value="<?= $total ?>">
      <input type="hidden" name="item_ids" value="<?= implode(',', $selected_ids) ?>">

      <button type="submit"
              class="w-full bg-blue-600 text-white py-3 rounded hover:bg-blue-700 transition">
        🚚 Оформить заказ
      </button>
    </form>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

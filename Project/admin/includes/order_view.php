<?php
session_start();
include '../../includes/db.php';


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
if (!$id) {
  header('Location: ../index.php');
  exit;
}


$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($res);
if (!$order) {
  header('Location: ../index.php');
  exit;
}


$stmt_items = mysqli_prepare($conn, "SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
mysqli_stmt_bind_param($stmt_items, "i", $id);
mysqli_stmt_execute($stmt_items);
$items_res = mysqli_stmt_get_result($stmt_items);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
  $newStatus = trim($_POST['status']);
  if ($newStatus !== '') {
    $stmtUpdate = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmtUpdate, "si", $newStatus, $id);
    mysqli_stmt_execute($stmtUpdate);
    $order['status'] = $newStatus; 
  } else {
    $error = 'Статус заказа не может быть пустым.';
  }
}

include '../includes/header.php';
?>

<main class="max-w-4xl mx-auto p-8 bg-white rounded-lg shadow-md my-10">

  <h2 class="text-3xl font-bold text-blue-700 mb-8">Заказ #<?= htmlspecialchars($order['id']) ?></h2>

  <div class="mb-8 grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-800">
    <div>
      <p><strong>Клиент:</strong> <?= htmlspecialchars($order['full_name']) ?></p>
      <p><strong>Телефон:</strong> <?= htmlspecialchars($order['phone']) ?></p>
      <p><strong>Адрес:</strong> <?= htmlspecialchars($order['address']) ?></p>
    </div>
    <div>
      <p><strong>Оплата:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
      <p><strong>Статус:</strong> <?= htmlspecialchars($order['status']) ?></p>
      <p><strong>Дата:</strong> <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></p>
    </div>
  </div>

  <?php if ($error): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <form method="POST" class="mb-6 max-w-xs">
    <label for="status" class="block font-semibold mb-1">Статус заказа</label>
    <select name="status" id="status" class="w-full border border-gray-300 rounded px-3 py-2" required>
      <?php
      $statuses = ['Новый', 'В обработке', 'Отправлен', 'Выполнен', 'Отменен'];
      foreach ($statuses as $statusOption):
      ?>
        <option value="<?= htmlspecialchars($statusOption) ?>" <?= ($order['status'] === $statusOption) ? 'selected' : '' ?>>
          <?= htmlspecialchars($statusOption) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="mt-3 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition select-none">
      Сохранить статус
    </button>
  </form>

  <h3 class="mb-4 text-xl font-semibold text-blue-700 border-b border-blue-300 pb-2">Товары в заказе</h3>

  <table class="w-full border border-blue-300 rounded-lg shadow-sm text-left">
    <thead class="bg-blue-100 text-blue-800">
      <tr>
        <th class="p-3 border-b border-blue-300">Название</th>
        <th class="p-3 border-b border-blue-300 w-20 text-center">Кол-во</th>
        <th class="p-3 border-b border-blue-300 w-32">Цена за шт., ₽</th>
        <th class="p-3 border-b border-blue-300 w-32">Сумма, ₽</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($item = mysqli_fetch_assoc($items_res)): ?>
      <tr class="hover:bg-blue-50">
        <td class="p-3 border-b border-blue-300"><?= htmlspecialchars($item['name']) ?></td>
        <td class="p-3 border-b border-blue-300 text-center"><?= (int)$item['quantity'] ?></td>
        <td class="p-3 border-b border-blue-300 font-mono"><?= number_format($item['price'], 2, ',', ' ') ?></td>
        <td class="p-3 border-b border-blue-300 font-mono"><?= number_format($item['price'] * $item['quantity'], 2, ',', ' ') ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <div class="mt-6 text-right font-semibold text-lg">
    Общая сумма: <?= number_format($order['total'], 2, ',', ' ') ?> ₽
  </div>

  <div class="mt-8">
    <a href="../index.php" class="text-blue-600 hover:underline select-none">&larr; Вернуться к заказам</a>
  </div>
</main>

<?php include '../includes/footer.php'; ?>

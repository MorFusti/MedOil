<?php

include '../../includes/db.php';


$query = "
  SELECT o.id, o.full_name, o.phone, o.total, o.status, o.created_at, o.address, o.payment_method
  FROM orders o
  ORDER BY o.created_at DESC
";

$orders_res = mysqli_query($conn, $query);
?>

<div>
  <h2 class="text-2xl font-semibold text-blue-700 mb-6">Управление заказами</h2>

  <table class="w-full border border-gray-200 rounded-lg shadow-sm text-left">
    <thead class="bg-blue-50 text-blue-800">
      <tr>
        <th class="p-3 border-b border-blue-100 w-12">ID</th>
        <th class="p-3 border-b border-blue-100">Клиент</th>
        <th class="p-3 border-b border-blue-100 w-36">Телефон</th>
        <th class="p-3 border-b border-blue-100 w-24">Сумма, ₽</th>
        <th class="p-3 border-b border-blue-100 w-24">Статус</th>
        <th class="p-3 border-b border-blue-100 w-40">Дата</th>
        <th class="p-3 border-b border-blue-100 w-48">Адрес</th>
        <th class="p-3 border-b border-blue-100 w-32">Оплата</th>
        <th class="p-3 border-b border-blue-100 w-32">Действия</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($order = mysqli_fetch_assoc($orders_res)): ?>
      <tr class="hover:bg-blue-50">
        <td class="p-3 border-b border-blue-100"><?= $order['id'] ?></td>
        <td class="p-3 border-b border-blue-100"><?= htmlspecialchars($order['full_name']) ?></td>
        <td class="p-3 border-b border-blue-100"><?= htmlspecialchars($order['phone']) ?></td>
        <td class="p-3 border-b border-blue-100 font-mono"><?= number_format($order['total'], 2, ',', ' ') ?></td>
        <td class="p-3 border-b border-blue-100"><?= htmlspecialchars($order['status']) ?></td>
        <td class="p-3 border-b border-blue-100"><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
        <td class="p-3 border-b border-blue-100"><?= htmlspecialchars($order['address']) ?></td>
        <td class="p-3 border-b border-blue-100"><?= htmlspecialchars($order['payment_method']) ?></td>
        <td class="p-3 border-b border-blue-100 space-x-2">
          <a href="includes/order_view.php?id=<?= $order['id'] ?>" class="text-blue-600 hover:underline select-none">🔍 Просмотр</a>
          <a href="includes/order_delete.php?id=<?= $order['id'] ?>" onclick="return confirm('Удалить заказ #<?= $order['id'] ?>?')" class="text-red-600 hover:underline select-none">🗑️ Удалить</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

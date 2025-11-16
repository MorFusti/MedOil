<?php
// admin/includes/products_tab.php
include '../../includes/db.php'; // Поднимаемся на 2 уровня вверх и подключаем базу

$products_res = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<div>
  <div class="mb-6">
    <a href="/admin/includes/product_edit.php" class="inline-block bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 transition select-none">
  ➕ Добавить товар
</a>
  </div>

  <table class="w-full border border-gray-200 rounded-lg shadow-sm text-left">
    <thead class="bg-blue-50 text-blue-800">
      <tr>
        <th class="p-3 border-b border-blue-100 w-12">ID</th>
        <th class="p-3 border-b border-blue-100 w-1/3">Название</th>
        <th class="p-3 border-b border-blue-100 w-28">Цена, ₽</th>
        <th class="p-3 border-b border-blue-100 w-20">Изображение</th>
        <th class="p-3 border-b border-blue-100">Дата создания</th>
        <th class="p-3 border-b border-blue-100">Действия</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($product = mysqli_fetch_assoc($products_res)): ?>
      <tr class="hover:bg-blue-50">
        <td class="p-3 border-b border-blue-100"><?= $product['id'] ?></td>
        <td class="p-3 border-b border-blue-100"><?= htmlspecialchars($product['name']) ?></td>
        <td class="p-3 border-b border-blue-100 font-mono"><?= number_format($product['price'], 2, ',', ' ') ?></td>
        <td class="p-3 border-b border-blue-100">
          <?php if ($product['image']): ?>
            <img src="/<?= ltrim(htmlspecialchars($product['image']), '/') ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="h-12 rounded mx-auto" />
          <?php else: ?>
            <span class="text-gray-400 text-sm">Нет</span>
          <?php endif; ?>
        </td>
        <td class="p-3 border-b border-blue-100"><?= date('d.m.Y H:i', strtotime($product['created_at'])) ?></td>
        <td class="p-3 border-b border-blue-100 space-x-3">
 <a href="/admin/includes/product_edit.php?id=<?= $product['id'] ?>" class="text-blue-600 hover:underline select-none">✏️ Редактировать</a>
<a href="/admin/includes/product_delete.php?id=<?= $product['id'] ?>" onclick="return confirm('Удалить товар #<?= $product['id'] ?>?')" class="text-red-600 hover:underline select-none">🗑️ Удалить</a>


        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php
include '../../includes/db.php';


$appointments_res = mysqli_query($conn, "
  SELECT a.id, a.date, a.time, a.comment, a.created_at, a.type,
         u.full_name, u.phone, u.email
  FROM appointments a
  LEFT JOIN users u ON a.user_id = u.id
  ORDER BY a.created_at DESC
");
?>

<table class="w-full border border-blue-300 rounded-lg shadow-sm text-left">
  <thead class="bg-blue-100 text-blue-800">
    <tr>
      <th class="p-3 border-b border-blue-300 w-12">ID</th>
      <th class="p-3 border-b border-blue-300 w-48">Клиент</th>
      <th class="p-3 border-b border-blue-300 w-32">Дата</th>
      <th class="p-3 border-b border-blue-300 w-24">Время</th>
      <th class="p-3 border-b border-blue-300">Комментарий</th>
      <th class="p-3 border-b border-blue-300 w-24">Тип</th>
      <th class="p-3 border-b border-blue-300 w-40">Создано</th>
      <th class="p-3 border-b border-blue-300 w-40">Действия</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($app = mysqli_fetch_assoc($appointments_res)): ?>
    <tr class="hover:bg-blue-50">
      <td class="p-3 border-b border-blue-300"><?= $app['id'] ?></td>
      <td class="p-3 border-b border-blue-300">
        <?= htmlspecialchars($app['full_name'] ?? 'Неизвестно') ?><br>
        <small class="text-gray-500"><?= htmlspecialchars($app['phone'] ?? '') ?></small>
      </td>
      <td class="p-3 border-b border-blue-300"><?= date('d.m.Y', strtotime($app['date'])) ?></td>
      <td class="p-3 border-b border-blue-300"><?= htmlspecialchars($app['time']) ?></td>
      <td class="p-3 border-b border-blue-300"><?= htmlspecialchars($app['comment']) ?></td>
      <td class="p-3 border-b border-blue-300"><?= htmlspecialchars(ucfirst($app['type'])) ?></td>
      <td class="p-3 border-b border-blue-300"><?= date('d.m.Y H:i', strtotime($app['created_at'])) ?></td>
      <td class="p-3 border-b border-blue-300 space-x-2">
        <a href="includes/appointment_view.php?id=<?= $app['id'] ?>" class="text-blue-600 hover:underline select-none">Просмотр</a>
        <a href="includes/appointment_delete.php?id=<?= $app['id'] ?>" onclick="return confirm('Удалить консультацию #<?= $app['id'] ?>?')" class="text-red-600 hover:underline select-none">Удалить</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<?php

include '../../includes/db.php';

$posts_res = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");
?>

<div>
  <div class="mb-6">
    <a href="includes/post_edit.php" class="inline-block bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 transition select-none">
      ➕ Добавить статью
    </a>
  </div>

  <table class="w-full border border-blue-300 rounded-lg shadow-sm text-left">
    <thead class="bg-blue-100 text-blue-800">
      <tr>
        <th class="p-3 border-b border-blue-300 w-12">ID</th>
        <th class="p-3 border-b border-blue-300 w-1/3">Заголовок</th>
        <th class="p-3 border-b border-blue-300">Краткое содержание</th>
        <th class="p-3 border-b border-blue-300 w-32">Изображение</th>
        <th class="p-3 border-b border-blue-300">Дата создания</th>
        <th class="p-3 border-b border-blue-300">Действия</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($post = mysqli_fetch_assoc($posts_res)): ?>
      <tr class="hover:bg-blue-50">
        <td class="p-3 border-b border-blue-300"><?= $post['id'] ?></td>
        <td class="p-3 border-b border-blue-300 font-semibold"><?= htmlspecialchars($post['title']) ?></td>
        <td class="p-3 border-b border-blue-300"><?= htmlspecialchars(mb_strimwidth($post['content'], 0, 100, '...')) ?></td>
        <td class="p-3 border-b border-blue-300">
          <?php if ($post['image']): ?>
            <img src="/<?= ltrim(htmlspecialchars($post['image']), '/') ?>" alt="<?= htmlspecialchars($post['title']) ?>" class="h-12 rounded mx-auto" />
          <?php else: ?>
            <span class="text-gray-400 text-sm">Нет</span>
          <?php endif; ?>
        </td>
        <td class="p-3 border-b border-blue-300"><?= date('d.m.Y H:i', strtotime($post['created_at'])) ?></td>
        <td class="p-3 border-b border-blue-300 space-x-3">
          <a href="includes/post_edit.php?id=<?= $post['id'] ?>" class="text-blue-600 hover:underline select-none">✏️ Редактировать</a>
          <a href="includes/post_delete.php?id=<?= $post['id'] ?>" onclick="return confirm('Удалить статью #<?= $post['id'] ?>?')" class="text-red-600 hover:underline select-none">🗑️ Удалить</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

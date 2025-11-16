<?php include 'header.php'; ?>

<div class="max-w-md mx-auto mt-20 p-8 bg-white rounded shadow">
  <h2 class="text-2xl font-bold mb-6 text-center">Восстановление пароля</h2>
  <p class="text-gray-600 mb-4">Введите логин или email, и мы отправим инструкции для сброса пароля.</p>
  <form method="POST" action="reset_request.php">
    <input type="text" name="identifier" placeholder="Логин или Email" required class="w-full border px-4 py-2 rounded mb-4">
    <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white py-2 rounded">Отправить</button>
  </form>
</div>

<?php include 'footer.php'; ?>

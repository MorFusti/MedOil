<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
  header('Location: /index.php');
  exit;
}

$user_id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id"));
$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $user_id");
$appointments = mysqli_query($conn, "SELECT * FROM appointments WHERE user_id = $user_id");
?>

<section x-data="{
  showOld: false,
  showNew: false,
  showConfirm: false,
  openModal: false,
  openPasswordModal: false,
  full_name: '<?= htmlspecialchars($user['full_name']) ?>',
  email: '<?= htmlspecialchars($user['email']) ?>',
  phone: '<?= htmlspecialchars($user['phone']) ?>',

  submitProfile() {
    const form = document.getElementById('profileForm');
    const formData = new FormData(form);
    formData.set('full_name', this.full_name);
    formData.set('email', this.email);
    formData.set('phone', this.phone);

    fetch('/includes/update_profile.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        this.openModal = false;
        if (data.avatar) {
          document.querySelector('img[alt=Аватар]').src = '/' + data.avatar;
        }
        location.reload();
      } else {
        alert(data.error || 'Ошибка обновления профиля');
      }
    })
    .catch(() => alert('Ошибка соединения с сервером'));
  },

  submitPasswordChange() {
    const form = document.getElementById('passwordForm');
    const formData = new FormData(form);

    fetch('/includes/change_password.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert('Пароль успешно изменён');
        this.openPasswordModal = false;
        form.reset();
      } else {
        alert(data.error || 'Ошибка смены пароля');
      }
    })
    .catch(() => alert('Ошибка соединения с сервером'));
  }
}" class="max-w-7xl mx-auto px-4 py-12">

  <h1 class="text-3xl font-semibold mb-8 text-center">Личный кабинет</h1>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Профиль -->
    <div class="bg-white shadow rounded-lg p-6">
      <div class="flex flex-col items-center">
        <img src="<?= !empty($user['avatar']) ? '/' . htmlspecialchars($user['avatar']) : '/assets/images/default-avatar.png' ?>"
             alt="Аватар" class="w-24 h-24 object-cover rounded-full mb-4">
        <h2 class="text-xl font-semibold text-center"><?= htmlspecialchars($user['full_name']) ?></h2>
        <p class="text-sm text-gray-600"><?= htmlspecialchars($user['email']) ?></p>
        <p class="text-sm text-gray-600"><?= htmlspecialchars($user['phone']) ?></p>

        <button @click="openModal = true" class="mt-4 text-sm text-blue-700 border border-blue-600 px-4 py-2 rounded hover:bg-blue-50 transition">✏️ Редактировать профиль</button>
        <button @click="openPasswordModal = true" class="mt-2 text-sm text-yellow-700 border border-yellow-600 px-4 py-2 rounded hover:bg-yellow-50 transition">🔒 Изменить пароль</button>
        <a href="/includes/logout.php" class="mt-2 inline-block text-red-500 text-sm hover:underline">🚪 Выйти</a>
      </div>
    </div>

    <!-- Заказы и консультации -->
    <div class="bg-white shadow rounded-lg p-6 md:col-span-2">
      <h3 class="text-lg font-semibold mb-4">Ваши заказы</h3>
      <?php if (mysqli_num_rows($orders) > 0): ?>
        <?php while ($order = mysqli_fetch_assoc($orders)): ?>
          <div class="border-b pb-4 mb-4">
            <div class="flex justify-between items-center mb-1">
              <div class="font-semibold text-gray-700">Заказ №<?= $order['id'] ?></div>
              <div class="text-sm px-2 py-1 rounded
                <?= $order['status'] === 'ожидает' ? 'bg-yellow-100 text-yellow-700' : '' ?>
                <?= $order['status'] === 'выполнен' ? 'bg-green-100 text-green-700' : '' ?>
                <?= $order['status'] === 'отменён' ? 'bg-red-100 text-red-700' : '' ?>">
                <?= htmlspecialchars($order['status']) ?>
              </div>
            </div>
            <div class="text-xs text-gray-500 mb-2">
              Дата: <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?> —
              Сумма: <span class="font-semibold"><?= number_format($order['total'], 2, ',', ' ') ?> ₽</span>
            </div>
            <div class="text-sm mb-2">
              Получатель: <?= htmlspecialchars($order['full_name']) ?>, Телефон: <?= htmlspecialchars($order['phone']) ?><br>
              Адрес: <?= nl2br(htmlspecialchars($order['address'])) ?><br>
              Оплата: <?= $order['payment_method'] === 'card' ? 'Картой' : 'Наличными' ?>
            </div>
            <div>
              <strong>Товары заказа:</strong>
              <ul class="list-disc list-inside text-sm text-gray-700">
                <?php
                  $order_id = $order['id'];
                  $items_res = mysqli_query($conn, "
                    SELECT oi.quantity, oi.price, p.name 
                    FROM order_items oi 
                    JOIN products p ON oi.product_id = p.id 
                    WHERE oi.order_id = $order_id
                  ");
                  while ($item = mysqli_fetch_assoc($items_res)):
                ?>
                  <li><?= htmlspecialchars($item['name']) ?> — <?= $item['quantity'] ?> × <?= number_format($item['price'], 2, ',', ' ') ?> ₽</li>
                <?php endwhile; ?>
              </ul>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-gray-500 text-sm">Вы ещё не сделали ни одного заказа.</p>
      <?php endif; ?>

      <hr class="my-6">

      <h3 class="text-lg font-semibold mb-4">Ваши консультации</h3>
      <?php if (mysqli_num_rows($appointments) > 0): ?>
        <?php while ($a = mysqli_fetch_assoc($appointments)): ?>
          <?php
            $format = $a['format'] ?? 'online';
            $datetime = trim(($a['date'] ?? '') . ' ' . ($a['time'] ?? ''));
            $status = htmlspecialchars($a['status'] ?? 'ожидает');
          ?>
          <div class="border-b pb-4 mb-4">
            <div class="flex justify-between items-center mb-1">
              <div class="font-semibold text-gray-700">
                <?= $format === 'online' ? '💻 Онлайн консультация' : '🏥 Очная консультация' ?>
              </div>
              <div class="text-sm px-2 py-1 rounded
                <?= $status === 'ожидает' ? 'bg-yellow-100 text-yellow-700' : '' ?>
                <?= $status === 'завершена' ? 'bg-green-100 text-green-700' : '' ?>
                <?= $status === 'отменена' ? 'bg-red-100 text-red-700' : '' ?>">
                <?= $status ?>
              </div>
            </div>
            <div class="text-xs text-gray-500 mb-2">
              Дата и время: <?= !empty($datetime) ? htmlspecialchars(date('d.m.Y H:i', strtotime($datetime))) : 'Не указано' ?>
            </div>
            <div class="text-sm">
              <strong>Тема/Описание:</strong> <?= nl2br(htmlspecialchars($a['description'] ?? 'Без описания')) ?>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-gray-500 text-sm">Консультации ещё не назначены.</p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Модалка редактирования профиля -->
  <div x-show="openModal" x-transition class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
    <div @click.outside="openModal = false" class="bg-white p-6 rounded shadow w-full max-w-md relative">
      <button @click="openModal = false" class="absolute top-2 right-2 text-gray-500 hover:text-black">✖</button>
      <h2 class="text-xl font-semibold mb-4">Редактировать профиль</h2>
      <form id="profileForm" @submit.prevent="submitProfile" enctype="multipart/form-data" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Имя</label>
          <input type="text" name="full_name" x-model="full_name" class="w-full border px-4 py-2 rounded" required>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <input type="email" name="email" x-model="email" class="w-full border px-4 py-2 rounded" required>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Телефон</label>
          <input type="text" name="phone" x-model="phone" class="w-full border px-4 py-2 rounded" required>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Фото профиля</label>
          <input type="file" name="avatar" accept="image/*" class="w-full border px-4 py-2 rounded">
        </div>
        <div class="text-right">
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">💾 Сохранить</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Модалка смены пароля -->
    <!-- Модалка смены пароля -->
  <div x-show="openPasswordModal" x-transition class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
    <div @click.outside="openPasswordModal = false" class="bg-white p-6 rounded shadow w-full max-w-md relative">
      <button @click="openPasswordModal = false" class="absolute top-2 right-2 text-gray-500 hover:text-black">✖</button>
      <h2 class="text-xl font-semibold mb-4">Изменить пароль</h2>
      <form id="passwordForm" @submit.prevent="submitPasswordChange" class="space-y-4">
        <template x-for="(field, idx) in [
          { name: 'current_password', label: 'Старый пароль', visible: showOld },
          { name: 'new_password', label: 'Новый пароль', visible: showNew },
          { name: 'confirm_password', label: 'Подтверждение', visible: showConfirm }
        ]" :key="field.name">
          <div class="relative">
            <label class="block text-sm font-medium text-gray-700 mb-1" x-text="field.label"></label>
            <input :type="field.visible ? 'text' : 'password'" :name="field.name"
                   class="w-full border border-gray-300 px-4 py-2 pr-10 rounded" required>
            <button type="button" class="absolute right-3 top-9 text-gray-500"
                    @click="field.name === 'current_password' ? showOld = !showOld : field.name === 'new_password' ? showNew = !showNew : showConfirm = !showConfirm">
              <svg x-show="!field.visible" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                   stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7S3.732 16.057 2.458 12z"/>
              </svg>
              <svg x-show="field.visible" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                   stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.269-2.943-9.542-7a10.056 10.056 0 013.332-4.568"/>
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 3l18 18"/>
              </svg>
            </button>
          </div>
        </template>

        <div class="text-right">
          <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">🔒 Сменить</button>
        </div>
      </form>
    </div>
  </div>

</section>

<?php include 'includes/footer.php'; ?>

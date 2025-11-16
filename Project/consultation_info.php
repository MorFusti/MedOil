<?php include 'includes/header.php'; ?>

<section class="bg-blue-50 py-16 px-4" x-data="{ showModal: false, showLogin: false }">
  <div class="max-w-4xl mx-auto text-center">
    <h1 class="text-4xl font-bold text-blue-800 mb-6">Индивидуальная консультация MedOil</h1>
    <p class="text-lg text-gray-700 leading-relaxed mb-4">
      Иногда одной капли недостаточно. Чтобы масло действительно работало на ваше здоровье, важно понять, 
      какие процессы происходят в организме, что нужно именно вам и в какой форме.
    </p>
    <p class="text-lg text-gray-700 leading-relaxed mb-4">
      Консультация — это первая точка входа в систему восстановления. 
      Мы не просто продаём масло — мы сопровождаем ваш путь к здоровью, ресурсности и внутреннему балансу.
    </p>
    <p class="text-lg text-gray-700 leading-relaxed mb-6">
      На встрече (очной или онлайн) мы:
    </p>
    <ul class="text-left text-gray-700 text-base leading-relaxed list-disc list-inside mb-6 max-w-xl mx-auto">
      <li>Проводим диагностику состояния (энергетическую и телесную).</li>
      <li>Выявляем ключевые запросы и скрытые причины симптомов.</li>
      <li>Подбираем масла, протокол приёма, возможные комбинации.</li>
      <li>Рекомендации по питанию, уходу и работе с телом (по желанию).</li>
    </ul>

    <p class="text-lg text-gray-700 leading-relaxed mb-6">
      Консультация — это возможность понять себя глубже, не теряя время на догадки. 
      Мы создадим план, который будет работать именно для вас.
    </p>

    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="appointment.php" class="inline-block bg-blue-700 hover:bg-blue-800 text-white text-lg font-semibold px-8 py-3 rounded-full transition">
        Записаться на консультацию
      </a>
    <?php else: ?>
      <button @click="showModal = true"
              class="inline-block bg-blue-700 hover:bg-blue-800 text-white text-lg font-semibold px-8 py-3 rounded-full transition">
        Записаться на консультацию
      </button>

      <!-- Модальное окно -->
      <div x-show="showModal"
           x-transition
           class="fixed inset-0 flex items-center justify-center bg-black/50 z-50"
           @keydown.escape.window="showModal = false"
           @click.self="showModal = false">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6 text-center">
          <h3 class="text-xl font-semibold text-blue-800 mb-2">Требуется авторизация</h3>
          <p class="text-gray-700 mb-4">Чтобы записаться на консультацию, пожалуйста, войдите в аккаунт.</p>
          <div class="flex justify-center gap-4">
            <button @click="showLogin = true; showModal = false"
                    class="border border-blue-600 text-blue-700 px-4 py-2 rounded hover:bg-blue-50 transition text-sm">
              Войти
            </button>
            <button @click="showModal = false"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg text-sm">
              Отмена
            </button>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

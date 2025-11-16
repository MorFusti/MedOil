<?php
include 'includes/db.php';
include 'includes/header.php';
?>

<section class="max-w-4xl mx-auto px-4 py-16">
  <h1 class="text-3xl font-bold text-center text-blue-800 mb-6">Индивидуальная консультация</h1>
  <p class="text-gray-700 text-lg text-center mb-10">
    Консультация — это первый и самый важный шаг к восстановлению вашего здоровья.
    Мы не просто подбираем масло — мы составляем индивидуальный маршрут восстановления,
    учитывая ваш образ жизни, симптомы, цели и ресурс тела.
  </p>

  <form x-data="{
  minDate: '',
  init() {
    const today = new Date();
    today.setDate(today.getDate() + 1);
    this.minDate = today.toISOString().split('T')[0];
  }
}" x-init="init()" method="POST" action="includes/save_appointment.php"
  class="bg-white p-8 rounded-xl shadow-md space-y-6">

  <!-- Дата -->
  <div class="relative">
    <input type="date" name="date" id="date" :min="minDate"
           class="peer w-full border border-gray-300 rounded-md px-3 pt-5 pb-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
           required>
    <label for="date"
           class="absolute left-3 top-2 text-sm text-gray-500 transition-all peer-focus:text-xs peer-focus:top-1 peer-focus:text-blue-600">
      Дата консультации
    </label>
  </div>

  <!-- Время -->
  <div class="relative">
    <input type="time" name="time" id="time"
           class="peer w-full border border-gray-300 rounded-md px-3 pt-5 pb-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
           required>
    <label for="time"
           class="absolute left-3 top-2 text-sm text-gray-500 transition-all peer-focus:text-xs peer-focus:top-1 peer-focus:text-blue-600">
      Время консультации
    </label>
  </div>

  <!-- Тип консультации -->
  <div class="relative">
    <select name="type" id="type"
            class="peer w-full border border-gray-300 rounded-md px-3 pt-5 pb-2 appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            required>
      <option value="" disabled selected hidden></option>
      <option value="online">Онлайн</option>
      <option value="offline">Очная</option>
    </select>
    <label for="type"
           class="absolute left-3 top-2 text-sm text-gray-500 transition-all peer-focus:text-xs peer-focus:top-1 peer-focus:text-blue-600">
      Формат консультации
    </label>
  </div>

  <!-- Комментарий -->
  <div class="relative">
    <textarea name="comment" id="comment" rows="4"
              class="peer w-full border border-gray-300 rounded-md px-3 pt-5 pb-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              required></textarea>
    <label for="comment"
           class="absolute left-3 top-2 text-sm text-gray-500 transition-all peer-focus:text-xs peer-focus:top-1 peer-focus:text-blue-600">
      Комментарий (что вас беспокоит и пожелания)
    </label>
  </div>

  <!-- Кнопка -->
  <div class="text-center">
    <button type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition">
      Отправить заявку
    </button>
  </div>
</form>

</section>

<?php include 'includes/footer.php'; ?>

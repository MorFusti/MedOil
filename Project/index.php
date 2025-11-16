<?php
include 'includes/db.php';
include 'includes/header.php';
?>
<script src="https://unpkg.com/alpinejs" defer></script>

<!-- Слайдер -->
<section 
  x-data="{
    slide: 0,
    slides: [
      {
        img: '/assets/images/slider1.jpg',
        title: 'Голубая мечта',
        description: 'Успокаивающее масло на основе Blue Tansy помогает снять стресс, сбалансировать эмоции и почувствовать внутренний покой.'
      },
      {
        img: '/assets/images/slider2.jpg',
        title: 'Сила природы',
        description: 'Каждая капля — это концентрат чистых эфирных масел. Поддержка тела, сияние кожи и забота о здоровье изнутри.'
      }
    ],
    init() {
      setInterval(() => {
        this.slide = (this.slide + 1) % this.slides.length
      }, 10000)
    }
  }" 
  class="relative h-[80vh] overflow-hidden"
>
  <template x-for="(item, index) in slides" :key="index">
    <div x-show="slide === index"
         x-transition:enter="transition-opacity duration-700"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         class="absolute inset-0 z-0">
      <img :src="item.img" alt="" class="w-full h-full object-cover">
    </div>
  </template>

  <div class="absolute inset-0 bg-black/40 z-10 flex items-center justify-start px-6 md:px-16">
    <div class="text-white max-w-xl text-left" x-show="slides[slide]">
      <h1 class="text-3xl md:text-5xl font-extrabold mb-4" x-text="slides[slide].title"></h1>
      <p class="text-lg md:text-xl mb-6" x-text="slides[slide].description"></p>
      <a href="/catalog.php" class="bg-blue-800 hover:bg-blue-900 text-white font-semibold px-6 py-3 rounded-full transition">
  Подробнее
</a>

    </div>
  </div>

  <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 z-10 flex gap-3">
    <template x-for="(item, i) in slides" :key="i">
      <button @click="slide = i" 
              :class="slide === i ? 'bg-white' : 'bg-gray-400'"
              class="w-3 h-3 rounded-full transition duration-300">
      </button>
    </template>
  </div>
</section>

<!-- О компании -->
<section class="py-20 bg-white">
  <div class="max-w-6xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
    <div>
      <h2 class="text-3xl font-bold text-blue-800 mb-6">О компании MedOil</h2>
      <p class="text-gray-700 text-lg leading-relaxed">
        Мы создаём натуральные масла, которые поддерживают здоровье, восстанавливают ресурс организма
        и дополняются индивидуальной консультацией. MedOil — это синтез природы и экспертности.
      </p>
      <p class="mt-4 text-gray-600">
        В ассортименте — продукты на основе чистейших компонентов, без примесей и агрессивной химии.
        Каждое масло протестировано, а консультация помогает раскрыть его потенциал в вашем теле.
      </p>
    </div>
    <img src="/assets/images/about-company.png" alt="О компании" class="rounded-xl shadow-lg">
  </div>
</section>

<!-- CTA -->
<section class="py-16 bg-blue-50 text-center" x-data="{ showModal: false }">
  <h2 class="text-2xl font-bold text-blue-800 mb-4">Нужна индивидуальная консультация?</h2>
  <p class="text-blue-700 mb-6">Запишитесь, и мы подберём масло и план восстановления под вас</p>

  <?php if (isset($_SESSION['user_id'])): ?>
    <a href="appointment.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition">
      Записаться
    </a>
  <?php else: ?>
    <button
      @click="showModal = true"
      class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition">
      Записаться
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
          <button @click="showModal = false" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg">Отмена</button>
        </div>
      </div>
    </div>
  <?php endif; ?>
</section>




<!-- Блог -->
<?php
$posts = mysqli_query($conn, "SELECT * FROM posts ORDER BY created_at DESC LIMIT 3");
if (mysqli_num_rows($posts) > 0):
?>
<section class="py-20 bg-white">
  <div class="max-w-6xl mx-auto px-4">
    <h2 class="text-3xl font-bold text-center text-blue-800 mb-10">Свежие статьи блога</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php while ($post = mysqli_fetch_assoc($posts)): ?>
        <div class="bg-gray-50 rounded-2xl shadow hover:shadow-md transition p-6">
          <h3 class="text-lg font-semibold mb-2"><?= htmlspecialchars($post['title']) ?></h3>
          <p class="text-sm text-gray-600 mb-4"><?= mb_substr(strip_tags($post['content']), 0, 120) ?>...</p>
          <a href="/includes/blog_post.php?id=<?= $post['id'] ?>" class="text-blue-600 hover:underline text-sm">Читать далее →</a>
        </div>
      <?php endwhile; ?>
    </div>
    <div class="mt-8 text-center">
      <a href="/blog.php" class="text-blue-700 hover:underline font-medium text-sm">Перейти в блог →</a>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

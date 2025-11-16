<!-- Модальное окно -->
<div x-show="showLogin"
     class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
     x-transition
     @click.self="showLogin = false"
     style="display: none">
  <div class="bg-white p-8 rounded-lg w-full max-w-md shadow-xl relative">

    <button @click="showLogin = false" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600">
      ✖
    </button>

    <h2 class="text-2xl font-bold mb-6 text-center">Вход в систему</h2>

    <?php if (isset($_GET['error'])): ?>
      <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <form method="POST" action="includes/auth.php">
  <input type="text" name="login" placeholder="Логин" required class="w-full border px-4 py-2 rounded mb-4">
  <input type="password" name="password" placeholder="Пароль" required class="w-full border px-4 py-2 rounded mb-2">

  <div class="flex justify-between items-center mb-6">
    <a href="#" @click.prevent="showLogin = false; showForgot = true" class="text-sm text-blue-600 hover:underline">Забыли пароль?</a>
  </div>

  <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white py-2 rounded">Войти</button>
</form>

    <p class="mt-4 text-center text-sm">Нет аккаунта? <a href="#" @click.prevent="showLogin = false; showRegister = true" class="text-blue-600 hover:underline">Регистрация</a>
</p>
  </div>
</div>

<!-- Модальное окно: Забыли пароль -->
<div x-show="showFotrgot"
     class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
     x-transition
     @keydown.escape.window="showForgot = false"
     @click.self="showForgot = false"
     style="display: none">

  <div class="bg-white p-8 rounded-lg w-full max-w-md shadow-xl relative">
    <button @click="showForgot = false" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-xl">&times;</button>

    <h2 class="text-2xl font-bold mb-6 text-center">Восстановление пароля</h2>
    <p class="text-gray-600 mb-4 text-sm text-center">Введите ваш логин или email, и мы вышлем инструкцию</p>

    <form method="POST" action="reset_request.php">
      <input type="text" name="identifier" placeholder="Логин или Email" required class="w-full border px-4 py-2 rounded mb-6">
      <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white py-2 rounded">Отправить</button>
    </form>
  </div>
</div>

  <!-- Модальное окно регистрации -->
  <div x-show="showRegister"
       class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
       x-transition
       @keydown.escape.window="showRegister = false"
       @click.self="showRegister = false"
       style="display: none">

    <div class="bg-white p-8 rounded-lg w-full max-w-md shadow-xl relative">
      <button type="button"
              @click="showRegister = false"
              class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-xl">&times;</button>

      <h2 class="text-2xl font-bold mb-6 text-center">Регистрация</h2>

      <form @submit.prevent="submitForm">
        <input type="text" x-model="full_name" @blur="validateField('full_name')" placeholder="ФИО"
               class="w-full border px-4 py-2 rounded mb-1">
        <template x-if="errors.full_name">
          <div class="text-red-500 text-sm mb-2" x-text="errors.full_name"></div>
        </template>

        <input type="text" x-model="login" @blur="validateField('login')" placeholder="Логин"
               class="w-full border px-4 py-2 rounded mb-1">
        <template x-if="errors.login">
          <div class="text-red-500 text-sm mb-2" x-text="errors.login"></div>
        </template>

        <input type="email" x-model="email" @blur="validateField('email')" placeholder="Email"
               class="w-full border px-4 py-2 rounded mb-1">
        <template x-if="errors.email">
          <div class="text-red-500 text-sm mb-2" x-text="errors.email"></div>
        </template>

       <input type="tel" x-ref="phone" x-model="phone" @blur="validateField('phone')" placeholder="7(XXX)-XXX-XX-XX"
       class="w-full border px-4 py-2 rounded mb-1">
<template x-if="errors.phone">
  <div class="text-red-500 text-sm mb-2" x-text="errors.phone"></div>
</template>

        <input type="password" x-model="password" @blur="validateField('password')" placeholder="Пароль"
               class="w-full border px-4 py-2 rounded mb-1">
        <template x-if="errors.password">
          <div class="text-red-500 text-sm mb-2" x-text="errors.password"></div>
        </template>

        <input type="password" x-model="passwordConfirm" @blur="validateField('passwordConfirm')" placeholder="Подтвердите пароль"
               class="w-full border px-4 py-2 rounded mb-4">
        <template x-if="errors.passwordConfirm">
          <div class="text-red-500 text-sm mb-4" x-text="errors.passwordConfirm"></div>
        </template>

        <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white py-2 rounded">
          Зарегистрироваться
        </button>
      </form>
    </div>
  </div>

</main>
<!-- Подвал -->
<footer class="bg-blue-100 mt-16">
  <div class="max-w-7xl mx-auto px-4 py-8 text-center text-sm text-blue-800">
    &copy; <?= date('Y') ?> MedOil. Все права защищены.
  </div>
</footer>


<script>
function cartSystemFull() {
  return {
    // Модальные окна
    showRegister: false,
    showLogin: false,
    showForgot: false,

    // Данные регистрации
    full_name: '',
    login: '',
    email: '',
    phone: '',
    password: '',
    passwordConfirm: '',
    errors: {},

    // Счётчик корзины
    cartCount: parseInt(localStorage.getItem('cartCount')) || <?= $cartCount ?>,

    init() {
      // Открытие окна при ошибке
      const urlParams = new URLSearchParams(window.location.search);
      if (urlParams.has('error')) {
        this.showLogin = true;
      }

      // Маска телефона
      if (this.$refs.phone) {
        Inputmask({ mask: '7(999)-999-99-99' }).mask(this.$refs.phone);
      }

      window.addEventListener('cart-count-updated', () => {
        this.cartCount = parseInt(localStorage.getItem('cartCount')) || 0;
        this.animate();
      });
    },

    updateCartCount(newCount) {
      this.cartCount = newCount;
      localStorage.setItem('cartCount', newCount);
      this.animate();
    },

    increment(e) {
      if (e?.detail?.total !== undefined) {
        this.cartCount = e.detail.total;
        localStorage.setItem('cartCount', this.cartCount);
      } else {
        this.cartCount++;
      }
      this.animate();
    },

    animate() {
      const el = document.getElementById('cart-count');
      if (el) {
        el.classList.remove('animate-bounce');
        void el.offsetWidth;
        el.classList.add('animate-bounce');
      }
    },

    async validateField(field) {
      return new Promise((resolve) => {
        this.errors[field] = '';

        if (field === 'full_name') {
          const parts = this.full_name.trim().split(/\s+/);
          if (parts.length !== 3) {
            this.errors.full_name = 'Введите ФИО полностью (фамилия, имя, отчество)';
          }
          return resolve();
        }

        if (field === 'login') {
          if (this.login.trim().length < 3) {
            this.errors.login = 'Логин должен быть не короче 3 символов';
            return resolve();
          }

          fetch(`/includes/check_login.php?login=${encodeURIComponent(this.login)}`)
            .then(res => res.json())
            .then(data => {
              if (!data.available) {
                this.errors.login = data.error || 'Логин уже занят';
              }
              resolve();
            })
            .catch(() => {
              this.errors.login = 'Ошибка при проверке логина';
              resolve();
            });
          return;
        }

        if (field === 'email') {
          if (!this.email.match(/^[^@]+@[^@]+\.[^@]+$/)) {
            this.errors.email = 'Некорректный email';
            return resolve();
          }

          fetch(`/includes/check_login.php?email=${encodeURIComponent(this.email)}`)
            .then(res => res.json())
            .then(data => {
              if (!data.available) {
                this.errors.email = data.error || 'Email уже зарегистрирован';
              }
              resolve();
            })
            .catch(() => {
              this.errors.email = 'Ошибка при проверке email';
              resolve();
            });
          return;
        }

        if (field === 'phone' && this.phone.replace(/\D/g, '').length !== 11) {
          this.errors.phone = 'Введите полный номер телефона';
        }

        if (field === 'password' && this.password.length < 6) {
          this.errors.password = 'Пароль должен быть не менее 6 символов';
        }

        if (field === 'passwordConfirm' && this.passwordConfirm !== this.password) {
          this.errors.passwordConfirm = 'Пароли не совпадают';
        }

        resolve();
      });
    },

    async validateAllFields() {
      const fields = ['full_name', 'login', 'email', 'phone', 'password', 'passwordConfirm'];
      await Promise.all(fields.map(f => this.validateField(f)));
    },

    async submitForm() {
      await this.validateAllFields();

      if (Object.values(this.errors).every(err => !err)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/includes/register.php';

        ['full_name', 'login', 'email', 'phone', 'password'].forEach(field => {
          const input = document.createElement('input');
          input.type = 'hidden';
          input.name = field;
          input.value = this[field];
          form.appendChild(input);
        });

        document.body.appendChild(form);
        form.submit();
      }
    }
  };
}
</script>


</body>
</html>

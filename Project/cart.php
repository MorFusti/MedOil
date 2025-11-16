<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

$cart = $_SESSION['cart'] ?? [];
$products = [];

if (!empty($cart)) {
  $ids = implode(',', array_map('intval', array_keys($cart)));
  $result = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");
  while ($row = mysqli_fetch_assoc($result)) {
    $row['quantity'] = $cart[$row['id']];
    $row['subtotal'] = $row['quantity'] * $row['price'];
    $products[] = $row;
  }
}

$encoded = !empty($products) ? base64_encode(json_encode($products)) : base64_encode('[]');
$userLoggedIn = isset($_SESSION['user_id']) ? 'true' : 'false';
?>

<section class="max-w-5xl mx-auto px-4 py-12"
         x-data="cartPage(<?= $userLoggedIn ?>)"
         x-init="init('<?= $encoded ?>')">

  <h1 class="text-3xl font-bold mb-6 text-center">Ваша корзина</h1>

  <template x-if="cart.length === 0">
    <p class="text-center text-gray-500">Корзина пуста.</p>
  </template>

  <template x-if="cart.length > 0">
    <div class="space-y-6">
      <template x-for="(item, index) in cart" :key="item.id">
        <div class="flex flex-col sm:flex-row items-center justify-between border-b pb-4">
          <div class="flex items-center space-x-4 w-full sm:w-auto">
            <input type="checkbox"
                   x-model="selected[item.id]"
                   @change="calculateTotal"
                   class="form-checkbox h-5 w-5 text-blue-600"
                   checked>
            <img :src="item.image" alt="" class="w-20 h-20 object-cover rounded">
            <div>
              <h2 class="text-lg font-semibold" x-text="item.name"></h2>
              <div class="text-sm text-gray-600" x-text="item.price + ' ₽/шт'"></div>
            </div>
          </div>

          <div class="flex items-center space-x-3 mt-4 sm:mt-0">
            <div class="flex items-center border rounded">
              <button @click="decreaseQuantity(item.id)"
                      class="px-2 py-1 text-gray-600 hover:text-red-600">−</button>
              <input type="text" readonly x-model="item.quantity"
                     class="w-12 text-center border-l border-r px-1 py-1 outline-none">
              <button @click="increaseQuantity(item.id)"
                      class="px-2 py-1 text-gray-600 hover:text-blue-600">+</button>
            </div>
            <div class="text-blue-700 font-bold" x-text="(item.quantity * item.price) + ' ₽'"></div>
            <button @click="removeItem(item.id)"
                    class="text-red-600 hover:text-red-800 font-semibold text-sm">
              ✖
            </button>
          </div>
        </div>
      </template>

      <div class="flex justify-between items-center pt-6 border-t text-xl font-semibold">
        <span>Итого:</span>
        <span x-text="total + ' ₽'"></span>
      </div>

      <div class="mt-10 text-center">
        <a :href="selectedItemsUrl()"
           @click.prevent="handleAuth"
           class="inline-block bg-blue-600 text-white px-8 py-3 rounded hover:bg-blue-700 transition select-none">
          🛒 Перейти к оформлению
        </a>
      </div>
    </div>
  </template>

  <!-- Модальное окно авторизации -->
  <div x-show="showModal"
       x-transition
       class="fixed inset-0 flex items-center justify-center bg-black/50 z-50"
       @keydown.escape.window="showModal = false"
       @click.self="showModal = false">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6 text-center">
      <h3 class="text-xl font-semibold text-blue-800 mb-2">Требуется авторизация</h3>
      <p class="text-gray-700 mb-4">Чтобы оформить заказ, пожалуйста, войдите в аккаунт.</p>
      <div class="flex justify-center gap-4">
        <a href="/login.php"
           class="border border-blue-600 text-blue-700 px-4 py-2 rounded hover:bg-blue-50 transition text-sm">
          Войти
        </a>
        <button @click="showModal = false"
                class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg text-sm">
          Отмена
        </button>
      </div>
    </div>
  </div>

</section>

<script>
function cartPage(userLoggedIn) {
  return {
    cart: [],
    selected: {},
    total: 0,
    showModal: false,
    userLoggedIn: userLoggedIn === true || userLoggedIn === 'true',

    init(encoded) {
      try {
        this.cart = JSON.parse(atob(encoded));
      } catch {
        this.cart = [];
      }
      this.cart.forEach(p => this.selected[p.id] = true);
      this.calculateTotal();
    },

    increaseQuantity(id) {
      const item = this.cart.find(p => p.id === id);
      if (item) {
        item.quantity++;
        item.subtotal = item.quantity * item.price;
        this.syncSession();
        this.calculateTotal();
      }
    },

    decreaseQuantity(id) {
      const item = this.cart.find(p => p.id === id);
      if (item && item.quantity > 1) {
        item.quantity--;
        item.subtotal = item.quantity * item.price;
        this.syncSession();
        this.calculateTotal();
      }
    },

    removeItem(id) {
      this.cart = this.cart.filter(p => p.id !== id);
      delete this.selected[id];
      this.syncSession();
      this.calculateTotal();
    },

    calculateTotal() {
      this.total = this.cart.reduce((sum, p) =>
        this.selected[p.id] ? sum + (p.price * p.quantity) : sum, 0);
      const totalCount = this.cart.reduce((sum, p) =>
        this.selected[p.id] ? sum + p.quantity : sum, 0);

      window.dispatchEvent(new CustomEvent('cart-updated', {
        detail: totalCount
      }));
    },

    syncSession() {
      const data = this.cart.reduce((acc, item) => {
        acc[item.id] = item.quantity;
        return acc;
      }, {});

      fetch('/includes/update_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
      });
    },

    handleAuth() {
      if (!this.userLoggedIn) {
        this.showModal = true;
        return;
      }

      const url = this.selectedItemsUrl();
      if (url === '#') return;

      window.location.href = url;
    },

    selectedItemsUrl() {
      const selectedIds = Object.entries(this.selected)
        .filter(([_, checked]) => checked)
        .map(([id]) => id);

      if (selectedIds.length === 0) {
        alert('Выберите хотя бы один товар.');
        return '#';
      }

      return `/checkout.php?items=${selectedIds.join(',')}`;
    }
  }
}
</script>

<?php include 'includes/footer.php'; ?>

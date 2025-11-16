<?php
include 'includes/db.php';
include 'includes/header.php';
?>

<section class="max-w-7xl mx-auto px-4 py-12" x-data="catalogFilter()" x-init="init()">
  <h1 class="text-3xl font-semibold text-gray-800 mb-8 text-center">Каталог</h1>

  <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
    <!-- Sidebar -->
    <aside class="md:col-span-1 bg-white rounded-2xl shadow p-6">
      <form class="space-y-4">
        <input type="text" x-model="search" placeholder="Поиск..."
               class="w-full border border-gray-300 px-4 py-2 rounded">

        <div>
          <label class="block text-sm font-semibold mb-2">Категория</label>
          <select x-model="category" class="w-full border border-gray-300 px-4 py-2 rounded">
            <option value="">Все категории</option>
            <template x-for="cat in categories" :key="cat">
              <option :value="cat" x-text="capitalize(cat)"></option>
            </template>
          </select>
        </div>
      </form>
    </aside>

    <!-- Product Grid -->
    <div class="md:col-span-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <template x-for="product in products" :key="product.id">
        <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">
          <img :src="product.image" :alt="product.name" class="w-full h-52 object-cover">

          <div class="p-4">
            <h2 class="text-lg font-semibold text-gray-800 mb-1" x-text="product.name"></h2>
            <p class="text-sm text-gray-600 line-clamp-3 mb-2" x-text="product.description"></p>
            <div class="text-base font-medium text-blue-700 mb-3" x-text="product.price + ' ₽'"></div>

            <a :href="'product.php?id=' + product.id"
               class="inline-block bg-blue-100 text-blue-700 text-sm px-4 py-2 rounded hover:bg-blue-200 transition">
              Подробнее
            </a>

            <button @click="addToCart(product.id)"
              class="mt-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
              В корзину
            </button>
          </div>
        </div>
      </template>
    </div>
  </div>
</section>

<script>
function catalogFilter() {
  return {
    search: '',
    category: '',
    categories: [],
    products: [],

    async init() {
      await this.fetchCategories();
      await this.fetchProducts();

      this.$watch('search', () => this.fetchProducts());
      this.$watch('category', () => this.fetchProducts());
    },

    async fetchCategories() {
      const res = await fetch('/includes/get_categories.php');
      this.categories = await res.json();
    },

    async fetchProducts() {
      const params = new URLSearchParams();
      if (this.search) params.append('search', this.search);
      if (this.category) params.append('category', this.category);

      const res = await fetch(`/includes/get_products.php?${params}`);
      this.products = await res.json();
    },

    capitalize(str) {
      return str ? str.charAt(0).toUpperCase() + str.slice(1) : '';
    },

    addToCart(productId) {
      fetch('/includes/add_to_cart.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'product_id=' + encodeURIComponent(productId)
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          const total = Object.values(data.cart).reduce((sum, qty) => sum + qty, 0);
          window.dispatchEvent(new CustomEvent('cart-updated', {
            detail: total
          }));

          const toast = document.querySelector('#cart-toast');
          if (toast?.__x?.$data) {
            toast.__x.$data.message = 'Товар добавлен в корзину';
            toast.__x.$data.show = true;
          }
        } else {
          alert('Ошибка при добавлении в корзину');
        }
      })
      .catch(() => {
        alert('Ошибка соединения с сервером');
      });
    }
  }
}
</script>

<?php include 'includes/footer.php'; ?>

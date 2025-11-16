<?php
include 'includes/db.php';
include 'includes/header.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
  echo "<p class='text-center text-red-500 mt-10'>Товар не найден.</p>";
  include 'includes/footer.php';
  exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
  echo "<p class='text-center text-red-500 mt-10'>Товар не найден.</p>";
  include 'includes/footer.php';
  exit;
}
?>

<section class="max-w-6xl mx-auto px-4 py-12" x-data="{ success: false }">
  <div class="grid md:grid-cols-2 gap-10">
    <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>"
         class="w-full rounded-2xl shadow object-cover h-96">

    <div>
      <h1 class="text-3xl font-semibold text-gray-800 mb-4"><?= htmlspecialchars($product['name']) ?></h1>
      <p class="text-gray-600 mb-4"><?= nl2br(htmlspecialchars($product['description'])) ?></p>

      <div class="text-lg font-medium text-blue-700 mb-4"><?= $product['price'] ?> ₽</div>
      <p class="text-sm text-gray-500 mb-2">Категория: <span class="font-semibold"><?= ucfirst($product['category']) ?></span></p>

      <div class="flex flex-col sm:flex-row gap-4 mt-6">
        <button @click="addToCart(<?= $product['id'] ?>)"
                class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
          В корзину
        </button>

        <button onclick="history.back()"
                class="border border-gray-400 text-gray-700 px-6 py-2 rounded hover:bg-gray-100 transition">
          ← Назад
        </button>
      </div>

      <template x-if="success">
        <p class="text-blue-600 text-sm mt-3 animate-pulse">Товар добавлен в корзину ✅</p>
      </template>
    </div>
  </div>
</section>

<script>
  function addToCart(productId) {
    fetch('/includes/add_to_cart.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'product_id=' + encodeURIComponent(productId)
    })
    .then(async res => {
      if (!res.ok) throw new Error('Сервер вернул ошибку: ' + res.status);

      const contentType = res.headers.get("Content-Type") || '';
      if (!contentType.includes("application/json")) {
        throw new Error("Ответ сервера не JSON");
      }

      const raw = await res.text();
      let data;
      try {
        data = JSON.parse(raw);
      } catch (e) {
        throw new Error("Ошибка разбора JSON: " + raw);
      }

      if (!data || !data.success || !data.cart) {
        throw new Error("Некорректный ответ от сервера");
      }

      const total = Object.values(data.cart).reduce((sum, qty) => sum + qty, 0);
      window.dispatchEvent(new CustomEvent('cart-updated', { detail: total }));

      const section = document.querySelector('section[x-data]');
      if (section?.__x?.$data) {
        section.__x.$data.success = true;
        setTimeout(() => {
          section.__x.$data.success = false;
        }, 2000);
      }
    })
    .catch(error => {
      console.error("Ошибка добавления в корзину:", error);
      alert('Ошибка добавления в корзину: ' + error.message);
    });
  }
</script>




<?php

$cat = $product['category'];
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE category = ? AND id != ? ORDER BY created_at DESC LIMIT 3");
mysqli_stmt_bind_param($stmt, "si", $cat, $id);
mysqli_stmt_execute($stmt);
$related_result = mysqli_stmt_get_result($stmt);
?>

<?php if (mysqli_num_rows($related_result) > 0): ?>
  <section class="max-w-6xl mx-auto px-4 py-8">
    <h2 class="text-2xl font-semibold mb-4">Похожие товары</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php while ($item = mysqli_fetch_assoc($related_result)): ?>
        <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
          <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="w-full h-48 object-cover">
          <div class="p-4">
            <h3 class="text-lg font-bold mb-2"><?= htmlspecialchars($item['name']) ?></h3>
            <div class="text-blue-600 font-medium mb-2"><?= $item['price'] ?> ₽</div>
            <a href="product.php?id=<?= $item['id'] ?>" class="text-blue-600 hover:underline text-sm">Подробнее</a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

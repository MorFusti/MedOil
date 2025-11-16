<?php


session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/includes/db.php'; 


if (!isset($_SESSION['user_id'])) {
  header('Location: /login.php');
  exit;
}
$user_id = $_SESSION['user_id'];
$res = mysqli_query($conn, "SELECT role FROM users WHERE id = $user_id LIMIT 1");
$user = mysqli_fetch_assoc($res);
if (!$user || $user['role'] !== 'admin') {
  header('Location: /');
  exit;
}


$id = $_GET['id'] ?? null;


$categories = ['масло', 'набор', 'техника'];

$product = [
  'name' => '',
  'description' => '',
  'price' => '',
  'image' => '',
  'category' => ''
];

if ($id) {
  $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
  mysqli_stmt_bind_param($stmt, "i", $id);
  mysqli_stmt_execute($stmt);
  $res = mysqli_stmt_get_result($stmt);
  $product = mysqli_fetch_assoc($res);
  if (!$product) {
    header('Location: /admin/index.php');
    exit;
  }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $price = floatval($_POST['price'] ?? 0);
  $category = trim($_POST['category'] ?? '');

  if ($name === '' || $price <= 0 || !in_array($category, $categories)) {
    $error = 'Пожалуйста, заполните название, цену и выберите корректную категорию.';
  } else {
    if (!empty($_FILES['image']['name'])) {
      $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/products/';
      if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

      $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
      $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
      if (!in_array($ext, $allowedExt)) {
        $error = 'Недопустимый формат изображения. Допустимы jpg, jpeg, png, gif, webp.';
      } else {
        $filename = uniqid() . '.' . $ext;
        $uploadPath = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
          $imagePath = 'uploads/products/' . $filename; // путь для БД — относительно корня сайта
        } else {
          $error = 'Ошибка загрузки изображения.';
        }
      }
    } else {
      $imagePath = $product['image'] ?? '';
    }

    if (!$error) {
      if ($id) {
        $stmt = mysqli_prepare($conn, "UPDATE products SET name = ?, description = ?, price = ?, image = ?, category = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssdssi", $name, $description, $price, $imagePath, $category, $id);
        mysqli_stmt_execute($stmt);
      } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO products (name, description, price, image, category) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssdss", $name, $description, $price, $imagePath, $category);
        mysqli_stmt_execute($stmt);
      }
      header('Location: /admin/index.php');
      exit;
    }
  }
}

include $_SERVER['DOCUMENT_ROOT'] . '/admin/includes/header.php';
?>

<main class="container max-w-4xl mx-auto p-8 bg-white rounded-lg shadow-md my-10">

  <div class="flex justify-between items-center mb-8">
    <a href="/admin/index.php" class="text-blue-600 hover:text-blue-800 font-semibold flex items-center space-x-2 select-none">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
      <span>Назад к товарам</span>
    </a>
    <h1 class="text-3xl font-bold"><?= $id ? 'Редактировать товар' : 'Добавить новый товар' ?></h1>
  </div>

  <?php if ($error): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data" class="space-y-8">

    <div>
      <label for="name" class="block text-gray-700 font-semibold mb-2">Название</label>
      <input id="name" name="name" type="text" required
             value="<?= htmlspecialchars($product['name'] ?? '') ?>"
             class="w-full px-4 py-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" />
    </div>

    <div>
      <label for="description" class="block text-gray-700 font-semibold mb-2">Описание</label>
      <textarea id="description" name="description" rows="5"
                class="w-full px-4 py-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
    </div>

    <div class="grid grid-cols-2 gap-6">
      <div>
        <label for="price" class="block text-gray-700 font-semibold mb-2">Цена (₽)</label>
        <input id="price" name="price" type="number" step="0.01" min="0" required
               value="<?= htmlspecialchars($product['price'] ?? '') ?>"
               class="w-full px-4 py-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" />
      </div>

      <div>
        <label for="category" class="block text-gray-700 font-semibold mb-2">Категория</label>
        <select id="category" name="category" required
                class="w-full px-4 py-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
          <option value="">-- выберите категорию --</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= htmlspecialchars($cat) ?>" <?= (isset($product['category']) && $product['category'] === $cat) ? 'selected' : '' ?>>
              <?= htmlspecialchars(ucfirst($cat)) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div>
      <label for="image" class="block text-gray-700 font-semibold mb-2">Изображение</label>
      <?php if (!empty($product['image'])): ?>
        <img src="/<?= ltrim(htmlspecialchars($product['image']), '/') ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="mb-4 rounded shadow max-h-48 object-contain" />
      <?php endif; ?>
      <input id="image" name="image" type="file" accept="image/*" class="block w-full text-gray-700 file:border file:border-gray-300 file:rounded file:px-3 file:py-2 file:bg-white file:text-sm file:cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500" />
    </div>

    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded transition select-none">
      <?= $id ? 'Сохранить изменения' : 'Добавить товар' ?>
    </button>
  </form>

</main>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/admin/includes/footer.php'; ?>

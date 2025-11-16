<?php
session_start();

include $_SERVER['DOCUMENT_ROOT'] . '/includes/db.php';
include $_SERVER['DOCUMENT_ROOT'] . '/admin/includes/functions_blog.php';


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

$post = [
  'title' => '',
  'content' => '',
  'full_text' => '',
  'image' => ''
];
if ($id) {
  $post = getPostById($conn, $id);
  if (!$post) {
    header('Location: index.php');
    exit;
  }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $content = trim($_POST['content'] ?? '');
  $full_text = trim($_POST['full_text'] ?? '');

  if ($title === '') {
    $error = 'Заголовок не может быть пустым.';
  } else {

    if (!empty($_FILES['image']['name'])) {
      $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/blog/';
      if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

      $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
      $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
      if (!in_array($ext, $allowedExt)) {
        $error = 'Недопустимый формат изображения. Допустимы jpg, jpeg, png, gif, webp.';
      } else {
        $filename = uniqid() . '.' . $ext;
        $uploadPath = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
          $imagePath = '/uploads/blog/' . $filename;
        } else {
          $error = 'Ошибка загрузки изображения.';
        }
      }
    } else {
      $imagePath = $post['image'] ?? '';
    }

    if (!$error) {
      if ($id) {
        updatePost($conn, $id, $title, $content, $full_text, $imagePath);
      } else {
        addPost($conn, $title, $content, $full_text, $imagePath);
      }
      header('Location: ../index.php');
      exit;
    }
  }
}

include $_SERVER['DOCUMENT_ROOT'] . '/admin/includes/header.php';
?>

<main class="container max-w-4xl mx-auto p-8 bg-white rounded-lg shadow-md my-10">

  <div class="flex justify-between items-center mb-8">
    <a href="index.php" class="text-blue-600 hover:text-blue-800 font-semibold flex items-center space-x-2 select-none">
      ← Назад к статьям
    </a>
    <h1 class="text-3xl font-bold"><?= $id ? 'Редактировать статью' : 'Добавить новую статью' ?></h1>
  </div>

  <?php if ($error): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data" class="space-y-8">

    <div>
      <label for="title" class="block text-gray-700 font-semibold mb-2">Заголовок</label>
      <input id="title" name="title" type="text" required
             value="<?= htmlspecialchars($post['title'] ?? '') ?>"
             class="w-full px-4 py-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" />
    </div>

    <div>
      <label for="content" class="block text-gray-700 font-semibold mb-2">Краткое содержание</label>
      <textarea id="content" name="content" rows="5"
                class="w-full px-4 py-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"><?= htmlspecialchars($post['content'] ?? '') ?></textarea>
    </div>

    <div>
      <label for="full_text" class="block text-gray-700 font-semibold mb-2">Полный текст</label>
      <textarea id="full_text" name="full_text" rows="8"
                class="w-full px-4 py-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"><?= htmlspecialchars($post['full_text'] ?? '') ?></textarea>
    </div>

    <div>
      <label for="image" class="block text-gray-700 font-semibold mb-2">Изображение</label>
      <?php if (!empty($post['image'])): ?>
        <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>" class="mb-4 rounded shadow max-h-48 object-contain" />
      <?php endif; ?>
      <input id="image" name="image" type="file" accept="image/*" class="block w-full text-gray-700 file:border file:border-gray-300 file:rounded file:px-3 file:py-2 file:bg-white file:text-sm file:cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500" />
    </div>

    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded transition select-none">
      <?= $id ? 'Сохранить изменения' : 'Добавить статью' ?>
    </button>
  </form>

</main>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>

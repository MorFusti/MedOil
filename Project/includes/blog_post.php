<?php
include '../includes/db.php';
include '../includes/header.php';


$id = intval($_GET['id'] ?? 0);
if (!$id) {
  echo "<p class='text-center text-red-500 mt-10'>Статья не найдена.</p>";
  include 'includes/footer.php';
  exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM posts WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$post = mysqli_fetch_assoc($result);

if (!$post) {
  echo "<p class='text-center text-red-500 mt-10'>Статья не найдена.</p>";
  include 'includes/footer.php';
  exit;
}
?>

<section class="max-w-4xl mx-auto px-4 py-12">
  <h1 class="text-3xl font-bold text-blue-800 mb-6"><?= htmlspecialchars($post['title']) ?></h1>

  <?php if (!empty($post['image'])): ?>
    <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>"
         class="w-full h-96 object-cover rounded-xl shadow mb-8">
  <?php endif; ?>

  <div class="prose max-w-none prose-blue">
  <?= nl2br($post['full_text'] ?? $post['content']) ?>
</div>

  <div class="mt-10">
    <a href="/blog.php" class="text-blue-600 hover:underline text-sm">← Вернуться ко всем статьям</a>
  </div>
</section>

<?php include '../includes/footer.php'; ?>

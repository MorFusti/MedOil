<?php
include 'includes/db.php';
include 'includes/header.php';

$result = mysqli_query($conn, "SELECT * FROM posts ORDER BY created_at DESC");
?>

<section class="max-w-7xl mx-auto px-4 py-12">
  <h1 class="text-3xl font-bold text-center text-blue-800 mb-10">Блог MedOil</h1>

  <?php if (mysqli_num_rows($result) === 0): ?>
    <p class="text-center text-gray-500">Статей пока нет.</p>
  <?php else: ?>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php while ($post = mysqli_fetch_assoc($result)): ?>
        <div class="bg-white rounded-2xl shadow hover:shadow-md transition overflow-hidden">
          <?php if (!empty($post['image'])): ?>
            <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>"
                 class="w-full h-48 object-cover">
          <?php endif; ?>
          <div class="p-5">
            <h2 class="text-lg font-semibold mb-2"><?= htmlspecialchars($post['title']) ?></h2>
            <p class="text-sm text-gray-600 mb-4">
              <?= mb_substr(strip_tags($post['content']), 0, 120) ?>...
            </p>
            <a href="/includes/blog_post.php?id=<?= $post['id'] ?>" class="text-blue-600 hover:underline text-sm">
              Читать далее →
            </a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>

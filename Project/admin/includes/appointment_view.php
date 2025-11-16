<?php
session_start();
include '../../includes/db.php';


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
if (!$id) {
  header('Location: appointments_tab.php');
  exit;
}

$stmt = mysqli_prepare($conn, "SELECT a.*, u.full_name, u.phone, u.email FROM appointments a LEFT JOIN users u ON a.user_id = u.id WHERE a.id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$appointment = mysqli_fetch_assoc($res);
if (!$appointment) {
  header('Location: appointments_tab.php');
  exit;
}

include '../includes/header.php';
?>

<main class="max-w-3xl mx-auto p-8 bg-white rounded-lg shadow-md my-10">
  <h1 class="text-3xl font-bold text-blue-700 mb-6">Консультация #<?= htmlspecialchars($appointment['id']) ?></h1>

  <p><strong>Клиент:</strong> <?= htmlspecialchars($appointment['full_name'] ?? 'Неизвестно') ?></p>
  <p><strong>Телефон:</strong> <?= htmlspecialchars($appointment['phone'] ?? '') ?></p>
  <p><strong>Email:</strong> <?= htmlspecialchars($appointment['email'] ?? '') ?></p>
  <p><strong>Дата:</strong> <?= date('d.m.Y', strtotime($appointment['date'])) ?></p>
  <p><strong>Время:</strong> <?= htmlspecialchars($appointment['time']) ?></p>
  <p><strong>Тип:</strong> <?= htmlspecialchars(ucfirst($appointment['type'])) ?></p>
  <p><strong>Комментарий:</strong> <?= nl2br(htmlspecialchars($appointment['comment'])) ?></p>
  <p><strong>Создано:</strong> <?= date('d.m.Y H:i', strtotime($appointment['created_at'])) ?></p>

  <div class="mt-6">
    <a href="../index.php" class="text-blue-600 hover:underline select-none">&larr; Назад к консультациям</a>
  </div>
</main>

<?php include '../includes/footer.php'; ?>

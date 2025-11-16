<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  http_response_code(401);
  echo json_encode(['success' => false, 'error' => 'Не авторизован']);
  exit;
}

$user_id = $_SESSION['user_id'];
$full_name = $_POST['full_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$avatarPath = null;
$avatarBlob = null;

if (empty($full_name) || empty($email) || empty($phone)) {
  echo json_encode(['success' => false, 'error' => 'Заполните все поля']);
  exit;
}

// === Обработка файла ===
if (isset($_FILES['avatar']) && is_uploaded_file($_FILES['avatar']['tmp_name'])) {
  $uploadDir = __DIR__ . '/../uploads/avatars/';
  if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
  }

  $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
  $allowed = ['jpg', 'jpeg', 'png', 'webp'];

  if (!in_array($ext, $allowed)) {
    echo json_encode(['success' => false, 'error' => 'Недопустимый формат файла']);
    exit;
  }

  $filename = uniqid('avatar_') . '.' . $ext;
  $targetFile = $uploadDir . $filename;

  if (move_uploaded_file($_FILES['avatar']['tmp_name'], $targetFile)) {
    $avatarPath = 'uploads/avatars/' . $filename;
    $avatarBlob = file_get_contents($targetFile);

    // Удаление старого файла
    $res = mysqli_query($conn, "SELECT avatar FROM users WHERE id = $user_id");
    if ($row = mysqli_fetch_assoc($res)) {
      $old = $row['avatar'];
      if (!empty($old) && file_exists(__DIR__ . '/../' . $old)) {
        unlink(__DIR__ . '/../' . $old);
      }
    }
  } else {
    echo json_encode(['success' => false, 'error' => 'Ошибка при сохранении файла']);
    exit;
  }
}

// === Обновление данных ===
$query = "UPDATE users SET full_name = ?, email = ?, phone = ?";
$types = "sss";
$params = [$full_name, $email, $phone];

if ($avatarPath !== null) {
  $query .= ", avatar = ?";
  $params[] = $avatarPath;
  $types .= "s";
}

$query .= " WHERE id = ?";
$params[] = $user_id;
$types .= "i";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);

if ($stmt->execute()) {
  echo json_encode(['success' => true, 'avatar' => $avatarPath]);
} else {
  echo json_encode(['success' => false, 'error' => 'Ошибка обновления профиля']);
}
?>

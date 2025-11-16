<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
  header('Location: /login.php');
  exit;
}
$user_id = $_SESSION['user_id'];
$res = mysqli_query($conn, "SELECT role, full_name FROM users WHERE id = $user_id LIMIT 1");
$user = mysqli_fetch_assoc($res);
if (!$user || $user['role'] !== 'admin') {
  header('Location: /');
  exit;
}
$page_title = 'MedOil — Админ-панель';
?>

<!DOCTYPE html>
<html lang="ru" x-data="adminTabs()" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($page_title) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/alpinejs" defer></script>
  <style>

    .menu-btn {
      @apply py-3 px-4 rounded-md font-semibold text-white transition-all;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .menu-btn-blue {
      @apply bg-blue-600 hover:bg-blue-700;
    }
    .menu-btn-green {
      @apply bg-green-600 hover:bg-green-700;
    }
    .menu-btn-purple {
      @apply bg-purple-600 hover:bg-purple-700;
    }
    .menu-btn-pink {
      @apply bg-pink-600 hover:bg-pink-700;
    }

    .menu-btn-active {
      box-shadow: 0 0 0 3px rgba(96,165,250,0.7);
      transform: translateY(-2px);
    }

    .content-area {
      max-width: 1000px; 
    }
  </style>
</head>
<body class="bg-white text-gray-800 font-sans min-h-screen flex flex-col">

<header class="bg-white border-b shadow-sm sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    <a href="/admin/index.php" class="text-xl font-bold text-blue-800 hover:text-blue-800 select-none">
      MedOil Admin
    </a>
    <div class="text-gray-600 text-sm flex items-center space-x-6 select-none">
  <span>Здравствуйте, <span class="font-semibold"><?= htmlspecialchars($user['full_name']) ?></span></span>
  <a href="/includes/logout.php" class="text-red-600 hover:text-red-800 font-medium transition">Выйти</a>
  <a href="/" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded select-none transition" title="Перейти на сайт">
    На сайт
  </a>
</div>
  </div>
</header>

<div class="flex flex-grow max-w-full mx-auto px-6 py-8 min-h-[calc(100vh-112px)]">

  <nav class="w-60 bg-gray-50 border border-gray-200 rounded-lg shadow p-6 flex flex-col space-y-4 select-none">
    <button
      @click="setActiveTab('products')"
      :class="activeTab === 'products' ? 'menu-btn menu-btn-blue menu-btn-active' : 'menu-btn menu-btn-blue'"
      class="w-full text-left"
    >
      🌿 Товары
    </button>
    <button
      @click="setActiveTab('orders')"
      :class="activeTab === 'orders' ? 'menu-btn menu-btn-green menu-btn-active' : 'menu-btn menu-btn-green'"
      class="w-full text-left"
    >
      🛒 Заказы
    </button>
    <button
      @click="setActiveTab('appointments')"
      :class="activeTab === 'appointments' ? 'menu-btn menu-btn-purple menu-btn-active' : 'menu-btn menu-btn-purple'"
      class="w-full text-left"
    >
      💧 Консультации
    </button>
    <button
      @click="setActiveTab('blog')"
      :class="activeTab === 'blog' ? 'menu-btn menu-btn-pink menu-btn-active' : 'menu-btn menu-btn-pink'"
      class="w-full text-left"
    >
      📜 Блог
    </button>
  </nav>


  <section class="flex-grow content-area bg-white border border-gray-200 rounded-lg shadow p-10 ml-8 overflow-auto">
    <div x-html="tabContent" class="min-h-[600px]"></div>
  </section>
</div>

<footer class="bg-gray-100 py-6 text-center text-gray-600 text-sm select-none border-t mt-auto">
  &copy; <?= date('Y') ?> MedOil. Все права защищены.
</footer>

<script>
  function adminTabs() {
    return {
      activeTab: 'products',
      tabContent: '',
      setActiveTab(tab) {
        this.activeTab = tab;
        this.loadTabContent();
      },
      loadTabContent() {
        let url = '';
        switch (this.activeTab) {
          case 'products':
            url = 'includes/products_tab.php';  // <-- путь с учётом папки includes
            break;
          case 'orders':
            url = 'includes/orders_tab.php';
            break;
          case 'appointments':
            url = 'includes/appointments_tab.php';
            break;
          case 'blog':
            url = 'includes/blog_tab.php';
            break;
          default:
            this.tabContent = '<p class="text-gray-600">Раздел не найден.</p>';
            return;
        }
        fetch(url)
          .then(res => res.text())
          .then(html => this.tabContent = html)
          .catch(() => this.tabContent = '<p class="text-red-600">Ошибка загрузки данных.</p>');
      },
      init() {
        this.loadTabContent();
      }
    }
  }
</script>

</body>
</html>

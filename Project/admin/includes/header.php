<?php
?>
<!DOCTYPE html>
<html lang="ru" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($page_title ?? 'MedOil Admin') ?></title>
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
  <a href="/includes/logout.php" class="text-red-600 hover:text-red-800 font-medium transition">Выйти</a>
  <a href="/" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded select-none transition" title="Перейти на сайт">
    На сайт
  </a>
</div>
  </div>
</header>

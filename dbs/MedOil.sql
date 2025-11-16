-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Ноя 16 2025 г., 19:38
-- Версия сервера: 10.6.9-MariaDB
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `type` enum('online','offline') DEFAULT 'online'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `appointments` (`id`, `user_id`, `date`, `time`, `comment`, `created_at`, `type`) VALUES
(1, 1, '2025-11-20', '23:56:00', 'Понос', '2025-11-15 20:53:15', 'online');

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'new',
  `created_at` datetime DEFAULT current_timestamp(),
  `address` text DEFAULT NULL,
  `payment_method` enum('cash','card') DEFAULT 'cash'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `orders` (`id`, `user_id`, `full_name`, `phone`, `total`, `status`, `created_at`, `address`, `payment_method`) VALUES
(1, 1, 'Филин Денис Викторович', '7(968)-903-22-24', '990.00', 'Выполнен', '2025-11-15 20:52:49', 'Г.Серпухов, ул.Пушкино, д.2345435 аазазазазаза', 'card');

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 23, 1, '990.00');

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `full_text` mediumtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `posts` (`id`, `title`, `content`, `full_text`, `image`, `created_at`) VALUES
(1, 'Как выбирать эфирное масло по типу кожи', 'Короткий гид о том, как подобрать правильное эфирное масло под особенности своей кожи.', 'Выбор эфирного масла начинается с понимания особенностей своей кожи. Сухой коже подойдут мягкие, цветочные масла — такие как лаванда или бессмертник. Жирная кожа любит цитрусы и чайное дерево — они освежают, снижают жирность и очищают поры. Комбинированной коже подходят нейтральные композиции с можжевельником и апельсином. Важно тестировать масла точечно, учитывать индивидуальную реакцию и выбирать только качественные натуральные продукты. В этом материале мы подробно разберём, какие масла подходят под разные типы кожи и как правильно их использовать.', '/assets/images/blog_1.png', '2025-11-15 20:49:30'),
(2, '5 натуральных способов поддержать кожу при помощи эфирных масел', 'Рассказываем, как эфирные масла помогают коже оставаться чистой, свежей и сияющей.', 'Эфирные масла обладают мощными природными свойствами, которые помогают коже выглядеть здоровее. Лимон и апельсин — лучшие друзья очищения. Розмарин и можжевельник поддерживают тонус и уменьшают воспаления. Бессмертник ускоряет регенерацию, а лаванда успокаивает и восстанавливает после стресса. В этой статье мы разберём 5 простых способов, как внедрить эфирные масла в ежедневный уход, как правильно наносить и с чем сочетать, чтобы усилить эффект без риска раздражений.', '/assets/images/blog2.png', '2025-11-15 20:49:30'),
(3, 'Цитрусовые эфирные масла: энергия, свежесть и лёгкость в каждый день', 'Почему цитрусовые эфирные масла считаются одними из самых универсальных и uplifting.', 'Цитрусовые эфирные масла — апельсин, грейпфрут, лимон, лайм — обладают ярким энергетическим эффектом. Они улучшают настроение, улучшают концентрацию, освежают воздух и даже помогают в лёгком очищении организма. Эти масла прекрасно подходят для диффузоров, аромамедитаций и бытового применения. В статье мы объясним, как правильно использовать цитрусовые масла, чтобы получить максимум пользы: безопасные дозировки, сочетания с другими маслами и лучшие сценарии применения дома и в поездках.', '/assets/images/blog3.png', '2025-11-15 20:49:30');

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `category` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `created_at`, `category`) VALUES
(23, 'Эфирное масло Чайного дерева', '100% натуральное эфирное масло чайного дерева. Поддерживает иммунитет, очищает пространство, обладает антисептическим эффектом.', '990.00', '/assets/images/tea-tree.png', '2025-11-15 20:45:27', 'Масла'),
(24, 'Эфирное масло Лаванды', 'Глубокое расслабление: снижает тревожность, улучшает сон и дарит мягкий цветочный аромат.', '990.00', '/assets/images/lavender.png', '2025-11-15 20:45:27', 'Масла'),
(25, 'Эфирное масло Апельсина', 'Сочный цитрус для энергии и хорошего настроения. Освежает, бодрит и очищает воздух.', '850.00', '/assets/images/orange.png', '2025-11-15 20:45:27', 'Масла'),
(26, 'Эфирное масло Бессмертника (Immortelle)', 'Редкое регенерирующее масло с мощным омолаживающим эффектом. Ускоряет восстановление кожи.', '1490.00', '/assets/images/immortelle.png', '2025-11-15 20:45:27', 'Масла'),
(27, 'Эфирное масло Можжевельника', 'Глубокий детокс, поддержка лимфы, снятие усталости. Чистый хвойный аромат свежего леса.', '1290.00', '/assets/images/juniper.png', '2025-11-15 20:45:27', 'Масла'),
(28, 'Антистресс-набор', 'Комплекс для восстановления нервной системы, расслабления и улучшения сна.', '3290.00', '/assets/images/antistress1.png', '2025-11-15 20:45:27', 'Наборы'),
(29, 'Travel-набор', 'Набор масел и мини-форматов для путешествий. Защита, энергия и комфорт в дороге.', '2490.00', '/assets/images/travel.png', '2025-11-15 20:45:27', 'Наборы'),
(30, 'Travel Tech Diffuser — портативный диффузор', 'Компактный автономный диффузор для путешествий и активной жизни. Работает от батареи, не требует розетки. Идеален для машины, поезда, самолёта и офиса. Создаёт мягкий ароматический поток, снижает стресс и освежает пространство в любой точке мира.', '2990.00', '/assets/images/traveltech1.png', '2025-11-15 20:45:27', 'Диффузоры'),
(31, 'Детокс-набор', 'Набор масел для мягкого очищения организма и поддержки печени и лимфы.', '3490.00', '/assets/images/detox1.png', '2025-11-15 20:45:27', 'Наборы'),
(32, 'AquaMist — ультразвуковой диффузор', 'Стильный диффузор для эфирных масел. Создаёт мягкий ароматический туман и увлажняет воздух.', '3590.00', '/assets/images/aquamist.png', '2025-11-15 20:45:27', 'Диффузоры'),
(33, 'ZEN Diffuser', 'Минималистичный диффузор для медитаций и ежедневной ароматерапии. Тихий, аккуратный и компактный.', '3990.00', '/assets/images/zen_diffuser1.png', '2025-11-15 20:45:27', 'Диффузоры');

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `login` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` datetime DEFAULT current_timestamp(),
  `avatar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`id`, `full_name`, `login`, `email`, `phone`, `password`, `role`, `created_at`, `avatar`) VALUES
(1, 'Филин Денис Викторович', 'Fusti', 'frank.max@gmail.com', '7(968)-903-22-24', '$2y$10$GRjrALKdqZ18dYhN6u557eDyHt.xulbDsgLYRttSxQ.dfh8x7w4TW', 'admin', '2025-11-15 20:50:17', 'uploads/avatars/avatar_6918bd781b3b1.jpg');

ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_appointments_user` (`user_id`);

ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_orders_user` (`user_id`);

ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_items_order` (`order_id`),
  ADD KEY `fk_items_product` (`product_id`);

ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`);

ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `appointments`
  ADD CONSTRAINT `fk_appointments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;
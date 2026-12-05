-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Дек 05 2026 г., 08:02
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `photogallery`
--

-- --------------------------------------------------------

--
-- Структура таблицы `gallery_user`
--

CREATE TABLE `gallery_user` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `date_create` datetime NOT NULL DEFAULT current_timestamp(),
  `role` varchar(20) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `gallery_user`
--

INSERT INTO `gallery_user` (`id`, `name`, `email`, `phone`, `password_hash`, `date_create`, `role`) VALUES
(1, 'Константин Константинопольский', 'demo1@example.com', '+79120000001', 'demo', '2026-11-21 23:11:58', 'user'),
(2, 'Демо Пользователь 1', 'demo2@example.com', '+79120000002', 'demo', '2026-11-21 23:11:58', 'user'),
(3, 'Демо Пользователь 2', 'demo3@example.com', '+79120000003', 'demo', '2026-11-21 23:11:58', 'user'),
(4, 'Демо Пользователь 3', 'demo4@example.com', '+79120000004', 'demo', '2026-11-21 23:11:58', 'user'),
(5, 'Демо Пользователь 4', 'demo5@example.com', '+79120000005', 'demo', '2026-11-21 23:11:58', 'user'),
(6, 'Демо Пользователь 5', 'demo6@example.com', '+79120000006', 'demo', '2026-11-21 23:11:58', 'user'),
(7, 'Валерия Чеботарь', 'chebotarpop@gmail.com', '89000000000', '$2y$10$B42nGTlLAnfU2uRD1mwpouyhby/hIi1/czogKAbal0/FV/bWFzvva', '2026-12-04 14:51:06', 'user');

-- --------------------------------------------------------

--
-- Структура таблицы `photo`
--

CREATE TABLE `photo` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `path` varchar(255) NOT NULL,
  `date_create` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `photo`
--

INSERT INTO `photo` (`id`, `user_id`, `title`, `path`, `date_create`) VALUES
(1, 1, 'July. Summer butterflies.', 'img/photo12.svg', '2022-07-04 12:00:00'),
(2, 1, 'A baby jumping spider on yellow petals', 'img/photo11.svg', '2022-07-05 12:00:00'),
(3, 1, 'Wheat period.', 'img/photo10.svg', '2022-07-06 12:00:00'),
(4, 1, 'July. Summer butterflies.', 'img/photo9.svg', '2022-07-07 12:00:00'),
(5, 1, 'Nature', 'img/photo8.svg', '2022-07-08 12:00:00'),
(6, 1, 'Milkyway trail over death valley', 'img/photo7.svg', '2022-07-09 12:00:00'),
(7, 1, 'After the rain', 'img/photo6.svg', '2022-07-10 12:00:00'),
(8, 1, 'Waves crashing in Brittany, France', 'img/photo5.svg', '2022-07-11 12:00:00'),
(9, 1, 'Antelope Canyon', 'img/photo4.svg', '2022-07-12 12:00:00'),
(10, 1, 'Cape Point peninsula South Africa', 'img/photo3.svg', '2022-07-13 12:00:00'),
(11, 1, 'Summer butterflies.', 'img/photo2.svg', '2022-07-14 12:00:00'),
(12, 1, 'July. Summer butterflies.', 'img/photo1.svg', '2022-07-15 12:00:00');

-- --------------------------------------------------------

--
-- Структура таблицы `rating`
--

CREATE TABLE `rating` (
  `id` int(10) UNSIGNED NOT NULL,
  `photo_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `value` tinyint(3) UNSIGNED NOT NULL,
  `date_create` datetime NOT NULL DEFAULT current_timestamp()
) ;

--
-- Дамп данных таблицы `rating`
--

INSERT INTO `rating` (`id`, `photo_id`, `user_id`, `value`, `date_create`) VALUES
(1, 1, 2, 3, '2026-11-21 23:11:58'),
(2, 1, 3, 4, '2026-11-21 23:11:58'),
(3, 1, 4, 5, '2026-11-21 23:11:58'),
(4, 1, 5, 3, '2026-11-21 23:11:58'),
(5, 1, 6, 4, '2026-11-21 23:11:58'),
(6, 2, 2, 4, '2026-11-21 23:11:58'),
(7, 2, 3, 5, '2026-11-21 23:11:58'),
(8, 2, 4, 3, '2026-11-21 23:11:58'),
(9, 2, 5, 4, '2026-11-21 23:11:58'),
(10, 2, 6, 5, '2026-11-21 23:11:58'),
(11, 3, 2, 5, '2026-11-21 23:11:58'),
(12, 3, 3, 3, '2026-11-21 23:11:58'),
(13, 3, 4, 4, '2026-11-21 23:11:58'),
(14, 3, 5, 5, '2026-11-21 23:11:58'),
(15, 3, 6, 3, '2026-11-21 23:11:58'),
(16, 4, 2, 3, '2026-11-21 23:11:58'),
(17, 4, 3, 4, '2026-11-21 23:11:58'),
(18, 4, 4, 5, '2026-11-21 23:11:58'),
(19, 4, 5, 3, '2026-11-21 23:11:58'),
(20, 4, 6, 4, '2026-11-21 23:11:58'),
(21, 5, 2, 4, '2026-11-21 23:11:58'),
(22, 5, 3, 5, '2026-11-21 23:11:58'),
(23, 5, 4, 3, '2026-11-21 23:11:58'),
(24, 5, 5, 4, '2026-11-21 23:11:58'),
(25, 5, 6, 5, '2026-11-21 23:11:58'),
(26, 6, 2, 5, '2026-11-21 23:11:58'),
(27, 6, 3, 3, '2026-11-21 23:11:58'),
(28, 6, 4, 4, '2026-11-21 23:11:58'),
(29, 6, 5, 5, '2026-11-21 23:11:58'),
(30, 6, 6, 3, '2026-11-21 23:11:58'),
(31, 7, 2, 3, '2026-11-21 23:11:58'),
(32, 7, 3, 4, '2026-11-21 23:11:58'),
(33, 7, 4, 5, '2026-11-21 23:11:58'),
(34, 7, 5, 3, '2026-11-21 23:11:58'),
(35, 7, 6, 4, '2026-11-21 23:11:58'),
(36, 8, 2, 4, '2026-11-21 23:11:58'),
(37, 8, 3, 5, '2026-11-21 23:11:58'),
(38, 8, 4, 3, '2026-11-21 23:11:58'),
(39, 8, 5, 4, '2026-11-21 23:11:58'),
(40, 8, 6, 5, '2026-11-21 23:11:58'),
(41, 9, 2, 5, '2026-11-21 23:11:58'),
(42, 9, 3, 3, '2026-11-21 23:11:58'),
(43, 9, 4, 4, '2026-11-21 23:11:58'),
(44, 9, 5, 5, '2026-11-21 23:11:58'),
(45, 9, 6, 3, '2026-11-21 23:11:58'),
(46, 10, 2, 3, '2026-11-21 23:11:58'),
(47, 10, 3, 4, '2026-11-21 23:11:58'),
(48, 10, 4, 5, '2026-11-21 23:11:58'),
(49, 10, 5, 3, '2026-11-21 23:11:58'),
(50, 10, 6, 4, '2026-11-21 23:11:58'),
(51, 11, 2, 4, '2026-11-21 23:11:58'),
(52, 11, 3, 5, '2026-11-21 23:11:58'),
(53, 11, 4, 3, '2026-11-21 23:11:58'),
(54, 11, 5, 4, '2026-11-21 23:11:58'),
(55, 11, 6, 5, '2026-11-21 23:11:58'),
(56, 12, 2, 5, '2026-11-21 23:11:58'),
(57, 12, 3, 3, '2026-11-21 23:11:58'),
(58, 12, 4, 4, '2026-11-21 23:11:58'),
(59, 12, 5, 5, '2026-11-21 23:11:58'),
(60, 12, 6, 3, '2026-11-21 23:11:58'),
(61, 10, 7, 5, '2026-12-04 15:03:58');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `gallery_user`
--
ALTER TABLE `gallery_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_gallery_user_email` (`email`);

--
-- Индексы таблицы `photo`
--
ALTER TABLE `photo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_photo_user_id` (`user_id`);

--
-- Индексы таблицы `rating`
--
ALTER TABLE `rating`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_rating_photo_user` (`photo_id`,`user_id`),
  ADD KEY `idx_rating_user_id` (`user_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `gallery_user`
--
ALTER TABLE `gallery_user`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `photo`
--
ALTER TABLE `photo`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `rating`
--
ALTER TABLE `rating`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `photo`
--
ALTER TABLE `photo`
  ADD CONSTRAINT `fk_photo_user` FOREIGN KEY (`user_id`) REFERENCES `gallery_user` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `rating`
--
ALTER TABLE `rating`
  ADD CONSTRAINT `fk_rating_photo` FOREIGN KEY (`photo_id`) REFERENCES `photo` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_rating_user` FOREIGN KEY (`user_id`) REFERENCES `gallery_user` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
